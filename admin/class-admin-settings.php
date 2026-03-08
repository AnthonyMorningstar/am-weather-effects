<?php
/**
 * Admin Settings Handler
 * Manages the settings page, menu, saving, and enqueuing admin assets
 *
 * @package AM_Weather_Effects
 */

if (!defined('ABSPATH')) {
    exit;
}

class AMWE_Admin_Settings
{

    /**
     * Initialize admin hooks
     */
    public function init()
    {
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_assets'));
        add_action('wp_ajax_amwe_save_settings', array($this, 'ajax_save_settings'));
    }

    /**
     * Add menu item
     */
    public function add_admin_menu()
    {
        add_menu_page(
            __('AM Weather Effects', 'am-weather-effects'),
            __('Weather Effects', 'am-weather-effects'),
            'manage_options',
            'am-weather-effects',
            array($this, 'render_settings_page'),
            'dashicons-cloud',
            80
        );
    }

    /**
     * Enqueue admin CSS and JS only on our settings page
     */
    public function enqueue_admin_assets($hook)
    {
        if ('toplevel_page_am-weather-effects' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'amwe-admin-style',
            AMWE_PLUGIN_URL . 'admin/css/admin-style.css',
            array(),
            AMWE_VERSION
        );

        wp_enqueue_script(
            'amwe-admin-script',
            AMWE_PLUGIN_URL . 'admin/js/admin-script.js',
            array('jquery'),
            AMWE_VERSION,
            true
        );

        $settings = AMWE_Plugin_Core::get_settings();
        $seasons = amwe_get_seasons();

        $image_urls = array();
        foreach ($seasons as $season_key => $season_data) {
            foreach ($season_data['objects'] as $obj_key => $obj_data) {
                $image_urls[$obj_key] = amwe_get_object_image_url($obj_data['file']);
            }
        }

        wp_localize_script('amwe-admin-script', 'amweAdmin', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('amwe_save_nonce'),
            'settings' => $settings,
            'seasons' => $seasons,
            'imageUrls' => $image_urls,
            'isPro' => amwe_is_pro_active(),
            'proUrl' => amwe_get_pro_url(),
            'debug' => defined('WP_DEBUG') && WP_DEBUG,
            'strings' => array(
                'saved' => __('Settings saved successfully!', 'am-weather-effects'),
                'error' => __('Error saving settings. Please try again.', 'am-weather-effects'),
                'proRequired' => __('This feature requires the Pro version.', 'am-weather-effects'),
                'proSeason' => __('This season is available in the Pro version.', 'am-weather-effects'),
                'proObject' => __('This falling object is available in the Pro version.', 'am-weather-effects'),
                'upgradeNow' => __('Upgrade to Pro', 'am-weather-effects'),
            ),
        ));
    }

    /**
     * Render the settings page
     */
    public function render_settings_page()
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $settings = AMWE_Plugin_Core::get_settings();
        $seasons = amwe_get_seasons();
        $is_pro = amwe_is_pro_active();

        include AMWE_PLUGIN_DIR . 'admin/admin-page.php';
    }

    /**
     * AJAX handler for saving settings
     */
    public function ajax_save_settings()
    {

        // Verify nonce
        if (!check_ajax_referer('amwe_save_nonce', 'nonce', false)) {
            wp_send_json_error(array(
                'message' => __('Security check failed.', 'am-weather-effects'),
            ));
            return;
        }

        // Check permissions
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array(
                'message' => __('Permission denied.', 'am-weather-effects'),
            ));
            return;
        }

        // Get current settings
        $current_settings = AMWE_Plugin_Core::get_settings();

        // Sanitize incoming data
        $enabled = isset($_POST['enabled']) ? (bool) $_POST['enabled'] : false;
        $season = isset($_POST['season']) ? sanitize_text_field($_POST['season']) : 'christmas';

        $objects = array();
        if (isset($_POST['objects']) && is_array($_POST['objects'])) {
            $objects = array_map('sanitize_text_field', $_POST['objects']);
        }

        // Validate season exists
        $all_seasons = amwe_get_seasons();
        if (!isset($all_seasons[$season])) {
            $season = 'christmas';
        }

        // Validate season is available
        if ($all_seasons[$season]['is_pro'] && !amwe_is_pro_active()) {
            $season = 'christmas';
        }

        // Filter objects
        $valid_objects = array();
        if (isset($all_seasons[$season]['objects'])) {
            foreach ($objects as $obj_key) {
                if (isset($all_seasons[$season]['objects'][$obj_key])) {
                    $obj = $all_seasons[$season]['objects'][$obj_key];
                    if (!$obj['is_pro'] || amwe_is_pro_active()) {
                        $valid_objects[] = $obj_key;
                    }
                }
            }
        }

        // Build settings array
        $new_settings = array(
            'enabled' => $enabled,
            'season' => $season,
            'objects' => $valid_objects,
            'speed' => $current_settings['speed'],
            'size_min' => $current_settings['size_min'],
            'size_max' => $current_settings['size_max'],
            'density' => $current_settings['density'],
            'timeout' => $current_settings['timeout'],
            'excluded_pages' => $current_settings['excluded_pages'],
            'custom_images' => $current_settings['custom_images'],
        );

        // Pro settings
        if (amwe_is_pro_active()) {

            if (isset($_POST['speed'])) {
                $new_settings['speed'] = absint($_POST['speed']);
            }
            if (isset($_POST['size_min'])) {
                $new_settings['size_min'] = absint($_POST['size_min']);
            }
            if (isset($_POST['size_max'])) {
                $new_settings['size_max'] = absint($_POST['size_max']);
            }
            if (isset($_POST['density'])) {
                $new_settings['density'] = absint($_POST['density']);
            }
            if (isset($_POST['timeout'])) {
                $new_settings['timeout'] = absint($_POST['timeout']);
            }

            // Excluded pages
            if (isset($_POST['excluded_pages']) && is_array($_POST['excluded_pages'])) {
                $new_settings['excluded_pages'] = array_map('absint', $_POST['excluded_pages']);
            } else {
                $new_settings['excluded_pages'] = array();
            }

            // Custom images (up to 10)
            if (isset($_POST['custom_images']) && is_array($_POST['custom_images'])) {
                $custom_images = array_map('esc_url_raw', $_POST['custom_images']);
                $new_settings['custom_images'] = array_slice($custom_images, 0, 10);
            } else {
                $new_settings['custom_images'] = array();
            }

            // Clamp values
            $new_settings['speed'] = max(1, min(10, $new_settings['speed']));
            $new_settings['size_min'] = max(5, min(100, $new_settings['size_min']));
            $new_settings['size_max'] = max(10, min(200, $new_settings['size_max']));
            $new_settings['density'] = max(5, min(100, $new_settings['density']));
            $new_settings['timeout'] = max(0, min(300, $new_settings['timeout']));

            // Ensure min < max
            if ($new_settings['size_min'] >= $new_settings['size_max']) {
                $new_settings['size_max'] = $new_settings['size_min'] + 10;
            }
        }

        // Allow pro addon to modify settings before save
        $new_settings = apply_filters('amwe_before_save_settings', $new_settings);

        // Save
        $saved = AMWE_Plugin_Core::update_settings($new_settings);

        if ($saved) {
            wp_send_json_success(array(
                'message' => __('Settings saved successfully!', 'am-weather-effects'),
                'settings' => $new_settings,
            ));
        } else {
            wp_send_json_success(array(
                'message' => __('Settings saved! (No changes detected)', 'am-weather-effects'),
                'settings' => $new_settings,
            ));
        }
    }
}