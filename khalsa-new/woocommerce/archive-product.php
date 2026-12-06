<?php
/**
 * The Template for displaying product archives, including the main shop page which is a post type archive
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/archive-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.5.0
 */

defined( 'ABSPATH' ) || exit;

get_header('shop');

global $wp_query,$khalsa_svg,$aw_Woocommecer_extend,$aw_slider;
$cat = $wp_query->get_queried_object();
$color = isset( $_GET['color'] ) ? $_GET['color'] : null;


$plain_cat = $aw_Woocommecer_extend->plain;
$plain_id = $plain_cat->term_id;
$boy_cat = $aw_Woocommecer_extend->boy_cat;
$boy_id = $boy_cat->term_id;
$girl_cat = $aw_Woocommecer_extend->girl_cat;
$girl_id = $girl_cat->term_id;

// category id of accessories
$accessories_id = 1931;

if (isset($cat->term_id)) {
	$thumbnail_id = get_term_meta($cat->term_id, 'thumbnail_id', true);
	$image = wp_get_attachment_url($thumbnail_id);
	$term_name = $cat->name;

	$box_1_text = get_term_meta( $cat->term_id, '_box_1_text', true );
	$box_1_link = get_term_meta( $cat->term_id, '_box_1_link', true );
	$box_2_text = get_term_meta( $cat->term_id, '_box_2_text', true );
	$box_2_link = get_term_meta( $cat->term_id, '_box_2_link', true );


?>
<div class="category-inner">
    <div id="content" class="rigid-right-sidebar">
        <div id="content-inner">
            <div id="rigid_page_title" class="khalsa-category-page">
                <div class="inner fixed">
                    <div class="cat-banner">
                        <div data-jarallax data-type="scroll" data-speed="0.75" data-img-size="cover" class="jarallax cat-info skip-lazy" <?php if ( $image ) { ?> style="background-image: url( <?php echo esc_url( $image ) ?> )" <?php } ?>>
                            <?php if ( 0 == $cat->parent && $cat->term_id == $boy_id ) { ?>
                                <h2 class="product_title entry-title heading-title">Boys</h2>
                            <?php
                            //  $khalsa_svg->boy_logo();
                             ?>
                            <?php } else if ( 0 == $cat->parent && $cat->term_id == $girl_id  ) { ?>
                                <h2 class="product_title entry-title heading-title">Girls</h2>
                            <?php 
                                // $khalsa_svg->girl_logo();
                                
                            ?>
                            <?php } else if ( 0 == $cat->parent && $cat->term_id == $accessories_id ) { ?>
                                <h2 class="product_title entry-title heading-title">Accessories</h2>
                            <?php
                                //  $khalsa_svg->accessories_logo(); 
                            ?>
                            <?php }	else { ?>
                            <h2 class="product_title entry-title heading-title"><?php echo esc_attr( $term_name ); ?></h2>
                            <?php } ?>

                            <?php if ( ( $box_1_text && $box_1_link ) || ( $box_2_text && $box_2_link ) ): ?>
                            <div class="cat-box">
                                <?php if ( $box_1_text && $box_1_link ): ?>
                                <a href="<?php echo esc_url( $box_1_link ) ?>"><?php echo esc_attr( $box_1_text ) ?></a>
                                <?php endif ?>

                                <?php if ( $box_2_text && $box_2_link ): ?>
                                <a href="<?php echo esc_url( $box_2_link ) ?>"><?php echo esc_attr( $box_1_text ) ?></a>
                                <?php endif ?>
                            </div>
                            <?php endif ?>
                        </div>

                    </div>
                    <?php
    					$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false, 'child_of' => $cat->term_id ) );
    				?>
                </div>
            </div>


            <?php /* filter for category page */ ?>
            <!-- <div class="unique-cat-holder"> -->
            <?php do_action('khalsa_filter_bar'); ?>
                <!-- <div class="cat-filter-box">
                    <?php do_action('khalsa_before_cat_product_grid'); ?>
                        <div class="inner">
                            <div class="open-filter-holder">
                                <?php if ( $cat->term_id == $boy_id || $cat->term_id == $girl_id || $cat->term_id == $accessories_id ): ?>
                                    <a href="javascript:void(0)" id="aw-show-filter" class="reveal-menu-trigger" data-target="cat-filter-menu"><?php _e( 'Show Filters', AW_TEXTDOMAIN ) ?></a>
                                <?php else: ?>
                                    <a href="javascript:void(0)" id="aw-show-filter" class="reveal-menu-trigger" data-target="cat-filter-menu"><?php _e( 'Show Filters', AW_TEXTDOMAIN ) ?></a>
                                <?php endif ?>
                                
                            </div>
                        </div>
                    </div> -->
                <!-- <div class="fixed-filter-box">
                    <?php do_action('khalsa_before_cat_product_grid'); ?>
                    <div class="inner">
                        <div class="open-filter-holder">
                            <?php if ( $cat->term_id == $boy_id || $cat->term_id == $girl_id || $cat->term_id == $accessories_id ): ?>
                                <a href="javascript:void(0)" id="aw-show-filter" class="reveal-menu-trigger" data-target="cat-filter-menu"><?php _e( 'Show Filters', AW_TEXTDOMAIN ) ?></a>
                            <?php else: ?>
                                <a href="javascript:void(0)" id="aw-show-filter" class="reveal-menu-trigger" data-target="cat-filter-menu"><?php _e( 'Show Filters', AW_TEXTDOMAIN ) ?></a>
                            <?php endif ?>
                            
                        </div>
                    </div>
                </div> -->
                <?php
    	}
	/**
	 * Hook: woocommerce_before_main_content.
	 *
	 * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
	 * @hooked woocommerce_breadcrumb - 20 - removed
	 * @hooked WC_Structured_Data::generate_website_data() - 30
	 */
	// do_action('woocommerce_before_main_content');
	?>

    <?php $exclude_array = $aw_Woocommecer_extend->exclude_array; ?>

    <?php if (isset($cat->term_id)) : ?>

    <div class="inner">
        <div id="main" class="khalsa-shop-grid fixed box box-common">

            <div class="content_holder">
                <div id="prod-grid" class="product-grid 322">
                    <?php
						/**
						 * Hook: woocommerce_archive_description.
						 *
						 * @hooked woocommerce_taxonomy_archive_description - 10
						 * @hooked woocommerce_product_archive_description - 10
						 */
						do_action('woocommerce_archive_description');

						$per_page = 12;
                        // 1929 is sale
                        // var_dump( $cat )

						 // If on a product taxonomy archive (category or tag)
                        if ( $cat->term_id ==  1929 ) {
                            $args = array(
                                'post_type' => 'product',
                                'posts_per_page' => $per_page,
                                'paged' => get_query_var( 'paged' ),
                                // 'include_children ' => false,
                            );
                        } else {
    						$args = array(
    							'post_type' => 'product',
    							'posts_per_page' => $per_page,
    							'paged' => get_query_var( 'paged' ),
                                'tax_query'=> array(
                                    'relation' => 'AND',
                                    array(
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'id',
                                        'terms'    => array( $plain_id ), 
                                        // 'operator'        => 'IN',
                                    ),
                                )
    						);
                        }

						
						if ( $cat ) {
							$args['tax_query'][] = array(
                                'taxonomy' => 'product_cat',
                                'field'    => 'id',
                                'terms'    => array( $cat->term_id ),
                                'include_children' => false,
                                // 'operator'        => 'IN',
							);
						}

                 

                        // $args['tax_query'][] = array(
                        //     array (
                        //         'taxonomy' => 'product_cat',
                        //         'field'    => 'id',
                        //         'terms'    => (1891),
                        //         'include_children' => false,
                        //         'operator'        => 'IN',
                        //     )
                        // );

                        

                        $cat_ids = isset( $_GET['cat_ids'] ) ? $_GET['cat_ids'] : null;


                        if ( $cat_ids && $cat_ids!='' ) {
                            $cat_ids_arr = explode( ',' , $cat_ids );


                            if( count( $cat_ids_arr ) > 0 ) {
                                foreach( $cat_ids_arr as $key => $id ) {
                                    if( $id == $cat->term_id ) {
                                        unset( $cat_ids_arr[$key] );
                                    }
                                }
                            }

                            if( $cat->term_id != $boy_id && $cat->term_id != $girl_id ) {
                                if( in_array($boy_id,$cat_ids_arr) && in_array($girl_id,$cat_ids_arr)  ) {
                                    $key_boy = array_search( $boy_id, $cat_ids_arr);
                                    // unset( $cat_ids_arr[$key_boy] );

                                    $key_girl = array_search( $girl_id, $cat_ids_arr);
                                    // unset( $cat_ids_arr[$key_girl] );
                                }
                            }

                            // $cat_ids_arr = array_unique('intval', $cat_ids_arr);

                            $cat_ids_arr = array_unique($cat_ids_arr);


                            if( $cat->term_id != $boy_id && $cat->term_id != $girl_id ) {
                                $args['tax_query'][] = array(
                                    array (
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'id',
                                        'terms'    => ($cat_ids_arr),
                                        'include_children' => false,
                                        'operator'        => 'AND',
                                    )
                                );

                            } else {
                                $args['tax_query'][] = array(
                                    array (
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'id',
                                        'terms'    => ($cat_ids_arr),
                                        'include_children' => false,
                                        'operator'        => 'IN',
                                    )
                                );

                            }
                            
                            



                            // var_dump( $cat_ids_arr );

                            $exclude_cat = [];
                            if( $cat->term_id != $boy_id && $cat->term_id != $girl_id ) {
                                if( count($cat_ids_arr) == 2 && in_array($boy_id,$cat_ids_arr) && in_array($girl_id,$cat_ids_arr) ) {
                                    $exclude_cat = [];
                                } else if( ( count($cat_ids_arr) == 1 && in_array($boy_id,$cat_ids_arr) ) || ( count($cat_ids_arr) == 1 && in_array($girl_id,$cat_ids_arr) ) ) {
                                    $exclude_cat = [];
                                } else {
                                    if( !empty( $wp_query->cat_list['cat'] ) && $wp_query->cat_list['depth'] == 0 ) {
                                        foreach( $wp_query->cat_list['cat'] as $key => $excl_cat ) {
                                            if( !in_array( $key, $cat_ids_arr ) ) {
                                                $exclude_cat[] = $key;
                                            }
                                        }
                                    }
                                }
                            } else {
                                if( !empty( $wp_query->cat_list['cat'] ) && $wp_query->cat_list['depth'] == 0 ) {
                                    foreach( $wp_query->cat_list['cat'] as $key => $excl_cat ) {
                                        if( !in_array( $key, $cat_ids_arr ) ) {
                                            $exclude_cat[] = $key;
                                        }
                                    }
                                }

                            }

                            // $args['tax_query'][] = array(
                            //     array (
                            //         'taxonomy' => 'product_cat',
                            //         'field'    => 'term_id',
                            //         'terms'    => ( $exclude_cat ),
                            //         'include_children' => false,
                            //         'operator'        => 'NOT IN',
                            //     )
                            // );

                        }


                        $subcat_ids = isset( $_GET['subcat_ids'] ) ? $_GET['subcat_ids'] : null;

                        if ( $subcat_ids && $subcat_ids!='' ) {
                            $subcat_ids_arr = explode( ',' , $subcat_ids );
                            $args['tax_query'][] = array(
                                array (
                                    'taxonomy' => 'product_cat',
                                    'field'    => 'id',
                                    'terms'    => $subcat_ids_arr,
                                    'include_children' => false,
                                    'operator'        => 'IN',
                                )
                            );

                            $exclude_sub = [];

                            if( !empty( $wp_query->sub_list ) ) {
                                foreach( $wp_query->sub_list as $key => $excl_sub ) {
                                    if( !in_array( $key, $subcat_ids_arr ) ) {
                                        $exclude_sub[] = $key;
                                    }
                                }

                                $args['tax_query'][] = array(
                                    array (
                                        'taxonomy' => 'product_cat',
                                        'field'    => 'id',
                                        'terms'    => $exclude_sub,
                                        'include_children' => false,
                                        'operator'        => 'NOT IN',
                                    )
                                );
                            }
                        }


						$color = isset( $_GET['color'] ) ? $_GET['color'] : null;
						if ( $color && $color!='' ) {
							$color_arr = array_map( 'inval', explode( ',' , $color ) );
							$args['tax_query'][] = array(
                                array (
                                    'taxonomy' => 'pa_colour',
                                    'field'    => 'id',
                                    'terms'    => $color_arr,
                                    'include_children' => false,
                                    'operator'        => 'AND',
                                )
							);

                            // $exclude_attr = [];
                            // if( !empty( $wp_query->attribute_list ) ) {
                            //     foreach( $wp_query->attribute_list as $key => $excl_attr ) {
                            //         if( !in_array( $key, $color_arr ) ) {
                            //             $exclude_sub[] = $key;
                            //         }
                            //     }

                            //     $args['tax_query'][] = array(
                            //         array (
                            //             'taxonomy' => 'pa_colour',
                            //             'field'    => 'term_id',
                            //             'terms'    => $exclude_attr,
                            //             'include_children' => false,
                            //             'operator'        => 'NOT IN',
                            //         )
                            //     );
                            // }
						}

                       

						$products = new WP_Query( $args );

                        // var_dump( $products );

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
							$max_num_page = $products->max_num_pages;
							$total_products = $products->found_posts;
								?>
                    <div class="load-more">
                        <?php if ( $total_products <= $per_page ) { ?>
                        <div class="view">
                            You've viewed <?php echo $total_products ?> of <?php echo $total_products ?> products
                            <div class="width-bar">
                                <div class="bar" style="width: 100%"></div>
                            </div>
                        </div>
                        <?php } else { ?>
                        <div class="view">
                            <?php $percent = $per_page / $total_products * 100;  ?>
                            You've viewed <?php echo $per_page ?> of <?php echo $total_products ?> products
                            <div class="width-bar">
                                <div class="bar" style="width: <?php echo $percent ?>%"></div>
                            </div>
                        </div>
                        <?php } ?>
                        <?php if ( $max_num_page > 1 ) { ?>
                        <a href="javascript:void(0)" class="aw-load-more button" <?php if ( $cat_ids ) echo 'data-ids="'.$cat_ids.'"'; ?> <?php if ( $color ) echo 'data-color="'.$color.'"'; ?> data-cat="<?php echo $cat->term_id ?>" data-page="2"><?php _e( 'Load More', AW_TEXTDOMAIN ); ?></a>
                        <?php } ?>
                    </div>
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
    </div>

    <?php
/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
 */
?>
    <?php else: ?>
    <div id="content">
        <div id="content-inner">
        <div class="inner" style="padding-top: 50px;padding-bottom: 50px;">
            <div id="main" class="fixed box box-common">
                <div class="content_holder">
                    <div id="shop-section" class="vc_row wpb_row vc_row-fluid khalsa-fadeInUp">
                        <div class="wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp wpb_column vc_column_container vc_col-sm-12 wpb_start_animation animated">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                        <div class="wpb_wrapper">
                                            <div class="home-parallax-box height-500">
                                                <a href="<?php echo site_url(); ?>/school/">
                                                    <div data-jarallax="" data-type="scroll" data-speed="0.925" data-img-size="cover" class="jarallax row align-items-center justify-content-center skip-lazy" style="background-image: none;" data-jarallax-original-styles="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2020/05/khalsa-school-scaled.jpg');">
                                                        <div class="content-parallax">
                                                            <div class="p-row"><h4>FIND YOUR SCHOOL</h4></div>
                                                            <div class="p-row"><button type="button" style="width:240px!important" class="btn btn-primary khalsa-cta-button">Search and Shop</button></div>
                                                        </div>
                                                        <div id="jarallax-container-0" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: -100;">
                                                            <div style="background-position: 50% 50%; background-size: cover; background-repeat: no-repeat; background-image: url(&quot;<?php echo site_url(); ?>/wp-content/uploads/2020/05/khalsa-school-scaled.jpg&quot;); position: absolute; top: 0px; left: 0px; width: 100%; height: 492.725px; overflow: hidden; pointer-events: none; margin-top: -44.8625px; transform: translate3d(0px, 70.5324px, 0px);"></div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="vc_empty_space" style="height: 100px"><span class="vc_empty_space_inner"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="vc_row wpb_row vc_row-fluid">
                        <div class="khalsa-home-box wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp wpb_column vc_column_container vc_col-sm-6 wpb_start_animation animated">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                        <div class="wpb_wrapper">
                                            <div class="home-parallax-box height-512">
                                                <a href="<?php echo site_url(); ?>/product-category/boys">
                                                    <div data-jarallax="" data-type="scroll" data-speed="0.925" data-img-size="cover" class="jarallax row align-items-center justify-content-center skip-lazy" style="background-image: none;" data-jarallax-original-styles="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Generic-Boy.jpg');">
                                                        <div class="content-parallax">
                                                            <div class="p-row"><h4>SHOP BOYS PLAIN UNIFORMS</h4></div>
                                                            <div class="p-row"><button type="button" class="btn btn-primary khalsa-cta-button">Shop</button></div>
                                                        </div>
                                                        <div id="jarallax-container-1" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: -100;">
                                                            <div style="background-position: 50% 50%; background-size: cover; background-repeat: no-repeat; background-image: url(&quot;<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Generic-Boy.jpg&quot;); position: absolute; top: 0px; left: 0px; width: 100%; height: 503.825px; overflow: hidden; pointer-events: none; margin-top: -50.4125px; transform: translate3d(0px, 66.4074px, 0px);"></div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="khalsa-home-box wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp wpb_column vc_column_container vc_col-sm-6 wpb_start_animation animated" id="right-banner-animation">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                        <div class="wpb_wrapper">
                                            <div class="home-parallax-box height-512">
                                                <a href="<?php echo site_url(); ?>/product-category/girls/">
                                                    <div data-jarallax="" data-type="scroll" data-speed="0.925" data-img-size="cover" class="jarallax row align-items-center justify-content-center skip-lazy" style="background-image: none;" data-jarallax-original-styles="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Generic-Girl.jpg');">
                                                        <div class="content-parallax">
                                                            <div class="p-row"><h4>SHOP GIRLS PLAIN UNIFORMS</h4></div>
                                                            <div class="p-row"><button type="button" class="btn btn-primary khalsa-cta-button">Shop</button></div>
                                                        </div>
                                                        <div id="jarallax-container-2" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: -100;">
                                                            <div style="background-position: 50% 50%; background-size: cover; background-repeat: no-repeat; background-image: url(&quot;<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Generic-Girl.jpg&quot;); position: absolute; top: 0px; left: 0px; width: 100%; height: 503.825px; overflow: hidden; pointer-events: none; margin-top: -50.4125px; transform: translate3d(0px, 66.4074px, 0px);"></div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div data-vc-full-width="true" data-vc-full-width-init="true" data-vc-stretch-content="true" class="vc_row wpb_row vc_row-fluid khalsa-row-full vc_row-no-padding" style="position: relative; left: -338.5px; box-sizing: border-box; width: 1927px;">
                        <div class="wpb_column vc_column_container vc_col-sm-12">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="vc_separator wpb_content_element vc_separator_align_center vc_sep_width_100 vc_sep_pos_align_center vc_separator_no_text vc_sep_color_grey  expand-animation"><span class="vc_sep_holder vc_sep_holder_l"><span class="vc_sep_line"></span></span><span class="vc_sep_holder vc_sep_holder_r"><span class="vc_sep_line"></span></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="vc_row wpb_row vc_row-fluid">
                        <div class="wpb_column vc_column_container vc_col-sm-12">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="vc_empty_space" style="height: 100px"><span class="vc_empty_space_inner"></span></div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="vc_row wpb_row vc_row-fluid">
                        <div class="wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp wpb_column vc_column_container vc_col-sm-6 wpb_start_animation animated">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                        <div class="wpb_wrapper">
                                            <div class="home-parallax-box height-278">
                                                <a href="<?php echo site_url(); ?>/product-category/sportswear/">
                                                    <div data-jarallax="" data-type="scroll" data-speed="0.925" data-img-size="cover" class="jarallax row align-items-center justify-content-center skip-lazy" style="background-image: none;" data-jarallax-original-styles="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Sportswear-scaled.jpg');">
                                                        <div class="content-parallax">
                                                            <div class="p-row"><h4>PLAIN SPORTSWEAR</h4></div>
                                                            <div class="p-row"><button type="button" class="btn btn-primary khalsa-cta-button">Shop</button></div>
                                                        </div>
                                                        <div id="jarallax-container-3" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: -100;">
                                                            <div style="background-position: 50% 50%; background-size: cover; background-repeat: no-repeat; background-image: url(&quot;<?php echo site_url(); ?>/wp-content/uploads/2020/05/Khalsa-Sportswear-scaled.jpg&quot;); position: absolute; top: 0px; left: 0px; width: 100%; height: 287.375px; overflow: hidden; pointer-events: none; margin-top: 57.8125px; transform: translate3d(0px, -83.3676px, 0px);"></div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="wpb_animate_when_almost_visible wpb_fadeInUp fadeInUp wpb_column vc_column_container vc_col-sm-6 wpb_start_animation animated" id="right-banner-animation">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper">
                                    <div class="wpb_raw_code wpb_content_element wpb_raw_html">
                                        <div class="wpb_wrapper">
                                            <div class="home-parallax-box height-278">
                                                <a href="<?php echo site_url(); ?>/product-category/footwear/">
                                                    <div data-jarallax="" data-type="scroll" data-speed="0.925" data-img-size="cover" class="jarallax row align-items-center justify-content-center skip-lazy" style="background-image: none;" data-jarallax-original-styles="background-image: url('<?php echo site_url(); ?>/wp-content/uploads/2020/03/New-school-enquiries.jpg');">
                                                        <div class="content-parallax">
                                                            <div class="p-row"><h4>FOOTWEAR</h4></div>
                                                            <div class="p-row"><button type="button" class="btn btn-primary khalsa-cta-button">Contact us</button></div>
                                                        </div>
                                                        <div id="jarallax-container-4" style="position: absolute; top: 0px; left: 0px; width: 100%; height: 100%; overflow: hidden; pointer-events: none; z-index: -100;">
                                                            <div style="background-position: 50% 50%; background-size: cover; background-repeat: no-repeat; background-image: url(&quot;<?php echo site_url(); ?>/wp-content/uploads/2020/03/New-school-enquiries.jpg&quot;); position: absolute; top: 0px; left: 0px; width: 100%; height: 287.375px; overflow: hidden; pointer-events: none; margin-top: 57.8125px; transform: translate3d(0px, -83.3676px, 0px);"></div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>


                    <div class="vc_row wpb_row vc_row-fluid khalsa-row-full">
                        <div class="wpb_column vc_column_container vc_col-sm-12">
                            <div class="vc_column-inner">
                                <div class="wpb_wrapper"></div>
                            </div>
                        </div>
                    </div>
                    <?php echo do_shortcode('[vc_row el_class="khalsa-row-full"][vc_column][/vc_column][/vc_row][vc_row full_width="stretch_row_content_no_spaces" el_class="khalsa-row-full"][vc_column][vc_separator css_animation="none" el_class="expand-animation"][/vc_column][/vc_row][vc_row el_class="khalsa-row-full"][vc_column][vc_column_text][aw-slider id="86" type="image"][/vc_column_text][/vc_column][/vc_row][vc_row full_width="stretch_row_content_no_spaces" el_class="khalsa-row-full"][vc_column][vc_separator el_class="expand-animation"][/vc_column][/vc_row][vc_row el_class="khalsa-row-full"][vc_column][vc_column_text][aw-slider id="86" type="image"][/vc_column_text][/vc_column][/vc_row][vc_row][vc_column][/vc_column][/vc_row]') ?>
                </div>
            </div>
        </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<?php
do_action('woocommerce_after_main_content');

get_footer('shop');
