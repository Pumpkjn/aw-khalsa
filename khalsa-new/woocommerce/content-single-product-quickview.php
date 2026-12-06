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
	if( $wp_query->is_quickview == true ) {
		if( $wp_query->is_school = true ) {
			$school_id = $wp_query->aw_school_id;
		} else {
			$school_id = null;
		}
				
	} else {
		$school_id = isset( $_GET['aw_school'] ) ? $_GET['aw_school'] : null;
	}


	$guides = get_post_meta( $product->get_ID(), 'aw-guide', true );
	if ( $guides && !empty( $guides ) ) { ?>
		<div id="size-guide-menu" class="reveal-menu w-100">
			<div class="reveal-menu-inner">
				<div class="top-menu-header">
				</div>
				<div id="size-guide-container">
					<a  class="guide-close" href="javascript:void(0)">
						<san class="bar bar-top"></san>
						<san class="bar bar-bottom"></san>
					</a>
					<?php foreach ( $guides as $guide ):
						$single_guide = get_post( $guide );
						$display_name = get_post_meta( $guide, '_eskimo_cat', true );
						$img_link = get_post_meta( $guide , '_imgURL', true);
						$htm = get_post_meta( $guide , '_htm', true);
						$chart = get_post_meta( $guide , '_chart', true);
						$chart_arr = preg_split('/\r\n|[\r\n]/', $chart );
						?>
						<div class="sg-block">
							<div class="sg-head-title">
								<?php echo esc_attr( $display_name) ?>
							</div>
							<div class="sg-container row">
								<div class="sg-table-container col-md-7 col-sm-12">
									<table class="sg-table">
										<?php $i = 0; ?>
										<?php foreach ( $chart_arr as $row ) : ?>
											<?php if ( $row != '' ): ?>
												<tr>
													<?php $col_arr = explode( ',', $row );  ?>
													<?php if ( !empty( $col_arr ) ): ?>
														<?php foreach ( $col_arr as $col ): ?>
															<?php if ( $i == 0 ) : ?>
																<th <?php if( $i==0 ) echo 'class="sg-size-cell"' ?> >
																	<p class="sg-title"><?php echo $col ?></p>
																</th>
															<?php else: ?>
																<td class="sg-cell <?php if( $i ==0 ) echo ' sg-size-cell' ?>">
																	<?php echo $col ?>
																</td>
															<?php endif; ?>
														<?php endforeach ?>
													<?php endif ?>
												</tr>
											<?php endif ?>
											<?php $i++; ?>
										<?php endforeach; ?>
									</table>
								</div>

								<div id="sg-disclaimer-container" class="col-md-3 col-sm-12">
									<?php if ( $htm ): ?>
									<div class="sg-disclaimer-title"><?php _e( 'How To Measure', AW_TEXTDOMAIN ) ?></div>
										<?php $html_str = explode( '_____' , $htm ); ?>
										<?php foreach ( $html_str as $str ): ?>
											<p><?php echo esc_attr( str_replace( '_', '', $str) ); ?></p>
										<?php endforeach ?>
									<?php endif ?>
								</div>

								<div id="sg-image-container" class="col-lg-2 col-md-3 col-sm-12">
									<?php if ( $img_link ) { ?>
										<img src="<?php echo esc_url($img_link); ?>">
									<?php } ?>
									
								</div>
							</div>
						</div>
					<?php endforeach ?>
				</div>
			</div>
		</div>

		<?php
	}


	
	if ( $school_id ) {
		$variations = $aw_school->get_product_variations_for_school( $product, $school_id );
		$children = array();
		$pa_color = array();
		if ( !empty( $variations ) ) {
			$s = 0;
			foreach ($variations as $variation ) {
				$children[] = $variation['variation_id'];
				$pa_color[ $variation['attributes']['attribute_pa_colour'] ][ $s ]['size'] = $variation['attributes']['attribute_pa_size'];
				$pa_color[ $variation['attributes']['attribute_pa_colour'] ][ $s ]['stock'] = $variation['is_in_stock'];
				$s++;
			}

			if ( !empty( $pa_color ) ) {
				$color_ids = array();
				$first_color = null;
				$i = 0;
				foreach ( $pa_color as $color => $vars ) {
					foreach ( $vars as $var ) {
						if ( $var['stock'] && $var['stock'] == true && $i == 0 ) {
							$first_color = $color;
							$first_size = $var['size'];
							$i++;
						}
					}
					

					$color_id = $aw_Woocommecer_extend->get_attribute_id_from_name( $color, 'pa_colour' );
					$color_ids[] = $color_id;
				}
			}

			$product->set_children( $children );
			$product->set_visible_children( $children );
			// $default_colour = isset( $_GET['colour'] ) ? $_GET['colour'] : null;
			
			// if ( $default_colour ) {
			// 	$has_stock = array();
			// 	foreach (  $pa_color[  $default_colour ] as $key => $def ) {
			// 		if ( $def['stock'] && $def['stock'] == true ) {
			// 			$has_stock[] = $key;
			// 		}
			// 	}
			// 	// $product->set_default_attributes ( array( 'pa_colour' => '' , 'pa_size' => '' ) );
			// 	$product->set_default_attributes ( array( 'pa_colour' => $default_colour, 'pa_size' => $pa_color[  $default_colour ][ $has_stock[0] ]['size'] ) );
			// } else {
			// 	$product->set_default_attributes ( array( 'pa_colour' => '' , 'pa_size' => '' ) );
			// }
		}

		do_action( 'woocommerce_before_single_product' );

		if ( post_password_required() ) {
			echo get_the_password_form();
			return;
		}
	?>
	
<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'box box-common fixed rigid-single-product', $product ); ?>>
	<div class="product-mobile-initial">
		<?php the_title( '<h5 class="product_title entry-title heading-title">', '</h5>' ); ?>
		<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>

		<span class="sku_wrapper" style="font-weight:bold;font-size:12px;"><?php esc_html_e( 'Product SKU:', 'rigid' ); ?> <span class="sku"><?php if( $sku = $product->get_sku() ) echo esc_html($sku); else esc_html_e( 'N/A', 'rigid' ); ?></span></span>

		<?php endif; ?>
	</div>

	<?php
	/**
		 * Hook: woocommerce_before_single_product_summary.
		 *
		 * @hooked woocommerce_show_product_sale_flash - 10
		 * @hooked woocommerce_show_product_images - 20
		 */
		do_action( 'woocommerce_before_single_product_summary' );
	?>
	<?php
		$rigid_has_product_addon = false;
		if ( function_exists( 'rigid_get_product_addons' ) && rigid_get_option( 'product_addons' ) === 'enabled' ) {
			$rigid_has_product_addon = count( rigid_get_product_addons( get_the_ID() ) );
		}
		?>
	<div class="summary entry-summary<?php if($rigid_has_product_addon) echo ' rigid-product-has-addons' ?>">

		<?php
				/**
				 * Hook: woocommerce_single_product_summary.
				 *
				 * @hooked woocommerce_template_single_title - 5
				 * @hooked woocommerce_template_single_excerpt - 6
				 * @hooked rigid_product_sale_countdown - 7
				 * @hooked woocommerce_template_single_rating - 10
				 * @hooked woocommerce_template_single_price - 10
				 * @hooked woocommerce_template_single_add_to_cart - 30
				 * @hooked woocommerce_template_single_meta - 40
				 * @hooked woocommerce_template_single_sharing - 50
				 * @hooked WC_Structured_Data::generate_product_data() - 60
				 */
				// Title
				the_title( '<h5 class="product_title entry-title heading-title">', '</h5>' );

				//  SKU
				global $post,$product;

				?>
		<!-- Sku -->
		<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>

		<span class="sku_wrapper" style="font-weight:bold;font-size:12px;"><?php esc_html_e( 'Product SKU:', 'rigid' ); ?> <span class="sku"><?php if( $sku = $product->get_sku() ) echo esc_html($sku); else esc_html_e( 'N/A', 'rigid' ); ?></span></span>

		<?php endif; ?>

		<!-- price -->

		<p class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) );?>"><?php echo $aw_Woocommecer_extend->get_from_price( $product ) ?></p>
		<?php
				/**
				 * woocommerce_after_single_product_summary hook.
				 *
				 * @hooked woocommerce_output_product_data_tabs - 10
				 * @hooked woocommerce_upsell_display - 15
				 * @hooked woocommerce_output_related_products - 20
				 */
				// Tab

				$tabs = apply_filters( 'woocommerce_product_tabs', array() );

			if ( ! empty( $tabs ) ) : ?>

		<div class="woocommerce-tabs wc-tabs-wrapper">
			<ul class="tabs wc-tabs" role="tablist">
				<?php foreach ( $tabs as $key => $tab ) : ?>
				<li class="<?php echo esc_attr( $key ); ?>_tab" id="tab-title-<?php echo esc_attr( $key ); ?>" role="tab" aria-controls="tab-<?php echo esc_attr( $key ); ?>">
					<a href="#tab-<?php echo esc_attr( $key ); ?>"><?php echo apply_filters( 'woocommerce_product_' . $key . '_tab_title', esc_html( $tab['title'] ), $key ); ?></a>
				</li>
				<?php endforeach; ?>
			</ul>
			<?php foreach ( $tabs as $key => $tab ) : ?>
			<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?> panel entry-content wc-tab" id="tab-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="tab-title-<?php echo esc_attr( $key ); ?>">
				<?php if ( isset( $tab['callback'] ) ) { call_user_func( $tab['callback'], $key, $tab ); } ?>
			</div>
			<?php endforeach; ?>
		</div>

		<?php endif; ?>

		<?php $guide = get_post_meta( get_the_ID(), 'aw-guide', true ); ?>
			<div id="single-product-info" <?php if ( !$product->is_type( 'variable' ) ) echo 'class="single-prod"' ?>>
				<div class="quick-view-pr-link">
						<a href="<?php echo get_the_permalink( $product_id ) ?>"> View full product information </a>
				</div>
				<div id="single-product-section"> 
					<div class="i-section">
						<div class="prod-stock">
							<?php if ( $product->is_type( 'variable' ) ) {
								if ( !empty( $children ) ) {
									$variation = wc_get_product( $children[0] );
									if ( $variation->get_stock_quantity() > 0 ) {
										echo 'Available in Stock';
									} else {
										echo 'Out of Stock';
									}
								} else {
									if ( $product->is_in_stock() ) {
										echo 'Available in Stock';
									} else {
										echo 'Out of Stock';
									}
								}
								
							} else {
								if ( $product->is_in_stock() ) {
									echo 'Available in Stock';
								} else {
									echo 'Out of Stock';
								}
							}
							?>
						</div>
						<?php if ( $guide ): ?>
							<div class="size-g">
								<a href="#" class="reveal-menu-trigger" data-target="size-guide-menu">Size Guide</a>
							</div>
						<?php endif ?>
					</div>
					<?php woocommerce_template_single_add_to_cart() ?>
				
				</div>
			</div>

		<?php
				//do_action( 'woocommerce_single_product_summary' );
				//do_action( 'woocommerce_after_single_product_summary' );
			?>
		

	</div><!-- .summary -->
	<div class="clear"></div>
</div><!-- closing div of content-holder -->
<?php
			// if(rigid_get_option('show_sidebar_product'))
			// {
			// 	do_action( 'woocommerce_sidebar' );
			// 	echo '<div class="clear"></div>';
			// } 
	  ?>
</div><!-- #product-<?php the_ID(); ?> -->
<!-- <?php do_action( 'woocommerce_after_single_product' ); ?> -->


<?php } else {
	if ( $product->is_type( 'variable' ) ) {
		$default_colour = isset( $_GET['colour'] ) ? $_GET['colour'] : null;
		if ( !$default_colour ) {
			$product->set_default_attributes( array( 'pa_colour' => '' , 'pa_size' => '' ) );
		}
	}


	/**
	 * Hook: woocommerce_before_single_product.
	 *
	 * @hooked wc_print_notices - 10
	 */
	 do_action( 'woocommerce_before_single_product' );

	 if ( post_password_required() ) {
		echo get_the_password_form();
		return;
	 }
	?>

<div id="product-<?php the_ID(); ?>" <?php wc_product_class( 'box box-common fixed rigid-single-product', $product ); ?>>

	<?php
			/**
			 * Hook: woocommerce_before_single_product_summary.
			 *
			 * @hooked woocommerce_show_product_sale_flash - 10
			 * @hooked woocommerce_show_product_images - 20
			 */
			do_action( 'woocommerce_before_single_product_summary' );
		?>
	<?php
		$rigid_has_product_addon = false;
		if ( function_exists( 'rigid_get_product_addons' ) && rigid_get_option( 'product_addons' ) === 'enabled' ) {
			$rigid_has_product_addon = count( rigid_get_product_addons( get_the_ID() ) );
		}
		?>
	<div class="summary entry-summary<?php if($rigid_has_product_addon) echo ' rigid-product-has-addons' ?>">
		<?php
				/**
				 * Hook: woocommerce_single_product_summary.
				 *
				 * @hooked woocommerce_template_single_title - 5
				 * @hooked woocommerce_template_single_excerpt - 6
				 * @hooked rigid_product_sale_countdown - 7
				 * @hooked woocommerce_template_single_rating - 10
				 * @hooked woocommerce_template_single_price - 10
				 * @hooked woocommerce_template_single_add_to_cart - 30
				 * @hooked woocommerce_template_single_meta - 40
				 * @hooked woocommerce_template_single_sharing - 50
				 * @hooked WC_Structured_Data::generate_product_data() - 60
				 */
				// Title
				the_title( '<h5 class="product_title entry-title heading-title">', '</h5>' );

				//  SKU
				// global $post,$product;

				?>
		<!-- Sku -->
		<?php if ( wc_product_sku_enabled() && ( $product->get_sku() || $product->is_type( 'variable' ) ) ) : ?>

		<span class="sku_wrapper" style="font-weight:bold;font-size:12px;"><?php esc_html_e( 'Product SKU:', 'rigid' ); ?> <span class="sku"><?php if( $sku = $product->get_sku() ) echo esc_html($sku); else esc_html_e( 'N/A', 'rigid' ); ?></span></span>

		<?php endif; ?>

		<!-- price -->

		<p class="<?php echo esc_attr( apply_filters( 'woocommerce_product_price_class', 'price' ) );?>"><?php echo $aw_Woocommecer_extend->get_from_price( $product ) ?></p>

		<?php
				/**
				 * woocommerce_after_single_product_summary hook.
				 *
				 * @hooked woocommerce_output_product_data_tabs - 10
				 * @hooked woocommerce_upsell_display - 15
				 * @hooked woocommerce_output_related_products - 20
				 */
				// Tab

					$tabs = apply_filters( 'woocommerce_product_tabs', array() );
				
				if ( ! empty( $tabs ) ) : ?>

			<div class="woocommerce-tabs wc-tabs-wrapper">
				<ul class="tabs wc-tabs" role="tablist">
					<?php foreach ( $tabs as $key => $tab ) : ?>
					<li class="<?php echo esc_attr( $key ); ?>_tab" id="tab-title-<?php echo esc_attr( $key ); ?>" role="tab" aria-controls="tab-<?php echo esc_attr( $key ); ?>">
						<a href="#tab-<?php echo esc_attr( $key ); ?>"><?php echo apply_filters( 'woocommerce_product_' . $key . '_tab_title', esc_html( $tab['title'] ), $key ); ?></a>
					</li>
					<?php endforeach; ?>
				</ul>
				<?php foreach ( $tabs as $key => $tab ) : ?>
				<div class="woocommerce-Tabs-panel woocommerce-Tabs-panel--<?php echo esc_attr( $key ); ?> panel entry-content wc-tab" id="tab-<?php echo esc_attr( $key ); ?>" role="tabpanel" aria-labelledby="tab-title-<?php echo esc_attr( $key ); ?>">
					<?php if ( isset( $tab['callback'] ) ) { call_user_func( $tab['callback'], $key, $tab ); } ?>
				</div>
				<?php endforeach; ?>
			</div>

			<?php endif; ?>

		<?php $guide = get_post_meta( get_the_ID(), 'aw-guide', true ); ?>

			<div id="single-product-info" <?php if ( !$product->is_type( 'variable' ) ) echo 'class="single-prod"' ?>>  
				<div class="quick-view-pr-link">
					<a href="<?php echo get_the_permalink( $product_id ) ?>"> View full product information </a>
				</div>
				<div id="single-product-section"> 
					<div class="i-section">
						<div class="prod-stock">
							<?php if ( $product->is_in_stock()  ) {
										echo 'Available in Stock';
									} else {
										echo 'Out of Stock';
									}
							?>
						</div>
						<?php if ( $guide ): ?>
							<div class="size-g">
								<a href="#" class="reveal-menu-trigger" data-target="size-guide-menu">Size Guide</a>
							</div>
						<?php endif ?>
					</div>

					<?php woocommerce_template_single_add_to_cart() ?>
				</div>
			</div>

	</div><!-- .summary -->
	<div class="clear"></div>


</div><!-- closing div of content-holder -->
<?php
			// if(rigid_get_option('show_sidebar_product'))
			// {
			// 	do_action( 'woocommerce_sidebar' );
			// 	echo '<div class="clear"></div>';
			// } 
	  ?>
	</div><!-- #product-<?php the_ID(); ?> -->
	<!-- <?php do_action( 'woocommerce_after_single_product' ); ?> -->
<?php }
do_action( 'aw_woocommerce_after_single_product', $product ); ?>
<script>
	
	jQuery( document ).ready(function() {
	    call_back_carousel();
	});

	function call_back_carousel() {
		jQuery('.product-owl-carousel').owlCarousel({
			loop: true,
			margin: 20,
			dots: false,
			responsiveClass: true,
			navText: ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>Asset 2</title><g id="Layer_2" data-name="Layer 2"><g id="Layer_1-2" data-name="Layer 1"><polygon class="cls-1" points="10.86 0.97 0.87 8.06 10.86 15.08 10.86 0.97"/></g></g></svg>', '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>arrow</title><polygon class="cls-1" points="0.5 15.07 10.49 7.98 0.5 0.96 0.5 15.07"/></svg>'],
			responsive: {
				0: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				320: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				767: {
					items: 3,
					nav: true
				},
				1200: {
					items: 4,
					nav: true,
					loop: true
				}
			}
		})

		jQuery('.aw-owl-carousel').owlCarousel({
			loop: true,
			margin: 20,
			dots: false,
			responsiveClass: true,
			navText: ['<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>Asset 2</title><g id="Layer_2" data-name="Layer 2"><g id="Layer_1-2" data-name="Layer 1"><polygon class="cls-1" points="10.86 0.97 0.87 8.06 10.86 15.08 10.86 0.97"/></g></g></svg>', '<svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 11.36 16.04"><defs><style>.cls-1{fill:none;stroke:#7a7b7c;stroke-miterlimit:10;}</style></defs><title>arrow</title><polygon class="cls-1" points="0.5 15.07 10.49 7.98 0.5 0.96 0.5 15.07"/></svg>'],
			responsive: {
				0: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				320: {
					items: 2,
					nav: true,
					center: true,
					startPosition:1,
				},
				767: {
					items: 3,
					nav: true
				},
				1200: {
					items: 4,
					nav: true,
					loop: true
				}
			}
		})
	}
</script>