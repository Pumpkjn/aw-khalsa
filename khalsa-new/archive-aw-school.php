<?php
/**
* Template Name: School Page
*
* 
* 
* 
*/
get_header();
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

// Sidebar position
$rigid_sidebar_classes[] =  apply_filters('rigid_left_sidebar_position_class', '');
?>
<?php if ($rigid_has_offcanvas_sidebar): ?>
<?php get_sidebar('offcanvas'); ?>
<?php endif; ?>
<div id="content" <?php if (!empty($rigid_sidebar_classes)) echo 'class="' . esc_attr(implode(' ', $rigid_sidebar_classes)) . '"'; ?>>
	<div id="content-inner">

    <div class="inner school-inner">
        <!-- CONTENT WRAPPER -->
        <div id="main" class="fixed box box-common">
            <div class="content_holder">
                <p id="searchLabel">Search for your school</p>
                <input type="text" id="glossary-school-search" name="" placeholder="Start typing the school's name you are looking for">
                <?php
					$schools = $aw_school->get_schools();
					$schools_arr = $aw_school->prepare_school_glossary( $schools );
					$filters = array( 
						'A' => array(), 
						'B' => array(), 
						'C' => array(), 
						'D'=> array(), 
						'E' => array(), 
						'F' => array(), 
						'G' => array(), 
						'H' => array(),
						'I' => array(),
                        'J' => array(),
						'K' => array(),
						'L' => array(),
						'M' => array(),
						'N' => array(),
						'O' => array(),
						'P' => array(),
						'Q' => array(),
						'R' => array(),
						'S' => array(),
						'T' => array(),
						'U' => array(),
						'V' => array(),
						'W' => array(),
						'X' => array(),
						'Y' => array(),
						'Z' => array(),
					);

					if ( !empty( $schools_arr ) ) {
						foreach ( $schools_arr as $key => $value) {

							$filters[ $key ] = $value;
						}
					}
				?>
                <?php if (count($filters) > 0): ?>
                <div class="rigid-portfolio-categories school-glossary">
                    <p id="searchLabel">Alternatively click on the first letter of your school's name</p>
                    <ul class="button-group" data-filter-group="glossary">
                        <?php 
								$glossary = isset( $_GET['glossary'] ) ? $_GET['glossary'] :'';
								if ( $glossary == '' ) {
									$glossary = null;
								}
							?>
                        <?php foreach ( $filters as $key => $filter ): ?>
                        <li class="<?php if ( !empty($filter) ) echo 'has-school';?> "><a class="<?php if ( $glossary == $key ) echo 'is-checked';?>" data-glossary="<?php echo esc_attr( $key ); ?>" data-filter=".<?php echo esc_attr( $key ); ?>" href="#"><?php echo esc_attr( $key ) ?></a></li>
                        <?php endforeach; ?>
                        <li id="school-reset" class="has-school" style="margin-left: 10px;"><a style="width: 95px;position: relative;border-radius: 40px;" class="isotop-refresh <?php if ( !$glossary || $glossary == '' ) echo 'is-checked';?>" href="#"><span style="">Reset</span></a></li>
                    </ul>
                    <hr style="width: 100%; background-color:#B9B9B9;" />
                </div>
                <?php endif; ?>

                <div id="school-list" class="portfolios">

                    <?php foreach ( $schools_arr as $key => $value ) : ?>
                    <div class="closed portfolio-unit all glossary <?php echo esc_attr( $key ) ?>" data-glos="<?php echo esc_attr( $key ) ?>">
                        <div class="glossary-flag">
                            <label><?php echo esc_attr( $key ) ?></label>
                        </div>
                        <ul class="school-glossary-list">
                            <?php foreach ($value as $school_id ): ?>
                            <li class="school-unit" data-title="<?php echo get_the_title($school_id); ?>">
                                <div class="school-unit-holder">
                                    <div class="port-unit-image-holder">
                                        <a title="<?php esc_attr_e('View project', 'rigid') ?>" href="<?php echo esc_url(get_the_permalink($school_id)); ?>" class="school-link">
                                            <?php if (has_post_thumbnail($school_id)): ?>
                                            <?php echo get_the_post_thumbnail($school_id, 'school-logo'); ?>
                                            <?php else: ?>
                                            <img src="<?php echo esc_attr(RIGID_IMAGES_PATH . 'cat_not_found.png') ?>" />
                                            <?php endif; ?>
                                        </a>
                                    </div>
                                    <div class="school-unit-info">
                                        <a title="<?php esc_attr_e('View project', 'rigid') ?>" href="<?php echo esc_url(get_the_permalink($school_id)); ?>" class="school-link">
                                            <h4><?php echo esc_html(get_the_title($school_id)); ?></h4>
                                        </a>
                                    </div>
                                </div>
                            </li>
                            <?php endforeach ?>
                        </ul>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php if (empty( $schools ) ): ?>
                <p><?php esc_html_e('No schools found. Sorry!', 'rigid'); ?></p>
                <?php endif; ?>
            </div>
        </div>
        <!-- END OF CONTENT WRAPPER -->
    </div>
    </div>
</div>
<?php 
get_footer();
?>
