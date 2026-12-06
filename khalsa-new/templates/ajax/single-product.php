<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

	global $wp_query,$product,$aw_school,$aw_Woocommecer_extend;
	$product_id = $wp_query->product_id;
	$school_id = $wp_query->aw_school_id;

	$args = array(
		'p'         => $product_id, // ID of a page, post, or custom type
		'post_type' => 'product'
	);

	$product_query = new WP_Query( $args );
	?>
	<div class="single-product">
		<div class="quick-view-woo-data product-inner <?php if ( $school_id ) echo "has-school"; ?>">


			<?php while ( $product_query->have_posts() ) : $product_query->the_post(); ?>
				
				<?php wc_get_template_part( 'content', 'single-product-quickview' ); ?>
			<?php endwhile; // end of the loop. ?>
		</div>
		<?php
			do_action( 'woocommerce_after_main_content' );
		?>
	</div>


<?php

