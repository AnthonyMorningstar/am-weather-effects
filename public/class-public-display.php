<?php
/**
 * Public Display Handler
 * Loads frontend assets and renders the falling effects overlay
 *
 * @package AM_Weather_Effects
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AMWE_Public_Display {

    /**
     * Plugin settings
     *
     * @var array
     */
    private $settings;

    /**
     * Whether effects should show on this page
     *
     * @var bool
     */
    private $should_display = true;

    /**
     * Initialize frontend hooks
     */
    public function init() {
        $this->settings = AMWE_Plugin_Core::get_settings();

        // Check enabled - handle various truthy values
        $enabled = $this->settings['enabled'];
        if ( ! $enabled || $enabled === '0' || $enabled === 0 || $enabled === 'false' ) {
            return;
        }

        // Don't load in admin, AJAX requests, REST API, or cron
        if ( is_admin() || wp_doing_ajax() || wp_doing_cron() ) {
            return;
        }

        if ( defined( 'REST_REQUEST' ) && REST_REQUEST ) {
            return;
        }

        // Check exclusions at the 'wp' hook (when we know which page we're on)
        add_action( 'wp', array( $this, 'check_exclusions' ) );

        // Enqueue frontend assets
        add_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ), 99 );

        // Add overlay div to footer
        add_action( 'wp_footer', array( $this, 'render_overlay' ), 99 );
    }

    /**
     * Check if current page/post is excluded
     */
    public function check_exclusions() {
        if ( ! amwe_is_pro_active() ) {
            return;
        }

        $excluded = isset( $this->settings['excluded_pages'] ) ? $this->settings['excluded_pages'] : array();

        if ( empty( $excluded ) || ! is_array( $excluded ) ) {
            return;
        }

        // Get current page/post ID
        $current_id = 0;

        if ( is_singular() ) {
            $current_id = get_the_ID();
        } elseif ( is_home() || is_front_page() ) {
            $current_id = get_option( 'page_on_front' );
            if ( ! $current_id ) {
                $current_id = get_option( 'page_for_posts' );
            }
        }

        if ( ! $current_id ) {
            return;
        }

        // Use loose comparison since values might be mixed int/string
        $is_excluded = false;
        foreach ( $excluded as $exc_id ) {
            if ( intval( $exc_id ) === intval( $current_id ) ) {
                $is_excluded = true;
                break;
            }
        }

        if ( $is_excluded ) {
            $this->should_display = false;
            remove_action( 'wp_enqueue_scripts', array( $this, 'enqueue_assets' ), 99 );
            remove_action( 'wp_footer', array( $this, 'render_overlay' ), 99 );
        }
    }

    /**
     * Enqueue frontend CSS and JS
     */
    public function enqueue_assets() {
        if ( ! $this->should_display ) {
            return;
        }

        // Frontend CSS
        wp_enqueue_style(
            'amwe-weather-effects',
            AMWE_PLUGIN_URL . 'public/css/weather-effects.css',
            array(),
            AMWE_VERSION
        );

        // Frontend JS
        wp_enqueue_script(
            'amwe-weather-effects',
            AMWE_PLUGIN_URL . 'public/js/weather-effects.js',
            array(),
            AMWE_VERSION,
            true
        );

        // Build image URLs for selected objects
        $image_urls = $this->get_active_image_urls();

        // Detect mobile via JS (more reliable than wp_is_mobile)
        $js_settings = array(
            'enabled'   => true,
            'season'    => $this->settings['season'],
            'images'    => array_values( $image_urls ), // Ensure numeric array
            'speed'     => amwe_is_pro_active() ? intval( $this->settings['speed'] ) : 3,
            'sizeMin'   => amwe_is_pro_active() ? intval( $this->settings['size_min'] ) : 15,
            'sizeMax'   => amwe_is_pro_active() ? intval( $this->settings['size_max'] ) : 40,
            'density'   => amwe_is_pro_active() ? intval( $this->settings['density'] ) : 30,
            'timeout'   => amwe_is_pro_active() ? intval( $this->settings['timeout'] ) : 0,
            'debug'     => defined( 'WP_DEBUG' ) && WP_DEBUG,
        );

        // Allow pro addon to modify JS settings
        $js_settings = apply_filters( 'amwe_frontend_js_settings', $js_settings );

        wp_localize_script( 'amwe-weather-effects', 'amweSettings', $js_settings );
    }

    /**
     * Get active image URLs based on selected objects
     *
     * @return array
     */
    private function get_active_image_urls() {
        $urls    = array();
        $season  = isset( $this->settings['season'] ) ? $this->settings['season'] : 'christmas';
        $objects = isset( $this->settings['objects'] ) ? $this->settings['objects'] : array();
        $seasons = amwe_get_seasons();

        // Validate season exists
        if ( ! isset( $seasons[ $season ] ) ) {
            return $urls;
        }

        // Check if season is available
        if ( $seasons[ $season ]['is_pro'] && ! amwe_is_pro_active() ) {
            return $urls;
        }

        // Get URLs for selected objects
        if ( ! empty( $objects ) && is_array( $objects ) ) {
            foreach ( $objects as $obj_key ) {
                if ( isset( $seasons[ $season ]['objects'][ $obj_key ] ) ) {
                    $obj = $seasons[ $season ]['objects'][ $obj_key ];

                    // Skip pro objects if pro not active
                    if ( $obj['is_pro'] && ! amwe_is_pro_active() ) {
                        continue;
                    }

                    $url = amwe_get_object_image_url( $obj['file'] );
                    if ( ! empty( $url ) ) {
                        $urls[] = $url;
                    }
                }
            }
        }

        // Add custom images (Pro feature)
        if ( amwe_is_pro_active() && ! empty( $this->settings['custom_images'] ) ) {
            foreach ( $this->settings['custom_images'] as $custom_url ) {
                $custom_url = esc_url( $custom_url );
                if ( ! empty( $custom_url ) ) {
                    $urls[] = $custom_url;
                }
            }
        }

        return $urls;
    }

    /**
     * Render the overlay container in footer
     */
    public function render_overlay() {
        if ( ! $this->should_display ) {
            return;
        }
        ?>
        <div id="amwe-effects-overlay" class="amwe-effects-overlay" aria-hidden="true" role="presentation">
            <canvas id="amwe-effects-canvas" class="amwe-effects-canvas"></canvas>
        </div>
        <?php
    }
}