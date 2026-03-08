/**
 * AM Weather Effects - Admin Script
 * Handles all admin panel interactions
 *
 * @package AM_Weather_Effects
 */

(function ($) {
    'use strict';

    var data = amweAdmin;
    var currentSeason = data.settings.season || 'christmas';
    var selectedObjects = [];
    var previewActive = false;
    var previewAnimationId = null;
    var previewParticles = [];

    // ========================================
    // Initialize
    // ========================================
    $(document).ready(function () {
        syncSelectedObjectsFromDOM();
        initSeasonCards();
        initObjectCards();
        initToggle();
        initSaveButton();
        initLivePreview();
        initProModals();
        initProSettings();
        initCustomImages();
        initExcludePages();
    });

    // ========================================
    // Sync selected objects from DOM checkboxes
    // (ensures JS state matches what PHP rendered)
    // ========================================
    function syncSelectedObjectsFromDOM() {
        selectedObjects = [];
        $('.amwe-object-checkbox:checked').each(function () {
            selectedObjects.push($(this).val());
        });
        console.log('[AMWE Admin] Initial selected objects:', selectedObjects);
    }

    // ========================================
    // Season Card Selection
    // ========================================
    function initSeasonCards() {
        $(document).on('click', '.amwe-season-card', function () {
            var $card = $(this);
            var season = $card.data('season');
            var isPro = $card.data('pro') === 1 || $card.data('pro') === '1';

            if (isPro && !data.isPro) {
                showProModal(data.strings.proSeason);
                return;
            }

            $('.amwe-season-card').removeClass('active');
            $card.addClass('active');
            currentSeason = season;

            renderObjectsGrid(season);
        });
    }

    // ========================================
    // Render Objects Grid
    // ========================================
    function renderObjectsGrid(season) {
        var $grid = $('#amwe-objects-grid');
        var seasonData = data.seasons[season];

        if (!seasonData || !seasonData.objects) {
            $grid.html('<p style="color:#999;">No objects available for this season.</p>');
            selectedObjects = [];
            return;
        }

        var html = '';
        var objects = seasonData.objects;

        // Reset selected objects for new season
        selectedObjects = [];

        for (var objKey in objects) {
            if (!objects.hasOwnProperty(objKey)) continue;

            var obj = objects[objKey];
            var isLocked = obj.is_pro && !data.isPro;
            var imageUrl = data.imageUrls[objKey] || '';

            var itemClass = 'amwe-object-item';
            if (isLocked) itemClass += ' locked';

            html += '<label class="' + itemClass + '" data-object="' + objKey + '" data-pro="' + (obj.is_pro ? '1' : '0') + '">';

            if (isLocked) {
                html += '<span class="amwe-pro-badge small">PRO</span>';
            }

            html += '<div class="amwe-object-preview">';
            html += '<img src="' + imageUrl + '" alt="' + obj.label + '" loading="lazy" onerror="this.style.display=\'none\'">';
            html += '</div>';
            html += '<span class="amwe-object-label">' + obj.label + '</span>';

            if (!isLocked) {
                html += '<input type="checkbox" name="amwe_objects[]" value="' + objKey + '" class="amwe-object-checkbox">';
            }

            html += '</label>';
        }

        $grid.html(html);
    }

    // ========================================
    // Object Card Click (toggle select)
    // ========================================
    function initObjectCards() {
        $(document).on('click', '.amwe-object-item', function (e) {
            var $item = $(this);
            var objKey = $item.data('object');
            var isPro = $item.data('pro') === 1 || $item.data('pro') === '1';

            if (isPro && !data.isPro) {
                e.preventDefault();
                showProModal(data.strings.proObject);
                return;
            }

            var $checkbox = $item.find('.amwe-object-checkbox');

            if ($item.hasClass('selected')) {
                $item.removeClass('selected');
                $checkbox.prop('checked', false);
                selectedObjects = selectedObjects.filter(function (key) {
                    return key !== objKey;
                });
            } else {
                $item.addClass('selected');
                $checkbox.prop('checked', true);
                if (selectedObjects.indexOf(objKey) === -1) {
                    selectedObjects.push(objKey);
                }
            }

            console.log('[AMWE Admin] Selected objects:', selectedObjects);
        });
    }

    // ========================================
    // Enable/Disable Toggle
    // ========================================
    function initToggle() {
        $('#amwe-enabled').on('change', function () {
            var $card = $(this).closest('.amwe-toggle-card');
            if ($(this).is(':checked')) {
                $card.css('border-left-color', '#10B981');
            } else {
                $card.css('border-left-color', '#4F46E5');
            }
        });

        if ($('#amwe-enabled').is(':checked')) {
            $('.amwe-toggle-card').css('border-left-color', '#10B981');
        }
    }

    // ========================================
    // Save Settings (AJAX)
    // ========================================
    function initSaveButton() {
        $('#amwe-save-settings').on('click', function () {
            var $btn = $(this);
            if ($btn.hasClass('loading')) return;
            $btn.addClass('loading');

            var postData = {
                action: 'amwe_save_settings',
                nonce: data.nonce,
                enabled: $('#amwe-enabled').is(':checked') ? 1 : 0,
                season: currentSeason,
                objects: selectedObjects
            };

            // Pro settings
            if (data.isPro) {
                postData.speed = $('#amwe-speed').val();
                postData.density = $('#amwe-density').val();
                postData.size_min = $('#amwe-size-min').val();
                postData.size_max = $('#amwe-size-max').val();
                postData.timeout = $('#amwe-timeout').val();

                // Excluded pages (checkboxes)
                var excludedPages = [];
                $('.amwe-exclude-checkbox:checked').each(function () {
                    excludedPages.push($(this).val());
                });
                postData.excluded_pages = excludedPages;

                // Custom images
                var customImages = [];
                $('.amwe-custom-image-input').each(function () {
                    var val = $(this).val().trim();
                    if (val) {
                        customImages.push(val);
                    }
                });
                if (customImages.length > 0) {
                    postData.custom_images = customImages;
                }
            }

            console.log('[AMWE Admin] Saving settings:', postData);

            $.ajax({
                url: data.ajaxUrl,
                type: 'POST',
                data: postData,
                success: function (response) {
                    $btn.removeClass('loading');
                    console.log('[AMWE Admin] Save response:', response);

                    if (response.success) {
                        showToast('success', response.data.message || data.strings.saved);
                        if (response.data.settings) {
                            data.settings = response.data.settings;
                        }
                    } else {
                        showToast('error', response.data.message || data.strings.error);
                    }
                },
                error: function (xhr, status, error) {
                    $btn.removeClass('loading');
                    console.error('[AMWE Admin] Save error:', status, error);
                    showToast('error', data.strings.error);
                }
            });
        });
    }

    // ========================================
    // Exclude Pages - Checkbox controls
    // ========================================
    function initExcludePages() {
        if (!data.isPro) return;

        // Uncheck All button
        $('#amwe-exclude-none').on('click', function () {
            $('.amwe-exclude-checkbox').prop('checked', false).trigger('change');
            showToast('success', 'All pages unchecked. Click Save to apply.');
        });
    }

    // ========================================
    // Toast Notification
    // ========================================
    function showToast(type, message) {
        var $toast = $('#amwe-toast');
        $toast.removeClass('success error show');
        $toast.addClass(type);

        var icon = type === 'success' ? '✅' : '❌';
        $toast.find('.amwe-toast-icon').text(icon);
        $toast.find('.amwe-toast-message').text(message);

        setTimeout(function () {
            $toast.addClass('show');
        }, 10);

        setTimeout(function () {
            $toast.removeClass('show');
        }, 3500);
    }

    // ========================================
    // Pro Modal
    // ========================================
    function initProModals() {
        $(document).on('click', '.amwe-pro-modal-overlay', function (e) {
            if ($(e.target).hasClass('amwe-pro-modal-overlay')) {
                closeProModal();
            }
        });

        $(document).on('click', '.amwe-pro-modal-close', function () {
            closeProModal();
        });

        $(document).on('keydown', function (e) {
            if (e.key === 'Escape') {
                closeProModal();
                if (previewActive) stopPreview();
            }
        });
    }

    function showProModal(message) {
        closeProModal();

        var html = '<div class="amwe-pro-modal-overlay">' +
            '<div class="amwe-pro-modal">' +
            '<h3>🔒 Pro Feature</h3>' +
            '<p>' + message + '</p>' +
            '<a href="' + data.proUrl + '" class="amwe-btn amwe-btn-upgrade" target="_blank">🚀 ' + data.strings.upgradeNow + '</a>' +
            '&nbsp;&nbsp;' +
            '<button type="button" class="amwe-btn amwe-btn-secondary amwe-btn-small amwe-pro-modal-close">Close</button>' +
            '</div>' +
            '</div>';

        $('body').append(html);

        setTimeout(function () {
            $('.amwe-pro-modal-overlay').addClass('show');
        }, 10);
    }

    function closeProModal() {
        var $modal = $('.amwe-pro-modal-overlay');
        if ($modal.length) {
            $modal.removeClass('show');
            setTimeout(function () {
                $modal.remove();
            }, 300);
        }
    }

    // ========================================
    // Pro Settings (sliders)
    // ========================================
    function initProSettings() {
        if (!data.isPro) return;

        $('#amwe-speed').on('input', function () {
            $('#amwe-speed-value').text($(this).val());
        });

        $('#amwe-density').on('input', function () {
            $('#amwe-density-value').text($(this).val());
        });
    }

    // ========================================
    // Custom Images
    // ========================================
    function initCustomImages() {
        if (!data.isPro) return;

        $(document).on('click', '#amwe-add-custom-image', function () {
            if ($('.amwe-custom-image-row').length >= 10) {
                showToast('error', 'Maximum 10 custom images allowed.');
                return;
            }

            var html = '<div class="amwe-custom-image-row">' +
                '<input type="url" class="amwe-custom-image-input" value="" placeholder="https://example.com/image.png">' +
                '<button type="button" class="amwe-btn amwe-btn-small amwe-btn-remove-image">&times;</button>' +
                '</div>';

            $('#amwe-custom-images-wrap').append(html);

            if ($('.amwe-custom-image-row').length >= 10) {
                $('#amwe-add-custom-image').hide();
            }
        });

        $(document).on('click', '.amwe-btn-remove-image', function () {
            $(this).closest('.amwe-custom-image-row').remove();
            if ($('.amwe-custom-image-row').length < 10) {
                $('#amwe-add-custom-image').show();
            }
        });
    }

    // ========================================
    // Live Preview
    // ========================================
    function initLivePreview() {
        $('#amwe-live-preview').on('click', function () {
            if (previewActive) {
                stopPreview();
            } else {
                startPreview();
            }
        });

        $('#amwe-close-preview').on('click', function () {
            stopPreview();
        });
    }

    function startPreview() {
        var seasonData = data.seasons[currentSeason];
        if (!seasonData) {
            showToast('error', 'Please select a season first.');
            return;
        }

        var activeImages = [];
        if (selectedObjects.length > 0) {
            selectedObjects.forEach(function (objKey) {
                if (data.imageUrls[objKey]) {
                    activeImages.push(data.imageUrls[objKey]);
                }
            });
        }

        // Add custom images to preview
        if (data.isPro) {
            $('.amwe-custom-image-input').each(function () {
                var url = $(this).val().trim();
                if (url) {
                    console.log('[AMWE Admin] Adding custom image to preview:', url);
                    activeImages.push(url);
                }
            });
        }

        console.log('[AMWE Admin] Total images for preview:', activeImages.length);

        if (activeImages.length === 0) {
            showToast('error', 'Please select at least one falling object.');
            return;
        }

        previewActive = true;
        previewParticles = [];
        $('#amwe-preview-overlay').show();

        var canvas = document.getElementById('amwe-preview-canvas');
        var ctx = canvas.getContext('2d');
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        var loadedImages = [];
        var loadedCount = 0;

        activeImages.forEach(function (src) {
            var img = new Image();
            img.onload = function () {
                loadedImages.push(img);
                loadedCount++;
                if (loadedCount === activeImages.length) {
                    runPreviewAnimation(canvas, ctx, loadedImages);
                }
            };
            img.onerror = function () {
                loadedCount++;
                if (loadedCount === activeImages.length && loadedImages.length > 0) {
                    runPreviewAnimation(canvas, ctx, loadedImages);
                }
            };
            img.src = src;
        });

        setTimeout(function () {
            if (loadedImages.length === 0 && previewActive) {
                runPreviewAnimationFallback(canvas, ctx);
            }
        }, 3000);
    }

    function runPreviewAnimation(canvas, ctx, images) {
        var speed = data.isPro && $('#amwe-speed').length ? parseInt($('#amwe-speed').val()) || 3 : 3;
        var density = data.isPro && $('#amwe-density').length ? parseInt($('#amwe-density').val()) || 30 : 30;
        var sizeMin = data.isPro && $('#amwe-size-min').length ? parseInt($('#amwe-size-min').val()) || 15 : 15;
        var sizeMax = data.isPro && $('#amwe-size-max').length ? parseInt($('#amwe-size-max').val()) || 40 : 40;

        for (var i = 0; i < Math.min(density, 60); i++) {
            previewParticles.push(createPreviewParticle(canvas, images, sizeMin, sizeMax));
        }

        function animate() {
            if (!previewActive) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            previewParticles.forEach(function (p) {
                p.y += p.speedY;
                p.x += Math.sin(p.drift) * 0.5;
                p.drift += 0.01;
                p.rotation += p.rotationSpeed;

                ctx.save();
                ctx.translate(p.x, p.y);
                ctx.rotate(p.rotation);
                ctx.globalAlpha = p.opacity;
                try {
                    ctx.drawImage(p.img, -p.size / 2, -p.size / 2, p.size, p.size);
                } catch (e) { }
                ctx.restore();

                if (p.y > canvas.height + p.size) {
                    p.y = -p.size;
                    p.x = Math.random() * canvas.width;
                    p.drift = Math.random() * Math.PI * 2;
                }
            });

            previewAnimationId = requestAnimationFrame(animate);
        }
        animate();
    }

    function runPreviewAnimationFallback(canvas, ctx) {
        for (var i = 0; i < 30; i++) {
            previewParticles.push({
                x: Math.random() * canvas.width,
                y: Math.random() * canvas.height,
                size: Math.random() * 6 + 3,
                speedY: Math.random() * 2 + 0.5,
                drift: Math.random() * Math.PI * 2,
                opacity: Math.random() * 0.5 + 0.3,
                isFallback: true
            });
        }

        function animate() {
            if (!previewActive) return;
            ctx.clearRect(0, 0, canvas.width, canvas.height);

            previewParticles.forEach(function (p) {
                p.y += p.speedY;
                p.x += Math.sin(p.drift) * 0.5;
                p.drift += 0.01;

                ctx.beginPath();
                ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
                ctx.fillStyle = 'rgba(255, 255, 255, ' + p.opacity + ')';
                ctx.fill();

                if (p.y > canvas.height + p.size) {
                    p.y = -p.size;
                    p.x = Math.random() * canvas.width;
                }
            });

            previewAnimationId = requestAnimationFrame(animate);
        }
        animate();
    }

    function createPreviewParticle(canvas, images, sizeMin, sizeMax) {
        return {
            x: Math.random() * canvas.width,
            y: Math.random() * canvas.height - canvas.height,
            size: Math.random() * (sizeMax - sizeMin) + sizeMin,
            speedY: Math.random() * 2 + 0.5,
            drift: Math.random() * Math.PI * 2,
            rotation: Math.random() * Math.PI * 2,
            rotationSpeed: (Math.random() - 0.5) * 0.02,
            opacity: Math.random() * 0.4 + 0.6,
            img: images[Math.floor(Math.random() * images.length)]
        };
    }

    function stopPreview() {
        previewActive = false;
        previewParticles = [];

        if (previewAnimationId) {
            cancelAnimationFrame(previewAnimationId);
            previewAnimationId = null;
        }

        var canvas = document.getElementById('amwe-preview-canvas');
        if (canvas) {
            var ctx = canvas.getContext('2d');
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }

        $('#amwe-preview-overlay').hide();
    }

    $(window).on('resize', function () {
        if (previewActive) {
            var canvas = document.getElementById('amwe-preview-canvas');
            if (canvas) {
                canvas.width = window.innerWidth;
                canvas.height = window.innerHeight;
            }
        }
    });

})(jQuery);