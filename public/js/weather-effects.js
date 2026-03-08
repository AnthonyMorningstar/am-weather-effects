/**
 * AM Weather Effects - Frontend Animation Engine
 * Vanilla JavaScript - No dependencies
 * Uses Canvas API with requestAnimationFrame for smooth 60fps
 *
 * @package AM_Weather_Effects
 */

(function () {
    'use strict';

    // ========================================
    // Debug Logger
    // ========================================
    var DEBUG = (typeof amweSettings !== 'undefined' && amweSettings.debug);

    function log(msg, data) {
        if (DEBUG && window.console) {
            if (data !== undefined) {
                console.log('[AM Weather Effects] ' + msg, data);
            } else {
                console.log('[AM Weather Effects] ' + msg);
            }
        }
    }

    // ========================================
    // Check if settings exist
    // ========================================
    if (typeof amweSettings === 'undefined') {
        log('ERROR: amweSettings not found. Plugin may not be configured.');
        return;
    }

    if (!amweSettings.enabled) {
        log('Effects are disabled.');
        return;
    }

    log('Settings loaded:', amweSettings);

    // ========================================
    // Configuration
    // ========================================
    var config = {
        images: amweSettings.images || [],
        speed: parseInt(amweSettings.speed) || 3,
        sizeMin: parseInt(amweSettings.sizeMin) || 15,
        sizeMax: parseInt(amweSettings.sizeMax) || 40,
        density: parseInt(amweSettings.density) || 30,
        timeout: parseInt(amweSettings.timeout) || 0,
        season: amweSettings.season || 'christmas'
    };

    // Detect mobile
    var isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)
        || window.innerWidth < 768;

    if (isMobile) {
        config.density = Math.max(5, Math.floor(config.density * 0.5));
        log('Mobile detected. Density reduced to: ' + config.density);
    }

    // Max particles cap
    var MAX_PARTICLES = 80;
    config.density = Math.min(config.density, MAX_PARTICLES);

    log('Final config:', config);

    // ========================================
    // State
    // ========================================
    var canvas = null;
    var ctx = null;
    var particles = [];
    var loadedImages = [];
    var animationId = null;
    var isRunning = false;
    var isVisible = true;
    var startTime = 0;
    var hasTimedOut = false;

    // ========================================
    // Initialize
    // ========================================
    function init() {
        log('Initializing...');
        log('Number of image URLs: ' + config.images.length);

        if (config.images.length === 0) {
            log('No images provided. Using fallback mode.');
        }

        // Wait for DOM ready
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', onDomReady);
        } else {
            onDomReady();
        }
    }

    function onDomReady() {
        log('DOM ready. Setting up canvas...');

        // Find canvas - try multiple times in case of late-loading themes
        canvas = document.getElementById('amwe-effects-canvas');

        if (!canvas) {
            log('Canvas not found. Trying again in 500ms...');
            setTimeout(function () {
                canvas = document.getElementById('amwe-effects-canvas');
                if (!canvas) {
                    log('Canvas still not found. Creating overlay manually...');
                    createOverlayManually();
                }
                if (canvas) {
                    setupCanvas();
                }
            }, 500);
            return;
        }

        setupCanvas();
    }

    /**
     * Create the overlay and canvas if they don't exist
     * (fallback for themes that might strip footer content)
     */
    function createOverlayManually() {
        var overlay = document.getElementById('amwe-effects-overlay');
        if (overlay) return;

        overlay = document.createElement('div');
        overlay.id = 'amwe-effects-overlay';
        overlay.className = 'amwe-effects-overlay';
        overlay.setAttribute('aria-hidden', 'true');

        // Inline styles as backup
        overlay.style.position = 'fixed';
        overlay.style.top = '0';
        overlay.style.left = '0';
        overlay.style.width = '100%';
        overlay.style.height = '100%';
        overlay.style.zIndex = '999999';
        overlay.style.pointerEvents = 'none';
        overlay.style.display = 'block';

        canvas = document.createElement('canvas');
        canvas.id = 'amwe-effects-canvas';
        canvas.className = 'amwe-effects-canvas';
        canvas.style.position = 'absolute';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';

        overlay.appendChild(canvas);
        document.body.appendChild(overlay);

        log('Overlay created manually.');
    }

    function setupCanvas() {
        if (!canvas) {
            log('ERROR: Canvas element not available.');
            return;
        }

        ctx = canvas.getContext('2d');
        if (!ctx) {
            log('ERROR: Could not get canvas 2D context.');
            return;
        }

        // Set canvas size
        resizeCanvas();

        log('Canvas ready. Size: ' + canvas.width + 'x' + canvas.height);

        if (config.images.length > 0) {
            // Load images then start
            log('Loading ' + config.images.length + ' images...');
            preloadImages(config.images, function (images) {
                loadedImages = images;
                log('Images loaded: ' + loadedImages.length + ' of ' + config.images.length);

                if (loadedImages.length === 0) {
                    log('No images loaded successfully. Using fallback dots.');
                    useFallbackMode();
                    return;
                }

                createParticles();
                startAnimation();
            });
        } else {
            log('No images configured. Using fallback dots.');
            useFallbackMode();
        }

        // Event listeners
        window.addEventListener('resize', debounce(handleResize, 200));
        document.addEventListener('visibilitychange', handleVisibility);
    }

    // ========================================
    // Canvas Sizing
    // ========================================
    function resizeCanvas() {
        if (!canvas) return;
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    }

    function handleResize() {
        resizeCanvas();
        particles.forEach(function (p) {
            if (p.x > canvas.width) {
                p.x = Math.random() * canvas.width;
            }
        });
    }

    // ========================================
    // Image Preloader
    // ========================================
    function preloadImages(urls, callback) {
        var loaded = [];
        var count = 0;
        var total = urls.length;

        if (total === 0) {
            callback([]);
            return;
        }

        urls.forEach(function (url, index) {
            var img = new Image();

            img.onload = function () {
                loaded.push(img);
                count++;
                log('Image loaded (' + count + '/' + total + '): ' + url);
                if (count >= total) {
                    callback(loaded);
                }
            };

            img.onerror = function () {
                count++;
                log('Image FAILED (' + count + '/' + total + '): ' + url);
                if (count >= total) {
                    callback(loaded);
                }
            };

            img.src = url;
        });

        // Timeout fallback
        setTimeout(function () {
            if (count < total) {
                log('Image loading timeout. Proceeding with ' + loaded.length + ' images.');
                callback(loaded);
            }
        }, 8000);
    }

    // ========================================
    // Particle System
    // ========================================
    function createParticles() {
        particles = [];
        for (var i = 0; i < config.density; i++) {
            particles.push(createSingleParticle(true));
        }
        log('Created ' + particles.length + ' particles.');
    }

    function createSingleParticle(randomY) {
        var size = randomBetween(config.sizeMin, config.sizeMax);
        var speedMultiplier = config.speed / 5;

        return {
            x: Math.random() * (canvas ? canvas.width : window.innerWidth),
            y: randomY
                ? -(Math.random() * (canvas ? canvas.height : window.innerHeight)) - size
                : -size - Math.random() * 100,
            size: size,
            speedY: (Math.random() * 1.5 + 0.5) * speedMultiplier,
            speedX: (Math.random() - 0.5) * 0.8,
            wobble: Math.random() * Math.PI * 2,
            wobbleSpeed: Math.random() * 0.02 + 0.005,
            wobbleAmplitude: Math.random() * 1.5 + 0.5,
            rotation: Math.random() * Math.PI * 2,
            rotationSpeed: (Math.random() - 0.5) * 0.03,
            opacity: Math.random() * 0.4 + 0.6,
            image: loadedImages[Math.floor(Math.random() * loadedImages.length)]
        };
    }

    // ========================================
    // Animation Loop
    // ========================================
    function startAnimation() {
        if (isRunning) return;

        isRunning = true;
        startTime = Date.now();

        log('Animation started!');
        animate();
    }

    function animate() {
        if (!isRunning || !canvas || !ctx) return;

        // Check timeout
        if (config.timeout > 0 && !hasTimedOut) {
            var elapsed = (Date.now() - startTime) / 1000;
            if (elapsed >= config.timeout) {
                hasTimedOut = true;
                log('Timeout reached (' + config.timeout + 's). Fading out.');
                fadeOutAndStop();
                return;
            }
        }

        // Skip rendering if tab is not visible
        if (!isVisible) {
            animationId = requestAnimationFrame(animate);
            return;
        }

        // Clear canvas
        ctx.clearRect(0, 0, canvas.width, canvas.height);

        var canvasWidth = canvas.width;
        var canvasHeight = canvas.height;

        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];

            // Update position
            p.y += p.speedY;
            p.wobble += p.wobbleSpeed;
            p.x += p.speedX + Math.sin(p.wobble) * p.wobbleAmplitude;
            p.rotation += p.rotationSpeed;

            // Wrap horizontally
            if (p.x > canvasWidth + p.size) {
                p.x = -p.size;
            } else if (p.x < -p.size) {
                p.x = canvasWidth + p.size;
            }

            // Reset when fallen past bottom
            if (p.y > canvasHeight + p.size) {
                resetParticle(p);
            }

            // Draw
            drawParticle(p);
        }

        animationId = requestAnimationFrame(animate);
    }

    function drawParticle(p) {
        if (!p.image) return;

        ctx.save();
        ctx.translate(p.x, p.y);
        ctx.rotate(p.rotation);
        ctx.globalAlpha = p.opacity;

        try {
            ctx.drawImage(p.image, -p.size / 2, -p.size / 2, p.size, p.size);
        } catch (e) {
            // Skip draw errors
        }

        ctx.restore();
    }

    function resetParticle(p) {
        p.y = -p.size - Math.random() * 50;
        p.x = Math.random() * (canvas ? canvas.width : window.innerWidth);
        p.speedY = (Math.random() * 1.5 + 0.5) * (config.speed / 5);
        p.speedX = (Math.random() - 0.5) * 0.8;
        p.wobble = Math.random() * Math.PI * 2;
        p.rotation = Math.random() * Math.PI * 2;
        p.opacity = Math.random() * 0.4 + 0.6;
        p.size = randomBetween(config.sizeMin, config.sizeMax);
        p.image = loadedImages[Math.floor(Math.random() * loadedImages.length)];
    }

    // ========================================
    // Timeout - Fade out and stop
    // ========================================
    function fadeOutAndStop() {
        var fadeInterval = setInterval(function () {
            var allFaded = true;

            particles.forEach(function (p) {
                p.opacity -= 0.02;
                if (p.opacity > 0) {
                    allFaded = false;
                } else {
                    p.opacity = 0;
                }
            });

            if (allFaded) {
                clearInterval(fadeInterval);
                stopAnimation();
                var overlay = document.getElementById('amwe-effects-overlay');
                if (overlay) {
                    overlay.style.display = 'none';
                }
                log('Animation stopped after timeout.');
            }
        }, 50);
    }

    function stopAnimation() {
        isRunning = false;
        if (animationId) {
            cancelAnimationFrame(animationId);
            animationId = null;
        }
        if (ctx && canvas) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        }
        particles = [];
    }

    // ========================================
    // Visibility API
    // ========================================
    function handleVisibility() {
        if (document.hidden) {
            isVisible = false;
            log('Tab hidden. Pausing.');
        } else {
            isVisible = true;
            log('Tab visible. Resuming.');
        }
    }

    // ========================================
    // Fallback Mode (colored dots)
    // ========================================
    function useFallbackMode() {
        var fallbackColor = getFallbackColor(config.season);

        particles = [];
        for (var i = 0; i < config.density; i++) {
            particles.push({
                x: Math.random() * canvas.width,
                y: -(Math.random() * canvas.height),
                size: Math.random() * 4 + 2,
                speedY: (Math.random() * 1.5 + 0.5) * (config.speed / 5),
                speedX: (Math.random() - 0.5) * 0.5,
                wobble: Math.random() * Math.PI * 2,
                wobbleSpeed: Math.random() * 0.02 + 0.005,
                wobbleAmplitude: Math.random() * 1 + 0.3,
                opacity: Math.random() * 0.5 + 0.3,
                color: fallbackColor,
                isFallback: true
            });
        }

        isRunning = true;
        startTime = Date.now();
        log('Fallback animation started with ' + particles.length + ' dots.');
        animateFallback();
    }

    function animateFallback() {
        if (!isRunning || !canvas || !ctx) return;

        if (config.timeout > 0 && !hasTimedOut) {
            var elapsed = (Date.now() - startTime) / 1000;
            if (elapsed >= config.timeout) {
                hasTimedOut = true;
                stopAnimation();
                return;
            }
        }

        if (!isVisible) {
            animationId = requestAnimationFrame(animateFallback);
            return;
        }

        ctx.clearRect(0, 0, canvas.width, canvas.height);

        for (var i = 0; i < particles.length; i++) {
            var p = particles[i];

            p.y += p.speedY;
            p.wobble += p.wobbleSpeed;
            p.x += p.speedX + Math.sin(p.wobble) * p.wobbleAmplitude;

            if (p.y > canvas.height + p.size) {
                p.y = -p.size;
                p.x = Math.random() * canvas.width;
            }
            if (p.x > canvas.width + p.size) p.x = -p.size;
            if (p.x < -p.size) p.x = canvas.width + p.size;

            ctx.beginPath();
            ctx.arc(p.x, p.y, p.size, 0, Math.PI * 2);
            ctx.fillStyle = p.color.replace('ALPHA', p.opacity.toString());
            ctx.fill();
        }

        animationId = requestAnimationFrame(animateFallback);
    }

    function getFallbackColor(season) {
        var colors = {
            'christmas': 'rgba(255, 255, 255, ALPHA)',
            'winter': 'rgba(255, 255, 255, ALPHA)',
            'autumn': 'rgba(210, 140, 60, ALPHA)',
            'spring': 'rgba(255, 182, 193, ALPHA)',
            'summer': 'rgba(255, 215, 0, ALPHA)',
            'rain': 'rgba(100, 149, 237, ALPHA)',
            'halloween': 'rgba(255, 140, 0, ALPHA)',
            'thanksgiving': 'rgba(205, 133, 63, ALPHA)',
            'valentine': 'rgba(255, 105, 120, ALPHA)',
            'newyear': 'rgba(255, 215, 0, ALPHA)',
            'birthday': 'rgba(255, 105, 180, ALPHA)'
        };
        return colors[season] || 'rgba(255, 255, 255, ALPHA)';
    }

    // ========================================
    // Utilities
    // ========================================
    function randomBetween(min, max) {
        return Math.random() * (max - min) + min;
    }

    function debounce(func, wait) {
        var timeout;
        return function () {
            var context = this;
            var args = arguments;
            clearTimeout(timeout);
            timeout = setTimeout(function () {
                func.apply(context, args);
            }, wait);
        };
    }

    // ========================================
    // Start!
    // ========================================
    init();

})();