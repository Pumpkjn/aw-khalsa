<?php
/**
 * Single Product Image
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product/product-image.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.1
 */

defined( 'ABSPATH' ) || exit;

// Note: `wc_get_gallery_image_html` was added in WC 3.3.2 and did not exist prior. This check protects against theme overrides being used on older versions of WC.
if ( ! function_exists( 'wc_get_gallery_image_html' ) ) {
	return;
}

global $product,$aw_school;


$columns = apply_filters( 'woocommerce_product_thumbnails_columns', 4 );
$school_id = isset( $_GET['aw_school'] ) ? $_GET['aw_school'] : null;
if ( $school_id ) {
	if ( $product->is_type( 'variable' ) ) {
		$options = array();
		$variations = $product->get_available_variations();
		$possible_color = array();
		$possible_variations = $aw_school->get_product_variations_for_school( $product, $school_id );
		if ( !empty( $possible_variations ) ) {
			foreach ( $possible_variations as $pv ) {
				$options[ $pv['attributes']['attribute_pa_colour'] ] = $pv['image_id'];
			}
		}

		$first_img = reset($options);
		if ( $first_img ) {
			$post_thumbnail_id = $first_img;
			$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
				'woocommerce-product-gallery',
				'woocommerce-product-gallery--' . ( $first_img ? 'with-images' : 'without-images' ),
				'woocommerce-product-gallery--columns-' . absint( $columns ),
				'images',
			) );
		} else {
			$post_thumbnail_id = $product->get_image_id();
			$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
				'woocommerce-product-gallery',
				'woocommerce-product-gallery--' . ( $product->get_image_id() ? 'with-images' : 'without-images' ),
				'woocommerce-product-gallery--columns-' . absint( $columns ),
				'images',
			) );
		}

		$rigid_product_video_url = get_post_meta($product->get_id(), 'rigid_product_video_url', true);

	} else {
		$post_thumbnail_id = $product->get_image_id();
		$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
			'woocommerce-product-gallery',
			'woocommerce-product-gallery--' . ( $product->get_image_id() ? 'with-images' : 'without-images' ),
			'woocommerce-product-gallery--columns-' . absint( $columns ),
			'images',
		) );

		$rigid_product_video_url = get_post_meta($product->get_id(), 'rigid_product_video_url', true);
	}
} else {
	$post_thumbnail_id = $product->get_image_id();
	$wrapper_classes   = apply_filters( 'woocommerce_single_product_image_gallery_classes', array(
		'woocommerce-product-gallery',
		'woocommerce-product-gallery--' . ( $product->get_image_id() ? 'with-images' : 'without-images' ),
		'woocommerce-product-gallery--columns-' . absint( $columns ),
		'images',
	) );

	$rigid_product_video_url = get_post_meta($product->get_id(), 'rigid_product_video_url', true);
}
?>
<div class="<?php echo esc_attr( implode( ' ', array_map( 'sanitize_html_class', $wrapper_classes ) ) ); ?>" data-columns="<?php echo esc_attr( $columns ); ?>" style="opacity: 0; transition: opacity .25s ease-in-out;">

    <?php if($rigid_product_video_url): ?>
        <a title="<?php esc_attr_e('Play Product Video', 'rigid')?>" class="rigid_product_video_trigger" href="<?php echo esc_url($rigid_product_video_url) ?>" ><span class="fa fa-play-circle"></span></a>
	<?php endif; ?>

	<figure class="woocommerce-product-gallery__wrapper">
		<?php
		if ( $product->get_image_id() ) {
			$html  = wc_get_gallery_image_html( $post_thumbnail_id, true );
		} else {
			$html  = '<div class="woocommerce-product-gallery__image--placeholder">';
			$html .= sprintf( '<img src="%s" alt="%s" class="wp-post-image" />', esc_url( wc_placeholder_img_src('woocommerce_single') ), esc_html__( 'Awaiting product image', 'rigid' ) );
			$html .= '</div>';
		}

		echo apply_filters( 'woocommerce_single_product_image_thumbnail_html', $html, $post_thumbnail_id ); // phpcs:disable WordPress.XSS.EscapeOutput.OutputNotEscaped

		do_action( 'woocommerce_product_thumbnails' );
		?>
	</figure>
</div>
