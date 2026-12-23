<?php
/**
 * Uninstall procedure.
 * Last update 2013-12-09
 *
 * @since Version 4.0.7
 * @author Eliezer Vargas
 */

/* Exit if plugin delete hasn't be called */
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit();
}

global $wpdb;

/*
 * WordPress loads this file together with every active plugin, so don't declare functions here.
 * One with the same name as another plugin's would stop YARPP from being deleted.
 */
$yarpp_options = array(
	'yarpp',
	'yarpp_pro',
	'yarpp_fulltext_disabled',
	'yarpp_fulltext_db_error',
	'yarpp_optin',
	'yarpp_optin_timeout',
	'yarpp_version',
	'yarpp_version_info',
	'yarpp_version_info_timeout',
	'yarpp_activated',
	'widget_yarpp_widget',
	'yarpp_upgraded',
);

$yarpp_site_ids = is_multisite() ? $wpdb->get_col( "SELECT blog_id FROM $wpdb->blogs" ) : array( get_current_blog_id() );

foreach ( $yarpp_site_ids as $yarpp_site_id ) {
	if ( is_multisite() ) {
		switch_to_blog( $yarpp_site_id );
	}

	foreach ( $yarpp_options as $yarpp_option ) {
		delete_option( $yarpp_option );
	}
	// Name the keys, because other plugins and themes may have their own that contain "yarpp". Add new keys here.
	$wpdb->query( "DELETE FROM `{$wpdb->postmeta}` WHERE meta_key IN ( 'yarpp_meta', '_yarpp_related', '_yarpp_keywords', '_yarpp_title_keywords', '_yarpp_body_keywords' )" );
	$wpdb->delete( $wpdb->usermeta, array( 'meta_key' => $wpdb->get_blog_prefix() . 'yarpp_saw_optin' ) );
	$wpdb->query( "DROP TABLE IF EXISTS `{$wpdb->prefix}yarpp_related_cache`" );

	if ( is_multisite() ) {
		restore_current_blog();
	}
}

/* These are shared by all sites of a network. */
delete_site_option( 'yarpp_activate_timestamp' );
$wpdb->query( "DELETE FROM `{$wpdb->usermeta}` WHERE meta_key IN ( 'yarpp_review_notice', 'closedpostboxes_settings_page_yarpp', 'metaboxhidden_settings_page_yarpp', 'meta-box-order_settings_page_yarpp', 'screen_layout_settings_page_yarpp' )" );

wp_cache_flush();
