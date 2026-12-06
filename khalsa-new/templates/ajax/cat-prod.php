<?php
	global $wp_query,$aw_Woocommecer_extend;
	$paged = $wp_query->cat_page;
	$cur_cat = $wp_query->cat_term;
	$filters = $wp_query->cat_filter;
	$subs = $wp_query->sub_filter;
    $colors = $wp_query->color_filter;
    $filters_arr = explode( ',' , $filters );
    $colors_arr = explode( ',' , $colors );

	$cat = get_term_by( 'id', $cur_cat, 'product_cat' );
	$cat_list =  $aw_Woocommecer_extend->get_cat_list( $cat );

	if( $filters ) {
		$c_attributes = [];
		$c_types = [];
		foreach( $cats as $c ) {
			$child = get_term_by( 'term_id', $c, 'product_cat' );
			if( $c != $boy_id && $c != $girl_id ) {
				// get Attributes
				$c_attribute = $aw_Woocommecer_extend->get_attributes( $child->slug, 'pa_colour' );
				if( $c_attribute ) {
					$c_attributes = $c_attributes + $c_attribute;

				}
				// get Type
				$c_list = $aw_Woocommecer_extend->get_cat_list( $child, 1 );
				if( !empty($c_list['cat'][$c]['child']) ) {
					if( !empty( $c_list['cat'][$c]['child'] ) ) {
						$c_types = $c_types + $c_list['cat'][$c]['child'];
					}
				}
			}
		}
		$attribute_list = $c_attribute;
		$sub_list = $c_types;
	}
?>
<?php
	$prods = $aw_Woocommecer_extend->get_products( $filters_arr, $cur_cat, $paged, $colors_arr, $subs, $cat_list, $sub_list ,$attribute_list );

?>	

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
			<a href="javascript:void(0)" class="aw-load-more button" <?php if ( $colors ) echo 'data-color="'.$colors.'"'; ?> data-cat="<?php echo $cur_cat ?>" data-page="<?php echo $next_page ?>" <?php if ( $filters ) echo 'data-ids="'.$filters.'"'; ?>> <?php _e( 'Load more', AW_TEXTDOMAIN ); ?> </a>
		<?php } ?>
	</div>

<?php wp_reset_query(); ?>
