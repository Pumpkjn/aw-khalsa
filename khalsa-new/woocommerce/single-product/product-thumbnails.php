<?php
/**
 * Single Product Thumbnails
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-thumbnails.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     3.5.1
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product,$aw_school;
$school_id = isset( $_GET['aw_school'] ) ? $_GET['aw_school'] : null;
if ( $school_id ) {
	if ( $product->is_type( 'variable' ) ) {
		$options = array();
		$variations = $product->get_available_variations();
		$possible_color = array();
		$possible_variations = $aw_school->get_product_variations_for_school( $product, $school_id );
		if ( !empty( $possible_variations ) ) {
			foreach ( $possible_variations as $pv ) {
				if ( !in_array(  $pv['image_id'] , $options ) ) {
					$options[] = $pv['image_id'];
				}
			}
		}
		if ( !empty( $options ) ) {
			unset( $options[0] );
			$attachment_ids = $options;
		} else {
			$attachment_ids = $product->get_gallery_image_ids();
		}


	} else {
		$attachment_ids = $product->get_gallery_image_ids();
	}
} else {
	$attachment_ids = $product->get_gallery_image_ids();
}

if ( $attachment_ids ) {
	foreach ( $attachment_ids as $attachment_id ) {
		echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', wc_get_gallery_image_html( $attachment_id ), $attachment_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped
	}
}
