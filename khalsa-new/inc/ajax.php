<?php
/* Eskimo Migration */
if( ! function_exists('aw_ajax_import_sizing_guide') ) {
	function aw_ajax_import_sizing_guide(){
		global $aw_manufacturer;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-sizing-guide' == $action ) {

			// $aw_manufacturer->_delete_size_guide();

			// import size
			$size_path = AW_STS_DIR . '/sizing/manufactures/';
			$guides = scandir( $size_path );
			$charts = $aw_manufacturer->_prepare_chart( $size_path, $guides );
			$aw_manufacturer->_import_size_guide( $charts );
		}

		die(0);
	}
	// add_action( 'wp_ajax_aw-import-sizing-guide', 'aw_ajax_import_sizing_guide' );
	// add_action( 'wp_ajax_nopriv_aw-import-sizing-guide', 'aw_ajax_import_sizing_guide' );
}


if( ! function_exists('aw_ajax_import_eskimo_product_fix') ) {
	function aw_ajax_import_eskimo_product_fix(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-pd-fix' == $action ) {
			$identifiers = isset( $_POST['identifiers'] ) ? $_POST['identifiers'] : null;
			if ( $identifiers ) {
				$aw_eskimo->fix_product( $identifiers );
			}
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-pd-fix', 'aw_ajax_import_eskimo_product_fix' );
}

if( ! function_exists('aw_ajax_import_eskimo_school_fix') ) {
	function aw_ajax_import_eskimo_school_fix(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_REQUEST['action'] ) ? $_REQUEST['action'] : null;
		// var_dump( 'test' );
		// die();
		if ( $action && 'aw-import-eskimo-sc-fix' == $action ) {
			$aw_eskimo->school_fix();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-sc-fix', 'aw_ajax_import_eskimo_school_fix' );
}

if( ! function_exists('aw_ajax_import_eskimo_school_update') ) {
	function aw_ajax_import_eskimo_school_update(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-sc-update' == $action ) {
			$aw_eskimo->taxonomy_update();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-sc-update', 'aw_ajax_import_eskimo_school_update' );
}

if( ! function_exists('aw_ajax_import_eskimo_category') ) {
	function aw_ajax_import_eskimo_category(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-category' == $action ) {
			$aw_eskimo->import_taxonomy();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-category', 'aw_ajax_import_eskimo_category' );
}

if( ! function_exists('aw_ajax_import_eskimo_product_full') ) {
	function aw_ajax_import_eskimo_product_full(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-product-full' == $action ) {
			$aw_eskimo->import_products( 'full' );
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-product-full', 'aw_ajax_import_eskimo_product_full' );
}

if( ! function_exists('aw_ajax_import_eskimo_product') ) {
	function aw_ajax_import_eskimo_product(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-product' == $action ) {
			$aw_eskimo->import_products( 'part' );
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-product', 'aw_ajax_import_eskimo_product' );
}

if( ! function_exists('aw_ajax_update_eskimo_product') ) {
	function aw_ajax_update_eskimo_product(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-update-eskimo-product' == $action ) {
			$aw_eskimo->update_products();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-update-eskimo-product', 'aw_ajax_update_eskimo_product' );
}

if( ! function_exists('aw_ajax_import_eskimo_image') ) {
	function aw_ajax_import_eskimo_image(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_eskimo,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-eskimo-image' == $action ) {
			$aw_eskimo->import_images();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-import-eskimo-image', 'aw_ajax_import_eskimo_image' );
}




/* GET category */
if( ! function_exists('aw_import_get_product_by_category') ) {
	function aw_import_get_product_by_category(){
		global $aw_template,$wp_query;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-import-get-product-by-category' == $action ) {
			$category = isset( $_POST['category'] ) ? $_POST['category'] : null;
			if ( $category ) {
				$result = array();
				$wp_query->khalsa_product_category = $category;
				echo $aw_template->load_template( 'ajax-shop' );
			}
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-import-get-product-by-category', 'aw_import_get_product_by_category' );
	add_action( 'wp_ajax_nopriv_aw-import-get-product-by-category', 'aw_import_get_product_by_category' );
}

/* GET product for school page */
if( ! function_exists('aw_get_product_for_school') ) {
	function aw_get_product_for_school(){
		global $aw_template,$wp_query;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-get-product-for-school' == $action ) {
			$schoolID = isset( $_POST['schoolID'] ) ? $_POST['schoolID'] : null;
			$gender = isset( $_POST['gender'] ) ? $_POST['gender'] : null;
			$cat = isset( $_POST['cat'] ) ? $_POST['cat'] : null;
			$wp_query->school_ID = $schoolID;
			$wp_query->school_gender_filter = $gender;
			$wp_query->school_cat_filter = $cat;
			echo $aw_template->load_template( 'ajax/school-template' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-get-product-for-school', 'aw_get_product_for_school' );
	add_action( 'wp_ajax_nopriv_aw-get-product-for-school', 'aw_get_product_for_school' );
}

/* GET product for shop page */
if( ! function_exists('aw_get_products_by_filter') ) {
	function aw_get_products_by_filter(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-get-products-by-filter' == $action ) {
			$color = isset( $_POST['color'] ) ? $_POST['color'] : null;
			$cat = isset( $_POST['cat'] ) ? $_POST['cat'] : null;
			$subcats = isset( $_POST['subcats'] ) ? $_POST['subcats'] : null;
			$currentcat = isset( $_POST['currentcat'] ) ? $_POST['currentcat'] : null;
			$wp_query->cur_cat = $currentcat;
			$wp_query->cat_filter = $cat;
			$wp_query->sub_filter = $subcats;
			$wp_query->color_filter = $color;
			echo $aw_template->load_template( 'ajax/cat-template' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-get-products-by-filter', 'aw_get_products_by_filter' );
	add_action( 'wp_ajax_nopriv_aw-get-products-by-filter', 'aw_get_products_by_filter' );
}

if( ! function_exists('aw_load_more_product') ) {
	function aw_load_more_product(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-load-more-product' == $action ) {
			$page = isset( $_POST['page'] ) ? $_POST['page'] : null;
			$cat = isset( $_POST['cat'] ) ? $_POST['cat'] : null;
			$cat_ids = isset( $_POST['cat_ids'] ) ? $_POST['cat_ids'] : null;
			$color = isset( $_POST['color'] ) ? $_POST['color'] : null;
			$subcats = isset( $_POST['subcats'] ) ? $_POST['subcats'] : null;
			$wp_query->cat_page = $page;
			$wp_query->cat_term = $cat;
			$wp_query->cat_filter = $cat_ids;
			$wp_query->color_filter = $color;
			$wp_query->sub_filter = $subcats;
			echo $aw_template->load_template( 'ajax/cat-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-load-more-product', 'aw_load_more_product' );
	add_action( 'wp_ajax_nopriv_aw-load-more-product', 'aw_load_more_product' );
}

/* Get Product Page Title */
if( ! function_exists('aw_get_products_page_title') ) {
	function aw_get_products_page_title(){
		global $wp_query,$aw_template,$aw_Woocommecer_extend;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-get-product-page-title' == $action ) {
			$colors = isset( $_POST['colors'] ) ? $_POST['colors'] : null;
			$cats = isset( $_POST['cats'] ) ? $_POST['cats'] : null;
			$currentcat = isset( $_POST['currentcat'] ) ? $_POST['currentcat'] : null;
			$title = $aw_Woocommecer_extend->get_page_title( $cats );
			wp_send_json_success($title);
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-get-product-page-title', 'aw_get_products_page_title' );
	add_action( 'wp_ajax_nopriv_aw-get-product-page-title', 'aw_get_products_page_title' );
}
/* Get Product Filter Bar */
if( ! function_exists('aw_get_products_filter_bar') ) {
	function aw_get_products_filter_bar(){
		global $wp_query,$aw_template,$aw_Woocommecer_extend;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-get-product-filter-bar' == $action ) {
			$colors = isset( $_POST['colors'] ) ? $_POST['colors'] : null;
			$cats = isset( $_POST['cats'] ) ? $_POST['cats'] : null;
			$subcats = isset( $_POST['subcats'] ) ? $_POST['subcats'] : null;
			$currentcat = isset( $_POST['currentcat'] ) ? $_POST['currentcat'] : null;
			$genders = isset( $_POST['genders'] ) ? $_POST['genders'] : null;
			$res = $aw_Woocommecer_extend->get_filter_bar( $genders, $cats, $subcats, $currentcat, $colors );
			$wp_query->filter_data = $res;
			echo $aw_template->load_template( 'ajax/filter-bar' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-get-product-filter-bar', 'aw_get_products_filter_bar' );
	add_action( 'wp_ajax_nopriv_aw-get-product-filter-bar', 'aw_get_products_filter_bar' );
}
/* Manufacturer size guide */
/* Create new type */
if( ! function_exists('aw_create_sizing_guide') ) {
	function aw_create_sizing_guide(){
		if ( ! current_user_can( 'edit_post', absint( $_POST['postID'] ?? 0 ) ) ) {
			wp_die( -1, 403 );
		}

		global $aw_manufacturer;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-create-sizing-guide' == $action ) {
			$type = isset( $_POST['type'] ) ? $_POST['type'] : null;
			if ( $type ) {
				global $aw_manufacturer;
				$type = $aw_manufacturer->_create_new_type( $type );
				$postID = isset( $_POST['postID'] ) ? $_POST['postID'] : null;
				add_post_meta( $postID, '_product_type', $type, false );
			}
			
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-create-sizing-guide', 'aw_create_sizing_guide' );
}

if( ! function_exists('aw_save_sizing_guide') ) {
	function aw_save_sizing_guide(){
		if ( ! current_user_can( 'edit_post', absint( $_POST['guideID'] ?? 0 ) ) ) {
			wp_die( -1, 403 );
		}

		global $aw_manufacturer;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-save-sizing-guide' == $action ) {
			$guideID = isset( $_POST['guideID'] ) ? $_POST['guideID'] : null;
			$display_name = isset( $_POST['display_name'] ) ? $_POST['display_name'] : null;
			$imgURL = isset( $_POST['imgURL'] ) ? $_POST['imgURL'] : null;
			$htm = isset( $_POST['htm'] ) ? $_POST['htm'] : null;
			$chart = isset( $_POST['chart'] ) ? $_POST['chart'] : null;
			$carring = isset( $_POST['carring'] ) ? $_POST['carring'] : null;
			if ( $guideID ) {
				update_post_meta( $guideID, '_eskimo_cat', $display_name );
				update_post_meta( $guideID, '_imgURL', $imgURL );
				update_post_meta( $guideID, '_htm', $htm );
				update_post_meta( $guideID, '_chart', $chart );
				update_post_meta( $guideID, '_carring_icons', $carring );
			}
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-save-sizing-guide', 'aw_save_sizing_guide' );
}

if( ! function_exists('aw_delete_sizing_guide') ) {
	function aw_delete_sizing_guide(){
		if ( ! current_user_can( 'delete_post', absint( $_POST['guideID'] ?? 0 ) ) || ! current_user_can( 'edit_post', absint( $_POST['manufacturerID'] ?? 0 ) ) ) {
			wp_die( -1, 403 );
		}

		global $aw_manufacturer;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-delete-sizing-guide' == $action ) {
			$guideID = isset( $_POST['guideID'] ) ? $_POST['guideID'] : null;
			$manufacturerID = isset( $_POST['manufacturerID'] ) ? $_POST['manufacturerID'] : null;
			
			if ( $guideID ) {
				wp_delete_post( $guideID );
				delete_post_meta( $manufacturerID, '_product_type', $guideID );
			}
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-delete-sizing-guide', 'aw_delete_sizing_guide' );
}

/* Search products */
if( ! function_exists('aw_search_products') ) {
	function aw_search_products(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-search-products' == $action ) {
			$search = isset( $_POST['search'] ) ? $_POST['search'] : null;
			$wp_query->paged = 1;
			$wp_query->search = $search;
			echo $aw_template->load_template( 'ajax/search-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-search-products', 'aw_search_products' );
	add_action( 'wp_ajax_nopriv_aw-search-products', 'aw_search_products' );
}

if( ! function_exists('aw_search_load_more_products') ) {
	function aw_search_load_more_products(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-search-load-more-products' == $action ) {
			$search = isset( $_POST['search'] ) ? $_POST['search'] : null;
			$paged = isset( $_POST['paged'] ) ? $_POST['paged'] : null;
			$wp_query->paged = $paged;
			$wp_query->search = $search;
			echo $aw_template->load_template( 'ajax/search-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-search-load-more-products', 'aw_search_load_more_products' );
	add_action( 'wp_ajax_nopriv_aw-search-load-more-products', 'aw_search_load_more_products' );
}

if( ! function_exists('aw_mobile_search_products') ) {
	function aw_mobile_search_products(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-mobile-search-products' == $action ) {
			$search = isset( $_POST['search'] ) ? $_POST['search'] : null;
			$wp_query->paged = 1;
			$wp_query->search = $search;
			echo $aw_template->load_template( 'ajax/mobile-search-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-mobile-search-products', 'aw_mobile_search_products' );
	add_action( 'wp_ajax_nopriv_aw-mobile-search-products', 'aw_mobile_search_products' );
}

if( ! function_exists('aw_mobile_search_load_more_products') ) {
	function aw_mobile_search_load_more_products(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-mobile-search-load-more-products' == $action ) {
			$search = isset( $_POST['search'] ) ? $_POST['search'] : null;
			$paged = isset( $_POST['paged'] ) ? $_POST['paged'] : null;
			$wp_query->paged = $paged;
			$wp_query->search = $search;
			echo $aw_template->load_template( 'ajax/mobile-search-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-mobile-search-load-more-products', 'aw_mobile_search_load_more_products' );
	add_action( 'wp_ajax_nopriv_aw-mobile-search-load-more-products', 'aw_mobile_search_load_more_products' );
}

if( ! function_exists('aw_page_search_load_more_products') ) {
	function aw_page_search_load_more_products(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-search-page-load-more-products' == $action ) {
			$search = isset( $_POST['search'] ) ? $_POST['search'] : null;
			$paged = isset( $_POST['paged'] ) ? $_POST['paged'] : null;
			$wp_query->paged = $paged;
			$wp_query->search = $search;
			echo $aw_template->load_template( 'ajax/page-prod' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-search-page-load-more-products', 'aw_page_search_load_more_products' );
	add_action( 'wp_ajax_nopriv_aw-search-page-load-more-products', 'aw_page_search_load_more_products' );
}


if( ! function_exists('aw_school_order_saving') ) {
	function aw_school_order_saving(){
		if ( ! current_user_can( 'edit_post', absint( $_POST['school'] ?? 0 ) ) || ! current_user_can( 'edit_products' ) ) {
			wp_die( -1, 403 );
		}

		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-school-order-saving' == $action ) {
			$school = isset( $_POST['school'] ) ? $_POST['school'] : null;
			$listArr = isset( $_POST['listArr'] ) ? $_POST['listArr'] : null;
			$removed = isset( $_POST['removed'] ) ? $_POST['removed'] : null;

			if ( $school && $listArr ) {
				$raw_products = serialize( $listArr );
				update_post_meta( $school, '_products', $raw_products );
			}

			if ( $school && !empty( $removed ) ) {
				// remove product from school
				foreach ( $removed as $rm ) {
					$product = wc_get_product( $rm );
					$main_school = get_post_meta( $rm, 'aw-school', true );
					if ( !empty( $main_school ) ) {
						$key = array_search( $school, $main_school );
						if ( $key ) {
							unset( $main_school[ $key ] );
							update_post_meta( $rm, 'aw-school', $vr_schools );
						}
					}
					if ( $product->is_type( 'variable' )  ) {
						$available_variations = $product->get_available_variations();
							foreach ( $available_variations as $key => $value ) { 
							$vr_schools = get_post_meta( $value['variation_id'], '_variation_schools', true );
							if ( $vr_schools && $vr_schools != '' ) {
								$key = array_search( $school, $vr_schools );
								if ( $key ) {
									unset( $vr_schools[ $key ] );
									update_post_meta( $value['variation_id'], '_variation_schools', $vr_schools );
								}
							}
						}
					}

				}
			}
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-school-order-saving', 'aw_school_order_saving' );
}



if( ! function_exists('aw_school_school_delivery_change') ) {
	function aw_school_school_delivery_change(){
		global $wp_query,$aw_template,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-school-delivery-change' == $action ) {
			$school_id = isset( $_POST['school_id'] ) ? $_POST['school_id'] : null;
			$options = $aw_school->get_delivery_option( $school_id );
			if ( !empty( $options ) ) {
				wp_send_json_success($options);
			} else {
				wp_send_json_error($options);
			}
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-school-delivery-change', 'aw_school_school_delivery_change' );
	add_action( 'wp_ajax_nopriv_aw-school-delivery-change', 'aw_school_school_delivery_change' );
}

if( ! function_exists('aw_slider_load_next') ) {
	function aw_slider_load_next(){
		global $wp_query,$aw_slider;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-slider-load-next' == $action ) {
			$data = array();
			$term = isset( $_POST['term'] ) ? $_POST['term'] : null;
			$start = isset( $_POST['start'] ) ? $_POST['start'] : null;
			if ( $term && $start ) {
				$sliders_str = get_term_meta( $term, '_sliders', true );
				$slider = explode( ',', $sliders_str );
				$end = $start + 1;
				if ( $end >= count( $slider ) ) {
					$end = count( $slider );
					$next = null;
				} else {
					$next = $end + 1;
				}

				$data['next'] = $next;

				$slide_arr = $aw_slider->get_sliders( $slider, $start );

				foreach ( $slide_arr as $_s ) {
					$type = get_post_meta( $_s, 'slider-type', true );
	                if ( $type == '' ) {
	                    $type = 'image';
	                }
					$data[ 'sliders' ][] = do_shortcode( '[aw-slider id="'.$_s.'" type="'.$type.'"]' );
				}

				wp_send_json_success($data);
			} else {
				wp_send_json_error($data);
			}
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-slider-load-next', 'aw_slider_load_next' );
	add_action( 'wp_ajax_nopriv_aw-slider-load-next', 'aw_slider_load_next' );
}

if( ! function_exists('aw_school_prod_load_next') ) {
	function aw_school_prod_load_next(){
		global $wp_query,$aw_school;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-school-prod-load-next' == $action ) {
			$data = array();
			$school = isset( $_POST['school'] ) ? $_POST['school'] : null;
			$page = isset( $_POST['page'] ) ? $_POST['page'] : null;
			$child = isset( $_POST['child'] ) ? $_POST['child'] : null;
			$remove = isset( $_POST['remove'] ) ? $_POST['remove'] : null;
			// $remove_arr = explode( ',', $remove );
			$remove_arr = null;
			
			if ( $school && $page ) {
				
					$i = 0;
					$next_product_query = $aw_school->get_products( $school, $child, $page, 8, null, null, $remove_arr );

					$max_num_pages = $next_product_query->max_num_pages;
					$next = null;
					if ( $page < $max_num_pages ) {
						$next_page = $page + 1;
						$next = '<div id="aw-load-school-prod-next" data-school="'.$school.'" data-child="'.$child.'" data-remove="'.$remove.'" data-page="'.$next_page.'"></div>';
					}
					
				

				if ( $next_product_query ) {
					$wp_query->is_school = true;
					$wp_query->aw_school_id = $school;
					while ( $next_product_query->have_posts() ) : $next_product_query->the_post();
					$i++;
					ob_start();	
						wc_get_template_part( 'content', 'school-product' );
					$output = ob_get_contents();
					ob_end_clean();
					$data['html'][] = $output;

					endwhile; wp_reset_query();
				} 

				

				
				
				

				$data['next'] = $next;

				wp_send_json_success($data);
			} else {
				wp_send_json_error($data);
			}
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-school-prod-load-next', 'aw_school_prod_load_next' );
	add_action( 'wp_ajax_nopriv_aw-school-prod-load-next', 'aw_school_prod_load_next' );
}

if( ! function_exists('aw_ajax_export_user') ) {
	function aw_ajax_export_user(){
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( -1, 403 );
		}

		global $aw_user;
		$action = isset( $_GET['action'] ) ? $_GET['action'] : null;
		if ( $action && 'aw-export-user' == $action ) {
			$aw_user->_export_user();
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-export-user', 'aw_ajax_export_user' );
}

if( ! function_exists('aw_ajax_sc_export_user') ) {
	function aw_ajax_sc_export_user(){
		if ( ! current_user_can( 'list_users' ) || ! current_user_can( 'edit_post', absint( $_GET['school'] ?? 0 ) ) ) {
			wp_die( -1, 403 );
		}

		global $aw_school;
		$action = isset( $_GET['action'] ) ? $_GET['action'] : null;
		$school = isset( $_GET['school'] ) ? $_GET['school'] : null;
		if ( $action && 'aw-sc-export-user' == $action ) {
			$aw_school->_export_user( $school );
		}
		die(0);
	}
	add_action( 'wp_ajax_aw-sc-export-user', 'aw_ajax_sc_export_user' );
}


if( ! function_exists('aw_switch_status') ) {
	function aw_switch_status(){
		if ( ! current_user_can( 'edit_shop_orders' ) ) {
			wp_die( -1, 403 );
		}

		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-switch-order-status' == $action ) {
			$orderid = isset( $_POST['orderid'] ) ? $_POST['orderid'] : null;
			$status = isset( $_POST['status'] ) ? $_POST['status'] : null;
			$order = wc_get_order( $orderid );
			$order->update_status( $status, 'Change status to exchange completed.' );
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-switch-order-status', 'aw_switch_status' );
}

if( ! function_exists('aw_get_product_quick_view') ) {
	function aw_get_product_quick_view(){
		global $wp_query,$aw_template;
		$action = isset( $_POST['action'] ) ? $_POST['action'] : null;
		if ( $action && 'aw-product-quick-view' == $action ) {
			$productID = isset( $_POST['productID'] ) ? $_POST['productID'] : null;
			$schoolID = isset( $_POST['schoolID'] ) ? $_POST['schoolID'] : null;

			
			$wp_query->is_quickview = true;
			$wp_query->product_id = $productID;

			if( $schoolID ) {
				$wp_query->is_school = true;
				$wp_query->aw_school_id = $schoolID;
			}

			ob_start();	
				$aw_template->load_template( 'ajax/single-product');
				$output = ob_get_contents();
			ob_end_clean();
			$data['html'][] = $output;
			wp_reset_query();
			wp_send_json_success($data);
		}

		die(0);
	}
	add_action( 'wp_ajax_aw-product-quick-view', 'aw_get_product_quick_view' );
	add_action( 'wp_ajax_nopriv_aw-product-quick-view', 'aw_get_product_quick_view' );
}



