<?php
/**
 * Template used to display post content on single pages.
 *
 * @package storefront
 */
global $woocommerce,$aw_school;
?>
<?php
/**
* Template Name: School Page
*
* 
* 
* 
*/
// get_header();
$rigid_category_layout = json_decode(rigid_get_option('portfoio_cat_layout'), true);

$rigid_portfolio_style_class = $rigid_category_layout['rigid_portfolio_style_class'];
$rigid_columns_class = $rigid_category_layout['rigid_columns_class'];


set_query_var('rigid_portfolio_style_class', $rigid_portfolio_style_class);
set_query_var('rigid_columns_class', $rigid_columns_class);

global $wp,$aw_school;

$enable_portfolio_infinite = 'no';
if ( rigid_get_option( 'enable_portfolio_infinite' ) ) {
	$enable_portfolio_infinite = 'yes';
}
$use_load_more_on_portfolio = 'no';
if ( rigid_get_option( 'use_load_more_on_portfolio' ) ) {
	$use_load_more_on_portfolio = 'yes';
}
wp_localize_script('rigid-front', 'rigid_portfolio_js_params', array(
	'enable_portfolio_infinite' => $enable_portfolio_infinite,
	'use_load_more_on_portfolio' => $use_load_more_on_portfolio
));

if (!isset($rigid_portfolio_style_class)) {
	$rigid_portfolio_style_class = 'grid-unit';
}

// if (!isset($rigid_columns_class)) {
	$rigid_columns_class = 'portfolio-col-6';
// }
// If the style is different than grid, we dont need columns
if ($rigid_portfolio_style_class != 'grid-unit') {
	$rigid_columns_class = '';
}
// If style is masonary no crop on images
if ($rigid_portfolio_style_class == 'masonry-unit') {
	$rigid_thumb_size = 'medium_large';
} else {
	$rigid_thumb_size = 'rigid-640x640';
}

// get the gaps style
if (rigid_get_option('portfoio_cat_display')) {
	$rigid_gaps_class = 'rigid-10px-gap';
} else {
	$rigid_gaps_class = '';
}

// none-overlay style
if (rigid_get_option('none_overlay') && $rigid_portfolio_style_class !== 'list-unit') {
	$rigid_none_overlay_class = 'rigid-none-overlay';
} else {
	$rigid_none_overlay_class = '';
}

$rigid_subtitle = '';
$rigid_title_background_image = '';
$rigid_title_alignment = 'left_title';

if (is_page()) {
// Get the rigid custom options
	$rigid_page_options = get_post_custom(get_the_ID());

	$rigid_show_title_page = 'yes';
	$rigid_show_breadcrumb = 'yes';
	$rigid_featured_slider = 'none';
	$rigid_rev_slider_before_header = 0;

	if (isset($rigid_page_options['rigid_show_title_page']) && trim($rigid_page_options['rigid_show_title_page'][0]) != '') {
		$rigid_show_title_page = $rigid_page_options['rigid_show_title_page'][0];
	}

	if (isset($rigid_page_options['rigid_show_breadcrumb']) && trim($rigid_page_options['rigid_show_breadcrumb'][0]) != '') {
		$rigid_show_breadcrumb = $rigid_page_options['rigid_show_breadcrumb'][0];
	}

	if (isset($rigid_page_options['rigid_rev_slider']) && trim($rigid_page_options['rigid_rev_slider'][0]) != '') {
		$rigid_featured_slider = $rigid_page_options['rigid_rev_slider'][0];
	}

	if (isset($rigid_page_options['rigid_rev_slider_before_header']) && trim($rigid_page_options['rigid_rev_slider_before_header'][0]) != '') {
		$rigid_rev_slider_before_header = $rigid_page_options['rigid_rev_slider_before_header'][0];
	}

	$rigid_featured_flex_slider_imgs = rigid_get_more_featured_images(get_the_ID());

	if (isset($rigid_page_options['rigid_page_subtitle']) && trim($rigid_page_options['rigid_page_subtitle'][0]) != '') {
		$rigid_subtitle = $rigid_page_options['rigid_page_subtitle'][0];
	}

	if (isset($rigid_page_options['rigid_title_background_imgid']) && trim($rigid_page_options['rigid_title_background_imgid'][0]) != '') {
		$rigid_img = wp_get_attachment_image_src($rigid_page_options['rigid_title_background_imgid'][0], 'full');
		$rigid_title_background_image = $rigid_img[0];
	}

	if (isset($rigid_page_options['rigid_title_alignment']) && trim($rigid_page_options['rigid_title_alignment'][0]) != '') {
		$rigid_title_alignment = $rigid_page_options['rigid_title_alignment'][0];
	}
}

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

// check page is school
global $wp_query,$aw_template;
if ( is_singular( 'aw-school' ) ) {
	$wp_query->is_school = true;
	$wp_query->aw_school_id = get_the_ID();
}
$disable_school_shop = get_post_meta( get_the_ID(), '_disable_school_shop', true );


// Sidebar position
$rigid_sidebar_classes[] =  apply_filters('rigid_left_sidebar_position_class', '');
?>
<?php if ($rigid_has_offcanvas_sidebar): ?>
<?php get_sidebar('offcanvas'); ?>
<?php endif; ?>
<div id="content" <?php if (!empty($rigid_sidebar_classes)) echo 'class="' . esc_attr(implode(' ', $rigid_sidebar_classes)) . '"'; ?>>
    <div class="inner fixed">
        <?php
		$options = get_option( 'aw_school_settings', array() );
		$hero_img = isset( $options['hero_img'] ) ? $options['hero_img'] : null;
		$parallax_template = isset( $options['parallax_template'] ) ? $options['parallax_template'] : null;
	?>
        <?php if ( $hero_img ): ?>
        <div id="rigid-hero" data-jarallax data-speed="0.925" class="jarallax rigid-hero skip-lazy" style="background: url(<?php echo esc_url( $hero_img ) ?>) center;">
            <?php
                global $khalsa_svg;
                $khalsa_svg->school_logo();
            ?>
            <!-- <h2>SCHOOL</h2> -->
        </div>
        <?php endif ?>


        <div class="school-detail rigid_title_holder <?php echo esc_attr($rigid_title_alignment) ?> <?php if ($rigid_title_background_image): ?>title_has_image<?php endif; ?>">
            <!--
            <div class="row">
                <div class="col-6">
                    <h5 class="pb-3">School</h5>
                </div>
                <div class="col-6">
                    <h5 class="pb-3">School notes</h5>
                </div>

            </div>
-->
            <div id="school-header">
                <div class="school-header-wrapper row">
                    <a id="small-aw-show-filter" class="reveal-menu-trigger" data-target="school-filter-menu" href="javascript:void(0)">Show Filter</a>
                    <div class="entry-thumbnail col-2">
                        <?php echo get_the_post_thumbnail( get_the_ID(), 'school-logo' ) ?>
                    </div>
                    <div class="entry-detail col-10">
                        <div class="row">
                            <div class="col-6">
                                <p class="heading-title"><?php echo get_the_title(); ?></p>
                                    <div class="entry-extra">
                                    <?php 
                                        $school_type = get_post_meta( get_the_ID(), 'school_type', true );
                                        $school_address = get_post_meta( get_the_ID(), 'school_address', true );
                                        $text_email = get_post_meta( get_the_ID(), 'text_email', true );
                                        $school_phone = get_post_meta( get_the_ID(), 'school_phone', true );
                                        $post_code = get_post_meta( get_the_ID(), 'school_postcode', true );
                                        $webiste = get_post_meta( get_the_ID(), 'school_website', true );
                                    ?>


                                    <?php if ( $school_address != '' ): ?>
                                    <p class="details">
                                            <?php echo nl2br( $school_address ); ?>
                                    </p>
                                    <?php endif ?>

                                    <?php if ( $post_code != '' ): ?>
                                    <p class="details">
                                        <?php echo $post_code; ?>
                                    </p>
                                    <?php endif ?>

                                    <p class="details"><?php echo get_post_field('post_content', get_the_ID()); ?></p>

                                <?php if ( $webiste != '' ): ?>
                                    <p class="details" style="margin-top: 1rem;">
                                        <a href="<?php echo esc_url( $webiste ) ?>"><?php echo $webiste; ?></a>
                                    </p>
                                    <?php endif ?>
                                </div>
                            </div>

                            <div class="col-6">
                                <?php $notes = get_post_meta( get_the_ID(), 'notes_group', true ); ?>
                                <?php if ( !empty( $notes ) ): ?>
                                <div class="entry-notes col-md-12 col-sm-12">
                                    <div class="accordion school-arccordion" id="school-notes-<?php echo get_the_ID(); ?>">
                                        <?php foreach ( $notes as $note ): ?>
                                        <div class="card">
                                            <div class="card-header" id="headingOne">
                                                <div>
                                                    <button class="btn" type="button" data-toggle="collapse" data-target="#<?php echo sanitize_title_with_dashes( $note['title'] ) ?>" aria-expanded="true" aria-controls="<?php echo sanitize_title_with_dashes( $note['title'] ) ?>">
                                                        <?php echo esc_attr( $note['title'] ) ?>
                                                    </button>
                                                </div>
                                            </div>
                                            <div id="<?php echo sanitize_title_with_dashes( $note['title'] ) ?>" class="collapse" aria-labelledby="headingOne" data-parent="#school-notes-<?php echo get_the_ID(); ?>">
                                                <div class="card-body">
                                                    <?php echo nl2br( esc_attr( $note['notes'] ) ) ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php endforeach ?>
                                    </div>
                                </div>
                                <?php endif ?>
                                </div>

                        </div>
                    </div>
                </div>
                
            </div>
        </div>



        <!--        School detail tab panel on mobile   -->

        <div class="school-detail-mobile rigid_title_holder <?php echo esc_attr($rigid_title_alignment) ?> <?php if ($rigid_title_background_image): ?>title_has_image<?php endif; ?>">

            <ul class="nav nav-tabs school-header-mobile flex-sm-row justify-content-around">
                <li class="active"><a data-toggle="tab" href="#school">School</a></li>
                <li><a data-toggle="tab" href="#schoolNotes">School notes</a></li>
            </ul>

            <div class="tab-content">
                <div id="school" class="tab-pane fade in active show">
                    <div class="row">

                        <div class="entry-thumbnail col-4" style="margin-top: 1.5vh;padding: 15px;align-items: center;justify-content: center;display: flex;">
                            <?php echo get_the_post_thumbnail( get_the_ID(), 'school-mobile-logo' ) ?>
                        </div>
                        <div class="entry-extra col-8">
                            <?php 
								$school_type = get_post_meta( get_the_ID(), 'school_type', true );
								$school_address = get_post_meta( get_the_ID(), 'school_address', true );
								$text_email = get_post_meta( get_the_ID(), 'text_email', true );
								$school_phone = get_post_meta( get_the_ID(), 'school_phone', true );
                                $post_code = get_post_meta( get_the_ID(), 'school_postcode', true );
                                $website = get_post_meta( get_the_ID(), 'school_website', true );
							?>
                            <p class="heading-title" style="font-weight: bold;margin-bottom: 0.5rem;"><?php echo get_the_title(); ?></p>

                            <?php if ( $school_address != '' ): ?>
                            <p class="details" style="margin-bottom: 0"><?php echo nl2br( $school_address ); ?>
                                </p>
                            <?php endif ?>

                            <?php if ( $post_code != '' ): ?>
                            <p class="details" style="margin-bottom: 0"><?php echo $post_code; ?>
                                </p>
                            <?php endif ?>

                             <?php if ( $website != '' ): ?>
                            <p class="details" style="margin-bottom: 0;margin-top: 0.5rem;"><a style="color: #999999;font-family: inherit;" href="<?php echo esc_url( $website ) ?>"><?php echo $website; ?></a>
                                </p>
                            <?php endif ?>
                            <!--                          <?php if ( $text_email != '' ): ?>
                            <p class="details">Email: <?php echo $text_email; ?>
                                <?php endif ?></p>

                            <?php if ( $school_phone != '' ): ?>
                            <p class="details">Phone: <?php echo $school_phone; ?>
                                <?php endif ?></p> -->

                            <p class="details school-description" style="margin-bottom: 0"><?php echo get_post_field('post_content', get_the_ID()); ?></p>
                        </div>
                    </div>
                </div>
                <?php $notes = get_post_meta( get_the_ID(), 'notes_group', true ); ?>
                <?php if ( !empty( $notes ) ): ?>
                <div class="entry-notes col-md-6 col-sm-12" style="margin-top: 30px;">
                    <div class="accordion school-arccordion" id="school-notes-<?php echo get_the_ID(); ?>">
                        <?php foreach ( $notes as $note ): ?>
                        <div class="card">
                            <div class="card-header" id="headingOne">
                                <div>
                                    <button class="btn" type="button" data-toggle="collapse" data-target="#<?php echo sanitize_title_with_dashes( $note['title'] ) ?>" aria-expanded="true" aria-controls="<?php echo sanitize_title_with_dashes( $note['title'] ) ?>">
                                        <?php echo esc_attr( $note['title'] ) ?>
                                    </button>
                                </div>
                            </div>
                            <div id="<?php echo sanitize_title_with_dashes( $note['title'] ) ?>" class="collapse" aria-labelledby="headingOne" data-parent="#school-notes-<?php echo get_the_ID(); ?>">
                                <div class="card-body">
                                    <?php echo nl2br( esc_attr( $note['notes'] ) ) ?>
                                </div>
                            </div>
                        </div>
                        <?php endforeach ?>
                    </div>
                </div>
                <?php endif ?>
            </div>
        </div>
        <?php $school_type = get_post_meta( get_the_ID(), 'school_type', true );  ?>
        <?php if ( !$school_type || $school_type == 'normal' ): ?>
            <?php if ( !$disable_school_shop && $disable_school_shop != 1 ): ?>
                <!-- <hr class="hr"> -->
                
                <!-- <div class="shop-block">
                    <div class="row">
                        <div class="rigid_whole_banner_wrapper gender-block block col-md-6 col-sm-12">
                            <a href="<?php echo add_query_arg( 'gender', 'boy', get_the_permalink() ) ?>">
                                <button class="btn btn-default shop-button">

                                    SHOP FOR BOYS
                                </button>
                            </a>
                        </div>



                        <div class="rigid_whole_banner_wrapper gender-block block col-md-6 col-sm-12">
                            <a href="<?php echo add_query_arg( 'gender', 'girl', get_the_permalink() ) ?>">
                                <button class="btn btn-default shop-button">

                                    SHOP FOR GIRL
                                </button>

                            </a>
                        </div>
                    </div>
                </div> -->
            <?php endif; ?>
        <?php endif; ?>
        <!-- <hr class="hr after"> -->

    </div>
</div>
<?php if ( $disable_school_shop && $disable_school_shop == 1 ): ?>
     <div id="main" class="fixed box box-common school-product-grid">
         <div class="inner">
            <?php $aw_template->load_template( 'school/comingsoon' )?>
        </div>
     </div>
<?php else: ?>
    <?php
    	$gender = isset( $_GET['gender'] ) ? $_GET['gender'] : null;
    	$cat = isset( $_GET['cat'] ) ? $_GET['cat'] : null;
    ?>
    <div id="main" class="fixed box box-common school-product-grid">
        <?php do_action('khalsa_before_product_grid'); ?>
        <div class="inner">
            <div class="open-filter-holder">
                <a id="aw-show-filter" class="reveal-menu-trigger" data-target="school-filter-menu" href="javascript:void(0)">Show Filter</a>
            </div>
        </div>
        <div class="inner school-shop no-border">
            <div class="content_holder">
                <div id="product-grid1" class="product-grid">

                    <?php $child = isset( $_GET['child'] ) ? $_GET['child'] : null; ?>

                    <!-- Product Grid -->
                    <!-- <div class="entry-content">
                        <ul id="school-product-grid1" class="products"> -->
                            <?php
    							$i = 0;
    							$initial_product_query = $aw_school->get_products( get_the_ID(), $child, 1, AW_POST_LOAD, null, null  );
                                $remove_arr = array();
    						 ?>
                            <?php if ( $initial_product_query ) {
    							while ( $initial_product_query->have_posts() ) : $initial_product_query->the_post(); ?>
                            <?php $i++; ?>
                            <?php do_action( 'woocommerce_shop_loop' ); ?>


                            <!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
                            <?php wc_get_template_part( 'content', 'product' ); ?>
                            <?php $remove_arr[] = get_the_ID(); ?>
                            <!-- </div> -->
                            <?php endwhile; wp_reset_query(); ?>
                            <?php } ?>

                        <!-- </ul>
                    </div> -->
                </div>


            </div>
            <div class="clear"></div>
        </div>
        <div class="inner school-shop" style="padding-bottom: 20px;">
            <div class="content_holder">
                <div id="product-grid2" class="product-grid">

                    <?php $child = isset( $_GET['child'] ) ? $_GET['child'] : null; ?>
                        <!-- <div class="entry-content">
                            <ul id="school-product-grid2" class="products"> -->
                                <?php
                                        $i = 0;
                                        $secondary_product_query = $aw_school->get_products( get_the_ID(), $child, 1, 4, null, null, $remove_arr );
                                    ?>
                                <?php if ( $secondary_product_query ) {
                                        while ( $secondary_product_query->have_posts() ) : $secondary_product_query->the_post(); ?>
                                <?php $i++; ?>


                                <!-- <div class="product-unit school-product <?php if (!empty( $term_arr) ) echo implode( ' ', $term_arr ) ?>"> -->
                                <?php wc_get_template_part( 'content', 'product' ); ?>
                                <!-- </div> -->
                                <?php endwhile; wp_reset_query(); ?>
                                <?php } ?>

                            <!-- </ul>
                                    
                           
                        </div> -->
                    <?php do_action( 'woocommerce_shop_loop' ); ?>
                </div>
                <div id="aw-load-school-prod-next" data-school="<?php echo get_the_ID() ?>" data-child="<?php echo $child ?>" data-remove="<?php echo implode( ',', $remove_arr ) ?>" data-page="2"></div>
            </div>

            <!-- END OF IDEBARS -->
            <div class="clear"></div>
        </div>
        <?php 
            $sliders_str = get_post_meta( get_the_ID(), '_slider_group', true ); 
            if ( $sliders_str && $sliders_str != '' ) { ?>
                    <?php
                        $sliders = explode( ',', $sliders_str );
                        foreach ( $sliders as $slider  ) { 
                            echo '<div class="inner school-slider-holder">';
                            $type = get_post_meta( $slider, 'slider-type', true );
                            if ( $type == '' ) {
                                $type = 'image';
                            }
                            echo do_shortcode( '[aw-slider id="'.$slider.'" type="'.$type.'"]' );
                            echo '</div>';
                        }
                    ?>
            <?php }
        ?>
    </div>
<?php endif ?>
<?php 
    // if ( $parallax_template ) {
    //      $aw_template->load_template( 'parallax/parallax' )
    // }
?>
<?php do_action( 'khalsa_after_product_grid' ); ?>
<?php 
// get_footer();
?>
