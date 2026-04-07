<?php
/**
 * Skrypt deinstalacyjny — uruchamiany przez WordPress przy usuwaniu pluginu.
 * Czyści wszystkie dane pluginu z bazy danych.
 *
 * @package PBM_IHF
 */

declare(strict_types=1);

// Zabezpieczenie: uruchamiać może tylko WordPress podczas deinstalacji.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

// Usunięcie opcji z wp_options.
delete_option( 'pbm_ihf_settings' );

// Multisite — czyszczenie dla wszystkich blogów.
if ( is_multisite() ) {
	global $wpdb;

	$blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" ); // phpcs:ignore WordPress.DB.DirectDatabaseQuery

	if ( is_array( $blog_ids ) ) {
		foreach ( $blog_ids as $blog_id ) {
			switch_to_blog( (int) $blog_id );
			delete_option( 'pbm_ihf_settings' );
			restore_current_blog();
		}
	}
}
