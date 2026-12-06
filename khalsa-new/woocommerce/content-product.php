<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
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

global $product,$wp_query,$aw_school,$flycart_woo_discount_rules,$aw_Woocommecer_extend;



// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

// Extra post classes
$classes = array('prod_hold');

// add term-id to classes
$term_arr = array();
$terms = get_the_terms( get_the_ID(), 'product_cat' );
if ( $terms ) {
	foreach ($terms as $term ) {
		$classes[] = 'cat-'.$term->term_id;
	}
}



// Hover Product Behaviour on Product List - product_hover_onproduct
if ( rigid_get_option( 'product_hover_onproduct' ) != 'none' ) {
    // Check if swap effect is selected but second image is not present
	if ( ! ( rigid_get_option( 'product_hover_onproduct' ) == 'rigid-prodhover-swap' && ! rigid_get_second_product_image_id( $product ) ) ) {
		$classes[] = rigid_get_option( 'product_hover_onproduct' );
	}
}
// Manage Buttons Visibility on Listings
$classes[] = rigid_get_option('product_list_buttons_visibility');

// Accent Shadow on Hover for Product Lists
if(rigid_get_option('products_hover_shadow')) {
    $classes[] = 'rigid-products-hover-shadow';
}
?>
<div <?php wc_product_class( $classes, $product ); ?>>
	<?php
	$options = array();
	$school_id = null;
	if ( is_singular( 'aw-school' ) ) {
		if ( $product->is_type( 'variable' ) ) {
			$variations = $product->get_available_variations();
			if ( true == $wp_query->is_school ) {
				$possible_color = array();
				$school_id = $wp_query->aw_school_id;
				$possible_variations = $aw_school->get_product_variations_for_school( $product, $school_id );
				if ( !empty( $possible_variations ) ) {
					foreach ( $possible_variations as $pv ) {
						$options[ $pv['attributes']['attribute_pa_colour'] ] = $pv['image']['url'];
					}
				}
			}
		} else {
			$school_id = $wp_query->aw_school_id;
		}
	} else {
		if ( $product->is_type( 'variable' ) ) {
				$variations = $product->get_available_variations();
				if ( !empty( $variations ) ) {
				foreach ( $variations as $pv ) {
					$options[ $pv['attributes']['attribute_pa_colour'] ] = $pv['image']['url'];
				}
			}
		}
	}
	?>


	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item.
	 *
	 * @hooked woocommerce_template_loop_product_link_open - 10 - removed
	 */
    // do_action('woocommerce_before_shop_loop_item');
	// $rules = $flycart_woo_discount_rules->pricingRules;

	// $table_datas = $rules->generateDiscountTableData( $product );
	$table_datas = null;

	?>



	<div class="prod-wrapper">
		
		<?php $aw_Woocommecer_extend->generate_quick_view_link( get_the_ID(), null, true ); ?>
		<div class="overlay">
			<?php $rec = get_post_meta( get_the_ID(), 'aw-rec-quantity', true ); ?>
				<?php if ( $rec ) : ?>
					<div class="rec-quantity" style="color:#000;font-weight: 600;"> Recommended Quantity: <?php echo $rec ?> </div>
				<?php endif; ?>
				<hr style="color:black; height:0.5px; background-color:black;">
				<?php if ( $product->is_on_sale() ) { ?>
					<?php do_action('aw_offer_lists', $product ); ?>
				<?php } ?>
		</div>
		<div class="image">
			<?php if ( !empty( $options ) ): ?>
				<div id="product-carousel-<?php echo get_the_ID() ?>" class="carousel slide" data-interval="false">
					<div class="carousel-inner">
					<?php $i = 0; ?>
					<?php foreach ( $options as $key => $value): ?>
						<div class="carousel-item <?php if( $i == 0 ) echo 'active'; ?>">
							<a href="<?php echo add_query_arg( array( 'aw_school' => $school_id, 'colour' => $key ),  get_the_permalink() ); ?>">
								<img src="<?php echo esc_url( $value ) ?>" data-src="<?php echo esc_url( $value ) ?>" class="attachment-woocommerce_thumbnail size-woocommerce_thumbnail" alt="">
							</a>
						</div>
					<?php $i++; ?>
				<?php endforeach ?>
						</div>
				</div>
			<?php else : ?>
				<?php do_action('woocommerce_before_shop_loop_item'); ?>
			<?php endif; ?>
	    
	    <!-- Small countdown -->
		<?php
			rigid_shop_sale_countdown() 
		?>
		</div>
	</div>

	<div class="rigid-list-prod-summary">
		<?php if ( !empty( $options ) ): ?>
			<?php if ( count( $options ) > 1 ): ?>
				<div class="school-variation">
					<ul class="aw-prod-colour-list">
						<?php $j = 0; ?>
						<?php foreach ( $options as $key => $value ): 
							$term = get_term_by( 'slug', $key, 'pa_colour' );
							$code = get_term_meta( $term->term_id, '_term_colour', true );
							if ( !$code || $code == '' ) {
								$color_text =  $key;
							} else {
								$color_text =  $code;
							}
							?>
							<li data-target="#product-carousel-<?php echo get_the_ID() ?>" data-slide-to="<?php echo esc_attr( $j ) ?>" class="<?php if( $j == 0 ) echo 'active'; ?>">
								<a href="javascript:void()" data-color="<?php echo esc_attr( $key ); ?>">
									<span style="background-color: <?php echo esc_attr( $color_text ) ?>"></span>
								</a>
							</li>
						<?php $j++; ?>
						<?php endforeach ?>
					</ul>
				</div>
			<?php endif ?>
		<?php endif; ?>
		<?php if ( $school_id ): ?>
			<a class="wrap_link" href="<?php echo add_query_arg( array( 'aw_school' => $school_id ),  get_the_permalink() ); ?>">
		<?php else: ?>
			<a class="wrap_link" href="<?php echo get_the_permalink(); ?>">
		<?php endif; ?>
			<span class="name">
				<?php if (rigid_get_option('shop_default_product_columns') == 'rigid-products-list-view'): ?>
					<?php echo rigid_short_product_title(get_the_title()); ?>
				<?php else: ?>
					<?php echo rigid_short_product_title(get_the_title()); ?>
				<?php endif; ?>
			</span>
		</a>
		
		<div class="price_hold">
			<span class="woocommerce-Price-amount amount">
					<?php echo $aw_Woocommecer_extend->get_from_price( $product ) ?>
			</span> 
		</div>
		<!-- <?php woocommerce_template_loop_price() ?> -->
	</div>

	<?php
	/**
	 * Hook: woocommerce_before_shop_loop_item_title.
	 *
	 * @hooked woocommerce_show_product_loop_sale_flash - 10
	 *
	 */
	do_action('woocommerce_before_shop_loop_item_title');
	?>
	<?php
	/**
	 * Hook: woocommerce_after_shop_loop_item_title.
	 *
	 * @hooked woocommerce_template_loop_rating - 5
	 * @hooked woocommerce_template_loop_price - 10 (removed by rigid)
	 */
	do_action('woocommerce_after_shop_loop_item_title');
	?>

	<?php
	/**
	 * Hook: woocommerce_after_shop_loop_item.
	 *
	 * @hooked woocommerce_template_loop_product_link_close - 5
	 * @hooked woocommerce_template_loop_add_to_cart - 10 (removed by rigid when list view is selected)
	 */
	// do_action('woocommerce_after_shop_loop_item');
	?>

</div>