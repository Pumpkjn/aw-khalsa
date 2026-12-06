<?php
	global $wp_query,$aw_Woocommecer_extend;
    $cur_cat = $wp_query->cur_cat;
    $filters = $wp_query->cat_filter;
    $colors = $wp_query->color_filter;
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
    $initial_product_query = $aw_Woocommecer_extend->get_products( $filters, $cur_cat , 1 , $colors_arr, $subs, $cat_list, $sub_list ,$attribute_list );
?>	

<?php if ( $initial_product_query ) {
	while ( $initial_product_query->have_posts() ) : $initial_product_query->the_post(); ?>
<?php $i++; ?>
<?php do_action( 'woocommerce_shop_loop' ); ?>


<!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
<?php wc_get_template_part( 'content', 'product' ); ?>
<!-- </div> -->

<?php endwhile; ?>
<?php } ?>
<?php
$max_num_pages = $initial_product_query->max_num_pages;
$total_products = $initial_product_query->found_posts;
?>

<div class="load-more">
	<input type="hidden" id="cat-total-prod" value="<?php echo $total_products; ?>">
	<?php if ( $total_products <= 12 ) { ?>
		<div class="view">
			You've viewed <?php echo $total_products ?> of <?php echo $total_products ?> products
			<div class="width-bar">
				<div class="bar" style="width: 100%"></div>
			</div>
		</div>
	<?php } else { ?>
		<div class="view">
			<?php if ( 12 <= $total_products  ): ?>
				You've viewed <?php echo 12 ?> of <?php echo $total_products ?> products
				<div class="width-bar">
					<?php $percent = 12 / $total_products * 100;  ?>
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
	<?php if ( $max_num_pages > 1 ) {
		?>
		<a href="javascript:void(0)" class="aw-load-more button" <?php if ( $filters ) echo 'data-ids="'.implode( ',', $filters ).'"'; ?> <?php if ( $colors ) echo 'data-color="'.implode( ',', $colors ).'"'; ?> data-cat="<?php echo $cur_cat ?>" data-page="2"> <?php _e( 'Load more', AW_TEXTDOMAIN ); ?> </a>
	<?php } ?>
</div>

<?php wp_reset_query(); ?>
