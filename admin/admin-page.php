<?php
/**
 * Admin Settings Page Template
 *
 * @package AM_Weather_Effects
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="amwe-admin-wrap">

    <!-- Header -->
    <div class="amwe-header">
        <div class="amwe-header-left">
            <h1>
                <span class="dashicons dashicons-cloud"></span>
                <?php esc_html_e( 'AM Weather Effects', 'am-weather-effects' ); ?>
            </h1>
            <span class="amwe-version">v<?php echo esc_html( AMWE_VERSION ); ?></span>
            <?php if ( $is_pro ) : ?>
                <span class="amwe-pro-badge-header">PRO</span>
            <?php endif; ?>
        </div>
        <div class="amwe-header-right">
            <?php if ( ! $is_pro ) : ?>
                <a href="<?php echo esc_url( amwe_get_pro_url() ); ?>" class="amwe-btn amwe-btn-upgrade" target="_blank">
                    🚀 <?php esc_html_e( 'Upgrade to Pro', 'am-weather-effects' ); ?>
                </a>
            <?php endif; ?>
        </div>
    </div>

    <!-- Toast Notification -->
    <div class="amwe-toast" id="amwe-toast">
        <span class="amwe-toast-icon"></span>
        <span class="amwe-toast-message"></span>
    </div>

    <!-- Main Content -->
    <div class="amwe-content">

        <!-- Enable/Disable Toggle -->
        <div class="amwe-card amwe-toggle-card">
            <div class="amwe-toggle-row">
                <div class="amwe-toggle-info">
                    <h3><?php esc_html_e( 'Enable Weather Effects', 'am-weather-effects' ); ?></h3>
                    <p><?php esc_html_e( 'Turn on to display falling effects on your website.', 'am-weather-effects' ); ?></p>
                </div>
                <label class="amwe-switch">
                    <input type="checkbox" id="amwe-enabled" <?php checked( ! empty( $settings['enabled'] ) ); ?>>
                    <span class="amwe-slider"></span>
                </label>
            </div>
        </div>

        <!-- Season Selection -->
        <div class="amwe-card">
            <h2 class="amwe-card-title">
                <?php esc_html_e( 'Select Season / Occasion', 'am-weather-effects' ); ?>
            </h2>
            <p class="amwe-card-desc">
                <?php esc_html_e( 'Choose a theme for your falling effects.', 'am-weather-effects' ); ?>
            </p>

            <div class="amwe-seasons-grid">
                <?php foreach ( $seasons as $season_key => $season_data ) :
                    $is_locked   = $season_data['is_pro'] && ! $is_pro;
                    $is_selected = ( $settings['season'] === $season_key );
                    $card_class  = 'amwe-season-card';
                    $card_class .= $is_selected ? ' active' : '';
                    $card_class .= $is_locked ? ' locked' : '';
                ?>
                    <div class="<?php echo esc_attr( $card_class ); ?>"
                         data-season="<?php echo esc_attr( $season_key ); ?>"
                         data-pro="<?php echo $season_data['is_pro'] ? '1' : '0'; ?>">

                        <?php if ( $is_locked ) : ?>
                            <span class="amwe-pro-badge">PRO</span>
                            <span class="amwe-lock-icon">🔒</span>
                        <?php endif; ?>

                        <span class="amwe-season-icon"><?php echo esc_html( $season_data['icon'] ); ?></span>
                        <span class="amwe-season-label"><?php echo esc_html( $season_data['label'] ); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Falling Objects Selection -->
        <div class="amwe-card" id="amwe-objects-card">
            <h2 class="amwe-card-title">
                <?php esc_html_e( 'Falling Objects', 'am-weather-effects' ); ?>
            </h2>
            <p class="amwe-card-desc">
                <?php esc_html_e( 'Select which objects will fall on your website.', 'am-weather-effects' ); ?>
            </p>

            <div class="amwe-objects-grid" id="amwe-objects-grid">
                <?php
                $current_season  = $settings['season'];
                $selected_objects = isset( $settings['objects'] ) ? $settings['objects'] : array();
                $current_objects = isset( $seasons[ $current_season ]['objects'] ) ? $seasons[ $current_season ]['objects'] : array();

                foreach ( $current_objects as $obj_key => $obj_data ) :
                    $obj_locked  = $obj_data['is_pro'] && ! $is_pro;
                    $obj_checked = in_array( $obj_key, $selected_objects, true );
                    $obj_class   = 'amwe-object-item';
                    $obj_class  .= $obj_locked ? ' locked' : '';
                    $obj_class  .= $obj_checked ? ' selected' : '';
                ?>
                    <label class="<?php echo esc_attr( $obj_class ); ?>"
                           data-object="<?php echo esc_attr( $obj_key ); ?>"
                           data-pro="<?php echo $obj_data['is_pro'] ? '1' : '0'; ?>">

                        <?php if ( $obj_locked ) : ?>
                            <span class="amwe-pro-badge small">PRO</span>
                        <?php endif; ?>

                        <div class="amwe-object-preview">
                            <img src="<?php echo esc_url( amwe_get_object_image_url( $obj_data['file'] ) ); ?>"
                                 alt="<?php echo esc_attr( $obj_data['label'] ); ?>"
                                 loading="lazy">
                        </div>
                        <span class="amwe-object-label"><?php echo esc_html( $obj_data['label'] ); ?></span>

                        <?php if ( ! $obj_locked ) : ?>
                            <input type="checkbox"
                                   name="amwe_objects[]"
                                   value="<?php echo esc_attr( $obj_key ); ?>"
                                   <?php checked( $obj_checked ); ?>
                                   class="amwe-object-checkbox">
                        <?php endif; ?>
                    </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Pro Features Section -->
        <?php if ( $is_pro ) : ?>

            <div class="amwe-card">
                <h2 class="amwe-card-title"><?php esc_html_e( 'Pro Settings', 'am-weather-effects' ); ?></h2>

                <div class="amwe-pro-settings-grid">

                    <!-- Speed -->
                    <div class="amwe-setting-row">
                        <label for="amwe-speed"><?php esc_html_e( 'Falling Speed', 'am-weather-effects' ); ?></label>
                        <div class="amwe-range-wrap">
                            <input type="range" id="amwe-speed" min="1" max="10" step="1"
                                   value="<?php echo esc_attr( $settings['speed'] ); ?>">
                            <span class="amwe-range-value" id="amwe-speed-value"><?php echo esc_html( $settings['speed'] ); ?></span>
                        </div>
                    </div>

                    <!-- Density -->
                    <div class="amwe-setting-row">
                        <label for="amwe-density"><?php esc_html_e( 'Density (Number of Objects)', 'am-weather-effects' ); ?></label>
                        <div class="amwe-range-wrap">
                            <input type="range" id="amwe-density" min="5" max="100" step="5"
                                   value="<?php echo esc_attr( $settings['density'] ); ?>">
                            <span class="amwe-range-value" id="amwe-density-value"><?php echo esc_html( $settings['density'] ); ?></span>
                        </div>
                    </div>

                    <!-- Size Min -->
                    <div class="amwe-setting-row">
                        <label for="amwe-size-min"><?php esc_html_e( 'Minimum Size (px)', 'am-weather-effects' ); ?></label>
                        <input type="number" id="amwe-size-min" class="amwe-input-small" min="5" max="100"
                               value="<?php echo esc_attr( $settings['size_min'] ); ?>">
                    </div>

                    <!-- Size Max -->
                    <div class="amwe-setting-row">
                        <label for="amwe-size-max"><?php esc_html_e( 'Maximum Size (px)', 'am-weather-effects' ); ?></label>
                        <input type="number" id="amwe-size-max" class="amwe-input-small" min="10" max="200"
                               value="<?php echo esc_attr( $settings['size_max'] ); ?>">
                    </div>

                    <!-- Timeout -->
                    <div class="amwe-setting-row">
                        <label for="amwe-timeout"><?php esc_html_e( 'Timeout (seconds, 0 = never stop)', 'am-weather-effects' ); ?></label>
                        <input type="number" id="amwe-timeout" class="amwe-input-small" min="0" max="300"
                               value="<?php echo esc_attr( $settings['timeout'] ); ?>">
                    </div>

                    <!-- Exclude Pages - CHECKBOX VERSION -->
                    <div class="amwe-setting-row amwe-full-width">
                        <label><?php esc_html_e( 'Exclude Pages/Posts', 'am-weather-effects' ); ?></label>
                        <p class="amwe-field-desc" style="margin-bottom:10px;">
                            <?php esc_html_e( 'Check pages where you do NOT want effects to appear. Leave all unchecked to show effects everywhere.', 'am-weather-effects' ); ?>
                        </p>

                        <div class="amwe-exclude-controls">
                            <button type="button" class="amwe-btn amwe-btn-small amwe-btn-secondary" id="amwe-exclude-none">
                                <?php esc_html_e( 'Uncheck All', 'am-weather-effects' ); ?>
                            </button>
                        </div>

                        <div class="amwe-exclude-list" id="amwe-exclude-list">
                            <?php
                            $excluded_ids = isset( $settings['excluded_pages'] ) ? $settings['excluded_pages'] : array();

                            // Get pages
                            $pages = get_pages( array( 'sort_column' => 'post_title', 'sort_order' => 'ASC' ) );
                            if ( ! empty( $pages ) ) :
                            ?>
                                <div class="amwe-exclude-group">
                                    <strong><?php esc_html_e( 'Pages', 'am-weather-effects' ); ?></strong>
                                </div>
                                <?php foreach ( $pages as $page ) :
                                    $is_excluded = false;
                                    foreach ( $excluded_ids as $exc_id ) {
                                        if ( intval( $exc_id ) === intval( $page->ID ) ) {
                                            $is_excluded = true;
                                            break;
                                        }
                                    }
                                ?>
                                    <label class="amwe-exclude-item">
                                        <input type="checkbox"
                                               class="amwe-exclude-checkbox"
                                               value="<?php echo esc_attr( $page->ID ); ?>"
                                               <?php checked( $is_excluded ); ?>>
                                        <span><?php echo esc_html( $page->post_title ); ?></span>
                                        <small class="amwe-exclude-id">(ID: <?php echo esc_html( $page->ID ); ?>)</small>
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php
                            // Get posts
                            $posts = get_posts( array(
                                'numberposts' => 50,
                                'orderby'     => 'title',
                                'order'       => 'ASC',
                            ) );
                            if ( ! empty( $posts ) ) :
                            ?>
                                <div class="amwe-exclude-group">
                                    <strong><?php esc_html_e( 'Posts', 'am-weather-effects' ); ?></strong>
                                </div>
                                <?php foreach ( $posts as $post_item ) :
                                    $is_excluded = false;
                                    foreach ( $excluded_ids as $exc_id ) {
                                        if ( intval( $exc_id ) === intval( $post_item->ID ) ) {
                                            $is_excluded = true;
                                            break;
                                        }
                                    }
                                ?>
                                    <label class="amwe-exclude-item">
                                        <input type="checkbox"
                                               class="amwe-exclude-checkbox"
                                               value="<?php echo esc_attr( $post_item->ID ); ?>"
                                               <?php checked( $is_excluded ); ?>>
                                        <span><?php echo esc_html( $post_item->post_title ); ?></span>
                                        <small class="amwe-exclude-id">(ID: <?php echo esc_html( $post_item->ID ); ?>)</small>
                                    </label>
                                <?php endforeach; ?>
                            <?php endif; ?>

                            <?php if ( empty( $pages ) && empty( $posts ) ) : ?>
                                <p class="amwe-no-content"><?php esc_html_e( 'No pages or posts found.', 'am-weather-effects' ); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Custom Images -->
                    <div class="amwe-setting-row amwe-full-width">
                        <label><?php esc_html_e( 'Custom Falling Images (up to 10)', 'am-weather-effects' ); ?></label>
                        <div id="amwe-custom-images-wrap">
                            <?php
                            $custom_images = ! empty( $settings['custom_images'] ) ? $settings['custom_images'] : array();
                            foreach ( $custom_images as $index => $img_url ) :
                            ?>
                                <div class="amwe-custom-image-row">
                                    <input type="url" class="amwe-custom-image-input" value="<?php echo esc_url( $img_url ); ?>" placeholder="https://...">
                                    <button type="button" class="amwe-btn amwe-btn-small amwe-btn-remove-image">&times;</button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if ( count( $custom_images ) < 10 ) : ?>
                            <button type="button" class="amwe-btn amwe-btn-small amwe-btn-secondary" id="amwe-add-custom-image">
                                + <?php esc_html_e( 'Add Image URL', 'am-weather-effects' ); ?>
                            </button>
                        <?php endif; ?>
                        <p class="amwe-field-desc"><?php esc_html_e( 'Enter direct URLs to PNG, JPEG, or GIF images.', 'am-weather-effects' ); ?></p>
                    </div>

                </div>
            </div>

        <?php else : ?>

            <!-- Pro Upsell Card -->
            <div class="amwe-card amwe-pro-upsell-card">
                <div class="amwe-pro-upsell">
                    <div class="amwe-pro-upsell-left">
                        <h2>🚀 <?php esc_html_e( 'Unlock Pro Features', 'am-weather-effects' ); ?></h2>
                        <p><?php esc_html_e( 'Get access to all seasons, 30+ falling objects, and powerful customization options.', 'am-weather-effects' ); ?></p>
                        <ul class="amwe-pro-features-list">
                            <li>✅ <?php esc_html_e( '11 Seasons & Occasions', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( '30+ Unique Falling Objects', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'Control Falling Speed & Size', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'Set Timeout for Effects', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'Exclude Specific Pages/Posts', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'Upload Up to 10 Custom Images', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'PNG, JPEG, GIF Support', 'am-weather-effects' ); ?></li>
                            <li>✅ <?php esc_html_e( 'Priority Support', 'am-weather-effects' ); ?></li>
                        </ul>
                    </div>
                    <div class="amwe-pro-upsell-right">
                        <a href="<?php echo esc_url( amwe_get_pro_url() ); ?>" class="amwe-btn amwe-btn-upgrade-large" target="_blank">
                            🔓 <?php esc_html_e( 'Get Pro Version', 'am-weather-effects' ); ?>
                        </a>
                        <p class="amwe-pro-upsell-note"><?php esc_html_e( 'Download the Pro addon and upload it to your plugins.', 'am-weather-effects' ); ?></p>
                    </div>
                </div>
            </div>

        <?php endif; ?>

        <!-- Action Buttons -->
        <div class="amwe-actions">
            <button type="button" class="amwe-btn amwe-btn-primary" id="amwe-save-settings">
                💾 <?php esc_html_e( 'Save Settings', 'am-weather-effects' ); ?>
            </button>
            <button type="button" class="amwe-btn amwe-btn-secondary" id="amwe-live-preview">
                👁️ <?php esc_html_e( 'Live Preview', 'am-weather-effects' ); ?>
            </button>
        </div>

    </div>

    <!-- Footer -->
    <div class="amwe-footer">
        <p>
            <?php esc_html_e( 'Made with ❤️ by', 'am-weather-effects' ); ?>
            <a href="https://amstudios.anthonymorningstar.com" target="_blank">AM Studios</a>
            <?php if ( ! $is_pro ) : ?>
                &nbsp;|&nbsp;
                <a href="<?php echo esc_url( amwe_get_pro_url() ); ?>" target="_blank">
                    <?php esc_html_e( 'Get Pro Version', 'am-weather-effects' ); ?>
                </a>
            <?php endif; ?>
        </p>
    </div>

    <!-- Live Preview Overlay -->
    <div id="amwe-preview-overlay" class="amwe-preview-overlay" style="display:none;">
        <div class="amwe-preview-close-bar">
            <span><?php esc_html_e( 'Live Preview Mode', 'am-weather-effects' ); ?></span>
            <button type="button" class="amwe-btn amwe-btn-small" id="amwe-close-preview">
                ✕ <?php esc_html_e( 'Close Preview', 'am-weather-effects' ); ?>
            </button>
        </div>
        <canvas id="amwe-preview-canvas"></canvas>
    </div>

</div>