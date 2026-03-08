<?php
/**
 * Uninstall Handler
 * Fired when the plugin is deleted (not deactivated) from WordPress
 * Cleans up all plugin data from the database
 *
 * @package AM_Weather_Effects
 */

// If uninstall not called from WordPress, exit
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Delete plugin settings
delete_option( 'amwe_settings' );

// Clean up any transients we might have set
delete_transient( 'amwe_cache' );

// For multisite - clean up all sites
if ( is_multisite() ) {
    $sites = get_sites();
    foreach ( $sites as $site ) {
        switch_to_blog( $site->blog_id );
        delete_option( 'amwe_settings' );
        delete_transient( 'amwe_cache' );
        restore_current_blog();
    }
}