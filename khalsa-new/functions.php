<?php
if( !defined('AW_TEXTDOMAIN') ) {
	define( 'AW_TEXTDOMAIN', 'aw-moot' );
}
// parent
if( ! defined('AW_URI') ) {
	define( 'AW_URI', get_template_directory_uri() . '/');
}
if( ! defined('AW_DIR') ) {
	define( 'AW_DIR', get_template_directory() . '/' );
}
// child
if( ! defined('AW_STS_URI') ) {
	define( 'AW_STS_URI', get_stylesheet_directory_uri() . '/');
}
if( ! defined('AW_STS_DIR') ) {
	define( 'AW_STS_DIR', get_stylesheet_directory() . '/' );
}

if ( ! defined( 'AW_STS_TEMP_DIR' ) ) {
	define( 'AW_STS_TEMP_DIR', trailingslashit( get_stylesheet_directory() ) );
}
//*
if ( ! defined( 'AW_POST_LOAD' ) ) {
	define( 'AW_POST_LOAD', 4 );
}
add_image_size( 'product-grid', 675, 900 );
add_image_size( 'school-logo', 200, 200 );
add_image_size( 'school-mobile-logo', 80, 80 );
// Remove admin sidebar 
add_action( 'init', 'remove_admin_sidebar' );
function remove_admin_sidebar() {
	if ( !is_admin() ) {
		add_filter('show_admin_bar', '__return_false' );
		// Echo 'Website is on maintain';
		// die();
	}
}

add_action('template_redirect','redirect_visitor');
function redirect_visitor(){
    if ( is_page( 'checkout' ) || is_checkout() ) {
    	if ( !is_user_logged_in() ) {
	    	$redirect_url = add_query_arg( array( 'action' => 'checkout', 'rdr' => wc_get_checkout_url() ), get_permalink( get_option('woocommerce_myaccount_page_id') ) );
        	wp_safe_redirect( $redirect_url );
       		exit(); // Don't forget this one
    	}

    }
}

// enqueue style and script for frontend
add_action( 'wp_enqueue_scripts', 'theme_enqueue_styles' );
function theme_enqueue_styles() {

	// google map

	// wp_enqueue_script('google-maps', 'https://maps.googleapis.com/maps/api/js?key=&callback=initMap', array(), null, true);

	wp_enqueue_style( 'variables-css', AW_STS_URI . '/style.css' );
	wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
	
	wp_enqueue_style( 'aw-bootstrap-css', AW_STS_URI . '/assets/css/bootstrap.min.css' );
	wp_enqueue_style( 'aw-chosen-css', AW_STS_URI . '/assets/css/chosen.min.css' );

    wp_enqueue_style( 'child-css', AW_STS_URI . '/assets/css/style.css');
    wp_enqueue_style( 'theme-css', AW_STS_URI . '/assets/css/theme.css');
    wp_enqueue_style( 'menu-css', AW_STS_URI . '/assets/css/menu.css', array('rigid-responsive'));
    wp_enqueue_style( 'custom-css', AW_STS_URI . '/assets/css/custom.css');
    
    wp_enqueue_script( 'aw-google-maps', 'https://maps.googleapis.com/maps/api/js?v=3.exp&sensor=true&key=AIzaSyAhZWm8asJRo-EXJA0Tro9MNyhoDy_vb2A', array(), '', true );
	wp_enqueue_script( 'aw-bootstrap-js', AW_STS_URI . '/assets/js/bootstrap.min.js', array(), '', true );
	wp_enqueue_script( 'aw-isotope-js', AW_STS_URI . '/assets/js/isotope.pkgd.min.js', array(), '', true );
	wp_enqueue_script( 'aw-chosen-js', AW_STS_URI . '/assets/js/chosen.jquery.min.js', array(), '', true );
	wp_enqueue_script( 'aw-fabric-js', AW_STS_URI . '/assets/js/fabric.min.js', array(), '', true );
	wp_enqueue_script( 'aw-parallax-js', AW_STS_URI . '/assets/js/jarallax.min.js', array('jquery', 'aw-isotope-js'), '', true );

	wp_enqueue_script( 'aw-nice-scroll-js', AW_STS_URI . '/assets/js/nicescroll.js', array(), '', true );

	$ua = htmlentities($_SERVER['HTTP_USER_AGENT'], ENT_QUOTES, 'UTF-8');
	if (preg_match('~MSIE|Internet Explorer~i', $ua) || (strpos($ua, 'Trident/7.0') !== false && strpos($ua, 'rv:11.0') !== false)) {
		wp_enqueue_script( 'aw-main-js', AW_STS_URI . '/assets/js/ie_script.js', array('jquery', 'aw-google-maps' ,'aw-isotope-js', 'aw-nice-scroll-js'), '', true );
	} else {
		wp_enqueue_script( 'aw-main-js', AW_STS_URI . '/assets/js/script.js', array('jquery', 'aw-google-maps' ,'aw-isotope-js', 'aw-nice-scroll-js'), '', true );
	}
	


	if ( !wp_is_mobile() ) {
		$not_mobile = true;
	} else {
		$not_mobile = false;
	}

	if ( is_page( 5021 ) ) {
		$is_myaccount = true;
	} else {
		$is_myaccount = false;
	}

	if ( is_page( 5922 ) || is_front_page() ) {
		$mouse_effect = true;
	} else {
		$mouse_effect = false;
	}

	$is_school = false;

	if ( is_singular( 'aw-school' ) ) {
		$disable_school_shop = get_post_meta( get_the_ID(), '_disable_school_shop', true );
		if ( $disable_school_shop && $disable_school_shop == 1 ) {
			$filter_scroll = false;
		} else {
			$filter_scroll = true;
		}

		$is_school = true;


	} else if ( is_product_category() ) {
		$filter_scroll = true;
	} else {
		$filter_scroll = false;
	}

	if ( is_cart() ) {
		$is_cart = true;
	} else {
		$is_cart = false;
	}

	if ( is_checkout() ) {
		$is_checkout = true;
	} else {
		$is_checkout = false;
	}

	if ( is_product_category() ) {
		$is_archive_product = true;
	} else {
		$is_archive_product = false;
	}

	global $aw_Woocommecer_extend;
	$boy_cat = $aw_Woocommecer_extend->boy_cat;
	$boy_id = $boy_cat->term_id;
	$girl_cat = $aw_Woocommecer_extend->girl_cat;
	$girl_id = $girl_cat->term_id;

	$awMoot = array(
		'ajax_url'      => admin_url( 'admin-ajax.php' ),
		'site_url'      => site_url(),
		'not_mobile'		=> $not_mobile,
		'mouse_effect'		=> $mouse_effect,
		'is_myaccount'		=> $is_myaccount,
		'filter_scroll'		=> $filter_scroll,
		'boy_id'			=> $boy_id,
		'girl_id'			=> $girl_id,
		'is_cart'			=> $is_cart,
		'is_checkout'		=> $is_checkout,
		'is_archive_product' => $is_archive_product,
		'is_school'			=> $is_school,
	);
	wp_localize_script( 'aw-main-js', 'awMoot', $awMoot );

	wp_enqueue_script( 'aw-product-js', AW_STS_URI . '/assets/js/products.js', array( 'jquery' ), '', true );

	wp_localize_script( 'aw-product-js', 'awMoot', $awMoot );

	// add animate to page template
	if ( is_page_template( 'page-sizing.php' ) ) {
		global $aw_children;
		$is_page_sizing = true;
		$aw_children->child_figure_enqueue_scipt( $is_page_sizing );
	}

};

// enqueue style and script for admin
add_action( 'admin_enqueue_scripts', 'theme_admin_enqueue_styles' );
function theme_admin_enqueue_styles() {
	wp_enqueue_style( 'aw-chosen-css', AW_STS_URI . '/assets/css/chosen.min.css' );
	wp_enqueue_script( 'aw-chosen-js', AW_STS_URI . '/assets/js/chosen.jquery.min.js', array(), '', true );

	wp_enqueue_style( 'aw-admin-css', AW_STS_URI . '/assets/css/admin.css' );
	wp_enqueue_script( 'aw-admin-js', AW_STS_URI . '/assets/js/admin.js', array('jquery'), '', true );

	$awMoot = array(
		'ajax_url'      => admin_url( 'admin-ajax.php' ),
		'site_url'      => site_url(),
	);
	wp_localize_script( 'aw-admin-js', 'awMoot', $awMoot );


};

// add sidebar
add_action( 'widgets_init', 'aw_sidebar_init' );
function aw_sidebar_init() {
	// sidebar
	register_sidebar( array(
		'name'          => esc_html__( 'School Sidebar', AW_TEXTDOMAIN ),
		'id'            => 'sidebar-school',
		'description'   => esc_html__( 'Sidebar for school product page', AW_TEXTDOMAIN ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Shop Sidebar', AW_TEXTDOMAIN ),
		'id'            => 'sidebar-shop',
		'description'   => esc_html__( 'Sidebar for Shop page', AW_TEXTDOMAIN ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	// menu

	register_nav_menus(
			array(
				'sub-menu' => __( 'Sub Menu' ),
			)
	 );

	register_sidebar( array(
		'name'          => esc_html__( 'Help', AW_TEXTDOMAIN ),
		'id'            => 'customer-care',
		'description'   => esc_html__( 'Place for Help', AW_TEXTDOMAIN ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Contact: Opening Hours', AW_TEXTDOMAIN ),
		'id'            => 'contact-opening-hour',
		'description'   => esc_html__( 'Contact: Opening Hours', AW_TEXTDOMAIN ),
		'before_widget' => '<section id="%1$s" class="col-md-4 widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<p class="widget-title">',
		'after_title'   => '</p>',
	) );

	register_sidebar( array(
		'name'          => esc_html__( 'Before Footer', AW_TEXTDOMAIN ),
		'id'            => 'before-footer',
		'description'   => esc_html__( 'Place before Footer Widget', AW_TEXTDOMAIN ),
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	) );
}
add_filter( 'https_local_ssl_verify', '__return_true' );
require_once AW_STS_DIR . '/lib/cmb2/init.php';
require_once AW_STS_DIR . '/lib/PhpSpreadsheet/vendor/autoload.php';

/**
 * Ajax
 */
require AW_STS_DIR . 'inc/ajax.php';
/**
 * Template
 */
require AW_STS_DIR . 'inc/classes/_template.php';
/**
 * School
 */
require AW_STS_DIR . 'inc/classes/_school.php';
/**
 * Child
 */
require AW_STS_DIR . 'inc/classes/_child.php';
/**
 *  * User
 */
require AW_STS_DIR . 'inc/classes/_user.php';
/**
 * woocommerce
 */
 require AW_STS_DIR . 'inc/classes/_woocommerce.php';
 require AW_STS_DIR . 'inc/classes/_wooconvo.php';
 /**
 * voucher
 */
 require AW_STS_DIR . 'inc/classes/_voucher.php';
 /**
 * Manufacturer
 */
 require AW_STS_DIR . 'inc/classes/_manufacturer.php';
/**
 * Eskimo
 */
 require AW_STS_DIR . 'inc/classes/_eskimo.php';
/**
 * Menu
 */
 require AW_STS_DIR . 'inc/classes/_menu.php';
 require AW_STS_DIR . 'inc/menu.php';
 /**
 * Logo
 */
 require AW_STS_DIR . 'inc/classes/_logo.php';
 /**
 * Slider
 */
 require AW_STS_DIR . 'inc/classes/_slider.php';
/**
 * Tools
 */
 require AW_STS_DIR . 'inc/tools.php';
/**
 * Widgets
 */
 require AW_STS_DIR . 'inc/widgets.php';
/* Style */
require AW_STS_DIR . 'inc/dynamic-css.php';

/* Cron */
require AW_STS_DIR . 'eskimo_cron/eskimo.php';


/* Overwrite quantity box */
function woocommerce_quantity_input( $args = array(), $product = null, $echo = true ) {
	global $wp_query;
	 if ( is_null( $product ) ) {
			$product = $GLOBALS['product'];
	 }
 
	 $defaults = array(
			'input_id' => uniqid( 'quantity_' ),
			'input_name' => 'quantity',
			'input_value' => '1',
			'classes' => apply_filters( 'woocommerce_quantity_input_classes', array( 'input-text', 'qty', 'text' ), $product ),
			'max_value' => apply_filters( 'woocommerce_quantity_input_max', -1, $product ),
			'min_value' => apply_filters( 'woocommerce_quantity_input_min', 0, $product ),
			'step' => apply_filters( 'woocommerce_quantity_input_step', 1, $product ),
			'pattern' => apply_filters( 'woocommerce_quantity_input_pattern', has_filter( 'woocommerce_stock_amount', 'intval' ) ? '[0-9]*' : '' ),
			'inputmode' => apply_filters( 'woocommerce_quantity_input_inputmode', has_filter( 'woocommerce_stock_amount', 'intval' ) ? 'numeric' : '' ),
			'product_name' => $product ? $product->get_title() : '',
	 );
 
	 $args = apply_filters( 'woocommerce_quantity_input_args', wp_parse_args( $args, $defaults ), $product );
	
	 // Apply sanity to min/max args - min cannot be lower than 0.
	 $args['min_value'] = max( $args['min_value'], 0 );
	 // Note: change 20 to whatever you like
	 $args['max_value'] = 0 < $args['max_value'] ? $args['max_value'] : 10;
 
	 // Max cannot be lower than min if defined.
	 if ( '' !== $args['max_value'] && $args['max_value'] < $args['min_value'] ) {
			$args['max_value'] = $args['min_value'];
	 }
	
	 $options = '';
		
	 for ( $count = $args['min_value']; $count <= $args['max_value']; $count = $count + $args['step'] ) {
 
			// Cart item quantity defined?
			if ( '' !== $args['input_value'] && $args['input_value'] >= 1 && $count == $args['input_value'] ) {
				$selected = 'selected';      
			} else $selected = '';
 
//      $options .= '<option value="' . $count . '"' . $selected . '>' . $count . '</option>';
			 $options .= '<option value="' . $count . '"' . '>' . $count . '</option>';
 
	 }
	
	if (  is_singular( 'product' ) || $wp_query->is_quickview ) {
		$recommend = get_post_meta( get_the_ID(), 'aw-rec-quantity', true );
		if ( $recommend ) {

			$string = '<div class="khalsa-single-qtt">';
				$string .=	'<div class="value rec-tab">';
				$string .=		'<div>';
				$string .= 			'<span>Recommended Quantity: '.$recommend.'</span>';
				$string .= 		'</div>';
				$string .=	'</div>';
				$string .=	'<div class="value">';
				$quantity = '<option value="" disabled data-default selected>Quantity</option>';
				$string .= '<select class="qty" name="' . $args['input_name'] . '">' . $quantity . $options . '</select></div>';
			$string .=	'</div>';

		} else {
			$string = '<div class="row">' . '<div class="col-12">';
				$string .=	'<div class="value">';
				$quantity = '<option value="" disabled data-default selected>Quantity</option>';
				$string .= '<select class="qty" name="' . $args['input_name'] . '">' . $quantity . $options . '</select></div></div>';
			$string .=	'</div>';

		}

		if ( $echo ) {
			echo $string;
		} else {
			return $string;
		}

	} else {
		ob_start();
        wc_get_template( 'global/quantity-input.php', $args );

        if ( $echo ) {
            echo ob_get_clean(); // WPCS: XSS ok.
        } else {
            return ob_get_clean();
        }
	}
}

/* Overwrite variation options */
function wc_dropdown_variation_attribute_options( $args = array() ) {
		$args = wp_parse_args(
				apply_filters( 'woocommerce_dropdown_variation_attribute_options_args', $args ),
				array(
						'options'          => false,
						'attribute'        => false,
						'product'          => false,
						'selected'         => false,
						'name'             => '',
						'id'               => '',
						'class'            => '',
						'show_option_none' => true,
				)
		);

		// Get selected value.
		if ( false === $args['selected'] && $args['attribute'] && $args['product'] instanceof WC_Product ) {
				$selected_key     = 'attribute_' . sanitize_title( $args['attribute'] );
				$args['selected'] = isset( $_REQUEST[ $selected_key ] ) ? wc_clean( wp_unslash( $_REQUEST[ $selected_key ] ) ) : $args['product']->get_variation_default_attribute( $args['attribute'] ); // WPCS: input var ok, CSRF ok, sanitization ok.
		}

		$options               = $args['options'];
		$product               = $args['product'];
		$attribute             = $args['attribute'];
		$name                  = $args['name'] ? $args['name'] : 'attribute_' . sanitize_title( $attribute );
		$id                    = $args['id'] ? $args['id'] : sanitize_title( $attribute );
		$class                 = $args['class'];
		$show_option_none      = (bool) $args['show_option_none'];
		// $show_option_none_text = $args['show_option_none_text'] ? $args['show_option_none_text'] : __( 'Choose an option', 'woocommerce' ); // We'll do our best to hide the placeholder, but we'll need to show something when resetting options.
		if ( 'pa_colour' == $attribute  ) {
			$show_option_none_text = __( 'Select colour', 'woocommerce' ); // We'll do our best to hide the ...
		} else if ( 'pa_size' == $attribute ) {
			$show_option_none_text = __( 'Select size', 'woocommerce' ); // We'll do our best to hide the 
		} else {
			$show_option_none_text = __( 'Choose an option', 'woocommerce' ); // We'll do our best to hide the 
		}
		if ( empty( $options ) && ! empty( $product ) && ! empty( $attribute ) ) {
				$attributes = $product->get_variation_attributes();
				$options    = $attributes[ $attribute ];
		}

		$html  = '<select id="' . esc_attr( $id ) . '" class="' . esc_attr( $class ) . '" name="' . esc_attr( $name ) . '" data-attribute_name="attribute_' . esc_attr( sanitize_title( $attribute ) ) . '" data-show_option_none="' . ( $show_option_none ? 'yes' : 'no' ) . '"';
			// if ( $class == 'single-option' ) { $html .= ' disabled '; } ;
		$html .= '>';
		$html .= '<option value="">' . esc_html( $show_option_none_text ) . '</option>';

		if ( ! empty( $options ) ) {
				if ( $product && taxonomy_exists( $attribute ) ) {
						// Get terms if this is a taxonomy - ordered. We need the names too.
						$terms = wc_get_product_terms(
								$product->get_id(),
								$attribute,
								array(
										'fields' => 'all',
								)
						);
						
						foreach ( $terms as $term ) {
								if ( in_array( $term->slug, $options, true ) ) {
										$html .= '<option value="' . esc_attr( $term->slug ) . '" ' . selected( sanitize_title( $args['selected'] ), $term->slug, false ) . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $term->name, $term, $attribute, $product ) ) . '</option>';
								}
						}
				} else {
						foreach ( $options as $option ) {
								// This handles < 2.4.0 bw compatibility where text attributes were not sanitized.
								$selected = sanitize_title( $args['selected'] ) === $args['selected'] ? selected( $args['selected'], sanitize_title( $option ), false ) : selected( $args['selected'], $option, false );
								$html    .= '<option value="' . esc_attr( $option ) . '" ' . $selected . '>' . esc_html( apply_filters( 'woocommerce_variation_option_name', $option, null, $attribute, $product ) ) . '</option>';
						}
				}
		}

		$html .= '</select>';

		echo apply_filters( 'woocommerce_dropdown_variation_attribute_options_html', $html, $args ); // WPCS: XSS ok.
		}

	function rigid_shop_loop_image() {
		global $post,$wp_query;
		$permalink = get_the_permalink();
		if ( is_singular( 'aw-school' ) ) {
			if ( true == $wp_query->is_school ) {
				$school_id = $wp_query->aw_school_id;
				$permalink = add_query_arg( 'aw_school', $school_id, $permalink );
			}
		}
		?>

<a href="<?php echo esc_url( $permalink ); ?>">
    <?php woocommerce_template_loop_product_thumbnail(); ?>
    <?php
			$second_image = rigid_get_second_product_image_id( $post );
			// If we have swap image enabled and second image:
			if ( rigid_get_option( 'product_hover_onproduct' ) == 'rigid-prodhover-swap' && $second_image ):
				?>
    <?php
				$image_size = apply_filters( 'single_product_archive_thumbnail_size', 'shop_catalog' );

				$props = wc_get_product_attachment_props( $second_image, $post );
				echo wp_get_attachment_image( $second_image, $image_size, false, array(
					'title' => $props['title'],
					'alt'   => $props['alt']
				) );
				?>
			<?php endif; ?>
				</a>
				<!-- Small countdown -->
		<?php rigid_shop_sale_countdown() ?>
		<?php
	}



// remove checkout btn
remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_proceed_to_checkout', 20 );
// remove_action( 'woocommerce_widget_shopping_cart_buttons', 'woocommerce_widget_shopping_cart_button_view_cart', 10 );



// Defer JS

// add_action ( 'init', 'exclude_admin' );
function exclude_admin() {
	if ( !is_admin() ) {
		add_filter( 'clean_url', 'defer_parsing_of_js', 11, 1 );
	}
}
function defer_parsing_of_js ( $url ) {
	if ( FALSE === strpos( $url, '.js' ) ) return $url;
	if ( strpos( $url, 'jquery.js' ) ) return $url;
	if ( strpos( $url, 'smush-lazy-load.min.js' ) ) return $url;
	return "$url' defer ";
}


// add_filter( 'woocommerce_variation_is_active', 'grey_out_variations_when_out_of_stock', 10, 2 );
// function grey_out_variations_when_out_of_stock( $active, $variation ) {

// if (  !$variation->is_in_stock()  ) {
// 	return false;
// } else {
// 	return $active;
// }

// Payments Widget
add_filter( 'wp_nav_menu_items', 'add_extra_item_to_nav_menu', 10, 2 );
function add_extra_item_to_nav_menu( $items, $args ) {
	if ( $args->menu->term_id == 2448 ) {
		$items .= '<li class="img-container"><img src="'.AW_STS_URI . '/assets/img/paypal-logo.png"></li>';
		// $items .= '<li class="img-container"><img src="'.AW_STS_URI . '/assets/img/klarna.png"></li>';
	}
	return $items;
}

    
add_action( 'init', 'stop_heartbeat', 1 );
function stop_heartbeat() {
wp_deregister_script('heartbeat');
}

$login_test = $_GET['login_test'] ? $_GET['login_test'] : false;
if( $login_test ) {
	var_dump('test');
	
	// wp_set_current_user($user_id, $user_login);
	// wp_set_auth_cookie( 2194 );
	// do_action('wp_login', $user_login);
	die();
}


$dev_test = $_GET['dev_test'] ? $_GET['dev_test'] : false;
if( $dev_test ) {
	global $aw_Woocommecer_extend;
	// var_dump( update_post_meta( 66913, '_eskimo_id', 1) );
	var_dump( has_term( $aw_Woocommecer_extend->plain->term_id, 'product_cat', 83040 ) );
	// var_dump( get_post_meta( 40217, '_eskimo_id', true ) );

	// wp_set_current_user($user_id, $user_login);
	// wp_set_auth_cookie( 2194 );
	// do_action('wp_login', $user_login);
	die();
}

