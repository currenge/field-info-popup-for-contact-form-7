<?php
/**
 * Removes the plugin data when the plugin is deleted from the Plugins screen.
 *
 * Forms created in Contact Form 7 are kept: they belong to Contact Form 7.
 *
 * @package FieldInfoPopup
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

/**
 * Deletes the plugin options of the current site.
 *
 * @return void
 */
function fipop_uninstall_site() {
	delete_option( 'fipop_entries' );
	delete_option( 'fipop_wrap_reports' );
	delete_option( 'fipop_style' );
	delete_option( 'fipop_version' );
}

if ( is_multisite() ) {
	foreach ( get_sites( array( 'fields' => 'ids', 'number' => 0 ) ) as $fipop_site_id ) {
		switch_to_blog( $fipop_site_id );
		fipop_uninstall_site();
		restore_current_blog();
	}
} else {
	fipop_uninstall_site();
}

// User meta is shared by all sites of a network, so it is deleted once.
delete_metadata( 'user', 0, 'fipop_admin_lang', '', true );
