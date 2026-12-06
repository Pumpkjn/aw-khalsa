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
	<div class="found-res">
		<?php printf( _n( 'Found %s result', 'Found %s results', $prods->found_posts, AW_TEXTDOMAIN ), number_format_i18n( $prods->found_posts ) ); ?>
	</div>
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
			<a href="javascript:void(0)" class="search-page-load-more button" <?php if ( $search ) echo 'data-search="'.$search.'"'; ?> data-page="<?php echo $next_page ?>"> <?php _e( 'Load more', AW_TEXTDOMAIN ); ?> </a>
		<?php } ?>
	</div>

<?php wp_reset_query(); ?>
