<?php
	global $wp_query,$aw_school;
	$gender = $wp_query->school_gender_filter;
	$cat = $wp_query->school_cat_filter;
	$school_ID = $wp_query->school_ID;
	$options = get_option( 'aw_school_settings', array() );
	$parallax_template = isset( $options['parallax_template'] ) ? $options['parallax_template'] : null;
?>
<?php $child = isset( $_GET['child'] ) ? $_GET['child'] : null; ?>
<div class="inner school-shop">
	<div class="content_holder">
        <div class="product-grid">
           

            <!-- Product Grid -->
            <div class="entry-content">
                <ul id="school-product-grid" class="products">
                    <?php
						$i = 0;
						$initial_product_query = $aw_school->get_products( $school_ID, $child, 1, null, 4, $gender, $cat );

					 ?>
                    <?php if ( $initial_product_query ) {
						while ( $initial_product_query->have_posts() ) : $initial_product_query->the_post(); ?>
                    <?php $i++; ?>
                    <?php do_action( 'woocommerce_shop_loop' ); ?>


                    <!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
                    <?php wc_get_template_part( 'content', 'product' ); ?>
                    <!-- </div> -->
                    <?php endwhile; wp_reset_query(); ?>
                    <?php } ?>

                </ul>
            </div>
        </div>


    </div>
    <div class="clear"></div>
</div>
<?php if ( $parallax_template ): ?>
<?php global $aw_template ?>
<?php $aw_template->load_template( 'parallax/parallax' )?>
<?php endif ?>
<div class="inner school-shop">
    <div class="content_holder">
        <div class="product-grid">

            <?php $child = isset( $_GET['child'] ) ? $_GET['child'] : null; ?>

            <!-- Product Grid -->
            <div class="entry-content">
                <ul id="school-product-grid" class="products">
                    <?php
							$i = 0;
							$initial_product_query = $aw_school->get_products( $school_ID, $child, 1, 4, 12, $gender, $cat );
						 ?>
                    <?php if ( $initial_product_query ) {
							while ( $initial_product_query->have_posts() ) : $initial_product_query->the_post(); ?>
                    <?php $i++; ?>
                    <?php do_action( 'woocommerce_shop_loop' ); ?>


                    <!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
                    <?php wc_get_template_part( 'content', 'product' ); ?>
                    <!-- </div> -->
                    <?php endwhile; wp_reset_query(); ?>
                    <?php } ?>

                </ul>
            </div>
        </div>


    </div>
    <!-- END OF IDEBARS -->
    <div class="clear"></div>
</div>
