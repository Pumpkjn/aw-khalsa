<?php
// Scheduled Eskimo imports are loaded by functions.php and called through wp-admin/admin-ajax.php.
// Both AJAX hooks use the same key check, so the scheduler can run without a WordPress login.
// - aw-cron-eskimo-category calls AW_ESKIMO::import_taxonomy() to import schools and categories.
// - aw-cron-eskimo-product calls AW_ESKIMO::import_products( 'part' ) for an incremental catalog import.
// - aw-cron-eskimo-update calls AW_ESKIMO::update_products() to sync SKU and stock changes.
// - aw-cron-eskimo-images is registered, but the image import call is currently disabled.
// The import implementations live in inc/classes/_eskimo.php.

// Configure AW_ESKIMO_CRON_KEY in wp-config.php and pass it as the cron request's key.
function aw_verify_eskimo_cron_key() {
	$expected_key = defined( 'AW_ESKIMO_CRON_KEY' ) ? AW_ESKIMO_CRON_KEY : '';
	$key = $_GET['key'] ?? '';
	if ( ! is_string( $expected_key ) || '' === $expected_key || ! is_string( $key ) || ! hash_equals( $expected_key, $key ) ) {
		wp_die( -1, 403 );
	}
}

// Cron import category
if( ! function_exists('aw_ajax_cron_eskimo_category') ) {
	function aw_ajax_cron_eskimo_category(){
		global $aw_eskimo;
		aw_verify_eskimo_cron_key();

		$aw_eskimo->import_taxonomy();

		die(0);
	}
	add_action( 'wp_ajax_aw-cron-eskimo-category', 'aw_ajax_cron_eskimo_category' );
	add_action( 'wp_ajax_nopriv_aw-cron-eskimo-category', 'aw_ajax_cron_eskimo_category' );
}

// Cron import new product
if( ! function_exists('aw_ajax_cron_eskimo_products') ) {
	function aw_ajax_cron_eskimo_products(){
		global $aw_eskimo;
		aw_verify_eskimo_cron_key();

		$aw_eskimo->import_products( 'part' );

		die(0);
	}
	add_action( 'wp_ajax_aw-cron-eskimo-product', 'aw_ajax_cron_eskimo_products' );
	add_action( 'wp_ajax_nopriv_aw-cron-eskimo-product', 'aw_ajax_cron_eskimo_products' );
}

// Cron update stock
if( ! function_exists('aw_ajax_cron_eskimo_update') ) {
	function aw_ajax_cron_eskimo_update(){
		global $aw_eskimo;
		aw_verify_eskimo_cron_key();

		$aw_eskimo->update_products();

		die(0);
	}
	add_action( 'wp_ajax_aw-cron-eskimo-update', 'aw_ajax_cron_eskimo_update' );
	add_action( 'wp_ajax_nopriv_aw-cron-eskimo-update', 'aw_ajax_cron_eskimo_update' );
}


// Cron images
if( ! function_exists('aw_ajax_cron_eskimo_images') ) {
	function aw_ajax_cron_eskimo_images(){
		global $aw_eskimo;
		aw_verify_eskimo_cron_key();

		// $aw_eskimo->import_images();

		die(0);
	}
	add_action( 'wp_ajax_aw-cron-eskimo-images', 'aw_ajax_cron_eskimo_images' );
	add_action( 'wp_ajax_nopriv_aw-cron-eskimo-images', 'aw_ajax_cron_eskimo_images' );
}
