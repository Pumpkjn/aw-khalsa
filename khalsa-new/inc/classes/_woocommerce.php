<?php
// add Schools
// Function map
// - Orders and fulfillment: khalsa_extra_new_order_statuses(), task_buttons(), assign_warehouse().
// - Catalog and school associations: sync_on_product_save(), get_products(), get_all_products().
// - Storefront: filter_box(), filter_bar(), get_filter_bar(), quickview_modal().
// - Family and personalization: allen_add_endpoint(), buy_for_child(), khalsa_add_nametag_to_cart_item().
// - Shipping and checkout: shipping_methods(), hide_school_rate(), khalsa_select_checkout_field_update_order_meta().
Class aw_Woocommecer_extend {

	public $plain;
	public $boy_cat;
	public $girl_cat;
	public $name_tag_cat;
	public $warehouses;

	public $exclude_array = array(); // categories

	public function __construct() {

		// Warehouse for Product
		add_action( 'init', array( $this, 'aw_product_warehouse' ) );
		add_action('product-warehouse_add_form_fields', array( $this, 'aw_warehouse_add_new_meta_field' ), 10, 2);
		add_action('product-warehouse_edit_form_fields', array( $this, 'aw_warehouse_edit_meta_field' ), 10, 2);
		add_action('edited_product-warehouse', array( $this, 'save_warehouse_custom_meta' ), 10, 2);
		add_action('create_product-warehouse', array ($this, 'save_warehouse_custom_meta' ), 10, 2);

		add_filter( 'woocommerce_account_menu_items', array( $this, 'allen__account_menu_items') );

		// add_action( 'init', array( $this, 'allen_add_endpoint' ) );
		add_action( 'woocommerce_account_family_endpoint', array( $this, 'family_endpoint_content' ) ); // family page
		add_action( 'woocommerce_account_add-child_endpoint', array( $this, 'add_child_endpoint_content' ) ); // add child
		add_action( 'woocommerce_account_child_endpoint', array( $this, 'child_endpoint_content' ) ); // add child

		add_action( 'cmb2_admin_init', array( $this, 'school_box' ) ); // add school chosing box
		add_action( 'save_post', array( $this, 'sync_on_product_save' ), 10 , 3 ); // add product to school
		// add_action( 'save_post', array( $this, 'size_guide_save' ) ); // add product to school

		// create new cmb2 box
		add_action( 'cmb2_render_multiple_select', array( $this, 'cmb2_render_callback_for_multiple_select' ), 10, 5 );
		add_filter( 'cmb2_sanitize_multiple_select', array( $this, 'cmb2_sanitize_multiple_select_callback' ), 10 , 2 );

		// add_action( 'woocommerce_after_single_product', array( $this, 'woocommerce_single_product_quickbuy_helper') );
		

		// create default attributer

		// Add schools to variation
		add_action( 'woocommerce_variation_options_pricing', array( $this, 'add_schools_to_variation' ), 10, 3 ); 
		add_action( 'woocommerce_save_product_variation', array( $this, 'save_school_field_variations' ), 10, 2 );
		// add_filter( 'woocommerce_available_variation', array( $this, 'add_school_field_variation_data' ) );

		// woocommerce_after_add_to_cart_button
		// add_action( 'woocommerce_after_add_to_cart_button', array( $this, 'buy_for_child' ) );
		// add_action( 'woocommerce_single_variation_add_to_cart_button', array( $this, 'buy_for_child' ) );
		

		// overwrite add to cart action
		// add_action( 'woocommerce_add_to_cart', array( $this, 'action_woocommerce_add_to_cart_item' ), 10, 6 ); 


		// add_filter( 'woocommerce_dropdown_variation_attribute_options_args', array( $this, 'wc_remove_options_text' ) );
		add_filter( 'woocommerce_product_tabs', array( $this, 'aw_add_information_tab' ), 9998 );
		add_filter( 'woocommerce_product_tabs', array( $this, 'aw_remove_product_tabs' ), 9999 );

		// Add crossell Slider
		add_action( 'aw_woocommerce_after_single_product', array( $this, 'woocommerce_cross_sell'), 10 ,1 );
		// Add Upsell Slider
		add_action( 'aw_woocommerce_after_single_product', array( $this, 'woocommerce_up_sell'), 10 , 1 );
		// product slide ( Our Pick )
		add_action( 'aw_woocommerce_after_single_product', array( $this, 'woocommerce_product_slide') );

		// Category option
		add_action('product_cat_add_form_fields', array( $this, 'aw_taxonomy_add_new_meta_field' ), 10, 2);
		add_action('product_cat_edit_form_fields', array( $this, 'aw_taxonomy_edit_meta_field' ), 10, 2);
		add_action('edited_product_cat', array( $this, 'save_taxonomy_custom_meta' ), 10, 2);
		add_action('create_product_cat', array ($this, 'save_taxonomy_custom_meta' ), 10, 2);

		// Category filter option
		// add_action( 'khalsa_before_cat_product_grid', array( $this, 'filter_box' ) );
		add_action( 'khalsa_nav_hook', array( $this, 'filter_box' ) );

		// Cat rewrite rule
		// add_action('init', array( $this, 'category_rewrite') );

		// Pre get posts filter
		// Product
		add_action( 'pre_get_posts', array( $this, 'school_filter' ), 10 , 1 );
		add_action( 'pre_get_posts', array( $this, 'style_ref_filter' ), 10 , 1 );
		// Order
		add_action( 'pre_get_posts', array( $this, 'wooconvo_filter' ), 10 , 1 );
		// role
		add_action( 'pre_get_posts', array( $this, 'role_filter' ), 10 , 2 );

		// Category Additional Product
		add_action('admin_menu', array($this, 'woo_cat_settings'));
		add_action('admin_init', array($this, 'woo_cat_settings_save'));

		// Woocommerce modify list table+
		add_filter('manage_edit-product_columns', array( $this, 'khalsa_extra_columns' ) );
		add_action('manage_product_posts_custom_column', array( $this, 'khalsa_cpt_column' ) , 10, 2);

		// Disable variation with no sku
		add_filter( 'woocommerce_variation_is_active', array( $this, 'grey_out_variations_when_out_of_stock' ), 10, 2 );

		// increase variation threshold
		add_filter( 'woocommerce_ajax_variation_threshold', array( $this, 'khalsa_wc_ajax_variation_threshold' ), 100, 2 );

		// add school in
		add_filter( 'woocommerce_get_item_data', array( $this, 'cart_school_data' ), 10 , 2 );

		// Add to Bag
		add_filter( 'woocommerce_product_single_add_to_cart_text', array( $this, 'woocommerce_custom_single_add_to_cart_text' ) ); 
		add_filter( 'woocommerce_product_add_to_cart_text', array( $this, 'woocommerce_custom_product_add_to_cart_text' ) ); 

		// Modift price html
		// add_filter( 'woocommerce_get_price_html', array( $this, 'modify_price' ) , 100, 2 );

		// add_filter( 'woocommerce_account_menu_items', array( $this, 'khalsa_edit_my_account' ), 999 );

		// remove fields

		add_filter( 'woocommerce_checkout_fields' , array( $this, 'khalsa_checkout_fields' ), 10, 1 );

		// Attribute colour code

		// Category option
		add_action('pa_colour_add_form_fields', array( $this, 'aw_colour_taxonomy_add_new_meta_field' ), 10, 2);
		add_action('pa_colour_edit_form_fields', array( $this, 'aw_colour_taxonomy_edit_meta_field' ), 10, 2);
		add_action('edited_pa_colour', array( $this, 'save_colour_taxonomy_custom_meta' ), 10, 2);
		add_action('create_pa_colour', array ($this, 'save_colour_taxonomy_custom_meta' ), 10, 2);

		// regis
		add_action( 'woocommerce_register_post', array( $this, 'khalsa_validate_extra_register_fields' ), 10, 3 );
		add_action( 'woocommerce_created_customer', array( $this, 'khalsa_save_extra_register_fields' ) );
		add_action( 'woocommerce_save_account_details', array( $this,  'khalsa_save_edit_account_details' ), 12, 1 );
		// add_action( 'woocommerce_save_customer', array( $this, 'khalsa_save_extra_register_fields' ) );

		// redirect after login and register
		add_filter( 'woocommerce_login_redirect', array( $this, 'khalsa_login_redirect' ), 10 , 2 );
		add_filter( 'woocommerce_registration_redirect', array( $this, 'khalsa_register_redirect' ), 10 , 1 );


		// category from eskimo
		$this->plain = $this->get_eskimo_cat( '70|product' );
		$this->boy_cat = $this->get_eskimo_cat( '1|product' );
		$this->girl_cat = $this->get_eskimo_cat( '3|product' );
		$this->name_tag_cat = $this->get_eskimo_cat( '174|product' );

		// add_action( 'plugin_loaded', array( $this, 'warehouse_orders' ) );

		// Orders Information
		add_filter('manage_edit-shop_order_columns', array( $this, 'khalsa_order_extra_columns' ) );
		add_action('manage_shop_order_posts_custom_column', array( $this, 'khalsa_order_cpt_column' ) , 10, 2);

		add_action( 'pre_get_posts', array( $this, 'warehouse_filter' ), 10 , 1 );
		add_action( 'woocommerce_after_order_itemmeta', array( $this, 'warehouse_data' ), 10 ,3 ); 

		// Woocommerce Social login
		add_action( 'woocommerce_login_form_end', array( $this, 'social_login' ) );
		add_action( 'woocommerce_register_form_end', array( $this, 'social_register' ) );

		

		// dashboard
		add_filter ('woocommerce_account_menu_items', array( $this, 'remove_dashboard'), 10 , 1 );
		// add_action('woocommerce_login_redirect', array( $this, 'redirect_to_family' ), 10, 2);

		// extra term

		// add_action( 'woocommerce_checkout_before_terms_and_conditions', array( $this, 'khalsal_parent_notice_check' ) );
		add_action('woocommerce_checkout_process', array( $this, 'khalsa_checkout_field_process') );

		add_filter( 'woocommerce_order_button_text', array( $this, 'checkout_custom_button_html' ), 10 , 1 );


		// subscribe customer
		// add_action( 'woocommerce_created_customer', array( $this,  'add_extra_register_data' ), 10 , 1 );

		// Product Name tag:
		add_action( 'woocommerce_after_add_to_cart_quantity', array( $this, 'khalsa_output_name_tag_field' ), 10 );
		add_filter( 'woocommerce_add_cart_item_data', array( $this, 'khalsa_add_nametag_to_cart_item' ), 10, 3 );
		add_filter( 'woocommerce_get_item_data', array( $this, 'name_tag_data' ), 10 , 2 );
		add_filter( 'woocommerce_add_to_cart_validation', array( $this, 'khalsa_name_tag_validation' ), 10, 3 );
		add_action( 'woocommerce_checkout_create_order_line_item', array( $this, 'khalsa_name_tag_to_order_items' ), 10, 4 );

		// change login mess

		add_filter('login_errors', array( $this, 'login_error_message'), 10 , 1 );

		// offer badge for khals
		// add_action( 'woocommerce_before_shop_loop_item_title', array( $this, 'khalsa_shop_offer_notice' ) );

		// Create New order Status
		add_action( 'init', array( $this,  'khalsa_extra_new_order_statuses' ) );
		add_filter( 'wc_order_statuses', array( $this,  'khalsa_new_wc_order_statuses' ), 10 , 1 );
		// Modify do_action( 'handle_picking_status', $order_ids );Function generate_pdf_ajax() in try ( /var/www/khalsa/wp-content/plugins/woocommerce-pdf-invoices-packing-slips/includes/class-wcpdf-main.php )
		// Hook Change status when click PDF invoice or BULK action
		add_action( 'handle_picking_status', array( $this,  'khalsa_handle_picking_status' ), 10 , 1 );
		
		// Modify do_action( 'handle_after_order_exported', $order_ids ); Function build_file_full() after action (woe_finish_custom_formatter) ( /var/www/khalsa/wp-content/plugins/woo-order-export-lite/classes/core/class-wc-order-export-engine.php )
		// Hook Change status when export CSV
		add_action( 'handle_after_order_exported', array( $this,  'khalsa_handle_export_csv' ) );
		// Hook New exchange refund
		
		

		// Modify price HTML
		add_filter( 'woocommerce_get_price_html', array( $this, 'khalsa_price_html' ), 100, 2 );
		// Fix woocommerce problem with variation have 1 price
		add_filter( 'woocommerce_show_variation_price', '__return_true');

		// Bulk action text
		add_filter( 'bulk_actions-edit-shop_order', array ($this, 'khalsa_register_bulk_action' ), 20 , 1 );
		add_filter( 'views_edit-shop_order', array( $this, 'khalsa_order_status_top_changed' ) );

		// shipping confirm box
		add_action( 'woocommerce_after_shipping_rate', array( $this, 'shipping_desc_modal' ), 10, 2 );


		// excludes array
		$cat_options = get_option('aw_woo_cat', array());
		$gridview = isset( $cat_options['gridview'] ) ? $cat_options['gridview'] : array();


		$this->exclude_array = $gridview;

		// add new register field
		// add_action( 'woocommerce_register_form', array( $this, 'add_register_form_field' ) );
		// add_action( 'woocommerce_register_post', array( $this, 'register_validate_fields' ), 10, 3 );

		// Modify export to CSV
		add_filter( 'woe_fetch_order_meta', array( $this, 'csv_export_modify' ), 10 , 2 );


		// Custom task button
		add_action( 'woocommerce_view_order', array( $this, 'task_buttons'), 1 , 1 );

		// WooConvo
		global $wooconvo;
		add_action( 'woocommerce_aw_custom_hook' , array($wooconvo, 'render_wooconvo_frontend'), 10, 1);
		
		// $CED_rnx_order_return = new CED_rnx_order_return();
		add_action( 'woocommerce_aw_refund_hook', array( 'CED_rnx_order_return', 'ced_rnx_order_return_button' ), 50 , 1);
		// $CED_rnx_order_exchange = new CED_rnx_order_exchange();
		add_action( 'woocommerce_aw_exchange_hook', array( 'CED_rnx_order_exchange', 'ced_rnx_order_exchange_button' ), 50 , 1);

		// Remove quick links
		add_filter( 'views_edit-shop_order', array( $this, 'remove_quick_links' ), 10, 1 );

		// partial refund
		add_action( 'woocommerce_order_refunded', array( $this, 'action_woocommerce_order_refunded' ), 10, 2 ); 

		add_filter('post_class', array( $this, 'custom_product_classes'), 10 , 3 );

		// add_action('template_redirect', array( $this, 'default_payment_method' ));

		// quickview modal
		add_action('wp_footer', array( $this, 'quickview_modal' ));

		


		// dev test
		$dev = isset( $_GET['wdev'] ) ? $_GET['wdev'] : null;
		// if ( $dev ) {
			// add_action( 'init', array( $this, 'dev' ) );
			// global $wooconvo;
			// add_action( 'woocommerce_aw_custom_hook' , array($wooconvo, 'render_wooconvo_frontend'), 10, 1);

			// Filter
			add_action( 'khalsa_filter_bar', array( $this, 'filter_bar' ) );
		// }


		add_action( 'init', array( $this, 'create_role' ) );
		add_action( 'admin_menu', array( $this, 'khalsa_menu_adjustment' ), 999 );

		if ( $dev ) {
			add_action( 'init', array( $this, 'dev' ) );

		}


		
	}


	function dev() {
		// get_role( 'bethnal_store_manager' )->add_cap( 'administrator' );
		// get_role( 'crayford_store_manager' )->add_cap( 'administrator' );
		// get_role( 'premier_store_manager' )->add_cap( 'administrator' );
		// $allCaps = get_role( 'administrator' )->capabilities;
		// $cap1 = get_role( 'bethnal_store_manager' )->capabilities;

		// foreach( $cap322s as $cap ) {
		// 	get_role( 'khalsa_tech' )->remove_cap( $cap );
		// }


		// foreach( $allCaps as $allCap => $val  ) {
		// 	get_role( 'khalsa_tech' )->add_cap( $allCap );
		// }


		// foreach( $cap322s as $allCap  ) {
		// 	get_role( 'crayford_store_manager' )->add_cap( $allCap );
		// }
		
		// var_dump( $allCaps );
		echo '--------------------------';
		$order_id = 99697;
		$order = new WC_Order( $order_id );
		var_dump( $order->get_id() );
		$payment_method = get_post_meta( $order_id, '_payment_method', true );
		var_dump( $order->get_status() );
			

		$transaction_id = get_post_meta( $order_id, '_transaction_id', true );
		var_dump( $transaction_id );
		// $_woo_pp_txnData['refundable_txns'][] = array(
		// 	'txnID' => $transaction_id,
		// 	'amount' => $original_total,
		// 	'refunded_amount' => '',
		// 	'status' => 'Completed'
		// );
		// $_woo_pp_txnData['txn_type'] = 'sale';

		// add_post_meta( $new_order_id, '_payment_method', $payment_method );
		// add_post_meta( $new_order_id, '_woo_pp_txnData', $_woo_pp_txnData );
		// var_dump(  get_role( 'khalsa_tech' )->capabilities );

		die();
	}

	function create_role() {
		$caps = [ 'level_0', 'level_1', 'level_2', 'level_3', 'level_4', 'level_5', 'level_6', 'level_7', 'level_8', 'level_9', 'manage_woocommerce', 'read', 'read_shop_order', 'edit_shop_order', 'read_shop_order', 'delete_shop_order', 'edit_shop_orders', 'edit_others_shop_orders', 'publish_shop_orders', 'read_private_shop_orders', 'delete_shop_orders', 'delete_private_shop_orders', 'delete_published_shop_orders', 'delete_others_shop_orders', 'edit_private_shop_orders', 'edit_published_shop_orders', 'manage_shop_order_terms', 'edit_shop_order_terms', 'delete_shop_order_terms', 'assign_shop_order_terms', 'view_woocommerce_reports', 'administrator' ];
		// $capabilities = get_role( 'shop_manager' )->capabilities;.
		// var_dump(  get_role( 'shop_manager' ) );
		

		add_role(
			'crayford_store_manager',
			'Crayford Store',
			array(),
		);

		add_role(
			'bethnal_store_manager',
			'Bethnal Green Store',
			array(),
		);

		add_role(
			'premier_store_manager',
			'Premier Store',
			array(),
		);

		foreach( $caps as $cap  ) {
			get_role( 'crayford_store_manager' )->add_cap( $cap );
			get_role( 'bethnal_store_manager' )->add_cap( $cap );
			get_role( 'premier_store_manager' )->add_cap( $cap );
		}

		// $cap322s = ['read_shop_order', 'edit_shop_order', 'read_shop_order', 'delete_shop_order', 'edit_shop_orders', 'edit_others_shop_orders', 'publish_shop_orders', 'read_private_shop_orders', 'delete_shop_orders', 'delete_private_shop_orders', 'delete_published_shop_orders', 'delete_others_shop_orders', 'edit_private_shop_orders', 'edit_published_shop_orders', 'manage_shop_order_terms', 'edit_shop_order_terms', 'delete_shop_order_terms', 'assign_shop_order_terms', 'view_woocommerce_reports', 'list_users', 'remove_users', 'promote_users', 'manage_woocommerce','export', 'edit_product','read_product', 'delete_product','edit_products','edit_others_products', 'publish_products','read_private_products', 'delete_products', 'delete_private_products', 'delete_published_products', 'delete_others_products','edit_private_products', 'edit_published_products', 'manage_product_terms', 'edit_product_terms', 'delete_product_terms', 'assign_product_terms', 'edit_shop_coupon', 'read_shop_coupon', 'delete_shop_coupon', 'edit_shop_coupons', 'edit_others_shop_coupons', 'publish_shop_coupons', 'read_private_shop_coupons', 'delete_shop_coupons', 'delete_private_shop_coupons',  'delete_published_shop_coupons',  'delete_others_shop_coupons',  'edit_private_shop_coupons',  'edit_published_shop_coupons',  'manage_shop_coupon_terms', 'edit_shop_coupon_terms',  'delete_shop_coupon_terms',  'assign_shop_coupon_terms',  ];

		$tech_caps = [ 'level_0', 'level_1', 'level_2', 'level_3', 'level_4', 'level_5', 'level_6', 'level_7', 'level_8', 'level_9', 'manage_options', 'manage_links', 'switch_themes', 'edit_themes','activate_plugins','edit_plugins','edit_users','edit_files','moderate_comments','manage_categories','upload_files','import','unfiltered_html','edit_posts','edit_others_posts','edit_published_posts','publish_posts','edit_pages','level_10','edit_others_pages','edit_published_pages','publish_pages','delete_pages','delete_others_pages','delete_published_pages','delete_published_posts','delete_private_posts','edit_private_posts','read_private_posts','delete_private_pages','edit_private_pages','create_users','unfiltered_upload','edit_dashboard','update_plugins','delete_plugins','install_plugins','update_themes','install_themes','update_core','delete_posts','delete_others_posts','edit_theme_options','delete_themes','wpgmp_admin_overview','wpgmp_form_location','wpgmp_manage_location','wpgmp_form_map','wpgmp_manage_map','wpgmp_form_group_map','wpgmp_manage_group_map','wpgmp_manage_settings','edit_watermark','edit_others_watermarks','delete_watermarks','delete_others_watermarks','apply_watermark','wf2fa_activate_2fa_self','wf2fa_activate_2fa_others','wf2fa_manage_settings','rocket_manage_options','rocket_purge_cache','rocket_purge_posts','rocket_purge_terms','rocket_purge_users','rocket_purge_opcache','rocket_purge_cloudflare_cache','rocket_purge_sucuri_cache','rocket_preload_cache','rocket_regenerate_critical_css'];

		add_role(
			'khalsa_tech',
			'Khalsa Tech',
			array(),
		);

		foreach( $tech_caps as $cap  ) {
			get_role( 'khalsa_tech' )->add_cap( $cap );
		}

	}

	function khalsa_menu_adjustment() {
		$user = wp_get_current_user();
		$roles = ( array ) $user->roles;

		if( in_array( 'bethnal_store_manager', $roles ) || in_array( 'crayford_store_manager', $roles ) || in_array( 'premier_store_manager', $roles ) ) {
			// remove_submenu_page()
			// remove_submenu_page( 'admin.php' );
			remove_submenu_page('woocommerce', 'wc-admin' );
			remove_submenu_page('woocommerce', 'wc-order-export' );
			remove_submenu_page('woocommerce', 'woo_discount_rules' );
			remove_submenu_page('woocommerce', 'wc-reports' );
			remove_submenu_page('woocommerce', 'wc-status' );
			remove_submenu_page('woocommerce', 'wc-settings' );
			remove_submenu_page('woocommerce', 'wc-addons' );
			remove_submenu_page('woocommerce', 'wpo_wcpdf_options_page' );

			remove_submenu_page( 'edit.php?post_type=product', 'global_addons' );
			remove_menu_page( 'wc-admin&path=/analytics/revenue' );

			remove_menu_page('wc-admin&path=/analytics/overview');
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/marketing');
			// //Hide "Analytics → Overview".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/overview');
			// //Hide "Analytics → Products".
			
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/products');
			// //Hide "Analytics → Revenue".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/revenue');
			// //Hide "Analytics → Orders".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/orders');
			// //Hide "Analytics → Variations".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/variations');
			// //Hide "Analytics → Categories".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/categories');
			// //Hide "Analytics → Coupons".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/coupons');
			// //Hide "Analytics → Taxes".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/taxes');
			// //Hide "Analytics → Downloads".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/downloads');
			// //Hide "Analytics → Stock".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/stock');
			// //Hide "Analytics → Settings".
			remove_submenu_page('wc-admin&path=/analytics/overview', 'wc-admin&path=/analytics/settings');

			// //Hide "Marketing".
			remove_menu_page( 'wc-admin&path=/marketing' );



			remove_menu_page('monsterinsights_reports' );
			add_action('admin_head', array( $this, 'hide_wc_refund_button' ));
		}
		// remove_submenu_page
	}
		function role_filter( $query ) {
			if ( is_admin() && $query->query_vars['post_type'] == 'shop_order' ) {
				$user = wp_get_current_user();
				$roles = ( array ) $user->roles[0];
			// 	if ( in_array( 'bethnal_store_manager', $roles ) ) {
					// $query->set( 'meta_key', '_id_warehouse');
					// $query->set( 'meta_value', 1559 );
				// } else if ( in_array( 'crayford_store_manager', $roles ) ) {
					// $query->set( 'meta_key', '_id_warehouse');
					// $query->set( 'meta_value', 1558 );
				// }
			}
		}


		function hide_wc_refund_button() {

			global $post;
			if (strpos($_SERVER['REQUEST_URI'], 'post.php?post=') === false) {
				return;
			}

			if (empty($post) || $post->post_type != 'shop_order') {
				return;
			}
		?>
			<script>
			jQuery(function () {
					jQuery('.refund-items').hide();
					jQuery('.order_actions option[value=send_email_customer_refunded_order]').remove();
					if (jQuery('#original_post_status').val()=='wc-refunded') {
						jQuery('#s2id_order_status').html('Refunded');
					} else {
						jQuery('#order_status option[value=wc-refunded]').remove();
					}
					// jQuery('#ced_rnx_accept_return').hide();
					// jQuery('#ced_rnx_cancel_return').hide();
					
					// jQuery('#ced_rnx_order_return a.button').hide();
					// jQuery('#ced_rnx_order_exchange a.button').hide();
				});
			</script>
			<?php

		}

	function filter_woocommerce_admin_get_feature_config( $feature_config ) {   
		$feature_config['marketing'] = false;
		$feature_config['analytics'] = false;
		$feature_config['activity-panels'] = false;
		$feature_config['analytics-dashboard'] = false;
		$feature_config['analytics-dashboard/customizable'] = false;
		// var_dump( $feature_config );
	
		return $feature_config;
	}

	


	function default_payment_method() {
		if ( is_cart() || is_checkout() ) {
			WC()->session->set('chosen_payment_method', 'ppec_paypal');
		}
	}


	function task_buttons( $order_id ) { 
		$order = new WC_Order( $order_id );
		?>
		<?php if( get_post_meta( $order_id, '_complete_date', true ) ) : ?>
			<p style="font-size:18px;">Order was completed at <?php echo date_i18n( 'F j, Y', strtotime( get_post_meta( $order_id, '_complete_date', true ) ) ) ?></p> 
		<?php endif; ?>
		<div class="task-button">
			<a href="javascript:void(0)" id="aw-convo-toggle" class="button btn">Chat with us</a>
			<?php if( $this->check_exchange_btn( $order ) ) { ?>
				<a href="javascript:void(0)" id="aw-exchange-toggle" class="button btn">Arrange exchange</a>
			<?php } ?>
			<?php if( $this->check_refund_btn( $order ) ) { ?>
				<a href="javascript:void(0)" id="aw-refund-toggle" class="button btn">Arrange refund</a>
			<?php } ?>
		</div>
		<div class="task-holder">
			<div id="aw-convo-holder" class="task-modal-holder">
				<div class="aw-convo-holder-inner task-holder-inner">
					<div class="modal-header">
						<div class="modal-title">Conversation</div>
						<div class="modal-close">
						<svg height="15px" viewBox="0 0 329.26933 329" width="15px" xmlns="http://www.w3.org/2000/svg"><path d="m194.800781 164.769531 128.210938-128.214843c8.34375-8.339844 8.34375-21.824219 0-30.164063-8.339844-8.339844-21.824219-8.339844-30.164063 0l-128.214844 128.214844-128.210937-128.214844c-8.34375-8.339844-21.824219-8.339844-30.164063 0-8.34375 8.339844-8.34375 21.824219 0 30.164063l128.210938 128.214843-128.210938 128.214844c-8.34375 8.339844-8.34375 21.824219 0 30.164063 4.15625 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921875-2.089844 15.082031-6.25l128.210937-128.214844 128.214844 128.214844c4.160156 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921874-2.089844 15.082031-6.25 8.34375-8.339844 8.34375-21.824219 0-30.164063zm0 0"/></svg>

						</div>
					</div>
					<div class="modal-body">
						<p style="font-style:italic;">This is not a live chat. We will respond to your message as soon as possible </br>(this may not be on the same day).You will be
notified by email once we have replied.</br>Please note, we are unable to amend any orders once placed.</p>
						<?php
							do_action( 'woocommerce_aw_custom_hook', $order );
						?>
					</div>

				</div>
			</div>

			<div id="aw-refund-holder" class="task-modal-holder">
				<div class="aw-refund-holder-inner task-holder-inner">
					<div class="modal-header">
						<div class="modal-title">Refund History</div>
						<div class="modal-close">
						<svg height="15px" viewBox="0 0 329.26933 329" width="15px" xmlns="http://www.w3.org/2000/svg"><path d="m194.800781 164.769531 128.210938-128.214843c8.34375-8.339844 8.34375-21.824219 0-30.164063-8.339844-8.339844-21.824219-8.339844-30.164063 0l-128.214844 128.214844-128.210937-128.214844c-8.34375-8.339844-21.824219-8.339844-30.164063 0-8.34375 8.339844-8.34375 21.824219 0 30.164063l128.210938 128.214843-128.210938 128.214844c-8.34375 8.339844-8.34375 21.824219 0 30.164063 4.15625 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921875-2.089844 15.082031-6.25l128.210937-128.214844 128.214844 128.214844c4.160156 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921874-2.089844 15.082031-6.25 8.34375-8.339844 8.34375-21.824219 0-30.164063zm0 0"/></svg>

						</div>
					</div>
					<div class="modal-body">
						<?php
							do_action( 'woocommerce_aw_refund_hook', $order );
						?>
					</div>

				</div>
			</div>

			<div id="aw-exchange-holder" class="task-modal-holder">
				<div class="aw-exchange-holder-inner task-holder-inner">
					<div class="modal-header">
						<div class="modal-title">Exchange History</div>
						<div class="modal-close">
						<svg height="15px" viewBox="0 0 329.26933 329" width="15px" xmlns="http://www.w3.org/2000/svg"><path d="m194.800781 164.769531 128.210938-128.214843c8.34375-8.339844 8.34375-21.824219 0-30.164063-8.339844-8.339844-21.824219-8.339844-30.164063 0l-128.214844 128.214844-128.210937-128.214844c-8.34375-8.339844-21.824219-8.339844-30.164063 0-8.34375 8.339844-8.34375 21.824219 0 30.164063l128.210938 128.214843-128.210938 128.214844c-8.34375 8.339844-8.34375 21.824219 0 30.164063 4.15625 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921875-2.089844 15.082031-6.25l128.210937-128.214844 128.214844 128.214844c4.160156 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921874-2.089844 15.082031-6.25 8.34375-8.339844 8.34375-21.824219 0-30.164063zm0 0"/></svg>

						</div>
					</div>
					<div class="modal-body">
						<?php
							do_action( 'woocommerce_aw_exchange_hook', $order );
						?>
					</div>

				</div>
			</div>

			
		</div>
	<?php }

	function check_exchange_btn( $order ) {
		$ced_rnx_exchange = get_option('ced_rnx_exchange_enable', false);
		if( 'yes' == $ced_rnx_exchange ) {
			// $statuses = get_option('ced_rnx_exchange_order_status', array());
			// $order_status ="wc-".$order->get_status();
			// if(in_array($order_status, $statuses)) {
			// 	$order_date = date_i18n( 'F j, Y', strtotime( $order->get_date_created()  ) );
			// 	$today_date = date_i18n( 'F j, Y' );
			// 	$order_date = strtotime($order_date);
			// 	$today_date = strtotime($today_date);
			// 	$days = $today_date - $order_date;
			// 	$day_diff = floor($days/(60*60*24));
			// 	$day_allowed = get_option('ced_rnx_exchange_days', false);
			// 	if($day_allowed >=$day_diff && $day_allowed != 0) {
					return true;
				// } else {
				// 	return false;
				// }
			// } else {
			// 	return false;
			// }
		} else {
			return false;
		}
	}

	function check_refund_btn( $order ) {
		$ced_rnx_return = get_option('ced_rnx_return_enable', false);
		if( 'yes' == $ced_rnx_return ) {
			// $statuses = get_option('ced_rnx_return_order_status', array());
			// $order_status ="wc-".$order->get_status();
			// if(in_array($order_status, $statuses)) {
			// 	$order_date = date_i18n( 'F j, Y', strtotime( $order->get_date_created()  ) );
			// 	$today_date = time(); // or your date as well
			// 	$order_date = strtotime($order_date);
			// 	$days = $today_date - $order_date;
			// 	$day_diff = floor($days/(60*60*24));
			// 	$day_allowed = get_option('ced_rnx_return_days', false);
			// 	if( isset($ced_rnx_catalog_refund_day) && $ced_rnx_catalog_refund_days != 0 ) {
			// 		return true;
			// 	} else {
			// 		if($day_allowed >= $day_diff && $day_allowed != 0) {
						return true;
					// } else {
				// 		return false;
				// 	}
				// }
			// } else {
			// 	return false;
			// }
		} else {
			return false;
		}
	}

	function shipping_desc_modal( $method, $index ) {
		$method_slug = sanitize_title_with_dashes( $method->ID );
		// $current_method = WC()->session->get( 'chosen_shipping_methods' )[0];
		// $current_method_slug = sanitize_title_with_dashes( $current_method );
		?>
		<div id="<?php echo $method_slug ?>" class="shipping-desc-modal">
			<div class="shipping-desc-modal-inner">
				<div class="entry-content">
					<div class="detail-text">
						<h4>Delivery Options </h4>
						<p>We offer several delivery options.</br>Please select an option and be sure to read the delivery details carefully in the orange box.</p>
					</div>
				</div>
				<div class="action">
					<button class="sp-cancel shipping-cf-btn" style="display:none!important;" data-method=<?php echo $method_slug ?>>Cancel</button>
					<button class="sp-confirm shipping-cf-btn" data-method=<?php echo $method_slug ?>>Confirm</button>
				</div>
			</div>
		</div>
	<?php } 
 
	// function register_validate_fields( $username, $email, $errors ) {
	

	
	// }

	function khalsa_extra_new_order_statuses() {
		register_post_status( 'wc-ptrf', array(
			'label'                     => _x( 'Partial refund', 'Order status', 'woocommerce' ),
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Partial refund <span class="count">(%s)</span>', 'Partial refund<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );
		register_post_status( 'wc-picking', array(
			'label'                     => _x( 'Picking', 'Order status', 'woocommerce' ),
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Picking <span class="count">(%s)</span>', 'Picking<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );
			
		register_post_status( 'wc-exrf', array(
			'label'                     => 'Exchange Refund',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Exchange Refund <span class="count">(%s)</span>', 'Exchange Refund<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );

		register_post_status( 'wc-excp', array(
			'label'                     => 'Exchange Completed',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Exchange Completed <span class="count">(%s)</span>', 'Exchange Completed<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );

		register_post_status( 'wc-exrv', array(
			'label'                     => 'Exchange Reversed',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Exchange Reversed <span class="count">(%s)</span>', 'Exchange Reversed<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );

		register_post_status( 'wc-exrm', array(
			'label'                     => 'Exchange Removed',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Exchange Removed <span class="count">(%s)</span>', 'Exchange Removed<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );

		register_post_status( 'wc-exrvrf', array(
			'label'                     => 'Exchange Reverse Refund',
			'public'                    => true,
			'exclude_from_search'       => false,
			'show_in_admin_all_list'    => true,
			'show_in_admin_status_list' => true,
			'label_count'               => _n_noop( 'Exchange Reverse Refund <span class="count">(%s)</span>', 'Exchange Reverse Refund<span class="count">(%s)</span>', AW_TEXTDOMAIN )
		) );

		// register_post_status( 'wc-status-a', array(
		// 	'label'                     => _x( 'Invoiced', 'Order status', 'woocommerce' ),
		// 	'public'                    => true,
		// 	'exclude_from_search'       => false,
		// 	'show_in_admin_all_list'    => true,
		// 	'show_in_admin_status_list' => true,
		// 	'label_count'               => _n_noop( 'Invoiced <span class="count">(%s)</span>', 'Invoiced<span class="count">(%s)</span>', 'woocommerce' )
		// ) );

		// register_post_status( 'wc-status-b', array(
		// 	'label'                     => _x( 'Invoiced', 'Order status', 'woocommerce' ),
		// 	'public'                    => true,
		// 	'exclude_from_search'       => false,
		// 	'show_in_admin_all_list'    => true,
		// 	'show_in_admin_status_list' => true,
		// 	'label_count'               => _n_noop( 'Invoiced <span class="count">(%s)</span>', 'Invoiced<span class="count">(%s)</span>', 'woocommerce' )
		// ) );
	}

	function khalsa_register_bulk_action( $bulk_actions ) {
		$bulk_actions['mark_on-hold'] = __( 'Change status to incomplete', 'woocommerce' );
		return $bulk_actions;
	}


	function khalsa_order_status_top_changed( $views ) {
		if( isset( $views['wc-on-hold'] ) ) {
			$views['wc-on-hold'] = str_replace( 'On hold', __( 'Incomplete', 'woocommerce'), $views['wc-on-hold'] );
		}
		return $views;
	}

	function action_woocommerce_order_refunded( $order_id, $refund_id ) {
		$order = wc_get_order( $order_id );

		$remain_amount = $order->get_remaining_refund_amount();
		// $shipping_total = $order->get_shipping_total();
		// if( $remain_amount == $shipping_total ) {
			// $order->update_status( 'refunded', 'Order has no item left to refund.' );
		// } else if( $remain_amount > 0 ) {
		// 	$order->update_status( 'wc-ptrf', 'Order still have amount to refund.' );
		// }

		if( $remain_amount > 0 ) {
			$order->update_status( 'wc-ptrf', 'Order still have amount to refund.' );
		}
	}

	// Register in wc_order_statuses.
	function khalsa_new_wc_order_statuses( $order_statuses ) {
		$order_statuses['wc-ptrf'] = _x( 'Partial Refund', 'Order status', 'woocommerce' );
		$order_statuses['wc-picking'] = _x( 'Picking', 'Order status', 'woocommerce' );
		$order_statuses['wc-on-hold'] = _x( 'Incomplete', 'Order status', 'woocommerce' );
		$order_statuses['wc-exrf'] = _x( 'Exchange Refund', 'Order status', 'woocommerce' );
		$order_statuses['wc-excp'] = _x( 'Exchange Completed', 'Order status', 'woocommerce' );
		$order_statuses['wc-exrv'] = _x( 'Exchange Reverse', 'Order status', 'woocommerce' );
		$order_statuses['wc-exrm'] = _x( 'Exchange Removed', 'Order status', 'woocommerce' );
		$order_statuses['wc-exrvrf'] = _x( 'Exchange Reverse Refund', 'Order status', 'woocommerce' );

		// var_dump( $order_statuses );
		
		return $order_statuses;
	}


	
	function remove_quick_links( $views ) {
		$remove_views = [ 'mine','draft','trash','wc-exchange-request','wc-exchange-approve','wc-exchange-cancel' ];

		foreach( (array) $remove_views as $view )
		{
			if( isset( $views[$view] ) )
				unset( $views[$view] );
		}
		return $views;
	}

	function khalsa_handle_picking_status( $order_ids ) {
		if ( !empty( $order_ids ) ) {
			foreach( $order_ids as $order_id ) {
				$order = wc_get_order( $order_id );
				if ( $order->has_status('processing') ) {
					$order->update_status( 'wc-picking', 'Automatic change to Picking when Picking PDF has been printed' );
				}
			}
		}
	}

	function khalsa_handle_export_csv( $order_ids ) {
		if ( !empty( $order_ids ) ) {
			foreach( $order_ids as $order_id ) {
				$order = wc_get_order( $order_id );
				if ( $order->has_status('picking') || $order->has_status('wc-picking') ) {
					if( $this->is_exchange_completed( $order_id ) ) {
						$order->update_status( 'wc-excp', 'Automatic change to Exchange Completed when CSV exported' );
					} else {
						$order->update_status( 'completed', 'Automatic change to Completed when CSV exported' );
					}
				}
			}
		}
	}

	function khalsa_handle_exchange_refund( $order_ids ) {
		if ( !empty( $order_ids ) ) {
			foreach( $order_ids as $order_id ) {
				$order = wc_get_order( $order_id );
				if ( $order->has_status('picking') || $order->has_status('wc-picking') ) {
					$order->update_status( 'wc-exrf', 'User exchange requested.' );
				}
			}
		}
	}

	function is_exchange_completed( $order_id ) {
		$value = get_post_meta( $order_id, '_exchange_completed', true );
		if ( $value && $value == 1 ) {
			return true;
		} else {
			return false;
		}
	}


	function social_login() {
		echo '<div style="text-align:center;">  OR Login With  </div>';
		echo do_shortcode('[miniorange_social_login]');
	}

	function social_register() {
		echo '<div style="text-align:center;">  OR Register With  </div>';
		echo do_shortcode('[miniorange_social_login]');
	}

	function aw_product_warehouse() {
		register_taxonomy( 'product-warehouse' , array( 'product' ), array(
			'hierarchical'      => true,
			'labels'            => array(
				'name'              => esc_html__( 'Warehouses',         AW_TEXTDOMAIN ),
				'singular_name'     => esc_html__( 'Warehouse',          AW_TEXTDOMAIN ),
				'menu_name'         => esc_html__( 'Warehouses',         AW_TEXTDOMAIN ),
				'all_items'         => esc_html__( 'All Warehouses',     AW_TEXTDOMAIN ),
				'edit_item'         => esc_html__( 'Edit Warehouse',     AW_TEXTDOMAIN ),
				'view_item'         => esc_html__( 'View Warehouse',     AW_TEXTDOMAIN ),
				'update_item'       => esc_html__( 'Update Warehouse',   AW_TEXTDOMAIN ),
				'add_new_item'      => esc_html__( 'Add New Warehouse',  AW_TEXTDOMAIN ),
				'new_item_name'     => esc_html__( 'New Warehouse Name', AW_TEXTDOMAIN ),
				'parent_item'       => esc_html__( 'Parent Warehouse',   AW_TEXTDOMAIN ),
				'parent_item_colon' => esc_html__( 'Parent Warehouse:',  AW_TEXTDOMAIN ),
				'search_items'      => esc_html__( 'Search Warehouses',  AW_TEXTDOMAIN ),
			),
			'public'            => true,
			'show_ui'           => true,
			'show_in_nav_menus' => true,
			'show_admin_column' => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'product-warehouse' ),
		));
	}

	function aw_warehouse_add_new_meta_field() {
		?>
		<div class="form-field">
			<label for="warehouse-tag"><?php _e('Tag Color', AW_TEXTDOMAIN); ?></label>
			<input type="color" id="warehouse-tag" name="warehouse-tag">
		</div>
		<?php

	}

	function aw_warehouse_edit_meta_field( $term ) {
		$term_id = $term->term_id;

		$warehouse_tag = get_term_meta( $term_id, '_warehouse_tag', true );
		$eskimo_id = get_term_meta( $term_id, '_eskimo_id', true );
		?>
		<tr class="form-field">
			<th scope="row" valign="top"><label for="warehouse-tag"><?php _e('Tag Color', AW_TEXTDOMAIN); ?></label></th>
			<td>
				<input type="color" id="warehouse-tag" name="warehouse-tag" value="<?php echo $warehouse_tag ?>">
			</td>
		</tr>

		<tr class="form-field">
			<th scope="row" valign="top"><label for="eskimo-id"><?php _e('Eskimo ID', AW_TEXTDOMAIN); ?></label></th>
			<td>
				<input type="text" id="eskimo-id" name="eskimo-id" value="<?php echo $eskimo_id ?>" disabled>
			</td>
		</tr>
		<?php
	}

	function save_warehouse_custom_meta( $term_id ) {
		$warehouse_tag = isset( $_POST['warehouse-tag'] ) ? $_POST['warehouse-tag'] : null;
		if ( $warehouse_tag ) {
			update_term_meta( $term_id, '_warehouse_tag', $warehouse_tag );
		} else {
			delete_term_meta( $term_id, '_warehouse_tag', null );
		}

		$eskimo_id = isset( $_POST['eskimo-id'] ) ? $_POST['eskimo-id'] : null;
		if ( $eskimo_id ) {
			update_term_meta( $term_id, '_eskimo_id', $eskimo_id );
		} else {
			delete_term_meta( $term_id, '_eskimo_id', null );
		}
	}


	function khalsa_order_extra_columns( $columns ) {

		$columns["warehouse"] = "Warehouse";
		return $columns;
	}

	function khalsa_order_cpt_column( $colname, $cptid ) {
		// add Styref and School Column
		if ( $colname == 'warehouse' ) {
			$order = wc_get_order( $cptid );
			$items = $order->get_items();
			$term_id = get_post_meta( $cptid, '_id_warehouse', true );
			$note = get_post_meta( $cptid, '_note_warehouse', true );
			$term = get_term_by( 'term_id', $term_id, 'product-warehouse' );
			$color = get_term_meta( $term_id, '_warehouse_tag', true );

			// if ( $note == 'Order contains school product From Crayford & Bethnal Green' ) {
			// 	echo '<a class="order-warehouse" href="'.add_query_arg( 'wg_id', 1559, admin_url('edit.php?post_type=shop_order') ).'" style="background-color:'.get_term_meta( 1559, '_warehouse_tag', true ).';"><span style="background-color:'.get_term_meta( 1559, '_warehouse_tag', true ).';">'. $term->name .'</span></a> | <a class="order-warehouse" href="'.add_query_arg( 'wg_id', 1558, admin_url('edit.php?post_type=shop_order') ).'" style="background-color:'.get_term_meta( 1558, '_warehouse_tag', true ).';"><span style="background-color:'.get_term_meta( 1558, '_warehouse_tag', true ).';">'. 'Bethal Green' .'</span></a> ';

			// 	echo '</br><span style="font-size:10px;" class="description">'.$note.'</span>';
			// } else {

				echo '<a class="order-warehouse" href="'.add_query_arg( 'wg_id', $term_id, admin_url('edit.php?post_type=shop_order') ).'" style="background-color:'.$color.';"><span style="background-color:'.$color.';">'. $term->name .'</span></a>';

				echo '</br><span style="font-size:10px;" class="description">'.$note.'</span>';
			// }


			// if ( !empty( $wh ) ) {
			// 	$wg_arr = array();
			// 	foreach ( $wh as $r ) {
			// 		$term = get_term_by( 'term_id', $r, 'product-warehouse' );
			// 		$color = get_term_meta( $r, '_warehouse_tag', true );
			// 		if ( $color ) {
			// 			$wg_arr[ $r ] = '<a class="order-warehouse" href="'.add_query_arg( 'wg_id', $r, admin_url('edit.php?post_type=shop_order') ).'" style="background-color:'.$color.';"><span style="background-color:'.$color.';">'. $term->name .'</span></a>';
			// 		} else {
			// 			$wg_arr[ $r ] = '<a href="'.add_query_arg( 'wg_id', $r, admin_url('edit.php?post_type=shop_order') ).'">'. $term->name .'</a>';
			// 		}
					
			// 	}

			// 	echo implode( ' ' , $wg_arr );
			// }
		}
	}

	function warehouse_filter( $query ) {
		if ( is_admin() && $query->query_vars['post_type']  ) {
			if ( 'shop_order' == $query->query_vars['post_type'] ) {
				$warehouse_id = isset( $_GET['wg_id'] ) ? $_GET['wg_id'] : null;
				if ( $warehouse_id ) {
					// $query->set( 'orderby', 'post__in' );
					// $query->set( 'post__in', $orders );
					$query->set( 'meta_key', '_id_warehouse');
					$query->set( 'meta_value', $warehouse_id );
					
				}
			}
		}
	}

	function warehouse_data(  $item_id, $item, $product ) {
		if ( is_admin() ) {
			if ( $product ) {
				if ( $product->get_parent_id() ) {
					$post_id = $product->get_parent_id();
				} else {
					$post_id = $product->get_id();
				}

				$warehouses = get_the_terms( $post_id, 'product-warehouse' );
				if ( !empty( $warehouses ) ) {
					echo 'Warehouse: ';
					foreach ($warehouses as $warehouse) {
						echo $warehouse->name . ', ';
					}
				}
			}

			// echo $warehouse;
		}
	}

	// function get_orders_by_warehouse( $warehouse ) {
	// 	$warehouse_orders = $this->warehouse_orders;
		
	// 	return $warehouse_orders[ $warehouse ];
	// }

	// function warehouse_orders() {
	// 	$warehouse_orders = array();
	// 	$orders = wc_get_orders( array( 'posts_per_page' => -1 ) );
	// 	foreach ( $orders as $order ) {
	// 		$wh = array();
	// 		$items = $order->get_items();
	// 		foreach ( $items as $item ) {
	// 		    $product_id = $item['product_id'];
	// 		    $product_warehouses = get_the_terms( $product_id, 'product-warehouse' );
	// 		    if ( $product_warehouses ) {
	// 			    foreach ( $product_warehouses as $product_warehouse ) {
	// 			    	if ( !in_array( $product_warehouse , $wh ) ) {
	// 			    		$wh[] = $product_warehouse->term_id;
	// 			    	}
	// 			    }
	// 		    }
	// 		}
		

	// 		if ( !empty( $wh ) ) {
	// 			foreach ($wh as $wh_id) {
	// 				$warehouse_orders[ $wh_id ][] = $order->ID;
	// 			}
	// 		}

	// 	}

	// 	$this->warehouse_orders = $warehouse_orders;

	// }

		// Assign warehouse information using the order's items and fulfillment details.
		function assign_warehouse( $order ) {
		// Order include school product -> type = school ( Priority is warehouse contain school product )
		// Order dont have school product -> bethnal green ... 
		// 1558 = Bethnal Green
		// 1559 = Crayford
		$items = $order->get_items();
		$plain_id = $this->plain->term_id;
		$order_type = array();
		foreach ( $items as $item ) {
			$term_arr = array();
			$product_id = $item->get_product_id();
			$terms = get_the_terms( $product_id, 'product_cat' );
			// if ( !empty( $terms ) ) {
			// 	foreach ( $terms as $term ) {
			// 		$term_arr[] = $term->term_id;
			// 	}
			// }
			

			// if ( in_array( $plain_id , $term_arr ) ) {
			// 	$order_type[] = 'plain';
			// } else {
			// 	$order_type[] = 'school';
			// $order_school_items[] = $product_id;
			// }

			if ( has_term( $plain_id, 'product_cat', $product_id ) ) {
				$order_type[] = 'plain';
			} else {
				$order_type[] = 'school';
				$order_school_items[] = $product_id;
			}

			$product_warehouses = get_the_terms( $product_id, 'product-warehouse' );
		    if ( $product_warehouses ) {
			    foreach ( $product_warehouses as $product_warehouse ) {
			    	if ( !in_array( $product_warehouse , $wh ) ) {
			    		$wh[] = $product_warehouse->term_id;
			    	}
			    }
		    }

		}

		$available_wh = array_unique( $wh );

		if ( in_array( 'school' , $order_type ) ) {
			$_type = 'school_prod';
		} else {
			$_type = 'plain_prod';
		}

		// var_dump( $available_wh );

		switch ( $_type ) {
			case 'plain_prod':
				$warehouse_id = 1558;
				$warehouse_eskimo_id = 1;
				$warehouse_note = 'Order contains all plain products';
				break;

			case 'school_prod':
				if ( in_array( 1559 , $available_wh ) && in_array( 1558 , $available_wh ) ) { // crayford
					//get all school products
					foreach ( $order_school_items as $order_school_item ) {
						$school_wh = get_the_terms( $order_school_item, 'product-warehouse' );
						if ( $school_wh ) {
							foreach ( $school_wh as $_warehouse ) {
								if ( !in_array( $_warehouse , $_wh ) ) {
									$_wh[] = $_warehouse->term_id;
								}
							}
						}
					}

					if( in_array( 1559, $_wh ) ) {
						$warehouse_id = 1559;
						$warehouse_eskimo_id = 2;
						$warehouse_note = 'Order contains school product From Crayford & Bethnal Green';
					} else {
						$warehouse_id = 1558;
						$warehouse_eskimo_id = 1;
						$warehouse_note = 'Order contains school product From Bethnal Green';
					}

				} else if( in_array( 1559 , $available_wh ) ) {
					$warehouse_id = 1559;
					$warehouse_eskimo_id = 2;
					$warehouse_note = 'Order contains school product From Crayford';
				} else {
					$warehouse_id = 1558;
					$warehouse_eskimo_id = 1;
					$warehouse_note = 'Order contains school product From Bethnal Green';
				}
				break;
			
			default:
				$warehouse_id = 1558;
				$warehouse_eskimo_id = 1;
				$warehouse_note = '';
				break;
		}

		// add warehouse to order
		// add note to order
		update_post_meta( $order->get_id(), '_id_warehouse', $warehouse_id  );
		update_post_meta( $order->get_id(), '_collect_warehouse', $warehouse_eskimo_id  );
		update_post_meta( $order->get_id(), '_note_warehouse', $warehouse_note );
		$eskimo_warehouse['warehouse_id'] = $warehouse_id;
		$eskimo_warehouse['warehouse_eskimo_id'] = $warehouse_eskimo_id;
		$eskimo_warehouse['warehouse_note'] = $warehouse_note;

	}



	function get_eskimo_cat( $eskimo_cat ) {
		$taxanomy_prefix = 'mcat-';
		$web_slug = sanitize_title_with_dashes( $taxanomy_prefix . ' ' . $eskimo_cat );
		
		$args = array(
			'hide_empty' => false, // also retrieve terms which are not used yet
			'meta_query' => array(
			    array(
			       'key'       => '_web_slug',
			       'value'     => $web_slug,
			       'compare'   => 'LIKE'
			    )
			),
		);

		$woocommerce_cat_terms = get_terms( $args );
		if ( !empty( $woocommerce_cat_terms ) ) {
			return $woocommerce_cat_terms[0];
		} else {
			return false;
		}
	}

	function school_box() {
		global $aw_school,$aw_manufacturer,$post;
		$schools = $aw_school->schools;
		$school_options = array();
		foreach ( $schools as $school ) {
			$school_options[ $school->ID ] = $school->post_title;
		}

		$cmb = new_cmb2_box( 
			array(
				'id'           => 'product_school',
				'title'        => 'Info',
				'object_types' => array( 'product' ), // post type
				'context'      => 'side', //  'normal', 'advanced', or 'side'
				'priority'     => 'high',  //  'high', 'core', 'default' or 'low'
			)
		);

		// $cmb->add_field( 
		// 	array(
		// 		'name'  => 'School',
		// 		'id'      => 'aw-school',
		// 		'type'    => 'select',
		// 		'show_option_none' => true,
		// 		'options'  => $school_options,
		// 		// 'attributes' => array( 'multiple' => true )
		// 	)
		// );

		// multiple school
		$cmb->add_field( 
			array(
				'name'  => 'School',
				'id'      => 'aw-school',
				'type'    => 'multiple_select',
				'options'  => $school_options,
				'attributes' => array( 'multiple' => true )
			)
		);

		$manufacture_options = $aw_manufacturer->get_manufactures_id_array();


		$cmb->add_field( 
			array(
				'name'  => 'Manufacturer',
				'id'      => 'aw-manufacture',
				'type'    => 'select',
				'show_option_none' => true,
				'options'  => $manufacture_options,
			)
		);

		// Sizing Gudide based on manufacture
		$post_id = isset( $_GET['post'] ) ? $_GET['post'] : null;
		$size_guide_options = array();
		if ( $post_id ) {
			$manufacture = get_post_meta( $post_id, 'aw-manufacture', true );
			$size_guides = get_post_meta( $manufacture, '_product_type', false );
			if ( $size_guides ) {
				$size_guide_options = array();
				foreach ( $size_guides as $size_guide ) {
					$guide = get_post( $size_guide );
					$size_guide_options[ $size_guide ] = $guide->post_title;
				}
			}

			asort( $size_guide_options );
		}+
		


		$cmb->add_field( 
			array(
				'name'  => 'Size Guides',
				'id'      => 'aw-guide',
				'type'    => 'multiple_select',
				'show_option_none' => true,
				'options'  => $size_guide_options,
				'attributes' => array( 'multiple' => true )
			)
		);

		$cmb->add_field( 
			array(
				'name'  => 'Information & Care',
				'id'      => 'aw-information',
				'type'    => 'textarea',
			)
		);

		$cmb->add_field( 
			array(
				'name'  => 'Recommended Quantity',
				'id'      => 'aw-rec-quantity',
				'type'    => 'text',
			)
		);

		$cmb->add_field( 
			array(
				'name'  => 'Product Slider Shortcode',
				'id'      => 'aw-product-slider',
				'type'    => 'text',
			)
		);
	}


	
	// Synchronize school product associations when a WooCommerce product is saved.
	function sync_on_product_save( $product_id, $product, $update ) {
		if ( $update ) {
			$product = wc_get_product( $product_id );
			// if ( $product ) {
			// 	$school = isset( $_POST['aw-school'] ) ? $_POST['aw-school'] : null;
			// 	$old_school = get_post_meta( $product_id, 'aw-school', true );
			// 	// delete old school
				// delete_post_meta( $old_school, '_product', $product_id );

				// add if have school
			// 	if ( $school && '' != $school ) {
			// 		add_post_meta( $school, '_product', $product_id, false );
			// 	}
			// }
			
			// Multiple school selection
			if ( $product ) {
				$old_schools = get_post_meta( $product_id, 'aw-school', true );
				$schools = isset( $_POST['aw-school'] ) ? $_POST['aw-school'] : null;

				// var_dump( $product );
				
				if( $schools ) {
					if ( $old_schools != $schools ) {
						// remove product from unselected school
						if ( $old_schools && $old_schools != '' ) {
							foreach ( $old_schools as $old_school ) {

								if ( !in_array( $old_school , $schools ) ) {
									$old_sc_products = get_post_meta( $old_school, '_products', true );
									$old_sc_products_arr = unserialize( $old_sc_products );
									$key = array_search( $product_id, $old_sc_products_arr );
									$new_sc_products_arr = $old_sc_products_arr;
									if ( $key ) {
										unset( $new_sc_products_arr[ $key ] );
									}
									$new_sc_products = serialize( $new_sc_products_arr );
									// var_dump( $old_school );
									update_post_meta( $old_school, '_products', $new_sc_products, $old_sc_products );
									$this->create_log( $old_school, $new_sc_products, $old_sc_products );
								}
							}
						}

						// var_dump( $schools );
						// die();

						if ( $schools ) {
							foreach ( $schools as $school ) {
								$new_products = array();
								$old_products = get_post_meta( $school, '_products', true );
								if ( !$old_products || $old_products == '' ) { // new product add to school
									$new_products[] = $product_id;
									$srl_newproduct = serialize( $new_products );
									add_post_meta( $school, '_products', $srl_newproduct );
								} else {  // update new products belong to school
									$old_products_arr = unserialize( $old_products );
									$new_products_arr = $old_products_arr;
									if ( !in_array( $product_id , $old_products_arr ) ) {
										$new_products_arr[] = $product_id;
									}
									$srl_newproduct = serialize( $new_products_arr );
									update_post_meta( $school, '_products', $srl_newproduct, $old_products );
									$this->create_log( $school, $srl_newproduct, $old_products );
								}
							}
						}

					}
				}
			}
		}
		// single school selection
	}

	function size_guide_save( $product_id ) {
		// $manufacture = isset( $_POST['aw-manufacture'] ) ? $_POST['aw-manufacture'] : null;
		// $guides = isset( $_POST['aw-guide'] ) ? $_POST['aw-guide'] : null;

		// if ( $manufacture ) {
		// 	if ( $guides ) {
		// 		$available_guid  = get_post_meta( $manufacture, '_product_type', false );
		// 		$check = 0;
		// 		foreach ( $guides as $guide ) {
		// 			if ( !in_array( $guide , $available_guid ) ) {
		// 				$check++;
		// 			}
		// 		}
		// 		if ( $check == 0 ) {
		// 			update_post_meta( $product_id, 'aw-guide', $guides );
		// 		} else {
		// 			delete_post_meta( $product_id, 'aw-guide' );
		// 		}
		// 	} else {
		// 		delete_post_meta( $product_id, 'aw-guide' );
		// 	}
		// } else {
		// 	delete_post_meta( $product_id, 'aw-guide' );
		// }

	}

	// My Account Page Improve
	function remove_dashboard( $items ) {
	    unset($items['dashboard']);
	    return $items;            
	}



	function redirect_to_family( $redirect, $user ) {

	    $redirect_page_id = url_to_postid( $redirect );
	    $checkout_page_id = wc_get_page_id( 'checkout' );

	    if ($redirect_page_id == $checkout_page_id) {
	        return $redirect;
	    }

	    return get_permalink(get_option('woocommerce_myaccount_page_id')) . 'family/';

	}




	function allen__account_menu_items( $items ) {
		$user = wp_get_current_user();
		$roles = ( array ) $user->roles;
		if ( in_array( 'vendor' , $roles ) ) {
			$items = array(
				// 'dashboard'         => __( 'Home', AW_TEXTDOMAIN ),
				// 'family'       => __( 'Family', AW_TEXTDOMAIN ),
				'orders'            => __( 'Orders', AW_TEXTDOMAIN ),
				'edit-account'      => __( 'Account Detail', AW_TEXTDOMAIN ),
				'edit-address'		 => __( 'Address', AW_TEXTDOMAIN ),	
				'customer-logout'   => __( 'Logout', AW_TEXTDOMAIN ),
			);
		} else {
			$items = array(
				// 'dashboard'         => __( 'Home', AW_TEXTDOMAIN ),
				// 'family'       => __( 'Family', AW_TEXTDOMAIN ),
				'orders'            => __( 'Orders', AW_TEXTDOMAIN ),
				'edit-account'      => __( 'Account Detail', AW_TEXTDOMAIN ),
				'edit-address'		 => __( 'Address', AW_TEXTDOMAIN ),	
				'customer-logout'   => __( 'Logout', AW_TEXTDOMAIN ),
			);
		}
		return $items;
	}




	function allen_add_endpoint() {
		add_rewrite_endpoint( 'family', EP_PAGES );
		add_rewrite_endpoint( 'add-child', EP_PAGES );
		add_rewrite_endpoint( 'child', EP_PAGES );
	}

	function family_endpoint_content() {
		global $aw_template;
		$aw_template->load_template('family');
	}

	function child_endpoint_content() {
		global $aw_template;
		$aw_template->load_template('child');
		do_action( 'aw_after_child_form' );
	}

	function add_child_endpoint_content() {
		global $aw_template;
		$aw_template->load_template('add-child');
		do_action( 'aw_after_add_child_form' );
	}

	function cmb2_render_callback_for_multiple_select( $field, $escaped_value, $object_id, $object_type, $field_type_object ) {
		$select_multiple = '<select class="widefat" multiple name="' . $field->args['_name'] . '[]" id="' . $field->args['_id'] . '"';
		foreach ( $field->args['attributes'] as $attribute => $value ) {
			$select_multiple .= " $attribute=\"$value\"";
		}
		$select_multiple .= ' />';
		foreach ( $field->options() as $value => $name ) {

			$selected = ( $escaped_value && in_array( $value, $escaped_value ) ) ? 'selected="selected"' : '';
			$select_multiple .= '<option class="cmb2-option" value="' . esc_attr( $value ) . '" ' . $selected . '>' . esc_html( $name ) . '</option>';
		}
		$select_multiple .= '</select>';
		$select_multiple .= $field_type_object->_desc( true );
		echo $select_multiple; // WPCS: XSS ok.
	}

	function cmb2_sanitize_multiple_select_callback( $override_value, $value ) {
		if ( is_array( $value ) ) {
			foreach ( $value as $key => $saved_value ) {
				$value[$key] = sanitize_text_field( $saved_value );
			}
			return $value;
		}
		return;
	}

	function buy_for_child() {
		$child = isset( $_GET['child'] ) ? $_GET['child'] : null;
		if ( $child ) {
			echo '<input type="hidden" name="child" value="'. esc_html( $child ) .'">';
		}
	}

	// modify add to cart action
	function action_woocommerce_add_to_cart_item( $cart_item_key, $product_id, $quantity, $variation_id, $variation, $cart_item_data ) { 
		$child = isset( $_REQUEST['child'] ) ? $_REQUEST['child'] : null;
		if ( $child ) {

			$cart_contents = WC()->cart->cart_contents;

			$childs_arr = isset( $cart_contents[ $cart_item_key ]['child'] ) ? $cart_contents[ $cart_item_key ]['child'] : null;
			if ( !$childs_arr ) {
				$cart_contents[ $cart_item_key ]['child'][ $child ] = $quantity;
			}
			// $cart_contents[ $cart_item_key ]['child']

			// var_dump( $quantity );
			// var_dump( $cart_contents  );

		}
		WC()->cart->cart_contents = $cart_contents;


		// var_dump(  );

		// die();
	}

	function add_schools_to_variation( $loop, $variation_data, $variation ) {
		global $aw_school;
		$schools = $aw_school->get_schools();
		$options = array();
		foreach ( $schools as $school ) {
			$options[ $school->ID ] = $school->post_title; 
		}
		$this->woocommerce_wp_select_multiple( array(
			'id' => 'school_field[' . $loop . ']',
			'name'=> 'school_field[' . $loop . '][]',
			'class' => 'aw-variation-school-select',
			'label' => __( 'Schools', 'woocommerce' ),
			'options' => $options,
			'value' => get_post_meta( $variation->ID, '_variation_schools', true )
			)
		);
	}
 
	function save_school_field_variations( $variation_id, $i ) {
		$school_field = $_POST['school_field'][$i];
		if ( isset( $school_field ) ) {
			update_post_meta( $variation_id, '_variation_schools', $school_field );
		} else {
			delete_post_meta( $variation_id, '_variation_schools' );
		}
		die();
	}

	// function add_school_field_variation_data( $variations ) {
	// 	$variations['school_field'] = '<div class="woocommerce_school_field">School: <span>' . get_post_meta( $variations[ 'variation_id' ], '_variation_schools', true ) . '</span></div>';
	// 	return $variations;
	// }

	function woocommerce_wp_select_multiple( $field ) {
		global $thepostid, $post;
	 
		$thepostid              = empty( $thepostid ) ? $post->ID : $thepostid;
		$field['class']         = isset( $field['class'] ) ? $field['class'] : 'select short aw-variation-school-select';
		$field['wrapper_class'] = isset( $field['wrapper_class'] ) ? $field['wrapper_class'] : '';
		$field['name']          = isset( $field['name'] ) ? $field['name'] : $field['id'];
		$field['value']         = isset( $field['value'] ) ? $field['value'] : ( get_post_meta( $thepostid, $field['id'], true ) ? get_post_meta( $thepostid, $field['id'], true ) : array() );
	 
		echo '<p class="form-field ' . esc_attr( $field['id'] ) . '_field ' . esc_attr( $field['wrapper_class'] ) . '"><label for="' . esc_attr( $field['id'] ) . '">' . wp_kses_post( $field['label'] ) . '</label><br/><select id="' . esc_attr( $field['id'] ) . '" name="' . esc_attr( $field['name'] ) . '" class="' . esc_attr( $field['class'] ) . '" multiple="multiple">';
	 
		foreach ( $field['options'] as $key => $value ) {
			echo '<option value="' . esc_attr( $key ) . '" ' . ( in_array( $key, $field['value'] ) ? 'selected="selected"' : '' ) . '>' . esc_html( $value ) . '</option>';
		}
	 
		echo '</select> ';
	 
		if ( ! empty( $field['description'] ) ) {
			if ( isset( $field['desc_tip'] ) && false !== $field['desc_tip'] ) {
				echo '<img class="help_tip" data-tip="' . esc_attr( $field['description'] ) . '" src="' . esc_url( WC()->plugin_url() ) . '/assets/images/help.png" height="16" width="16" />';
			} else {
				echo '<span class="description">' . wp_kses_post( $field['description'] ) . '</span>';
			}
		}
		echo '</p>';
		echo '<script> 	jQuery(".aw-variation-school-select").chosen({width: "95%"}); </script>';
	}


	// get attribute ID for product belong to school
	function get_attribute_id_from_name( $name, $attribute ){
		$term = get_term_by( 'slug', $name, $attribute );
		return $term->term_id;
	}

	// function for quickbuy in single product page
	function woocommerce_single_product_quickbuy_helper() {
		?>
		<div class="product-fixed-header" id="my-product-helper">
			<h2>Product Title</h2>
		</div>

		<?php
	}

	function wc_remove_options_text( $args ){
		$args['show_option_none'] = ' ';
		return $args;
	}


	function aw_remove_product_tabs( $tabs ) {
		unset( $tabs['additional_information'] ); 
		return $tabs;
	}

	function aw_add_information_tab( $tabs ) {
		$tabs['information'] = array(
			'title'     => __( 'Information & Care', AW_TEXTDOMAIN ),
			'priority'  => 50,
			'callback'  => array( $this, 'alt_infomation_callback'),
		);
		return $tabs;
	}

	function infomation_callback() {
		// The new tab content
		$guide = get_post_meta( get_the_ID(), 'aw-guide', true );
		if ( $guide ) {
			$icon_string = get_post_meta( $guide, '_carring_icons', true );
			if ( $icon_string ) { ?>
				<div class="carring-icons-holder">
					<ul class="carring-icon-list">
					<?php $icons = explode( ',' , $icon_string ); ?>
					<?php foreach ( $icons as $icon ) { ?>
						<?php
							if ( $icon != '' ) {
								$term = get_term_by( 'slug', $icon, 'carring-icons'  );
								if ( $term ) {
									$icon = get_term_meta( $term->term_id, '_img_link', true );
									$des = $term->description; ?>
									<li class="carring-icon">
										<div class="entry-icon">
											<div class="carring-img"><img width="90" height="90" src="<?php echo esc_url( $icon ) ?>"></div>
											<div class="carring-desc"><?php echo esc_attr( $des ) ?></div>
										</div>
									</li>
								<?php }
							}
						?>
					<?php } ?>
					</ul>
				</div>
			<?php }
			$infomation = get_post_meta( get_the_ID(), 'aw-information', true );
			if ( $infomation ) { ?>
				<div class="information-text">
					<?php echo $infomation; ?>
				</div>
			<?php }
		}
	}

		function alt_infomation_callback() {
		// The new tab content
		$guides = get_post_meta( get_the_ID(), 'aw-guide', true );

		if ( !empty( $guides ) ) {
			foreach ( $guides as $guide ) {
				$icon_string = get_post_meta( $guide, '_carring_icons', true );
				if ( $icon_string ) { ?>
					<div class="carring-icons-holder">
						<div class="row carring-icon-list" style="margin-right: 0px;margin-left: 0px;">
						<?php $icons = explode( ',' , $icon_string ); ?>
						<?php foreach ( $icons as $icon ) { ?>
							<?php
								if ( $icon != '' ) {
									$term = get_term_by( 'slug', $icon, 'carring-icons'  );
									if ( $term ) {
										$icon = get_term_meta( $term->term_id, '_img_link', true );
										$des = $term->description; ?>
										<div class="col-4 al-carring-icon" style="text-align: center;">
											<div class="al-entry-icon" style="padding-top: 10px;">
												<div class="al-carring-img"><img width="90px" height="90px" src="<?php echo esc_url( $icon ) ?>"></div>
											</div>
										</div>
									<?php }
								}
							?>
						<?php } ?>
						</div>
						<div class="information-text">
							<p>The above washing instruction will ensure satisfactory wear, however in order to keep the garment in optimum condition and ensure extended life we recommend the following:</p>
							<ul>
								<li>Before washing turn the garment inside-out</li>
								<li>Only half load the washing machine</li>
								<li>Remove the garment from the washing machine as soon as the wash is finished</li>
								<li>Shake the garment out well and place on a hanger or rack</li>
								<li>Do not use Non-biological washing powder or detergent</li>
								<li>Do not use fabric conditioner</li>
							</ul>   
							<p>For more detailed information please see <a class="gm-care" href="<?php echo site_url() ?>/terms-and-conditions/#garmentCare">Garment Care</a></p>
						</div>
					</div>
				<?php }
			}
		}
	}

	function woocommerce_cross_sell( $product ) {
		$cross_sell_ids = $product->get_cross_sell_ids();
		if ( $cross_sell_ids ) {
			if ( count( $cross_sell_ids ) > 8 ) {
				$max_slide = 8;
			} else {
				$max_slide = count( $cross_sell_ids );
			}
			$i = 0;
			?>
		<div class="khalsa-crosssell">
			<div class="entry-title">
				<h3><?php _e( 'See Also', AW_TEXTDOMAIN ); ?></h3>
			</div>
			<div Class="product-owl-carousel product-items-holder">
				<div class="owl-stage-outer">
					<div class="owl-stage">
						<?php for ( $i=0; $i < $max_slide ; $i++ ) : ?>
						<?php
							$product = wc_get_product( $cross_sell_ids[ $i ] );
						?>
						<div class="owl-item product-item">
							<div class="entry-thumbnail">
								<div><?php echo get_the_post_thumbnail( $cross_sell_ids[ $i ], 'product-grid' ); ?></div>
								<div class="overlay">
									<?php $rec = get_post_meta( $cross_sell_ids[ $i ], 'aw-rec-quantity', true ) ?>
									<?php if ( $rec ): ?>
									<div class="rec-quantity">Recommended Quantity: <?php echo $rec ?></div>
									<?php endif ?>
									<hr style="color:black; height:0.5px; background-color:black;">
									<?php 
										ob_start(); // start capturing output.
										do_action('aw_offer_lists', $prod );
										$offer = ob_get_contents(); // the actions output will now be stored in the variable as a string!
										ob_end_clean();
									?>
								</div>
							</div>
							<div class="entry-name">
								<a href="<?php echo get_the_permalink( $cross_sell_ids[ $i ] ); ?>"><?php echo get_the_title( $cross_sell_ids[ $i ] ); ?></a>
							</div>
							<div class="price">
								<?php echo $product->get_price_html(); ?>
							</div>
						</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
		}
	}

	function woocommerce_up_sell( $product ) {
		$upsell_ids = $product->get_upsell_ids();
		if ( $upsell_ids ) {
			if ( count( $upsell_ids ) > 8 ) {
				$max_slide = 8;
			} else {
				$max_slide = count( $upsell_ids );
			}
			$i = 0;
			?>
		<div class="khalsa-crosssell">
			<div class="entry-title">
				<h3><?php _e( 'See Also', AW_TEXTDOMAIN ); ?></h3>
			</div>
			<div Class="product-owl-carousel product-items-holder">
				<div class="owl-stage-outer">
					<div class="owl-stage">
						<?php for ( $i=0; $i < $max_slide ; $i++ ) : ?>
						<?php
							$product = wc_get_product( $upsell_ids[ $i ] );
						?>
						<div class="owl-item product-item">
							<div class="entry-thumbnail">
								<div><?php echo get_the_post_thumbnail( $upsell_ids[ $i ], 'product-grid' ); ?></div>
								<div class="overlay">
									<?php $rec = get_post_meta( $upsell_ids[ $i ], 'aw-rec-quantity', true ) ?>
									<?php if ( $rec ): ?>
									<div class="rec-quantity">Recommended Quantity: <?php echo $rec ?></div>
									<?php endif ?>
									<hr style="color:black; height:0.5px; background-color:black;">
									<?php 
										ob_start(); // start capturing output.
										do_action('aw_offer_lists', $prod );
										$offer = ob_get_contents(); // the actions output will now be stored in the variable as a string!
										ob_end_clean();
									?>
								</div>
							</div>
							<div class="entry-name">
								<a href="<?php echo get_the_permalink( $upsell_ids[ $i ] ); ?>"><?php echo get_the_title( $upsell_ids[ $i ] ); ?></a>
							</div>
							<div class="price">
								<?php echo $product->get_price_html(); ?>
							</div>
						</div>
						<?php endfor; ?>
					</div>
				</div>
			</div>
		</div>
		<?php
		}
	}

	function woocommerce_product_slide() {
		// load specific slider first then next is default slider
		$unique_slide_shortcode = get_post_meta( get_the_ID(), 'aw-product-slider', true );

		$options = get_option( 'aw_slider_settings', array() );
		$product_slider = isset( $options['product_slider'] ) ? $options['product_slider'] : null;

		if ( $unique_slide_shortcode || $product_slider ) {
			if ( $unique_slide_shortcode && '' != $unique_slide_shortcode ) { 
				$short_code = str_replace("Move upMove downToggle panel: Slider Shortcode ", "", $unique_slide_shortcode);
			 } else if ( $product_slider ) {
				$short_code = '[aw-slider id="'.$product_slider.'" type="product"]';
			}
			?>
		<div class="single-khalsa-product-slider">
			<div class="khalsa-product-slider">
				<?php echo do_shortcode( $short_code ); ?>
			</div>
		</div>
		<?php }
	}

	//Product Cat creation page
	function aw_taxonomy_add_new_meta_field() {
		?>
		<div class="form-field">
			<label for="term-sliders"><?php _e('Sliders', AW_TEXTDOMAIN); ?></label>
			<textarea rows="4" id="term-sliders" name="term_sliders"></textarea>
			<p>Slider ID, seperate by comma.</p>
		</div>
		<?php
	}

//Product Cat Edit page
function aw_taxonomy_edit_meta_field($term) {
	$term_id = $term->term_id;

	$eskimo_id =  get_term_meta( $term_id, '_web_id', true );
	$sliders = get_term_meta( $term_id, '_sliders', true );
	$box_1_text = get_term_meta( $term_id, '_box_1_text', true );
	$box_1_link = get_term_meta( $term_id, '_box_1_link', true );
	$box_2_text = get_term_meta( $term_id, '_box_2_text', true );
	$box_2_link = get_term_meta( $term_id, '_box_2_link', true );

	$additionals = get_term_meta( $term_id, '_additinal_products', true );
	if ( !$additionals ) {
		$additionals = array();
	}

	$cat_args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'orderby' => 'term_group',
	);
	$product_categories = get_terms($cat_args);
	$options = array();
	foreach ( $product_categories as $product_category ) {
		if ( 0 != $product_category->parent ) {
			$parent = get_term_by( 'term_id',  $product_category->parent, 'product_cat' );

			if ( 0 != $parent->parent ) {
				$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
				$name = $accestor->name. ' - ' . $parent->name .' - '. $product_category->name;
			} else {
				$name = $parent->name .' - '. $product_category->name;
			}
		} else {
			$name = $product_category->name;
		}

		$options[ $product_category->term_id ] = $name;
	}
	?>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="cat-additional-prod"><?php _e('Eskimo id', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<input type="text" value="<?php echo $eskimo_id ?>" disabled>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="cat-additional-prod"><?php _e('Additional Products', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<select type="text" size="30" class="" id="cat-additional-prod" name="additional_products[]" multiple>
				<?php foreach ( $options as $key => $value): ?>
				<option value="<?php echo $key ?>" <?php if ( in_array( $key , $additionals ) ) echo 'selected'; ?>><?php echo $value ?></option>
				<?php endforeach ?>
			</select>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="term-sliders"><?php _e('Sliders', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<textarea rows="4" id="term-sliders" name="term_sliders"><?php echo $sliders ?></textarea>
			<p class="description">Slider ID, seperate by comma.</p>
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="term-sliders"><?php _e('Box 1 Text', AW_TEXTDOMAIN); ?></label></th>
		<td>
		   <input type="text" name="box_1_text" value="<?php echo $box_1_text ?>">
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="term-sliders"><?php _e('Box 1 Link', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<input type="text" name="box_1_link"  value="<?php echo $box_1_link ?>">
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="term-sliders"><?php _e('Box 2 Text', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<input type="text" name="box_2_text"  value="<?php echo $box_2_text ?>">
		</td>
	</tr>
	<tr class="form-field">
		<th scope="row" valign="top"><label for="term-sliders"><?php _e('Box 2 Link', AW_TEXTDOMAIN); ?></label></th>
		<td>
			<input type="text" name="box_2_link"  value="<?php echo $box_2_link ?>">
		</td>
	</tr>
	<?php
}

	// Save extra taxonomy fields callback function.
	function save_taxonomy_custom_meta($term_id) {
		$additional_products = isset( $_POST['additional_products'] ) ? $_POST['additional_products'] : null;
		if ( $additional_products ) {
			update_term_meta( $term_id, '_additinal_products', $additional_products );
		} else {
			delete_term_meta( $term_id, '_additinal_products', null );
		}

		$term_sliders = isset( $_POST['term_sliders'] ) ? $_POST['term_sliders'] : null;
		if ( $term_sliders ) {
			update_term_meta( $term_id, '_sliders', $term_sliders );
		} else {
			delete_term_meta( $term_id, '_sliders', null );
		}

		$box_1_text = isset( $_POST['box_1_text'] ) ? $_POST['box_1_text'] : null;
		if ( $box_1_text ) {
			update_term_meta( $term_id, '_box_1_text', $box_1_text );
		} else {
			delete_term_meta( $term_id, '_box_1_text', null );
		}

		$box_1_link = isset( $_POST['box_1_link'] ) ? $_POST['box_1_link'] : null;
		if ( $box_1_link ) {
			update_term_meta( $term_id, '_box_1_link', $box_1_link );
		} else {
			delete_term_meta( $term_id, '_box_1_link', null );
		}

		$box_2_text = isset( $_POST['box_2_text'] ) ? $_POST['box_2_text'] : null;
		if ( $box_2_text ) {
			update_term_meta( $term_id, '_box_2_text', $box_2_text );
		} else {
			delete_term_meta( $term_id, '_box_2_text', null );
		}

		$box_2_link = isset( $_POST['box_2_link'] ) ? $_POST['box_2_link'] : null;
		if ( $box_2_link ) {
			update_term_meta( $term_id, '_box_2_link', $box_2_link );
		} else {
			delete_term_meta( $term_id, '_box_2_link', null );
		}
	}


	// pa_colour

	function aw_colour_taxonomy_add_new_meta_field() {
		?>
		<div class="form-field">
			<label for="term-sliders"><?php _e('Colour', AW_TEXTDOMAIN); ?></label>
			<input type="color" id="term-colour" name="term_colour">
			<p>Slider ID, seperate by comma.</p>
		</div>
		<?php
	}

	//Product Cat Edit page
	function aw_colour_taxonomy_edit_meta_field($term) {
		$term_id = $term->term_id;
		$term_colour = get_term_meta( $term_id, '_term_colour', true );

		?>
		<tr class="form-field">
			<th scope="row" valign="top"><label for="term-colour"><?php _e('Colour', AW_TEXTDOMAIN); ?></label></th>
			<td>
				<input type="color" name="term_colour"  value="<?php echo $term_colour ?>">
			</td>
		</tr>
		<?php
	}


	function save_colour_taxonomy_custom_meta($term_id) {
		$term_colour = isset( $_POST['term_colour'] ) ? $_POST['term_colour'] : null;
		if ( $term_colour ) {
			update_term_meta( $term_id, '_term_colour', $term_colour );
		} else {
			delete_term_meta( $term_id, '_term_colour', null );
		}

	}

	function get_attributes( $term_slug, $attr ) {
		$query_args = array(
			'status'    => 'publish',
			'limit'     => -1,
			'category'  => array( $term_slug ),
		);

		$data = array();
		foreach( wc_get_products($query_args) as $product ) {
			foreach( $product->get_attributes() as $taxonomy => $attribute ){
				$attribute_name = wc_attribute_label( $taxonomy ); // Attribute name
				foreach ( $attribute->get_terms() as $term ){
					$data[$taxonomy][$term->term_id] = $term->name;
				}
			}
		}


		if ( !empty( $data[ $attr ] ) ) {
			return $data[ $attr ];
		} else {
			return null;
		}
		
	}

	function count_ancestors( $cat ) {
		$term_id = $cat->term_id;
		if ( $term_id ) {
			$terms = get_ancestors( $term_id, 'product_cat', 'taxonomy' );
			return count($terms);
		} else {
			return false;
		}
		

	}

	function get_cat_list( $cat, $depth = null ) {
		$categories = array();
		if ( $cat ) {
			if( !$depth ) {
				$depth = $this->count_ancestors( $cat );
			}
			$categories[ 'depth' ] = $depth;
			if ( $depth == 0 ) {
				$childs = get_terms( array(
					'taxonomy' => 'product_cat', // you could also use $taxonomy as defined in the first lines
					'parent' => $cat->term_id,
					'hide_empty' => false,
				) );
				foreach ( $childs as $child ) {
					$categories[ 'cat' ][ $child->term_id ] =$child->name;
				}
			} else {
				switch ( $depth ) {
					case 1: // In Caegory lvl 1 category ( shirt, trouser... )
						$parent_id = $cat->parent;
						$siblings = get_terms( array(
							'taxonomy' => 'product_cat', 
							'parent' => $parent_id,
							'hide_empty' => false,
						) );

						$childs = get_terms( array(
							'taxonomy' => 'product_cat',
							'parent' => $cat->term_id,
							'hide_empty' => false,
						) );

						foreach ( $siblings as $sibling ) {
							$categories[ 'cat' ][ $sibling->term_id ]['name'] = $sibling->name;
						}

						foreach ( $childs as $child ) {
							$categories[ 'cat' ][ $cat->term_id ]['child'][ $child->term_id ] = $child->name;
						}

						break;
					
					case 2: // in lvl 2 category ( long sleeve, short sleeve... )
						$sibling = get_term_by( 'term_id', $cat->parent, 'product_cat');
						$parent_id = $sibling->parent;

						$siblings = get_terms( array(
							'taxonomy' => 'product_cat', 
							'parent' => $parent_id,
							'hide_empty' => false,
						) );

						$childs = get_terms( array(
							'taxonomy' => 'product_cat',
							'parent' => $sibling->term_id,
							'hide_empty' => false,
						) );

						foreach ( $siblings as $sibling ) {
							$categories[ 'cat' ][ $sibling->term_id ]['name'] = $sibling->name;
						}

						foreach ( $childs as $child ) {
							$categories[ 'cat' ][ $cat->parent ]['child'][ $child->term_id ] = $child->name;
						}


						break;
				}
			}
		}
		return $categories;
	}
	
	function filter_box() {
			// Part 1: Color Filter
			// Part 2: Category
			// Part 3: Other category ( Bag.... )
			global $wp_query;
			$color_str = isset( $_GET['color'] ) ? $_GET['color'] : null;
			$cat = $wp_query->get_queried_object();
			if ( $cat ) {
				$color_attributes = $this->get_attributes( $cat->slug, 'pa_colour' );
			}
			if ( $color_str && $color_str != '') {
				$colors = explode( ',' , $color_str );
			} else {
				$colors = null;
			}
			if ( $cat ) {
				$cat_list = $this->get_cat_list( $cat );
			}


			$cat_ids = isset( $_GET['cat_ids'] ) ? $_GET['cat_ids'] : null;
			if ( $cat_ids && $cat_ids != '') {
				$colors_array = explode( ',' , $cat_ids );
			} else {
				$colors_array = null;
			}


			$boy_cat = $this->boy_cat;
			$boy_id = $boy_cat->term_id;
			$girl_cat = $this->girl_cat;
			$girl_id = $girl_cat->term_id;

			$extra_class = '';
			// category id of accessories
			$accessories_id = 1308;
			$is_parent = false;
			if ( $cat->term_id == $boy_id || $cat->term_id == $girl_id || $cat->term_id == $accessories_id ) {
				$is_parent = true;
				$extra_class = 'aw-parent-cat';
			}



			?>	
			<div id="cat-filter-menu" class="reveal-menu menu-left-side">
				<div class="reveal-menu-inner">
					<div id="cat-filter" class="khalsa-filter <?php echo $extra_class; ?>">
					<div class="close-filter">
						
					</div>
					<?php if ( ( !empty( $color_attributes )  ) || ( !empty( $color_attributes )  ) ): ?>
						<div class="filter-holder">
							<div class="filter-header">
								<h5> <?php _e('Filters', AW_TEXTDOMAIN) ?> </h5>
								<hr style="width:100%; height: 1px; background-color:#CACCCC;">
							</div>
							<div class="filter-content">
								<?php if ( !empty( $color_attributes ) ): ?>
								<div class="color">
									<h6>Color</h6>
									<?php foreach ( $color_attributes as $term_id => $color ):
										?>
										<div class="form-check">
											<input class="form-check-input cat-filter-check color-check" type="checkbox" value="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" <?php if ( $colors && in_array( $term_id , $colors) ) echo 'checked'; ?>>
											<label class="form-check-label">
												<?php echo esc_attr( $color ); ?>
											</label>
											
										</div>
									<?php endforeach ?>
								</div>
								<div class="cat-filter">
									<h6>Type</h6>
									<?php if ( !empty(  $cat_list['cat'][ $cat->term_id ]['child'] ) ): ?>
										<?php foreach (  $cat_list['cat'][ $cat->term_id ]['child'] as $child_id => $child_name  ): ?>
											<div class="form-check">
												<input class="form-check-input cat-filter-check cat-check" name="aw-category" type="checkbox" value="<?php echo $child_id ?>" id="<?php echo $child_id ?>" <?php
														if ( !empty( $colors_array ) ) {
															if ( in_array( $child_id , $colors_array) ) {
																echo 'checked';
															}
														}
													?>>
												<label class="form-check-label cat-filter-check" for="<?php echo $child_id ?>">
													<?php
														echo $child_name;
													?>
												</label>

											</div>
										<?php endforeach ?>
									<?php endif ?>
								</div>
							</div>
							<div class="row action-row filter-btn-row">
								<div class="clear-filter-holder">
									<a href="#" class="button clear-filter">Clear Filter</a>
								</div>
								<div class="view-product-holder">
									<span class="res-count"></span>
									<a href="#" class="button close-filter">View Products</a>
								</div>
							</div>
							<hr style="width:100%; height: 0.8px; background-color:#CACCCC;">
							<?php endif ?>
						</div>
					<?php endif ?>
					<?php if ( !empty( $cat_list ) && !empty( $cat_list['cat'] ) ): ?>
					<div class="sub-cat-holder filter-holder">
						<div class="filter-header">
							<?php if ( $is_parent ): ?>
								<h5> <?php _e('Product Category', AW_TEXTDOMAIN) ?> </h5>
							<?php else: ?>
								<h5> <?php _e('Other Categories', AW_TEXTDOMAIN) ?> <?php  ?> </h5>
							<?php endif ?>
							<hr style="width:100%; height: 1px; background-color:#CACCCC;">
						</div>
						<div class="cat-list">
							<input type="hidden" id="shop-current-cat" value="<?php echo $cat->term_id ?>">
							<ul>
							<?php foreach ( $cat_list['cat'] as $cat_id => $cat_name ) : ?>
								<?php if ( $cat_list['depth'] == 0 ): ?>
									<li <?php if( $cat->term_id == $cat_id ) echo 'class="active"' ?>><a href="<?php echo get_term_link( $cat_id, 'product_cat' ) ?>"><?php echo esc_attr( $cat_name ) ?></a></li>
								<?php else: ?>
									<?php if ( $cat->term_id != $cat_id ): ?>
										<li><a href="<?php echo get_term_link( $cat_id, 'product_cat' ) ?>"><?php echo esc_attr( $cat_name['name'] ) ?></a></li>
									<?php endif ?>
									<!-- <li <?php if( $cat->term_id == $cat_id ) echo 'class="active"' ?>><a href="<?php echo get_term_link( $cat_id, 'product_cat' ) ?>"><?php echo esc_attr( $cat_name['name'] ) ?></a></li> -->
								<?php endif; ?>
								
<!-- 								<?php if ( !empty( $cat_name['child'] ) ): ?>
									<ul class="child-list">
										<?php foreach ( $cat_name['child'] as $child_id => $child_name ): ?>
											<li <?php if( $cat->term_id == $child_id ) echo 'class="active"' ?>><a href="<?php echo get_term_link( $child_id, 'product_cat' ) ?>"><?php echo esc_attr( $child_name ) ?></a></li>
										<?php endforeach ?>
									</ul>
								<?php endif ?> -->
							<?php endforeach; ?>
							</ul>
						</div>
					</div>
					<?php endif ?>


					<?php 
						$additionals = get_term_meta( $cat->term_id, '_additinal_products', true );
							if ( !$additionals ) {
								$cat_options = get_option('aw_woo_cat', array());
								$additionals = isset( $cat_options['default_cat'] ) ? $cat_options['default_cat'] : array();
							}
						if ( !empty( $additionals ) ) {
					?>
						<div class="filter-header">
							<h5>ADDITIONAL PRODUCTS</h5>
							<hr style="width:100%; height: 1px; background-color:#CACCCC;">
							<ul class="additionals">
							<?php foreach ( $additionals as $additional ): ?>
								<?php $additional_term = get_term_by( 'term_id', $additional, 'product_cat' ); ?>
								<li><a href="<?php echo esc_url( get_term_link( $additional_term, 'product_cat' ) ) ?>"><?php echo esc_attr( $additional_term->name ) ?></a></li>
							<?php endforeach ?>
							</ul>
						</div>
					<?php } ?>
				</div>
			</div>
		</div>
<?php }

	function filter_bar() {
		global $wp_query;
		$color_str = isset( $_GET['color'] ) ? $_GET['color'] : null;
		$cat = $wp_query->get_queried_object();

		$cat_filters = [];
		$type_filters = [];
		$color_filters = [];
		

		$boy_cat = $this->boy_cat;
		$boy_id = $boy_cat->term_id;
		$girl_cat = $this->girl_cat;
		$girl_id = $girl_cat->term_id;

		$extra_class = '';
		// category id of accessories
		$accessories_id = 1308;
		$is_parent = false;
		if ( $cat->term_id == $boy_id || $cat->term_id == $girl_id || $cat->term_id == $accessories_id ) {
			$is_parent = true;
			$extra_class = 'aw-parent-cat';
		}

		if ( $cat ) {
			$color_attributes = $this->get_attributes( $cat->slug, 'pa_colour' );
		}
		if ( $color_str && $color_str != '') {
			$colors = explode( ',' , $color_str );
			foreach ($colors as $color ) {
				$color_child = get_term_by( 'term_id', $color, 'pa_colour' );
				$color_filters[] = $color_child;
			}

		} else {
			$colors = null;
		}
		if ( $cat ) {
			$cat_list = $this->get_cat_list( $cat );
			$wp_query->cat_list = $cat_list;
		}


		$cat_ids = isset( $_GET['cat_ids'] ) ? $_GET['cat_ids'] : null;
		if ( $cat_ids && $cat_ids != '') {
			$cats = explode( ',' , $cat_ids );
		} else {
			$cats = null;
		}

		$subcat_ids = isset( $_GET['subcat_ids'] ) ? $_GET['subcat_ids'] : null;
		if ( $subcat_ids && $subcat_ids != '') {
			$subcats = explode( ',' , $subcat_ids );
			if( !empty( $subcats ) ) {
				foreach( $subcats as $subcat ) {
					$sub = get_term_by( 'term_id', $subcat, 'product_cat' );
					$type_filters[] = $sub;
				}
			}
		} else {
			$subcats = null;
		}


		if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) {

			$boy_key = array_search( $boy_id, $cats );
			if( is_int($boy_key) ) {
				unset( $cats[$boy_key] );
			}

			$girl_key = array_search( $girl_id, $cats );
			if( is_int($girl_key) ) {
				unset( $cats[$girl_key] );
			}
		}


		$c_attributes = [];
		$c_types = [];
		if( $subcats ) {
			foreach( $subcats as $s ) {
				if( $s != $boy_id && $s != $girl_id ) {
					$s_child = get_term_by( 'term_id', $s, 'product_cat' );
					// get Attributes
					$c_attribute = $this->get_attributes( $s_child->slug, 'pa_colour' );
					if( $c_attribute ) {
						$c_attributes = $c_attributes + $c_attribute;
	
					}
				}
			}

		} else if ( $cats ) {
			foreach( $cats as $c ) {
				if( $c != $boy_id && $c != $girl_id ) {
					// get Type
					// get Attributes
					$c_attribute = $this->get_attributes( $child->slug, 'pa_colour' );
					if( $c_attribute ) {
						$c_attributes = $c_attributes + $c_attribute;
	
					}
				}
			}
		}


		if( $cats ) {
			foreach( $cats as $c ) {
				$child = get_term_by( 'term_id', $c, 'product_cat' );
				$cat_filters[] = $child;
				// var_dump( $c );
				if( $c != $boy_id && $c != $girl_id ) {
					// get Type
					$c_list = $this->get_cat_list( $child, 1 );
					if( !empty($c_list['cat'][$c]['child']) ) {
						if( !empty( $c_list['cat'][$c]['child'] ) ) {
							$c_types = $c_types + $c_list['cat'][$c]['child'];
						}
					}
				}
			}
		}

		$wp_query->attribute_list = $c_attribute;
		$wp_query->sub_list = $c_types;



	
		if ( ( !empty( $color_attributes )  ) || ( !empty( $color_attributes )  ) ): ?>
		<div id="new-aw-filters">
			<div class="filter-holder inner">
				<div class="filter-header">
					<!-- <h5> <?php _e('Filters', AW_TEXTDOMAIN) ?> </h5>
					<hr style="width:100%; height: 1px; background-color:#CACCCC;"> -->
				</div>
				<div class="filter-content">
					<div class="filter-selection">
						<div class="gender">
							<button class="aw-dropdown-trigger" data-dropdown="new-gender-filter">Gender</button>
							<div class="aw-filter-option-holder">
								<ul id="new-gender-filter" class="new-filter <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
										<li data-id="<?php echo $boy_id ?>" data-type="single" class="<?php echo $this->get_checked( $boy_id, $cats, $cat ) ?>">Boy</li>
										<li data-id="<?php echo $girl_id ?>" data-type="single" class="<?php echo $this->get_checked( $girl_id, $cats, $cat ) ?>">Girl</li>
								</ul>	
								<div class="aw-new-filter-button-holder <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
									<button class="aw-new-filter-trigger">Filter</button>
								</div>
							</div>
						</div>
						
						<div class="category-filter">
							<button class="aw-dropdown-trigger" data-dropdown="new-cat-filter">Categories</button>
							<div class="aw-filter-option-holder">
								<ul id="new-cat-filter" class="new-filter <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
									<?php if ( $cat_list['depth'] == 0 ): ?>
										<?php foreach (  $cat_list['cat'] as $child_id => $child_name  ): ?>
											<li  data-id="<?php echo $child_id ?>" id="cat-<?php echo $child_id ?>" data-type="single" class="<?php echo $this->get_checked( $child_id, $cats, $cat ) ?>"><?php echo esc_attr( $child_name ); ?></li>
										<?php endforeach ?>
									<?php else: ?>
						
										<?php foreach (  $cat_list['cat'][ $cat->term_id ]['child'] as $child_id => $child_name  ): ?>
											<li  data-id="<?php echo $child_id ?>" id="cat-<?php echo $child_id ?>" data-type="single" class="<?php echo $this->get_checked( $child_id, $cats, $cat ) ?>"><?php echo esc_attr( $child_name ); ?></li>
										<?php endforeach ?>
									<?php endif; ?>
								</ul>
								<div class="aw-new-filter-button-holder <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
									<button class="aw-new-filter-trigger">Filter</button>
								</div>
							</div>
						</div>

						<?php if( !empty($c_types) ) : ?>
							<div class="Type">
							<button class="aw-dropdown-trigger" data-dropdown="new-cat-filter">Type</button>
								<div class="aw-filter-option-holder">
									<ul id="new-type-filter" class="new-filter <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
										<?php foreach ( $c_types as $term_id => $type ):
											?>
											<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $this->get_checked( $term_id, $subcats, $selected['cat'] ) ?>"><?php echo esc_attr( $type ); ?></li>
										<?php endforeach; ?>
									</ul>
									<div class="aw-new-filter-button-holder <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
										<button class="aw-new-filter-trigger">Filter</button>
									</div>
								</div>
							</div>
						<?php endif; ?>
							

						<?php if( !empty($c_attributes) ) : ?>
							<div class="color">
								<button class="aw-dropdown-trigger" data-dropdown="new-color-filter">Color</button>
								<div class="aw-filter-option-holder">
									<ul id="new-color-filter" class="new-filter <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
										<?php foreach ( $c_attributes as $term_id => $color ):
											?>
											<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $this->get_checked( $term_id, $colors, $cat ) ?>"><?php echo esc_attr( $color ); ?></li>
										<?php endforeach; ?>
									</ul>
									<div class="aw-new-filter-button-holder <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
										<button class="aw-new-filter-trigger">Filter</button>
									</div>
								</div>
							</div>
						<?php elseif ( !empty($color_attributes) ) : ?>
							<!-- <div class="color">
								<button class="aw-dropdown-trigger" data-dropdown="new-color-filter">Color</button>
								<ul id="new-color-filter" class="new-filter <?php if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) echo 'gender-page' ?>">
									<?php foreach ( $color_attributes as $term_id => $color ):
										?>
										<li data-id="<?php echo $term_id ?>" id="attr-<?php echo $term_id ?>" data-type="single" class="<?php echo $this->get_checked( $term_id, $colors, $cat ) ?>"><?php echo esc_attr( $color ); ?></li>
									<?php endforeach; ?>
								</ul>
								<div class="aw-new-filter-button-holder">
									<button class="aw-new-filter-trigger">Filter</button>
								</div>
							</div> -->
						<?php endif; ?>
					</div>

					<?php if( !empty( $cat_filters ) || !empty( $color_filters ) ) : ?>
					<div class="filter-variable-bar">
						<a class="filter-clear-all" href="#">Filters:</a>
						<div class="filter-clear-single-option">
							<?php foreach ($cat_filters as $ca_filter) : ?>
								<span class="filter-clear" href="#" data-id="<?php echo $ca_filter->term_id; ?>" data-type="cat"><?php echo $ca_filter->name; ?></span>
							<?php endforeach; ?>

							<?php foreach ($type_filters as $ty_filter) : ?>
								<span class="filter-clear" href="#" data-id="<?php echo $ty_filter->term_id; ?>" data-type="type"><?php echo $ty_filter->name; ?></span>
							<?php endforeach; ?>
						
							<?php foreach ($color_filters as $co_filter) : ?>
								<span class="filter-clear" href="#" data-id="<?php echo $co_filter->term_id; ?>" data-type="color"><?php echo $co_filter->name; ?></span>
							<?php endforeach; ?>
						</div>
						<?php if ( !empty( $cat_filters ) || !empty( $type_filters ) || !empty( $color_filters ) ) : ?>
							<div class="clear-filter">
								<span class="bar-clear-filter">Clear</span>
							</div>
						<?php endif; ?>
					</div>
					<?php  endif; ?>
				</div>
			</div>
		</div>
		<?php endif;
	}

	function get_filter_bar( $genders = null, $cats = null, $subcats = null, $currentcat, $colors = null ) {
		global $wp_query;


		$data['selected']['genders'] = $genders;
		$data['selected']['cats'] = $cats;
		$data['selected']['subcats'] = $subcats;
		$data['selected']['cat'] = $currentcat;
		$data['selected']['colors'] = $colors;

		$boy_cat = $this->boy_cat;
		$boy_id = $boy_cat->term_id;
		$girl_cat = $this->girl_cat;
		$girl_id = $girl_cat->term_id;


		$cat_filters = [];
		$color_filters = [];


		// var_dump( $genders );
		// var_dump( $cats );
		// var_dump( $currentcat );

		$color_str = isset( $_GET['color'] ) ? $_GET['color'] : null;

		if( ( $boy_id== $currentcat ) || ( $girl_id == $currentcat ) || cat_is_ancestor_of( $boy_id, $currentcat ) || cat_is_ancestor_of( $girl_id, $currentcat ) ) {
			if( count($genders) > 1 ) {
				// Unisex Category
			} else if( $genders[0]== $boy_id) {
				$cat = $boy_cat;
			} else if( $genders[0] == $girl_id ) {
				$cat = $girl_cat;
			} else {
				if( $currentcat == $boy_id || $currentcat == $girl_id ) {
					// if( in_array( $boy_id, $genders ) && in_array( $girl_id, $genders ) ) {
					if( empty( $genders ) ) {
						$b_cat_list = $this->get_cat_list( $boy_cat );
						$g_cat_list = $this->get_cat_list( $girl_cat );

						$cat_list = array(
							'depth' => 0,
							'cat' => $b_cat_list['cat'] + $g_cat_list['cat'],
						);

						$b_colors = $this->get_attributes( $boy_cat->slug, 'pa_colour' );
						$g_colors = $this->get_attributes( $girl_cat->slug, 'pa_colour' );

						$color_attributes = $b_colors + $g_colors;
					} 

				}
			}
		} else {
			
			// Category
			$current_cat = get_term_by( 'id', $currentcat, 'product_cat' );
			if( $current_cat->parent == 0 ) {
				$cat = $current_cat;
			} else {
				$cat =  get_term_by( 'id', $currentcat->term_id, 'product_cat' );
			}
		}

		// $cat = $wp_query->get_queried_object();

		if ( $cat ) {
			$color_attributes = $this->get_attributes( $cat->slug, 'pa_colour' );
		}

		// var_dump($cat);



		if ( $colors ) {
			foreach( $colors as $color ) {
				$color_child = get_term_by( 'term_id', $color, 'pa_colour' );
				$color_filters[] = $color_child;
			}
		}

		$data['selected']['color_filters'] = $color_filters;

		

		if ( $cat ) {
			$cat_list = $this->get_cat_list( $cat );
		}


		$extra_class = '';
		// category id of accessories
		$accessories_id = 1308;
		$is_parent = false;
		if ( $cat->term_id == $boy_id || $cat->term_id == $girl_id || $cat->term_id == $accessories_id ) {
			$is_parent = true;
			$extra_class = 'aw-parent-cat';
		}

		$data['genders'] = $genders;

		$data['cats'] = $cat_list;
		$data['colors'] = $color_attributes;


		if( $cat->term_id == $boy_id || $cat->term_id == $girl_id ) {

			$boy_key = array_search( $boy_id, $cats );
			if( is_int($boy_key) ) {
				unset( $cats[$boy_key] );
			}

			$girl_key = array_search( $girl_id, $cats );
			if( is_int($girl_key) ) {
				unset( $cats[$girl_key] );
			}
		}

		$c_attributes = [];
		$c_types = [];
		if( $subcats ) {
			foreach( $subcats as $s ) {
				$s_child = get_term_by( 'term_id', $s, 'product_cat' );
				if( $s != $boy_id && $s != $girl_id ) {
					// get Attributes
					$c_attribute = $this->get_attributes( $s_child->slug, 'pa_colour' );
					if( !empty($c_attribute) ) {
						$c_attributes = $c_attributes + $c_attribute;
					}
				}
			}

		} else if( $cats ) {
			foreach( $cats as $c ) {
				$child = get_term_by( 'term_id', $c, 'product_cat' );
				if( $c != $boy_id && $c != $girl_id ) {
					// get Attributes
					$c_attribute = $this->get_attributes( $child->slug, 'pa_colour' );
					if( !empty($c_attribute) ) {
						$c_attributes = $c_attributes + $c_attribute;
					}
				}
			}
		}

		
		if( !empty( $cat_list) && !empty( $cats ) ) {
			
			
			foreach( $cats as $c ) {
				$child = get_term_by( 'term_id', $c, 'product_cat' );
				$cat_filters[] = $child;
				if( $c != $boy_id && $c != $girl_id ) {
					// get Type
					$c_list = $this->get_cat_list( $child, 1 );
					if( !empty($c_list['cat'][$c]['child']) ) {
						$c_types = $c_types + $c_list['cat'][$c]['child'];
					}
				}
			}

			$data['c_types'] = $c_types;
			$data['c_attributes'] = $c_attributes;
		}

		$data['selected']['cat_filters'] = $cat_filters;

		if ( $subcats ) {
			foreach( $subcats as $subcat ) {
				$subcat_child = get_term_by( 'term_id', $subcat, 'product_cat' );
				$subcat_filters[] = $subcat_child;
			}
		}

		$data['selected']['type_filters'] = $subcat_filters;

		return $data;
	}

	function get_page_title($cats) {
		if ( in_array( $this->boy_cat->term_id, $cats ) && in_array( $this->girl_cat->term_id, $cats ) ) {
			return 'Unisex';
		} else if ( in_array( $this->boy_cat->term_id, $cats ) ) {
			return 'Boy';
		} else if ( in_array( $this->girl_cat->term_id, $cats ) ) {
			return 'Girl';
		}  else {
			return 'School Uniform';
		}
	}


	function get_checked( $value , $all_cat = null , $current_cat = null ) {

		if( $value == $current_cat->term_taxonomy_id ) {
			return 'checked';
		} else {
			if ( in_array( $value, $all_cat ) ) {
				return 'checked';
			} else {
				return '';
			}
		}
		
	}




	function khalsa_rule( $rules )
	{
		$new_rules = array(
			'products/([^/]+?)/?$' => 'index.php?product_cat=$matches[1]',
			'products(?:/.*)*?/(<!--some-indentword-->-[^/]+)/?$' => 'index.php?product_cat=$matches[1]',
		);
		return $new_rules + $rules;
	}

	// Build the storefront product query from category and attribute filters.
	function get_products( $filters = null, $current_cat = null ,$paged = null, $color = null, $subs = null, $cat_list = null, $sub_list = null, $attribute_list = null ) {
		if ( !$paged ) {
			$paged = 1;
		}
		$plain_cat = $this->plain;
		$tax_arr = array( $plain_cat->term_id ); // mcat-70product is Plain Category

		// 1929 is sale
		if ( $current_cat == 1929 ) {
			$args = array( 
				'post_type' => 'product',
				'posts_per_page'  => 12,
				'paged' => $paged,
			);
		} else {
			$args = array( 
				'post_type' => 'product',
				'posts_per_page'  => 12,
				'paged' => $paged,
				'tax_query'=> array(
					'relation' => 'AND',
					array(
						'taxonomy' => 'product_cat',
						'field'    => 'id',
						'terms'    => array( $plain_cat->term_id ), 
					),
				)
			);
		}


		if ( $current_cat ) {
			$args['tax_query'][] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'id',
				'terms'    => array( $current_cat ),
				'include_children' => false,
			);
		}

	

		if ( !empty( $filters ) && $filters[0] != '' ) {

				if( count( $filters ) > 0 ) {
					foreach( $filters as $key => $id ) {
						if( $id == $current_cat ) {
							unset( $filters[$key] );
						}
					}
				}

				if( $current_cat != $this->boy_cat->term_id && $current_cat != $this->girl_cat->term_id ) {
					if( in_array($this->boy_cat->term_id,$filters) && in_array($this->girl_cat->term_id,$filters)  ) {
						$key_boy = array_search( $this->boy_cat->term_id, $filters);
						unset( $filters[$key_boy] );

						$key_girl = array_search( $this->girl_cat->term_id, $filters);
						unset( $filters[$key_girl] );
						// $filters[] = $this->boy_cat->term_id;
						// $filters[] = $this->girl_cat->term_id;
					}
				}

				$filters = array_unique($filters);


				if( $current_cat != $this->boy_cat->term_id && $current_cat != $this->girl_cat->term_id ) {
					$args['tax_query'][] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'id',
						'terms'    => $filters,
						'operator'  => 'AND',
						'include_children' => false,
					);
				} else {
					$args['tax_query'][] = array(
						'taxonomy' => 'product_cat',
						'field'    => 'id',
						'terms'    => $filters,
						'operator'  => 'IN',
						'include_children' => false,
					);
					
				}
				

				
				$exclude_cat = [];
				if( $current_cat != $this->boy_cat->term_id && $current_cat != $this->girl_cat->term_id ) {
					if( count($filters) == 2 && in_array( $this->boy_cat->term_id,$filters) && in_array( $this->girl_cat->term_id,$filters) ) {
						$exclude_cat = [];
					} else if( ( count($filters) == 1 && in_array( $this->boy_cat->term_id,$filters) ) || ( count($cat_ids_arr) == 1 && in_array( $this->girl_cat->term_id,$cat_ids_arr) ) ) {
						$exclude_cat = [];
					} else {
						if( !empty( $cat_list['cat'] ) && $cat_list['depth'] == 0 ) {
							foreach( $cat_list['cat'] as $key => $excl_cat ) {
								if( !in_array( $key, $filters ) ) {
									$exclude_cat[] = $key;
								}
							}
						}
					}
				} else {
					if( !empty( $cat_list['cat'] ) && $cat_list['depth'] == 0 ) {
						foreach( $cat_list['cat'] as $key => $excl_cat ) {
							if( !in_array( $key, $filters ) ) {
								$exclude_cat[] = $key;
							}
						}
					}

				}

				// $args['tax_query'][] = array(
				// 	array (
				// 		'taxonomy' => 'product_cat',
				// 		'field'    => 'term_id',
				// 		'terms'    => $exclude_cat,
				// 		'include_children' => false,
				// 		'operator'        => 'NOT IN',
				// 	)
				// );

		}

		if ( !empty( $subs ) && $subs[0] != '' ) {
			$args['tax_query'][] = array(
				'taxonomy' => 'product_cat',
				'field'    => 'id',
				'terms'    => $subs,
				'operator'  => 'IN',
				'include_children' => false,
			);
			$exclude_sub = [];
			if( !empty( $sub_list )  ) {
				foreach( $sub_list as $key => $excl_sub ) {
					if( !in_array( $key, $subs ) ) {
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

		if (  !empty( $color ) && $color[0] != '' ) {
			$args['tax_query'][] = array(
				'taxonomy' => 'pa_colour',
				'field'    => 'id',
				'terms'    => $color,
				'operator'  => 'AND',
				'include_children' => false,
			);

			// $exclude_attr = [];
			// if( !empty( $attribute_list )  ) {
			// 	foreach( $attribute_list as $key => $excl_attr ) {
			// 		if( !in_array( $key, $color ) ) {
			// 			$exclude_attr[] = $key;
			// 		}
			// 	}

			// 	$args['tax_query'][] = array(
			// 		array (
			// 			'taxonomy' => 'product_cat',
			// 			'field'    => 'term_id',
			// 			'terms'    => $exclude_attr,
			// 			'include_children' => false,
			// 			'operator'        => 'NOT IN',
			// 		)
			// 	);
			// }
		}

		$product_query = new WP_Query( $args );

		// var_dump( $product_query );

		return $product_query;
	}
	


	// advance search
	function _search_product( $search ) {
		global $wpdb;
		
		$products = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $wpdb->postmeta WHERE meta_key='_sku' AND meta_value LIKE '%s' LIMIT 8", '%'.$search.'%' ) );

		if ( !empty( $products ) ) {
			return $products;
		} else {
			return null;
		}
		
	}
			  

	function get_all_products( $paged = null, $search = null ) {
		if ( !$paged ) {
			$paged = 1;
		}

		$args = array( 
			'post_type' => 'product',
			'posts_per_page'  => 12,
			'paged' => $paged,
		);

		if ( $search ) {
			// search Sku first

			$args['s'] = $search;
			$args['orderby'] = 'title';
			$args['order'] = 'ASC';
		}

		$product_query = new WP_Query( $args );

		return $product_query;
	}

	function woo_cat_settings()
  {
	add_submenu_page('options-general.php', __('Woocommerce Category Settings', AW_TEXTDOMAIN), __('Woocommerce Category Settings', AW_TEXTDOMAIN), 'manage_options', 'aw-woo-cat-settings', array($this, 'woo_cat_settings_layout'));
  }

  function woo_cat_settings_layout()
  {
	$cat_options = get_option('aw_woo_cat', array());
	$default_cat = isset( $cat_options['default_cat'] ) ? $cat_options['default_cat'] : array();
	$gridview = isset( $cat_options['gridview'] ) ? $cat_options['gridview'] : array();

	$cat_args = array(
		'taxonomy'   => 'product_cat',
		'hide_empty' => false,
		'orderby' => 'term_group',
	);
	$product_categories = get_terms($cat_args);
	$options = array();
	foreach ( $product_categories as $product_category ) {
		if ( 0 != $product_category->parent ) {
			$parent = get_term_by( 'term_id',  $product_category->parent, 'product_cat' );

			if ( 0 != $parent->parent ) {
				$accestor = get_term_by( 'term_id',  $parent->parent, 'product_cat' );
				$name = $accestor->name. ' - ' . $parent->name .' - '. $product_category->name;
			} else {
				$name = $parent->name .' - '. $product_category->name;
			}
		} else {
			$name = $product_category->name;
		}

		$options[ $product_category->term_id ] = $name;

	}


  ?>
	<div class="wrap">
		<h2><?php echo get_admin_page_title(); ?></h2>
		<form method="post">
			<h2>Woocommerce category settings</h2>
			<table class="form-table">
				<tbody>
					<tr>
						<th scope="row">Default additional products</th>
						<td>
							<select id="default-woo-cat" name="aw_woo_cat[default_cat][]" multiple>
								<?php foreach ( $options as $key => $value): ?>
									<option value="<?php echo $key ?>" <?php if ( in_array( $key , $default_cat) ) echo 'selected'; ?>><?php echo $value ?></option>
								<?php endforeach ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row">Grid View </th>
						<td>
							<select id="grid-woo-cat" name="aw_woo_cat[gridview][]" multiple>
								<?php foreach ( $options as $key => $value): ?>
									<option value="<?php echo $key ?>" <?php if ( in_array( $key , $gridview) ) echo 'selected'; ?>><?php echo $value ?></option>
								<?php endforeach ?>
							</select>
						</td>
					</tr>
				</tbody>
			</table>
		<button type="submit" class="button button-primary"><?php esc_attr_e('Save Changes', 'aw-custom-tmce-upload') ?></button>
		</form>
	</div>
<?php
  }

	function woo_cat_settings_save()
	{	
		if ( isset( $_POST['aw_woo_cat'] ) ) {
			update_option( 'aw_woo_cat', $_POST['aw_woo_cat'] );
		}
	}

	function khalsa_extra_columns( $columns ) {
		$columns["style_ref"] = "Style Ref";
		$columns["school"] = "Schools";
		return $columns;
	}

	function khalsa_cpt_column( $colname, $cptid ) {
		// add Styref and School Column
		if ( $colname == 'style_ref') {
			echo get_post_meta( $cptid, '_eskimo_style_ref', true );
		}
		if ( $colname == 'school' ) {
			global $aw_school;
			// get main schools
			$main_schools = get_post_meta( $cptid, 'aw-school', true );

			// get Attributes Schools
			$product = wc_get_product( $cptid );
			$variation_schools = array();
			if ( $product->is_type( 'variable' ) ) {
				$available_variations = $product->get_available_variations();
				foreach ( $available_variations as $key => $value ) { 
					$schools = get_post_meta( $value['variation_id'], '_variation_schools', true );
					if ( $schools && $schools != '' ) {
						foreach ( $schools as $school ) {
							if ( !in_array( $school, $variation_schools ) ) {
								$variation_schools[] = $school;
							}
						}
					}
				}
			}
			if ( !empty( $main_schools ) && !empty( $variation_schools ) ) {
				$res = array_unique( array_merge( $main_schools, $variation_schools ), SORT_REGULAR );
			} else if ( !empty( $variation_schools ) ) {
				$res = $variation_schools;
			} else if ( !empty( $main_schools ) ) {
				$res = $main_schools;
			} else {
				$res = array();
			}

			if ( !empty( $res ) ) {
				$school_arr = array();
				foreach ( $res as $r ) {
					$school = get_post( $r );
					$school_arr[] = '<a href="'.add_query_arg( 'school_id', $school->ID, admin_url('edit.php?post_type=product') ).'">'.$school->post_title.'</a>';
				}
				echo implode( ',' , $school_arr );
			}
		}
	}

	function school_filter( $query ) {
		if ( is_admin() && $query->query_vars['post_type']  ) {
			$school_id = isset( $_GET['school_id'] ) ? $_GET['school_id'] : null;
			if ( $school_id ) {

				$raw_products = get_post_meta( $school_id, '_products', true );
				$products = unserialize( $raw_products );

				if ( $products && $products != '' ) {
					$query->set( 'orderby', 'post__in' );
					$query->set( 'post__in', $products );
				} else {
					$query->set( 'post__in', array(0) );
				}
				
			}
		}
	}

	function style_ref_filter( $query ) {
		if ( is_admin() && $query->query_vars['post_type'] == 'product' ) {
			$style_ref = isset( $_GET['style_ref'] ) ? $_GET['style_ref'] : null;
			if ( $style_ref ) {
				$query->set( 'meta_key', '_eskimo_style_ref' );
				$query->set( 'meta_value', $style_ref );
			}
		}
	}

	function wooconvo_filter( $query ) {
		if ( is_admin() && $query->query_vars['post_type'] == 'shop_order'  ) {
			$convo = isset( $_GET['convo'] ) ? $_GET['convo'] : null;
			if ( $convo ) {
				$query->set( 'meta_key', 'wooconvo_new_msg' );
				$query->set( 'meta_value', '1' );
			}
		}

	}


	

	function category_rewrite() {

	$prodCatArgs = ['taxonomy' => 'product_cat'];
		$wooCats = get_categories($prodCatArgs);
		$catSlugs = [];
		foreach($wooCats as $wooCat) {
			$catSlugs[] = $wooCat->slug;
		}

		add_rewrite_rule(
			'^product_category/('.implode('|', $catSlugs).')/([^/]*)/?',
			'index.php?/product_category/post_type=product&category=$matches[1]&product=$matches[2]',
			'top'
		);
		flush_rewrite_rules();
	}

	function grey_out_variations_when_out_of_stock( $active, $variation ) {

		if (  !$variation->is_in_stock()  ) {
			return false;
		} else {
			return true;
		}
   
	}

	function khalsa_wc_ajax_variation_threshold( $qty, $product ) {
		return 500;
	}

	function cart_school_data( $item_data , $cart_item ) {
		$variation_id = $cart_item['variation_id'];
		if ( $variation_id ) {
			$schools = get_post_meta( $variation_id, '_variation_schools', true );
		} else {
			$schools = get_post_meta( $cart_item['product_id'], 'aw-school', true );
		}

		if ( !empty( $schools ) ) {
			$sch_arr = array();
			foreach ( $schools as $school ) {
				$data = get_post( $school );
				$sch_arr[] = $data->post_title;
			}
			$item_data[] = array( 'key' => 'School', 'value' => implode( ',' , $sch_arr) );
		}
		return $item_data;
	}

	function woocommerce_custom_single_add_to_cart_text() {
	    return __( 'Add to bag', 'woocommerce' ); 
	}

	function woocommerce_custom_product_add_to_cart_text() {
	    return __( 'Add to bag', 'woocommerce' );
	}

	function modify_price( $price, $product ){
		global $product;
		if ( $product->is_type('variable') ) {
			$variation_min_price = $product->get_variation_price('min');
			return 'From: £' . $variation_min_price;
		} else {
			return $price;
		}
	}

	function get_from_price( $product ){
		// global $flycart_woo_discount_rules;

		// $discounted_price = $flycart_woo_discount_rules->pricingRules->getDiscountPriceOfProduct($product);

		$discounted_price = apply_filters('advanced_woo_discount_rules_get_product_discount_price_from_custom_price', $product->get_price(), $product, 1, $product->get_price(), 'discounted_price', true, false);

		if ( $discounted_price ) {
			if ( $product->is_type('variable') ) {
				$variation_min_price = $product->get_variation_price('min');
				return 'From: <span class="original-price">£' . wc_format_decimal( $variation_min_price, 2 ).'</span>   <span class="discount-price">£'. wc_format_decimal( $discounted_price, 2 ) .'<span>';
			} else {

				return '<span class="original-price">£' . wc_format_decimal( $product->get_price(), 2 ).'</span>   <span class="discount-price">£'. wc_format_decimal( $discounted_price, 2 ) .'<span>';
			}
		} else {
			if ( $product->is_type('variable') ) {
				$variation_min_price = $product->get_variation_price('min');
				return 'From: £' . wc_format_decimal( $variation_min_price, 2 );
			} else {

				return '£' . wc_format_decimal( $product->get_price(), 2 );
			}
		}

	}

	function khalsa_price_html( $price, $product ){
		// global $flycart_woo_discount_rules;
		// $discounted_price = $flycart_woo_discount_rules->pricingRules->getDiscountPriceOfProduct($product);

		$discounted_price = apply_filters('advanced_woo_discount_rules_get_product_discount_price_from_custom_price', $product->get_price(), $product, 1, $product->get_price(), 'discounted_price', true, false);
		if ( $discounted_price ) {
			return '<span class="original-price">£' . wc_format_decimal( $product->get_price(), 2 ).'</span>   <span class="discount-price">£'. wc_format_decimal( $discounted_price, 2 ) .'<span>';
		} else {
			return '£' . wc_format_decimal( $product->get_price(), 2 );
			// return '£' . wc_format_decimal( $product->get_price(), 2 );
		}
	}

	function get_variations_stock( $product ) {
		$variations = $product->get_available_variations();

	    $variations_stock = array();

	    foreach ( $variations as $variation ) {
	        $variation_o = new WC_Product_Variation( $variation['variation_id'] );
	        $variations_stock[] = $variation_o->get_stock_quantity();
	    }

	    return $variations_stock;
	}

	function variation_stock_check( $product ) {
		$variations = $product->get_available_variations();

	    $variations_stock = array();

	    foreach ( $variations as $variation ) {
	        $variation_o = new WC_Product_Variation( $variation['variation_id'] );
	        $variations_stock[] = $variation_o->get_stock_quantity();
	    }

	    // var_dump($variations_stock);

	}

	function khalsa_checkout_fields( $fields ) {
		$fields['billing']['billing_address_2']['label'] = __('Street address line 2', 'woocommerce');
		$fields['shipping']['shipping_address_2']['label'] = __('Street address line 2', 'woocommerce');

		$fields['billing']['billing_phone']['type'] = "number";
		// unset($fields['billing']['billing_address_2']);
		// unset($fields['shipping']['shipping_address_2']);
		unset($fields['order']['order_comments']);

		// $chosen_methods = WC()->session->get( 'chosen_shipping_methods' );
		// $chosen_shipping = $chosen_methods[0];

		// if ( 'khalsa_click_and_collect' == $chosen_shipping || 'school_free_shipping' == $chosen_shipping || 'popup_school_free_shipping' == $school_free_shipping ) {
		// 	unset($fields['shipping']['shipping_first_name']);    
		//     unset($fields['shipping']['shipping_last_name']);  
		//     unset($fields['shipping']['shipping_company']);
		//     unset($fields['shipping']['shipping_address_1']);
		//     unset($fields['shipping']['shipping_address_2']);
		//     unset($fields['shipping']['shipping_city']);
		//     unset($fields['shipping']['shipping_postcode']);
		//     unset($fields['shipping']['shipping_country']);
		//     unset($fields['shipping']['shipping_state']);
		// }
		$dev = isset( $_GET['vddev'] ) ? $_GET['vddev'] : null;
		if ( $dev ) {
			if( is_user_logged_in() ) {
				$current_user = wp_get_current_user();
				$fields['billing']['billing_first_name']['default'] = get_user_meta( $current_user->ID, 'billing_first_name', true );
				$fields['billing']['billing_last_name']['default'] = get_user_meta( $current_user->ID, 'billing_last_name', true );
				$fields['billing']['billing_company']['default'] = get_user_meta( $current_user->ID, 'billing_company', true );
				// $fields['billing']['billing_country']['default'] = get_user_meta( $current_user->ID, 'billing_first_name', true );
				$fields['billing']['billing_address_1']['default'] = get_user_meta( $current_user->ID, 'billing_address_1', true );
				$fields['billing']['billing_address_2']['default'] = get_user_meta( $current_user->ID, 'billing_address_2', true );
				$fields['billing']['billing_city']['default'] = get_user_meta( $current_user->ID, 'billing_city', true );
				$fields['billing']['billing_postcode']['default'] = get_user_meta( $current_user->ID, 'billing_postcode', true );
				$fields['billing']['billing_phone']['default'] = get_user_meta( $current_user->ID, 'billing_phone', true );
				$fields['billing']['billing_email']['default'] = get_user_meta( $current_user->ID, 'billing_email', true );

				$fields['shipping']['shipping_first_name']['default'] = get_user_meta( $current_user->ID, 'shipping_first_name', true );
				$fields['shipping']['shipping_last_name']['default'] = get_user_meta( $current_user->ID, 'shipping_last_name', true );
				$fields['shipping']['shipping_company']['default'] = get_user_meta( $current_user->ID, 'shipping_company', true );
				// $fields['shipping']['shipping_country']['default'] = get_user_meta( $current_user->ID, 'shipping_first_name', true );
				$fields['shipping']['shipping_address_1']['default'] = get_user_meta( $current_user->ID, 'shipping_address_1', true );
				$fields['shipping']['shipping_address_2']['default'] = get_user_meta( $current_user->ID, 'shipping_address_2', true );
				$fields['shipping']['shipping_city']['default'] = get_user_meta( $current_user->ID, 'shipping_city', true );
				$fields['shipping']['shipping_postcode']['default'] = get_user_meta( $current_user->ID, 'shipping_postcode', true );
				$fields['shipping']['shipping_phone']['default'] = get_user_meta( $current_user->ID, 'shipping_phone', true );
				$fields['shipping']['shipping_email']['default'] = get_user_meta( $current_user->ID, 'shipping_email', true );

			}
		}



		return $fields;
	}

	function khalsa_validate_extra_register_fields( $username, $email, $validation_errors ) {
      if ( isset( $_POST['first_name'] ) && empty( $_POST['first_name'] ) ) {
             $validation_errors->add( 'first_name_error', __( '<strong>Error</strong>: First name is required!', 'woocommerce' ) );
      }
      if ( isset( $_POST['last_name'] ) && empty( $_POST['last_name'] ) ) {
             $validation_errors->add( 'last_name_error', __( '<strong>Error</strong>: Last name is required!.', 'woocommerce' ) );
	  }
	  
	  if ( isset( $_POST['account_schools'] ) && empty( $_POST['account_schools'] ) ) {
			$validation_errors->add( 'schools_error', 'You need to select at least one school.' );
		}
         return $validation_errors;
	}


	function khalsa_save_extra_register_fields( $customer_id ) {
		if ( isset( $_POST['first_name'] ) ) {
		     //First name field which is by default
		     update_user_meta( $customer_id, 'first_name', sanitize_text_field(  $_POST['first_name'] ) );
		     // First name field which is used in WooCommerce
		     update_user_meta( $customer_id, 'billing_first_name', sanitize_text_field(  $_POST['first_name'] ) );
		}
		if ( isset( $_POST['last_name'] ) ) {
		     // Last name field which is by default
		     update_user_meta( $customer_id, 'last_name', sanitize_text_field( $_POST['last_name'] ) );
		     // Last name field which is used in WooCommerce
		     update_user_meta( $customer_id, 'billing_last_name', sanitize_text_field( $_POST['last_name'] ) );
		}

		if ( isset( $_POST['account_schools'] ) ) {
            update_user_meta( $customer_id, '_interested_schools', serialize( $_POST['account_schools'] ) );
		}
	
	}

	function khalsa_save_edit_account_details( $customer_id ) {
		if ( isset( $_POST['account_schools'] ) ) {
            update_user_meta( $customer_id, '_interested_schools', serialize( $_POST['account_schools'] ) );
		}
	}

	function khalsa_login_redirect( $redirect, $user ) {
		$action = isset( $_GET['action'] ) ? $_GET['action'] : null;
		$rdr = isset( $_GET['rdr'] ) ? $_GET['rdr'] : null;
		if ( $action == 'checkout' && $rdr ) {
			return $rdr;
		} else {
			return $redirect;
		}
	}


	function khalsa_register_redirect( $redirect ) {
		$action = isset( $_GET['action'] ) ? $_GET['action'] : null;
		$rdr = isset( $_GET['rdr'] ) ? $_GET['rdr'] : null;
		if ( $action == 'checkout' && $rdr ) {
			return $rdr;
		} else {
			return $redirect;
		}
	}

	function get_shipping_detail( $shipping ) {
		// flat_rate:5 : Next day delivery
		// flat_rate:3 : Next day delivery before 12
		// flat_rate:4 : Weekend delivery
		// school_free_shipping: 
		// popup_school_free_shipping:
		$text = '';
		$text .= '<div class="detail-text">';
		switch ( $shipping ) {
            case 'flat_rate:5':
            	$text .= '<h4>Standard Delivery</h4>';
        		$text .= '<p>Please allow 1-3 days for dispatch. This time may	increase during peak periods. Deliveries are only made during weekdays.</p>';
				break;

			case 'flat_rate:3':
				$text .= '<h4>Next Day </h4>';
        		$text .= '<p>Orders must be received before 12.00pm to qualify for next weekday delivery. Orders received after 12.00pm will be processed the following weekday. ( Orders received on a Friday before 12.00pm will be delivered on the following Monday ).</p>';
				break;

			case 'flat_rate:4':
				$text .= '<h4>Saturday Delivery</h4>';
        		$text .= '<p>Orders must be received before 12.00pm on a Friday. Orders received after 12.00pm will be processed on the following Monday for Next weekday delivery ( i.e. delivery on Tuesday ).</p>';
				break;

			case 'school_free_shipping':
				$text .= '<h4>Fortnightly OR Monthly Delivery to School: FREE</h4>';
				$text .= '<p>ONLY SOME SCHOOLS QUALIFY FOR FORTNIGHTLY DELIVERY TO SCHOOL. YOU WILL BE SHOWN ON THE NEXT PAGE IF YOUR SCHOOL QUALIFIES FOR FORTNIGHTLY OR MONTHLY DELIVERY TO SCHOOL (PER THE DETAILS BELOW). THIS DELIVERY OPTION SHOULD NOT BE USED FOR ORDERS NEEDED BEFORE THE START OF SCHOOL IN SEPTEMBER.</p>';
				$text .= '<h5 style="text-decoration:underline;">Once a month</h5>';
				$text .= '<p>Your order will be ready for collection from the first Thursday of every month during term time. Orders must be received by the Sunday preceding the Thursday to be processed in time. Deliveries are not made to the school during school holidays.</p>';
				$text .= '<h5 style="text-decoration:underline;">Fortnightly</h5>';
				$text .= '<p>Your order will be ready for collection from the first Thursday OR third Thursday of every month during term time. Orders must be received by the Sunday preceding the Thursday to be processed in time. Deliveries are not made to the school during school holidays.</p>';
				break;

			case 'khalsa_click_and_collect':
				$text .= '<h4>Click and Collect</h4>';
				$text .= '<p> Please allow 1-3 days for your order to be ready for collection ( this time may increase during peak periods ). ONLY collect your order from the store ( you select on the next page ) once you receive an email notifying you the order is ready for collection. Please print the Collection email and  take it with you along with a valid photo ID to collect your order.</p>';
				break;

			case 'free_shipping:16':
				$text .= '<h4>Free Shipping</h4>';
				$text .= '<p>Please allow 1-3 days for dispatch. This time may increase during peak periods. Deliveries are only made during weekdays.</p>';
				break;

			case 'popup_school_free_shipping':
				$text .= '<h4>Popup Free School Shipping( Coupon )</h4>';
				$text .= '<p>Your order will be delivered to your school.</p>';
				break;

			default:
				$text .= '<h4>Standard Delivery</h4>';
                $text .= '<p>Please allow 1-3 days for dispatch. This time may increase during peak periods. Deliveries are only made during weekdays.<p>';
				break;
            
		}
		$text .= '</div>';

		return $text;
	}

	function get_shipping_detail_bubble( $shipping ) {
		$text .= '<div class="detail-text">';
		switch ( $shipping ) {
            case 'flat_rate:5':
            	$text .= '<h4>Standard Delivery: £5.50 </h4>';
        		$text .= '<p>Please allow 1-3 days for dispatch. This time may increase during peak periods. Deliveries are only made during weekdays.</p>';
				break;

			case 'flat_rate:3':
				$text .= '<h4> Next Weekday Delivery: £12.00</h4>';
        		$text .= '<p>Orders must be received before 12.00pm to qualify for next weekday delivery. Orders received after 12.00pm will be processed the following weekday. ( Orders received on a Friday before 12.00pm will be delivered on the following Monday ).</p>';
				break;

			case 'flat_rate:4':
				$text .= '<h4>“Saturday Delivery”: £16.00</h4>';
        		$text .= '<p>Orders must be received before 12.00pm on a Friday. Orders received after 12.00pm will be processed on the following Monday for Next weekday delivery ( i.e. delivery on Tuesday ).</p>';
				break;

			case 'school_free_shipping':
				$text .= '<h4>Fortnightly OR Monthly Delivery to School: FREE</h4>';
				$text .= '<p>ONLY SOME SCHOOLS QUALIFY FOR FORTNIGHTLY DELIVERY TO SCHOOL. YOU WILL  BE SHOWN ON THE NEXT PAGE IF YOUR SCHOOL
				QUALIFIES FOR FORTNIGHTLY OR MONTHLY DELIVERY TO SCHOOL ( PER THE DETAILS BELOW ). THIS DELIVERY OPTION SHOULD NOT BE USED FOR
				ORDERS NEEDED BEFORE THE START OF SCHOOL IN SEPTEMBER.</p>';
				$text .= '<h5 style="text-decoration:underline;">Once a month</h5>';
				$text .= '<p>Your order will be ready for collection from the first Thursday 12PM of every month during term time. Orders must be received three days prior ( to the Thursday 12PM ) to be processed in time. Deliveries are not made to the school during school holidays and instead will be sent out the following month.</p>';
				$text .= '<h5 style="text-decoration:underline;">Fortnightly</h5>';
				$text .= '<p>Your order will be ready for collection from the first Thursday 12PM OR third Thursday 12PM of every month during term time. Orders must be received three days prior ( to the Thursday 12PM ) to be processed in time. Deliveries are not made to the school during school holidays and instead will be sent out the following month.</p>';
				break;

			case 'khalsa_click_and_collect':
				$text .= '<h4>Click & Collect: FREE</h4>';
				$text .= '<p> Please allow 1-3 days for your order to be ready for collection ( this time may increase during peak periods ). ONLY collect your order from the
				store ( you select on the next page ) once you receive an email notifying you the order is ready for collection. Please print the Collection email and  take it with you along with a valid photo ID to collect your order.</p>';
				break;

			case 'free_shipping:16':
				$text .= '<h4>Free Shipping</h4>';
				$text .= '<p>Please allow 1-3 days for dispatch. This time may
							increase during peak periods. Deliveries are only made during
							weekdays.</p>';
				break;

			case 'popup_school_free_shipping':
				$text .= '<h4>Popup Free School Shipping( Coupon )</h4>';
				$text .= '<p>Your order will be delivered to your school.</p>';
				break;

			default:
				$text .= '<h4>Standard Delivery</h4>';
                $text .= '<p>Please allow 1-3 days for dispatch. This time may
							increase during peak periods. Deliveries are only made during
							weekdays.<p>';
				break;
            
		}
		$text .= '</div>';

		return $text;
	}




	function khalsal_parent_notice_check() {
		if ( is_checkout() ) {
			woocommerce_form_field( 'parent_check', array(
			    'type'          => 'checkbox',
			    'class'         => array('form-row privacy'),
			    'label_class'   => array('woocommerce-form__label woocommerce-form__label-for-checkbox checkbox'),
			    'input_class'   => array('woocommerce-form__input woocommerce-form__input-checkbox input-checkbox'),
			    'required'      => false,
			    'label'         => 'Parent opt in or out',
			)); 

		}  
	}

	function khalsa_checkout_field_process() {
	    // if ( ! (int) isset( $_POST['parent_check'] ) ) {
	    //     wc_add_notice( __( 'Please check the parent box' ), 'error' );
	    // }
	}


	function checkout_custom_button_html( $button_html ) {
		return 'Process to Pay';
	}

	function add_extra_register_data( $customer_id  ) {
		if ( isset( $_POST['schools'] ) ) {
            update_user_meta( $customer_id, '_interested_schools', sanitize_text_field( $_POST['schools'] ) );
        } 
		if ( isset( $_POST['schools'] ) ) {
            update_user_meta( $customer_id, '_interested_schools', sanitize_text_field( $_POST['schools'] ) );
        }     
	}

	function khalsa_output_name_tag_field() {
	    global $product;
	    $product_id = $product->get_id();
	    $name_tag_category = $this->name_tag_cat->term_id;
	    $term_arr = array();
	    $categories = wp_get_post_terms( $product_id, 'product_cat' );
	    if ( !empty( $categories ) ) {
	    	foreach ( $categories as $category ) {
	    		$term_arr[] = $category->term_id;
	    	}

	    	if ( in_array( $name_tag_category , $term_arr ) ) { ?>
			    <div class="name-tag-field form-group">
	        		<input class="form-control" id="name-tag" name="name-tag" placeholder="<?php _e( 'Enter Name Tag( Required )', AW_TEXTDOMAIN ); ?>" >
	    		</div>
	    	<?php }
	    }
	}

	function khalsa_name_tag_validation( $status, $product_id, $quantity ){
		global $woocommerce;
		$categories = wp_get_post_terms( $product_id, 'product_cat' );
		$name_tag_category = $this->name_tag_cat->term_id;
	    $term_arr = array();
		if ( !empty( $categories ) ) {
	    	foreach ( $categories as $category ) {
	    		$term_arr[] = $category->term_id;
	    	}

	    	if ( in_array( $name_tag_category , $term_arr ) ) {
	    		$product_name_tag = filter_input( INPUT_POST, 'name-tag' );
	    		if ( !$product_name_tag || trim($product_name_tag) == '' ) {
			    	wc_add_notice( __('Name on tag is required.', AW_ETXTDOMAIN ),'error');
	       			$status = false;
			    }
	    	}
	    }

	    return $status; 
	}

	function khalsa_add_nametag_to_cart_item( $cart_item_data, $product_id, $variation_id ) {
		global $woocommerce;
		$categories = wp_get_post_terms( $product_id, 'product_cat' );
		$name_tag_category = $this->name_tag_cat->term_id;
	    $term_arr = array();
		if ( !empty( $categories ) ) {
	    	foreach ( $categories as $category ) {
	    		$term_arr[] = $category->term_id;
	    	}

	    	if ( in_array( $name_tag_category , $term_arr ) ) {
	    		$product_name_tag = filter_input( INPUT_POST, 'name-tag' );
	    		if ( !$product_name_tag || trim($product_name_tag) == '' ) {
			    	wc_add_notice( __('Name on tag is required.', AW_ETXTDOMAIN ),'error');
	       			// $status = false;
			    } else {
			    	$cart_item_data['name-tag'] = $product_name_tag;
			    }
	    	}
	    }

		// $name_tag = filter_input( INPUT_POST, 'name-tag' );
	 
	    // if ( !$name_tag || $name_tag == '' ) {
	    // 	wc_add_notice( __('Name on tag is required.', AW_ETXTDOMAIN ),'error');
	    //     return $cart_item_data;
	    // }
	 
	    // $cart_item_data['name-tag'] = $name_tag;
	 
	    return $cart_item_data;
	}

	function name_tag_data( $item_data, $cart_item ) {
		if ( empty( $cart_item['name-tag'] ) ) {
			return $item_data;
		}

		$item_data[] = array(
			'key'     => __( 'tag', AW_TEXTDOMAIN ),
			'value'   => wc_clean( $cart_item['name-tag'] ),
			'display' => '',
		);

		return $item_data;
	}

	// Copy name-tag information from the cart item to the order item.
	function khalsa_name_tag_to_order_items( $item, $cart_item_key, $values, $order ) {
		if ( empty( $values['name-tag'] ) ) {
			return;
		}

		$item->add_meta_data( __( 'Tag', AW_TEXTDOMAIN ), $values['name-tag'] );
	}

	function login_error_message( $error ){
		if (empty($error)) return $error;

		$error = '<p>Please check the username and password entered is correct.</p><p>PLEASE NOTE: Login details created on our old site will no longer work for this site. Kindly register a new account on this site. <a href="' . get_permalink( get_option('woocommerce_myaccount_page_id') ) . '/#register">Register Here</a></p>';	

		return $error;
	}

	function khalsa_shop_offer_notice() {
		global $product,$flycart_woo_discount_rules;
		$rules = $flycart_woo_discount_rules->pricingRules;
		$table_datas = $rules->generateDiscountTableData( $prod );
		if ( $table_datas ) { ?>
			<span class="offer_prod"><?php esc_html_e( 'Offer', AW_TEXTDOMAIN ) ?></span>
		<?php }
	}

	function csv_export_modify( $order_meta, $order_id ) {
		$order = wc_get_order( $order_id );
		if( $order_meta['_delivery_to_child'] && $order_meta['_delivery_to_child'] != '' ) {
			$first_name = $order_meta['_billing_first_name'];
			$last_name = $order_meta['_billing_last_name'];
			$order_meta['_billing_first_name'] = $order_meta['_delivery_to_child'];
			// $order_meta['_billing_last_name'] = ( $first_name .' '. $last_name );
			$order_meta['_billing_last_name'] = '';
		}

		return $order_meta;
	}

	function create_log( $school, $new_products, $old_products ) {#
		// $school_name = get_the_title( $school );
		$new_products_arr = implode(',', unserialize( $new_products ) );
		$old_products_arr = implode(',', unserialize( $old_products ) );

		$file = AW_STS_DIR . '/product_logs/school_woo_product_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);

		$current .= $school . '__' . date("F j, Y, g:i a")  .'__'. $new_products_arr . '__' . $old_products_arr ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	function custom_product_classes( $classes, $class, $post_id ) {
		if( is_admin() ) {
			$post_type = get_post_type( $post_id );
			if( 'shop_order' == $post_type ) {
				$order = wc_get_order( $post_id );
				$shipping_method = $order->get_shipping_method();
				if( 'Weekend Delivery' == $shipping_method ) {
					$classes[] = 'weekend-delivery';
				} else if ( 'Next Day Delivery' == $shipping_method ) {
					$classes[] = 'nextday-delivery';
				}
			}
		}
		return $classes;
	}

	function generate_quick_view_link( $product_id, $school_id = null, $echo = null ) {
		if( $product_id ) { 
			$html = '<a class="prod-quickview" href="javascript:void(0)" data-product="'.$product_id.'" data-school="'.$school_id.'"> Quick Buy </a>';
			if( $echo ) {
				echo $html;
			} else {
				return $html;
			}
		}
	}

	function quickview_modal() { 
		global $aw_template,$wp_query;
		?>
		<div class="quickview-modal">
			<div class="quickview-modal-container">
				<div class="quickview-script">
					<?php wp_enqueue_script( 'wc-single-product' ); ?>
					<?php wp_enqueue_script( 'wc-add-to-cart-variation' ); ?>
				</div>
				<div class="quickview-close">
					<a class="close-qvmodal" href="javascript:void(0)">
					<svg height="15px" viewBox="0 0 329.26933 329" width="15px" xmlns="http://www.w3.org/2000/svg"><path d="m194.800781 164.769531 128.210938-128.214843c8.34375-8.339844 8.34375-21.824219 0-30.164063-8.339844-8.339844-21.824219-8.339844-30.164063 0l-128.214844 128.214844-128.210937-128.214844c-8.34375-8.339844-21.824219-8.339844-30.164063 0-8.34375 8.339844-8.34375 21.824219 0 30.164063l128.210938 128.214843-128.210938 128.214844c-8.34375 8.339844-8.34375 21.824219 0 30.164063 4.15625 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921875-2.089844 15.082031-6.25l128.210937-128.214844 128.214844 128.214844c4.160156 4.160156 9.621094 6.25 15.082032 6.25 5.460937 0 10.921874-2.089844 15.082031-6.25 8.34375-8.339844 8.34375-21.824219 0-30.164063zm0 0"></path></svg>	
					</a>
				</div>
				<div class="quickview-inner"> 
				</div>
			</div>
		</div>
	<?php }

}
$GLOBALS['aw_Woocommecer_extend'] = new aw_Woocommecer_extend();


// Shipping and Delivery

add_action( 'woocommerce_shipping_init','shipping_methods' );
// Define the school delivery, pop-up delivery, and click-and-collect shipping classes.
function shipping_methods() {
	if ( ! class_exists( 'WC_School_Shipping_Method' ) ) {
		class WC_School_Shipping_Method extends WC_Shipping_Method {
			/**
			 * Constructor for your shipping class
			 *
			 * @access public
			 * @return void
			 */
			public function __construct( $instance_id = 0 ) {
				$this->id  = 'school_free_shipping';
				$this->instance_id           = absint( $instance_id );
				$this->method_title          = __( 'Free Delivery to school' );
				$this->method_description = __( 'Selected schools only' );
				$this->supports = array(
					'shipping-zones',
					'instance-settings',
				);
				// $this->countries = array(
	   //              'GB' // United Kingdom
	//             );
				$this->instance_form_fields = array(
					'enabled' => array(
						'title' 		=> __( 'Enable/Disable' ),
						'type' 			=> 'checkbox',
						'label' 		=> __( 'Enable this shipping method' ),
						'default' 		=> 'yes',
					),
					'title' => array(
						'title' 		=> __( 'Method Title' ),
						'type' 			=> 'text',
						'description' 	=> __( 'This controls the title which the user sees during checkout.' ),
						'default'		=> __( 'Delivery to school' ),
						'desc_tip'		=> true
					)
				);
				$this->init();
				$this->enabled = $this->get_option( 'enabled' );
				$this->title = $this->get_option( 'title' );

			}

			/**
			 * Init your settings
			 *
			 * @access public
			 * @return void
			 */
			function init() {
				// Load the settings API
				$this->init_form_fields(); // This is part of the settings API. Override the method to add your own settings
				$this->init_settings(); // This is part of the settings API. Loads settings you previously init.

				// Save settings in admin if you have any defined
				add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
			}

			function init_form_fields() {
				$this->form_fields = array(
					'enabled' => array(
					  'title' => __( 'Enable', AW_TEXTDOMAIN ),
					  'type' => 'checkbox',
					  'description' => __( 'Enable this shipping.', AW_TEXTDOMAIN ),
					  'default' => 'yes'
					  ),
					'title' => array(
						'title' => __( 'Title', AW_TEXTDOMAIN ),
						'type' => 'text',
						'description' => __( 'This controls the title which the user sees during checkout.', AW_TEXTDOMAIN ),
						'default' => __( 'Free School Delivery', AW_TEXTDOMAIN )
					),
				);
			} // End init_form_fields()

			/**
			 * calculate_shipping function.
			 *
			 * @access public
			 * @param mixed $package
			 * @return void
			 */
			public function calculate_shipping( $package = array() ) {
				// var_dump( $package );
				$rate = array(
					'id' => $this->id,
					'label' => $this->title,
					'cost' => '0',
					'calc_tax' => 'per_item'
				);

				// Register the rate
				$this->add_rate( $rate );
			}
		}
	}

	if ( ! class_exists( 'WC_popup_School_Shipping_Method' ) ) {
		class WC_popup_School_Shipping_Method extends WC_Shipping_Method {
			/**
			 * Constructor for your shipping class
			 *
			 * @access public
			 * @return void
			 */
			public function __construct( $instance_id = 0 ) {
				$this->id  = 'popup_school_free_shipping';
				$this->instance_id           = absint( $instance_id );
				$this->method_title          = __( 'Custom Delivery to school' );
				$this->method_description = __( 'For voucher applied' );
				$this->supports = array(
					'shipping-zones',
					'instance-settings',
				);
				// $this->countries = array(
	   //              'GB' // United Kingdom
	//             );
				$this->instance_form_fields = array(
					'enabled' => array(
						'title' 		=> __( 'Enable/Disable' ),
						'type' 			=> 'checkbox',
						'label' 		=> __( 'Enable this shipping method' ),
						'default' 		=> 'yes',
					),
					'title' => array(
						'title' 		=> __( 'Method Title' ),
						'type' 			=> 'text',
						'description' 	=> __( 'This controls the title which the user sees during checkout.' ),
						'default'		=> __( 'Custom Delivery to school' ),
						'desc_tip'		=> true
					)
				);
				$this->init();
				$this->enabled = $this->get_option( 'enabled' );
				$this->title = $this->get_option( 'title' );

			}

			/**
			 * Init your settings
			 *
			 * @access public
			 * @return void
			 */
			function init() {
				// Load the settings API
				$this->init_form_fields(); // This is part of the settings API. Override the method to add your own settings
				$this->init_settings(); // This is part of the settings API. Loads settings you previously init.

				// Save settings in admin if you have any defined
				add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
			}

			function init_form_fields() {
				$this->form_fields = array(
					'enabled' => array(
					  'title' => __( 'Enable', AW_TEXTDOMAIN ),
					  'type' => 'checkbox',
					  'description' => __( 'Enable this shipping.', AW_TEXTDOMAIN ),
					  'default' => 'yes'
					  ),
					'title' => array(
						'title' => __( 'Title', AW_TEXTDOMAIN ),
						'type' => 'text',
						'description' => __( 'This controls the title which the user sees during checkout.', AW_TEXTDOMAIN ),
						'default' => __( 'Free School Delivery', AW_TEXTDOMAIN )
					),
				);
			} // End init_form_fields()

			/**
			 * calculate_shipping function.
			 *
			 * @access public
			 * @param mixed $package
			 * @return void
			 */
			public function calculate_shipping( $package = array() ) {
				// var_dump( $package );
				$rate = array(
					'id' => $this->id,
					'label' => $this->title,
					'cost' => '0',
					'calc_tax' => 'per_item'
				);

				// Register the rate
				$this->add_rate( $rate );
			}
		}
	}

	if ( ! class_exists( 'WC_khalsa_click_and_collect_Method' ) ) {
		class WC_khalsa_click_and_collect_Method extends WC_Shipping_Method {
			/**
			 * Constructor for your shipping class
			 *
			 * @access public
			 * @return void
			 */
			public function __construct( $instance_id = 0 ) {
				$this->id  = 'khalsa_click_and_collect';
				$this->instance_id           = absint( $instance_id );
				$this->method_title          = __( 'Khalsa Click and Collect' );
				$this->method_description = __( 'Collect at Khalsa store' );
				$this->supports = array(
					'shipping-zones',
					'instance-settings',
				);
				// $this->countries = array(
	   //              'GB' // United Kingdom
	//             );
				$this->instance_form_fields = array(
					'enabled' => array(
						'title' 		=> __( 'Enable/Disable' ),
						'type' 			=> 'checkbox',
						'label' 		=> __( 'Enable this shipping method' ),
						'default' 		=> 'yes',
					),
					'title' => array(
						'title' 		=> __( 'Method Title' ),
						'type' 			=> 'text',
						'description' 	=> __( 'This controls the title which the user sees during checkout.' ),
						'default'		=> __( 'Custom Delivery to school' ),
						'desc_tip'		=> true
					)
				);
				$this->init();
				$this->enabled = $this->get_option( 'enabled' );
				$this->title = $this->get_option( 'title' );

			}

			/**
			 * Init your settings
			 *
			 * @access public
			 * @return void
			 */
			function init() {
				// Load the settings API
				$this->init_form_fields(); // This is part of the settings API. Override the method to add your own settings
				$this->init_settings(); // This is part of the settings API. Loads settings you previously init.

				// Save settings in admin if you have any defined
				add_action( 'woocommerce_update_options_shipping_' . $this->id, array( $this, 'process_admin_options' ) );
			}

			function init_form_fields() {
				$this->form_fields = array(
					'enabled' => array(
					  'title' => __( 'Enable', AW_TEXTDOMAIN ),
					  'type' => 'checkbox',
					  'description' => __( 'Enable this shipping.', AW_TEXTDOMAIN ),
					  'default' => 'yes'
					  ),
					'title' => array(
						'title' => __( 'Title', AW_TEXTDOMAIN ),
						'type' => 'text',
						'description' => __( 'This controls the title which the user sees during checkout.', AW_TEXTDOMAIN ),
						'default' => __( 'Free School Delivery', AW_TEXTDOMAIN )
					),
				);
			} // End init_form_fields()

			/**
			 * calculate_shipping function.
			 *
			 * @access public
			 * @param mixed $package
			 * @return void
			 */
			public function calculate_shipping( $package = array() ) {
				// var_dump( $package );
				$rate = array(
					'id' => $this->id,
					'label' => $this->title,
					'cost' => '0',
					'calc_tax' => 'per_item'
				);

				// Register the rate
				$this->add_rate( $rate );
			}
		}
	}

}

		
add_filter( 'woocommerce_shipping_methods', 'add_shipping_methods' );


add_filter( 'woocommerce_package_rates', 'hide_school_rate', 10, 2 );
   
function hide_school_rate( $rates, $package ) {

	if( !empty( $rates ) ) {
		global $aw_school,$woocommerce,$aw_Woocommecer_extend;
		$plain = $aw_Woocommecer_extend->plain;
		$name_tag_cat = $aw_Woocommecer_extend->name_tag_cat;
		
		$shipping_class_target = 1164; // shipping class ID ( harris_academy_product )
		$in_cart = false;
		foreach( WC()->cart->get_cart_contents() as $key => $values ) {
			if( $values[ 'data' ]->get_shipping_class_id() == $shipping_class_target ) {
				$in_cart = true;
			break;
			} 
		}


		$cart_total = WC()->cart->cart_contents_total;

		if( $in_cart ) {
			if ( $cart_total >= 100 ) {
				$rates['flat_rate:5']->cost = 0.00;
				$rates['flat_rate:5']->label = $rates['flat_rate:5']->label .': Free Delivery ';
			} else {
				$rates['flat_rate:5']->cost = 5.25;
				// $rates['flat_rate:5']->label = $rates['flat_rate:5']->label .'( Include Harris Academy item )';
			}
		} else {
			$rates['flat_rate:5']->cost = 5.50;
		}

		// handle school deliver
		$school_list = array();
		foreach( WC()->cart->get_cart_contents() as $key => $values ) {
			// single product
			// remove plainstock and name tag
			$term_arr = array();
			$product_id = $values['product_id'];
			$terms = wp_get_post_terms( $product_id, 'product_cat' );
			foreach ( $terms as $term ) {
				$term_arr[] = $term->term_id;
			}

			if ( !empty( $term_arr ) ) {
				if ( in_array( $plain->term_id , $term_arr )  ||  in_array( $name_tag_cat->term_id , $term_arr ) ) {
					$schools = '';
				} else {
					// single product
					if ( $values['variation_id'] ) {
						$schools = get_post_meta( $values['variation_id'], '_variation_schools', true );
					} else {
						$schools = get_post_meta( $values['product_id'], 'aw-school', true );
					}
				}
			}

			foreach ( $schools as $school ) {
				if ( !in_array( $school , $school_list ) ) {
					$school_list[] = $school;
				}
			}
		}


		if ( empty( $school_list ) ) {
			unset( $rates['school_free_shipping'] );
		} else {
			global $aw_school;
			$available_school = array();
			$free_schools = $aw_school->free_schools_for_delivery;

			foreach ( $school_list as $sc_id ) {
				if ( in_array( $sc_id , $free_schools ) ) {
					$available_school[] = $sc_id;
				}
			}

			if ( !empty( $available_school ) ) {
				$school_text = array();
				foreach ( $available_school as $av_id ) {
					$sc = get_post( $av_id );
					$school_text[] = $sc->post_title;
				}
				$school_label = $rates['school_free_shipping']->label;
				$school_label .= ' : '. implode( ',' , $school_text );

				// $rates['school_free_shipping']->label = $school_label;
				// if ( is_cart() ) {
				// 	$rates['school_free_shipping']->label = $rates['school_free_shipping']->label  . ' : You will be able to choose your school at checkout.';
				// } else {
					$rates['school_free_shipping']->label = $rates
					['school_free_shipping']->label;
				// }
				
			} else {
				unset( $rates['school_free_shipping'] );
			}

		}
	}
	return $rates;
}


function add_shipping_methods( $methods ) {
	$methods['school_free_shipping'] = 'WC_School_Shipping_Method';
	$methods['popup_school_free_shipping'] = 'WC_Popup_School_Shipping_Method';
	$methods['khalsa_click_and_collect'] = 'WC_khalsa_click_and_collect_Method';

	return $methods;
}


// overriding checkout and billings form when school deliver being chosen
add_action('khalsa_delivery_to_school_holder', 'khalsa_add_select_checkout_field');
	function khalsa_add_select_checkout_field( $checkout ) {
		global $aw_school,$woocommerce,$aw_Woocommecer_extend;

		$plain = $aw_Woocommecer_extend->plain;
		$name_tag_cat = $aw_Woocommecer_extend->name_tag_cat;

		$shipping_method ='school_free_shipping'; // Set the desired shipping method to hide the checkout field(s).
		$chosen_methods = WC()->session->get( 'chosen_shipping_methods' );
		$chosen_shipping = $chosen_methods[0];




		if ($chosen_shipping == $shipping_method) {
			$school_list = array();
			foreach( WC()->cart->get_cart_contents() as $key => $values ) {
				// remove plainstock and name tag
				$term_arr = array();
				$product_id = $values['product_id'];
				$terms = wp_get_post_terms( $product_id, 'product_cat' );
				foreach ( $terms as $term ) {
					$term_arr[] = $term->term_id;
				}

				if ( !empty( $term_arr ) ) {
					if ( in_array( $plain->term_id , $term_arr )  ||  in_array( $name_tag_cat->term_id , $term_arr ) ) {
						$schools = '';
					} else {
						// single product
						if ( $values['variation_id'] ) {
							$schools = get_post_meta( $values['variation_id'], '_variation_schools', true );
						} else {
							$schools = get_post_meta( $values['product_id'], 'aw-school', true );
						}
					}
				}
				


				foreach ( $schools as $school ) {
					if ( !in_array( $school , $school_list ) ) {
						$school_list[] = $school;
					}
				}
			}


			if ( !empty( $school_list ) ) {
				global $aw_school;
				$available_school = array();
				$free_schools = $aw_school->free_schools_for_delivery;

				foreach ( $school_list as $sc_id ) {
					if ( in_array( $sc_id , $free_schools ) ) {
						$available_school[] = $sc_id;
					}
				}

				$dlv = array();
				$dlv[ 0 ] = 'Select a school';
				if ( !empty( $available_school ) ) {
					foreach ( $available_school as $av_school ) {
						$sch = get_post( $av_school );
						$dlv[ $av_school ] = $sch->post_title;
					}

					echo '<div class="col-12">';
						echo '<div class="woocommerce-school-fields">';
				
						echo '<h2>'.__('Delivery to School').'</h2>';

						woocommerce_form_field( 'deliver_to_school', array(
							'type'          => 'select',
							'class'         => array( 'aw-khalsa-checkout' ),
							'label'         => __( 'School list' ),
							'options'       => $dlv,
							'required' => true,
							'default'           => 0,
						));

						woocommerce_form_field( 'delivery_option', array(
							'type'          => 'select',
							'class'         => array( 'aw-khalsa-checkout' ),
							'label'         => __( 'Delivery Option' ),
							'options'       => array( '' => 'Select a School First' ),
							'required' => true,
							'default'    => 0,
						));

						woocommerce_form_field( 'delivery_to_child', array(
							'type'          => 'text',
							'class'         => array( 'aw-khalsa-checkout' ),
							'label'         => __( 'Child Name ' ),
							'required' => true,
						));

						echo '</div>';
					echo '</div>';

				}
			}

	} else if ( 'khalsa_click_and_collect' == $chosen_shipping ) {
		echo '<div class="col-12">';
			echo '<div class="woocommerce-school-fields">';
	
			echo '<h2>'.__('Collect at Store').'</h2>';

			woocommerce_form_field( 'khalsa_click_and_collect', array(
				'type'          => 'select',
				'class'         => array( 'aw-khalsa-checkout' ),
				'label'         => __( 'Store list' ),
				'options'       => array( 'bethnalgreen' => 'Bethnal Green Store ( E2 0AH )', 'crayford' => 'Crayford Store ( DA1 4HF )' ),
				'required' => true,
				'default'           => 'bethnalgreen',
			));
			echo '</div>';
		echo '</div>';
	}

	if ( 'khalsa_click_and_collect' == $chosen_shipping || 'school_free_shipping' == $chosen_shipping || 'popup_school_free_shipping' == $school_free_shipping ) {
		add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false');
	}
}


	// Validation for school Delivery
	add_action('woocommerce_before_checkout_process', 'khalsa_select_checkout_field_process');
	function khalsa_select_checkout_field_process() {
		global $woocommerce;
		$chosen_methods = WC()->session->get( 'chosen_shipping_methods' );
		$chosen_shipping = $chosen_methods[0];
		if ( $chosen_shipping == 'school_free_shipping'  ) {

			$deliver_to_school = isset( $_POST['deliver_to_school'] ) ? $_POST['deliver_to_school'] : null;
			$delivery_option = isset( $_POST['delivery_option'] ) ? $_POST['delivery_option'] : null;
			$delivery_to_child = isset( $_POST['delivery_to_child'] ) ? $_POST['delivery_to_child'] : null;
			// Check if set, if its not set add an error.
			if ( !$deliver_to_school || $deliver_to_school == 0 ) {
				wc_add_notice( '<strong>You need to choose a school</strong>', 'error' );
			}
			
			if ( !$deliver_to_school || $delivery_option == 'none' ) {
				wc_add_notice( '<strong>You need to choose a delivery option</strong>', 'error' );
			}

			if ( !$deliver_to_school || trim($delivery_to_child) == '' ) {
				wc_add_notice( '<strong>Please type in the child\'s name</strong>', 'error' );
			}

		} else if ( $chosen_shipping == 'khalsa_click_and_collect' ) {
			$khalsa_click_and_collect = isset( $_POST['khalsa_click_and_collect'] ) ? $_POST['khalsa_click_and_collect'] : null;
			if ( !$khalsa_click_and_collect ) {
				wc_add_notice( '<strong>You need to choose a store</strong>', 'error' );
			}
		}

	}

	add_action('woocommerce_checkout_update_order_meta', 'khalsa_select_checkout_assign_warehouse');
	function khalsa_select_checkout_assign_warehouse( $order_id ) {
		global $woocommerce,$aw_Woocommecer_extend;
		$order = wc_get_order( $order_id );
		$aw_Woocommecer_extend->assign_warehouse( $order );
	}


	add_action('woocommerce_checkout_update_order_meta', 'khalsa_select_checkout_field_update_order_meta');
	// Save the custom checkout selections to the order.
	function khalsa_select_checkout_field_update_order_meta( $order_id ) {
		global $woocommerce,$aw_school;
		$chosen_methods = WC()->session->get( 'chosen_shipping_methods' );
		$chosen_shipping = $chosen_methods[0];
		if ( $chosen_shipping == 'popup_school_free_shipping' ) {
			foreach ( WC()->cart->get_coupons() as $code => $coupon ) :
				$coupon_id = $coupon->get_id();
				$coupon_type = get_post_meta( $coupon_id, 'custom_delivery', true );
				$coupon_school = get_post_meta( $coupon_id, 'school_include', true );
				$delivery_time = get_post_meta( $coupon_id, 'delivery_date', true );
			endforeach;

			if ( $coupon_school && $coupon_school != '' ) {
				update_post_meta( $order_id, '_deliver_to_school_id', esc_attr( $coupon_school ) );
				update_post_meta( $order_id, '_school_delivery_time', esc_attr( $delivery_time ) );
				$school = get_post( $coupon_school );
				update_post_meta( $order_id, '_deliver_to_school_text', esc_attr( $school->post_title ) );
				$school_phone = get_post_meta( $coupon_school, 'school_phone', true );
				$school_address = get_post_meta( $coupon_school, 'school_address', true );
				$school_postcode = get_post_meta( $coupon_school, 'school_postcode', true );
				$school_country = get_post_meta( $coupon_school, 'school_country', true );
				update_post_meta( $order_id, '_shipping_last_name', esc_attr( $school->post_title ) );
				update_post_meta( $order_id, '_shipping_first_name', '' );
				update_post_meta( $order_id, '_shipping_company', '' );
				update_post_meta( $order_id, '_shipping_phone', esc_attr( $school_phone ) );

				if ( $school_address && $school_address != '' ) {
					$handle_address = explode( ',' , $school_address );
					$handle_address1 = array_pop( $handle_address );
					$address_1 = implode( ', ' , $handle_address );
					$city = $handle_address1;
				} else {
					$address_1 = $school_address;
					$city = 'London';
				}
				update_post_meta( $order_id, '_shipping_address_1', esc_attr( $address_1  ) );
				update_post_meta( $order_id, '_shipping_city', $city);
				update_post_meta( $order_id, '_shipping_postcode', esc_attr( $school_postcode ) );
				update_post_meta( $order_id, '_shipping_country', esc_attr( $school_country ) );
			}

			# code...
		} else if ( $chosen_shipping == 'school_free_shipping' ) {
			
			$deliver_to_school = isset( $_POST['deliver_to_school'] ) ? $_POST['deliver_to_school'] : null;
			$delivery_option = isset( $_POST['delivery_option'] ) ? $_POST['delivery_option'] : null;
			$delivery_to_child = isset( $_POST['delivery_to_child'] ) ? $_POST['delivery_to_child'] : null;

			if ( $deliver_to_school && $delivery_option ) {
				update_post_meta( $order_id, '_deliver_to_school_id', esc_attr( $deliver_to_school ) );
				update_post_meta( $order_id, '_delivery_option', esc_attr( $delivery_option ) );
				update_post_meta( $order_id, '_delivery_to_child', esc_attr( $delivery_to_child ) );
				$school = get_post( $deliver_to_school );
				update_post_meta( $order_id, '_deliver_to_school_text', esc_attr( $school->post_title ) );
				$school_phone = get_post_meta( $deliver_to_school, 'school_phone', true );
				$school_address = get_post_meta( $deliver_to_school, 'school_address', true );
				$school_postcode = get_post_meta( $deliver_to_school, 'school_postcode', true );
				$school_country = get_post_meta( $deliver_to_school, 'school_country', true );
				update_post_meta( $order_id, '_shipping_last_name', esc_attr( $school->post_title ) );
				update_post_meta( $order_id, '_shipping_first_name', '' );
				update_post_meta( $order_id, '_shipping_company', '' );
				update_post_meta( $order_id, '_shipping_phone', esc_attr( $school_phone ) );

				if ( $school_address && $school_address != '' ) {
					$handle_address = explode( PHP_EOL , $school_address );
					$handle_address1 = array_pop( $handle_address );
					$address_1 = implode( PHP_EOL , $handle_address );
					$city = $handle_address1;
				} else {
					$address_1 = $school_address;
					$city = 'London';
				}

				update_post_meta( $order_id, '_shipping_address_1', esc_attr( $address_1  ) );
				update_post_meta( $order_id, '_shipping_city', $city );
				update_post_meta( $order_id, '_shipping_address_2', '' );
				update_post_meta( $order_id, '_shipping_postcode', esc_attr( $school_postcode ) );
				update_post_meta( $order_id, '_shipping_country', esc_attr( $school_country ) );
			}
		} else if ( $chosen_shipping == 'khalsa_click_and_collect' ) {
			$khalsa_click_and_collect = isset( $_POST['khalsa_click_and_collect'] ) ? $_POST['khalsa_click_and_collect'] : null;
			if ( $khalsa_click_and_collect ) {
				switch ( $khalsa_click_and_collect ) {
					case 'bethnalgreen':
						$store_name = 'Khalsa Schoolwear Bethnal';
						$store_phone = '020 7729 3286';
						$store_address_1 = 'Green Store 388 Bethnal Green Rd';
						$store_address_2 = '';
						$store_city = 'London';
						$store_postcode = 'E2 0AH';
						$store_country = 'GB';
						break;
					
					case 'crayford':
						$store_name = 'Khalsa Schoolwear Crayford';
						$store_phone = '020 7729 3286';
						$store_address_1 = 'Store Unit 1, Crayford Commercial Centre';
						$store_address_2 = 'Greyhound Way';
						$store_city = 'Crayford';
						$store_postcode = 'DA1 4HF';
						$store_country = 'GB';
						break;
				}
				update_post_meta( $order_id, '_deliver_to_store', esc_attr( $store_name ) );
				update_post_meta( $order_id, '_shipping_last_name', esc_attr( $store_name ) );
				update_post_meta( $order_id, '_shipping_first_name', '' );
				update_post_meta( $order_id, '_shipping_company', '' );
				update_post_meta( $order_id, '_shipping_phone', esc_attr( $store_phone ) );
				update_post_meta( $order_id, '_shipping_address_1', esc_attr( $store_address_1  ) );
				update_post_meta( $order_id, '_shipping_address_2', esc_attr( $store_address_2  ) );
				update_post_meta( $order_id, '_shipping_city', $store_city );
				update_post_meta( $order_id, '_shipping_postcode', esc_attr( $store_postcode ) );
				update_post_meta( $order_id, '_shipping_country', esc_attr( $store_country ) );
			}
		}
 	}


	add_action( 'woocommerce_admin_order_data_after_billing_address', 'khalsa_select_checkout_field_display_admin_order_meta', 10, 1 );
	function khalsa_select_checkout_field_display_admin_order_meta($order){

		$school_address = get_post_meta( $order->id, '_shipping_address_1', true );
		


		$delivery_to = get_post_meta( $order->id, '_deliver_to_school_text', true );
		if ( $delivery_to ) {
			echo '<p><strong>'.__('Delivery To').':</strong> ' . get_post_meta( $order->id, '_deliver_to_school_text', true ) . '</p>';
		}

		$delivery_option = get_post_meta( $order->id, '_delivery_option', true );
		if ( $delivery_option ) {
			echo '<p ><strong>'.__('Delivery option').':</strong> ' . ucfirst( get_post_meta( $order->id, '_delivery_option', true ) ) . '</p>';
		}
		
		$delivery_to_child = get_post_meta( $order->id, '_delivery_to_child', true );
		if ( $delivery_to_child ) {
			echo '<p><strong>'.__('Child\'s name').':</strong> ' . get_post_meta( $order->id, '_delivery_to_child', true ) . '</p>';
		}

		$delivery_time =  get_post_meta( $order->id, '_school_delivery_time', true );
		if ( $delivery_time ) {
			echo '<p><strong>'.__('Delivery time').':</strong> ' . $delivery_time . '</p>';
		}

		$collect_at_store =  get_post_meta( $order->id, '_deliver_to_store', true );
		if ( $collect_at_store ) {
			echo '<p><strong>'.__('Collect at store').':</strong> ' . $collect_at_store . '</p>';
		}
		

	}

	//* Add selection field value to emails
	add_filter('woocommerce_email_order_meta_keys', 'khalsa_select_order_meta_keys');
	function khalsa_select_order_meta_keys( $keys ) {

		$keys['Deliver to School:'] = '_deliver_to_school_text';
		return $keys;
		
	}
