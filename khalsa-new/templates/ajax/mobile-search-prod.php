<?php
	global $wp_query,$aw_Woocommecer_extend;
	$paged = $wp_query->paged;
	if ( !$paged ) {
		$paged = 1;
	}
	$search = $wp_query->search;
?>
<?php
	$prods = $aw_Woocommecer_extend->get_all_products( $paged, $search );
?>



<?php if ( $prods && $paged == 1 ) { ?>
	<?php if( strlen ( $search ) > 2 ) { 
		$sku_prods = $aw_Woocommecer_extend->_search_product( $search ); 
		} else {
			$sku_prods = array();
		}
	?>
	<?php if( !empty( $sku_prods ) ) { ?>
		<div id="searh-sku-holder">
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
									<?php echo rigid_short_product_title( $sProduct->name ); ?> (#<?php echo $sku_prod->meta_value; ?>)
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
	<?php } ?>
<?php } ?>

<?php if ( $prods && $paged == 1 ) { ?>
	<?php if( !empty( $sku_prods ) ) : ?>
		<div class="found-res">
			<?php if( $prods->found_posts == "0" ) : ?>
				<?php echo "No other result." ?>
			<?php else: ?>
				<?php printf( _n( 'Found %s other result', 'Found %s other results', $prods->found_posts, AW_TEXTDOMAIN ), number_format_i18n( $prods->found_posts ) ); ?>
			<?php endif; ?>
		</div>
	<?php else: ?>
		<div class="found-res">
			<?php printf( _n( 'Found %s result', 'Found %s results', $prods->found_posts, AW_TEXTDOMAIN ), number_format_i18n( $prods->found_posts ) ); ?>
		</div>
	<?php endif; ?>
<?php } ?>

<?php if ( $prods ) {
	while ( $prods->have_posts() ) : $prods->the_post(); ?>
<?php $i++; ?>
<?php do_action( 'woocommerce_shop_loop' ); ?>


<!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
<?php wc_get_template_part( 'content', 'product' ); ?>
<!-- </div> -->

<?php endwhile; ?>
<?php } ?>

<?php
	$per_page = 12;
	$max_num_pages = $prods->max_num_pages;
	$total_products = $prods->found_posts;
?>

	<?php if ( $total_products > 0 ) : ?>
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
			<?php if ( $max_num_pages > 1 && $paged != $max_num_pages ) {
				$next_page = $paged + 1;
				?>
				<a href="javascript:void(0)" class="mobile-search-load-more button" <?php if ( $search ) echo 'data-search="'.$search.'"'; ?> data-page="<?php echo $next_page ?>"> <?php _e( 'Load more', AW_TEXTDOMAIN ); ?> </a>
			<?php } ?>
		</div>
	<?php endif; ?>
<?php wp_reset_query(); ?>
