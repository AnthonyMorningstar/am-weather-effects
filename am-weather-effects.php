<?php
/**
 * Plugin Name: AM Weather Effects
 * Plugin URI: https://amstudios.anthonymorningstar.com/shop/product/am-weather-effects-pro
 * Description: Add beautiful animated falling effects like snow, rain, leaves, and seasonal decorations to your WordPress website.
 * Version: 1.0.1
 * Author: AM Studios
 * Author URI: https://amstudios.anthonymorningstar.com
 * License: GPL-2.0+
 * License URI: http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain: am-weather-effects
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Plugin Constants
define('AMWE_VERSION', '1.0.1');
define('AMWE_PLUGIN_FILE', __FILE__);
define('AMWE_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('AMWE_PLUGIN_URL', plugin_dir_url(__FILE__));
define('AMWE_PLUGIN_BASENAME', plugin_basename(__FILE__));

/**
 * Activation Hook
 */
function amwe_activate()
{
    // Set default settings on first activation
    if (false === get_option('amwe_settings')) {
        $defaults = array(
            'enabled' => false,
            'season' => 'christmas',
            'objects' => array('snowflake1', 'snowflake2'),
            'speed' => 3,
            'size_min' => 15,
            'size_max' => 40,
            'density' => 30,
            'timeout' => 0,
            'excluded_pages' => array(),
            'custom_images' => array(),
        );
        add_option('amwe_settings', $defaults);
    }
}
register_activation_hook(__FILE__, 'amwe_activate');

/**
 * Deactivation Hook
 */
function amwe_deactivate()
{
    // Nothing to clean on deactivation
    // Settings are preserved for reactivation
}
register_deactivation_hook(__FILE__, 'amwe_deactivate');

/**
 * Load the plugin
 */
function amwe_init()
{
    // Load Pro Bridge (must load first)
    require_once AMWE_PLUGIN_DIR . 'includes/pro-bridge.php';

    // Load Core
    require_once AMWE_PLUGIN_DIR . 'includes/class-plugin-core.php';

    // Initialize
    $plugin = new AMWE_Plugin_Core();
    $plugin->run();
}
add_action('plugins_loaded', 'amwe_init');

/**
 * Add Settings link on Plugins page
 */
function amwe_plugin_action_links($links)
{
    $settings_link = '<a href="' . admin_url('admin.php?page=am-weather-effects') . '">' . __('Settings', 'am-weather-effects') . '</a>';
    array_unshift($links, $settings_link);

    // Add Pro link if not active
    if (!amwe_is_pro_active()) {
        $pro_link = '<a href="https://amstudios.anthonymorningstar.com/shop/product/am-weather-effects-pro" target="_blank" style="color:#FF6B35;font-weight:bold;">' . __('Get Pro', 'am-weather-effects') . '</a>';
        $links[] = $pro_link;
    }

    return $links;
}
add_filter('plugin_action_links_' . AMWE_PLUGIN_BASENAME, 'amwe_plugin_action_links');