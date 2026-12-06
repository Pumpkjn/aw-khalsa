<?php
global $wp_query;

if ( $wp_query->khalsa_product_category ) {
	$category = $wp_query->khalsa_product_category;
	$per_page = 24;
	$args = array(
    'post_type' => 'product',
    'posts_per_page' => $per_page,
    'paged' => get_query_var( 'paged' ),
    'tax_query' => array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => array( $category ),
        ),
    ));

	$products = new WP_Query( $args );
	if ( $products->have_posts() ) :
		while ( $products->have_posts() ) : $products->the_post();
			wc_get_template_part( 'content', 'product' );
		endwhile;
	wp_reset_postdata();
	else :
		echo 'No result.';
	endif;
}
