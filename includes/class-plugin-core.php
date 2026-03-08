<?php
/**
 * Core Plugin Class
 * Loads admin and public functionality
 *
 * @package AM_Weather_Effects
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class AMWE_Plugin_Core {

    /**
     * Initialize the plugin
     */
    public function run() {

        // Load Admin Side
        if ( is_admin() ) {
            $this->load_admin();
        }

        // Load Public Side (frontend)
        $this->load_public();
    }

    /**
     * Load admin dependencies and initialize
     */
    private function load_admin() {
        require_once AMWE_PLUGIN_DIR . 'admin/class-admin-settings.php';
        $admin = new AMWE_Admin_Settings();
        $admin->init();
    }

    /**
     * Load public dependencies and initialize
     */
    private function load_public() {
        require_once AMWE_PLUGIN_DIR . 'public/class-public-display.php';
        $public_display = new AMWE_Public_Display();
        $public_display->init();
    }

    /**
     * Get plugin settings with defaults
     *
     * @return array
     */
    public static function get_settings() {
        $defaults = array(
            'enabled'        => false,
            'season'         => 'christmas',
            'objects'        => array( 'snowflake1', 'snowflake2' ),
            'speed'          => 3,
            'size_min'       => 15,
            'size_max'       => 40,
            'density'        => 30,
            'timeout'        => 0,
            'excluded_pages' => array(),
            'custom_images'  => array(),
        );

        $settings = get_option( 'amwe_settings', array() );
        if ( ! is_array( $settings ) ) {
            $settings = array();
        }

        return wp_parse_args( $settings, $defaults );
    }

    /**
     * Update plugin settings
     *
     * @param array $settings
     * @return bool
     */
    public static function update_settings( $settings ) {
        return update_option( 'amwe_settings', $settings );
    }
}