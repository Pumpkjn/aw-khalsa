<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @author 		WooThemes
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' ); ?>
	<div id="content">
		<div id="content-inner">
			<?php
				/**
				 * woocommerce_before_main_content hook.
				 *
				 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
				 * @hooked woocommerce_breadcrumb - 20
				 */

				// do_action( 'woocommerce_before_main_content' );
			?>
			<?php
			$school_id = isset( $_GET['aw_school'] ) ? $_GET['aw_school'] : null;
			if ( $school_id ) : ?>
				<?php $school = get_post( $school_id ); ?>
				<div class="school-badge" data-desktop="125" data-mobile="115">
					<div class="entry-badge">
						<a href="<?php echo get_the_permalink( $school_id ) ?>"><?php echo get_the_post_thumbnail( $school_id, 'school-mobile-logo', true ); ?></a>
						<div class="entry-title">
							<a href="<?php echo get_the_permalink( $school_id ) ?>"><?php echo get_the_title( $school_id ) ?></a>
						</div>
					</div>
					
				</div>
				
			<?php endif; ?>

			<div class="inner product-inner <?php if ( $school_id ) echo "has-school"; ?>">

				<?php while ( have_posts() ) : the_post(); ?>

					<?php wc_get_template_part( 'content', 'single-product' ); ?>

				<?php endwhile; // end of the loop. ?>
			</div>
			<?php
				/**
				 * woocommerce_after_main_content hook.
				 *
				 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
				 */
				do_action( 'woocommerce_after_main_content' );
			?>
		</div>
	</div>
<?php get_footer( 'shop' );