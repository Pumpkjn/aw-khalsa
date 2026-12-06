<?php
// Search template

get_header();

$rigid_sidebar_choice = apply_filters('rigid_has_sidebar', '');

if ($rigid_sidebar_choice != 'none') {
	$rigid_has_sidebar = is_active_sidebar($rigid_sidebar_choice);
} else {
	$rigid_has_sidebar = false;
}

$rigid_offcanvas_sidebar_choice = apply_filters('rigid_has_offcanvas_sidebar', '');

if ($rigid_offcanvas_sidebar_choice != 'none') {
	$rigid_has_offcanvas_sidebar = is_active_sidebar($rigid_offcanvas_sidebar_choice);
} else {
	$rigid_has_offcanvas_sidebar = false;
}

$rigid_sidebar_classes = array();
if ($rigid_has_sidebar) {
	$rigid_sidebar_classes[] = 'has-sidebar';
}
if ($rigid_has_offcanvas_sidebar) {
	$rigid_sidebar_classes[] = 'has-off-canvas-sidebar';
}

// Sidebar position
$rigid_sidebar_classes[] =  apply_filters('rigid_left_sidebar_position_class', '');

$rigid_title_background_image = rigid_get_option('blog_title_background_imgid');

if ($rigid_title_background_image) {
	$rigid_img = wp_get_attachment_image_src($rigid_title_background_image, 'full');
	$rigid_title_background_image = $rigid_img[0];
}


global $aw_Woocommecer_extend;
$search = isset( $_GET['s'] ) ? $_GET['s'] : null;

?>
<div id="content" <?php if (!empty($rigid_sidebar_classes)) echo 'class="' . esc_attr(implode(' ', $rigid_sidebar_classes)) . '"'; ?> >
<!-- 	<div class="sub-header">
		<h2 class="sub-header-title">
			<?php printf(esc_html__('Search Results for: %s', 'rigid'), '<span>' . get_search_query() . '</span>'); ?>		
		</h2>
	</div>
 -->
 	<div id="content-inner">
	<div class="inner">
		<!-- CONTENT WRAPPER -->
		<div id="main" class="fixed box box-common">
			<div class="content_holder">
				<?php 

				if( strlen ( $search ) > 2 ) {
					$sku_prods = $aw_Woocommecer_extend->_search_product( $search ); 
				} else {
					$sku_prods = array();
				}
				?>
				<?php
					if( !empty( $sku_prods ) ) { ?>
						<div id="search-page-sku-holder" class="product-grid">
							<div class="found-res">
								<?php printf( _n( 'Result by SKU', 'Results by SKU', count( $sku_prods ), AW_TEXTDOMAIN ), number_format_i18n( count( $sku_prods ) ) ); ?>
							</div>

							<?php foreach( $sku_prods as $sku_prod ) :
								$sProduct = wc_get_product( $sku_prod->post_id );
								
								if( $sProduct->post_type == 'product_variation' ) {
									$attributes = $sProduct->attributes;
									$link = add_query_arg( array(
										'colour' => $attributes['pa_colour'],
										'size' => $attributes['pa_size'],
									), get_the_permalink( $sProduct->parent_id ) );
									$price = '£' . wc_format_decimal( get_post_meta( $sku_prod->post_id, '_price', true), 2 );
									$img = wp_get_attachment_image( $sProduct->image_id, 'product-grid' );
								} else {
									$link = get_the_permalink( $sku_prod->post_id );
									$price = $aw_Woocommecer_extend->get_from_price( $sProduct );
									$img = get_the_post_thumbnail( $sku_prod->post_id, 'product-grid' );
								}
								?>
								<div class="prod_hold">
									<div class="prod-wrapper">
										<div class="overlay">
										</div>
										<div class="image">
								
											<a href="<?php echo esc_url( $link ); ?>">
												<?php echo $img ?>
											</a>
										</div>
									</div>

									<div class="rigid-list-prod-summary">
											<a class="wrap_link" href="<?php echo esc_url( $link ); ?>">
											<span class="name">
												<?php if (rigid_get_option('shop_default_product_columns') == 'rigid-products-list-view'): ?>
													<?php echo rigid_short_product_title( $sProduct->name ); ?> (#<?php echo $sku_prod->meta_value; ?>)
												<?php else: ?>
													<?php echo rigid_short_product_title( $sProduct->name, 35); ?> (#<?php echo $sku_prod->meta_value; ?>)
												<?php endif; ?>
											</span>
										</a>
										
										<div class="price_hold">
											<span class="woocommerce-Price-amount amount">
												<?php echo $price; ?>
											</span> 
										</div>
									</div>
								</div>

							<?php endforeach; ?>
						</div>
					<?php }
				
				?>



				<div id="search-page-res-holder" class="product-grid">
                    <?php
						/**
						 * Hook: woocommerce_archive_description.
						 *
						 * @hooked woocommerce_taxonomy_archive_description - 10
						 * @hooked woocommerce_product_archive_description - 10
						 */
						do_action('woocommerce_archive_description');

						$per_page = 12;
						$paged = get_query_var( 'paged' );

						if ( !$paged ) {
							$paged = 1;
						}

						 // If on a product taxonomy archive (category or tag)
						$args = array(
							'post_type' => 'product',
							'posts_per_page' => $per_page,
							'paged' => $paged,

						);
						
						
						if ( $search && $search != '' ) {
							
							$args['s'] = $search;
							$args['orderby'] = 'title';
							$args['order'] = 'ASC';
						}

						$products = new WP_Query( $args ); ?>

						<?php if( !empty( $sku_prods ) ) : ?>
							<div class="found-res">
								<?php if( $products->found_posts == "0" ) : ?>
									<?php echo "No other result." ?>
								<?php else: ?>
									<?php printf( _n( 'Found %s other result', 'Found %s other results', $prods->found_posts, AW_TEXTDOMAIN ), number_format_i18n( $prods->found_posts ) ); ?>
								<?php endif; ?>
							</div>
						<?php else: ?>
							<div class="found-res">
								<?php printf( _n( 'Found %s result', 'Found %s results', $products->found_posts, AW_TEXTDOMAIN ), number_format_i18n( $products->found_posts ) ); ?>
							</div>
						<?php endif; ?>
						<?php

						if ( woocommerce_product_loop() ) {

							/**
							 * Hook: woocommerce_before_shop_loop.
							 *
							 * @hooked woocommerce_output_all_notices - 10
							 * @hooked woocommerce_result_count - 20
							 * @hooked woocommerce_catalog_ordering - 30
							 */

							// if ( ! rigid_get_option( 'show_refine_area' ) ) {
							// 	remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
							// }
							// do_action( 'woocommerce_before_shop_loop' );

							// woocommerce_product_loop_start();



							while ( $products->have_posts() ) {
								$products->the_post();

								/**
								 * Hook: woocommerce_shop_loop.
								 */
								do_action( 'woocommerce_shop_loop' );

								wc_get_template_part( 'content', 'product' );

							}

							// woocommerce_product_loop_end();

							/**
							 * Hook: woocommerce_after_shop_loop.
							 *
							 * @hooked woocommerce_pagination - 10
							 */
							// do_action( 'woocommerce_after_shop_loop' );
							// Load more btn
							$max_num_pages = $products->max_num_pages;
							$total_products = $products->found_posts;
							?>
							<?php if( $total_products > 0 ) : ?>
								<div class="load-more">
									<?php if ( $total_products <= $paged * $per_page ) { ?>
										<div class="view">
											You've viewed <?php echo $total_products ?> of <?php echo $total_products ?> products
											<div class="width-bar">
												<div class="bar" style="width: 100%"></div>
											</div>
										</div>
									<?php } else { ?>
										<div class="view">
											<?php if ( $paged * $per_page <= $total_products  ): ?>
												You've viewed <?php echo $paged * $per_page ?> of <?php echo $total_products ?> products
												<div class="width-bar">
													<?php $percent = $paged * $per_page / $total_products * 100;  ?>
													<div class="bar" style="width: <?php echo $percent ?>%"></div>
												</div>
											<?php else : ?>
												You've viewed <?php $total_products ?> of <?php echo $total_products ?> products
												<div class="width-bar">
													<div class="bar" style="width: 100%"></div>
												</div>
											<?php endif ?>
										</div>
									<?php } ?>


									<?php if ( $max_num_pages > 1 && $paged < $max_num_pages ) {
										$next_page = $paged + 1;

										?>
										<a href="javascript:void(0)" class="search-page-load-more button" <?php if ( $search ) echo 'data-search="'.$search.'"'; ?> data-page="<?php echo $next_page ?>"> <?php _e( 'Load more', AW_TEXTDOMAIN ); ?> </a>
									<?php } ?>
								</div>
							<?php endif; ?>
		                    <?php
						} else {

							/**
							 * Hook: woocommerce_no_products_found.
							 *
							 * @hooked wc_no_products_found - 10
							 */
							do_action( 'woocommerce_no_products_found' );
						}
					?>
                </div>
			</div>
			<div class="clear"></div>

		</div>
		<!-- END OF CONTENT WRAPPER -->
		</div>
	</div>
</div>
<?php
get_footer();
