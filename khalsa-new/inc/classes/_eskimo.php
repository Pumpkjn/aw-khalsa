


<?php
// style reference https://weboffice.eskimoepos.com/design/stylereference.php?stylerefstatus=20&styleid=AAE

// Eskimo EPOS integration
// Initial catalogue setup: authenticate, import and map categories, fetch products and their SKUs, then map product IDs.
// - Settings and API requests: __construct(), getAccessToken(), getData(), postData(), post_status().
// - Catalog imports: import_taxonomy(), import_products(), import_images().
// - SKU and stock sync: update_products(), _update(), _add_new_variation().
// - Order export: WooCommerce payment and status hooks call _prepare_order_data() and _insert_eskimo_order().
// - Admin repairs: fix_product(), school_fix(), taxonomy_update().
// Admin AJAX handlers are in inc/ajax.php. Scheduled AJAX entry points are in eskimo_cron/eskimo.php.
// Eskimo API endpoints used by this class.
// Authentication
// - token: Request an access token.
// Catalogue setup and repair
// - api/Categories/All: Fetch school and product category records.
// - api/Categories/UpdateCartIDs: Write back local category mappings.
// - api/Products/All: Fetch product styles for full or incremental import.
// - api/Products/SpecificID/{id}: Fetch one product for a repair run.
// - api/Products/UpdateCartIDs: Write back WooCommerce product IDs.
// - api/SKUs/SpecificIdentifier/{identifier}: Fetch a product's sellable SKUs.
// SKU and stock sync
// - api/SKUs/All: Fetch SKU changes, including stock adjustments.
// - api/SKUs/UpdateCartIDs: Write back local SKU mappings.
// - api/Stock/MultiAdjust: Submit stock deductions after a sale.
// Customers and orders
// - api/Customers/Search: Find an Eskimo customer.
// - api/Customers/Insert: Create a customer for on Eskimo.
// - api/Orders/Insert: Submit a order to Eskimo.
// - api/Orders/InsertReturn: Submit a return.
// Image import
// - api/ImageLinks/All: Fetch links between images and catalogue records.
// - api/Images/ImageData/{id}: Fetch an image by ID.
// - api/Images/UpdateCartIDs: Write back local attachment IDs.

// R1 . More Eskimo records meant more work in each cron run.
// As the catalogue grew to around 10,000 product lines, large imports began
// slowing the site during peak hours. Eskimo can return 25 to 50 records for
// one WooCommerce product because it returns separate colour and category
// combinations. For example, five colours across five categories yield 25
// records. Adding a school with around 50 products can generate 500 to 1,000
// import records.
//
// The separate queue approach stores new Eskimo records in JSON and processes one
// record per minute. A queue of 1,000 records takes about 1,000 minutes to clear,
// spreading the server load across many runs. The checked-in cron still calls
// the bulk import, so show the queue as a separate version of the workflow.
//
// A future admin tool could let staff run a batch manually during off-peak hours.

class AW_ESKIMO {

	const API_URL = 'https://api.eskimoepos.com/';
	//
	// for the Prefix, after category, product or image created, we need to send back a web id into Eskimo, the prefix will determine which type of object is that also, in Eskimo, school and taxonomy both consider category so when we call the Categories/all, based on the web id, we will know which one is school and which is category to update the info in Wordpress as in wordpress School is a post type and Category is the terms of product
	public $school_prefix = 'msch-';

	public $taxanomy_prefix = 'mcat-';

	public $product_prefix = 'mprod-';

	public $sku_prefix = 'msku-';

	public $image_prefix = 'mimg-';

	public $username;
	
	public $password;

	public $api_url;

	// Register the admin and WooCommerce hooks, then load the Eskimo connection settings.
	public function __construct() 	{
		add_action( 'admin_enqueue_scripts', array( $this, 'theme_admin_enqueue_styles' ) );
		add_action( 'admin_menu', array( $this, 'eskimo_menu_page' ) );
		add_action( 'admin_init', array( $this, 'eskimo_settings_save' ) );

		add_action( 'woocommerce_payment_complete_order_status', array( $this, 'woocommerce_after_payment_success' ), 10, 3 );

		add_action('woocommerce_order_status_changed', array( $this, 'woocommerce_after_status_change' ), 10, 4);
		// add_action('woocommerce_order_refunded', array( $this, 'action_woocommerce_order_refunded' ), 10, 2);

		// Eskimo using User name and password to login to API, so its a settings input in WP Dashboard, this make felxibility
		$options = get_option( 'aw_eskimo_settings', array() );
		$username = isset( $options['username'] ) ? $options['username'] : null;
		$password = isset( $options['password'] ) ? $options['password'] : null;


		if ( $username ) {
			$this->username = $username;
		}
		if ( $password ) {
			$this->password = $password;
		}

		$this->api_url = self::API_URL;

		$dev = isset( $_GET['dev'] ) ? $_GET['dev'] : null;
		if ( $dev ) {
			add_action( 'init', array( $this, 'dev' ) );
		}
		
	}

	// Run development and repair routines selected through the dev query parameter.
	function dev() {
		global $aw_Woocommecer_extend;

		// $order = wc_get_order( 97107 );

		// foreach ( $order->get_items() as $item_id => $item ) {
		// 	if ( $item['variation_id'] == 35072 ) {
		// 		$new_quantity = 1;
		// 		$item->set_quantity( (int) $new_quantity );
		// 		$new_price = 20;
		// 		$item->set_subtotal( $new_price ); 
		// 		$item->set_total( $new_price  );

		// 		$item->calculate_taxes();
		// 		$item->save();
		// 	}

		// 	if ( $item['variation_id'] == 31592 ) {
		// 		$new_quantity = 1;
		// 		$item->set_quantity( (int) $new_quantity );
		// 		$new_price = 18.5;
		// 		$item->set_subtotal( $new_price ); 
		// 		$item->set_total( $new_price  );

		// 		$item->calculate_taxes();
		// 		$item->save();
		// 	}


		// }

		// Original order Update
		// update_post_meta( 97107, 'ced_rnx_exchange_product', '');
		// $order->calculate_totals();
		// $order->update_status( 'wc-exrv', 'Original order reversed.' );
		// $order->save();
		// var_dump( $order );


		// $this->_insert_eskimo_order( $access_token, $data, $order );

		// if( !empty($results) ) {
		// 	$order_id = $results[$count]->id;
			// $order_id = 67707;
			// $order_id = $_GET['order_id'];
			// var_dump( $order_id );
			// die();

			// $stockLocation = get_post_meta( 70503, '_collect_warehouse', true );
			// switch ( $stockLocation ) {
			// 	case '2':
			// 		$access_token = $this->getAccessToken( true );
			// 		break;
				
			// 	default:
			// 		$access_token = $this->getAccessToken();
			// 		break;
			// }

			// $wp_user_id = get_post_meta(   70503, '_customer_user', true);
			// $user = get_user_by( 'id', $wp_user_id );
			// $user_id = $this->search_eskimo_user(  $access_token, $user );
			// var_dump($user_id);
			die();

			// $order->add_order_note( $note );
			
			// -========================================

			// $order = wc_get_order( 67526 );

			// var_dump( get_post_meta( 67526, 'ced_rnx_exchange_product', true ) );
			// update_post_meta( 67526, 'ced_rnx_exchange_product', array() );
			
			// remove discount
			// $fees = $order->get_fees();
			// foreach ( $fees as $fee ) {
			// 	// var_dump( $fees );
			// 	if( 'Refundable Amount' == $fee->get_name() ) {
			// 		$order->remove_item( $fee->get_id() );
			// 	}
			// }
			// $order->calculate_totals();
			


			// $this->_insert_eskimo_order( $access_token, $data, $order );

			// var_dump( $data );
			
			// $order_id = 65732;
			// $order = wc_get_order( $order_id );
			// $refund_ids = get_post_meta( $order_id, '_refund_ids', false );

			// $refundProducts = array();

			// $refunds_product = get_post_meta( $order_id, 'ced_rnx_return_product', true );

			// if( $refunds_product && $refunds_product != '' ) {
			// 	foreach ( $refunds_product as $item_key => $item ) {
			// 		if( $item['status'] == 'complete' ) {
			// 			foreach( $item['products'] as $p ) {
			// 				$product_qty = $p['qty'];
			// 				if( $p['variation_id'] && $p['variation_id'] != '' ) {
			// 					$product = wc_get_product( $p['variation_id'] );
			// 				} else {
			// 					$product = wc_get_product( $p['product_id'] );
			// 				}
							
			// 				$sku = $product->get_sku();

			// 				$refundProducts[] = array(
			// 					'SKU' => $sku,
			// 					'Qty' => $product_qty,
			// 				);

			// 			}
			// 		}
			// 	}
			// }

			// if( !empty( $refundProducts ) ) {
			// 	$data = array(
			// 		'GoodwillGestureAmount' => 0.0,
			// 		'CarriageAmountGross' => number_format( $order->get_shipping_total(), 2 ),
			// 		'RefundProducts' => $refundProducts,
			// 		'OrderExternalIdentifier' => 'woocommerce_'.$order_id,
			// 		// 'ReturnExternalIdentifier' => $order_id,
			// 		'ReturnDate' => date("Y-m-d H:i:s"),
			// 		'Order_ID'	=>	$order_id,
			// 		'OrderType'	=>	2,
	
			// 	);


			// 	// var_dump( $data );
			// 	// die();
	
	

	
			// 	if ( $access_token ) {
			// 		$this->_insert_refund_order( $access_token, $data );
			// 	}
			// }

			
		die();
	}

	// SETUP //

	function theme_admin_enqueue_styles() {
		wp_enqueue_script( 'aw-eskimo-js', AW_STS_URI . '/assets/js/eskimo.js', array('jquery'), '', true );
		$awEskimo = array(
			'ajax_url'      => admin_url( 'admin-ajax.php' ),
		);
		wp_localize_script( 'aw-eskimo-js', 'awEskimo', $awEskimo );
	}

	public function eskimo_menu_page(){
		add_submenu_page( 'options-general.php', __( 'Eskimo settings', AW_TEXTDOMAIN ), __( 'Eskimo settings', AW_TEXTDOMAIN ), 'manage_options', 'aw-eskimo-settings', array( $this, 'eskimo_setting_layout' )  );
	}

	// Render the settings screen and manual sync controls.
	function eskimo_setting_layout() {
		$options = get_option( 'aw_eskimo_settings', array() );
		$username = isset( $options['username'] ) ? $options['username'] : null;
		$password = isset( $options['password'] ) ? $options['password'] : null;
		?>
		<div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<form method="post">
				<h2>Settings</h2>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">User Name</th>
							<td>
								<input type="text" size="30" name="aw_eskimo_settings[username]" value="<?php echo $username; ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">Password</th>
							<td>
								<input type="password" size="30" name="aw_eskimo_settings[password]" value="<?php echo $password; ?>">
							</td>
						</tr>
					</tbody>
				</table>
			<button type="submit" class="button button-primary"><?php esc_attr_e( 'Save Changes', 'aw-custom-tmce-upload' ) ?></button>
			</form>
			<h6>*for dev perpose: Add parameter "debug=true" to url for manually import tool</h6>
			<?php $debug = isset( $_GET['debug'] ) ? $_GET['debug'] : null; ?>
			<?php if ( $debug ): ?>
				<?php if ( $username && $password ): ?>
					<div style="margin-top: 20px;" class="eskimo-action">
						<div>
							<a href="javascript:void(0)" id="aw-eskilmo-category-import" onclick="return confirm('Are you sure?')">Category Import</a> |
						</div>
						<div>
							<a href="javascript:void(0)" id="aw-eskilmo-product-import-full" onclick="return confirm('Are you sure?')">Full Product Import ( Import everything from start )</a> ||
							<a href="javascript:void(0)" id="aw-eskilmo-product-import" onclick="return confirm('Are you sure?')">Product Import Batch ( Continue Import from the last time ) </a> || 
							<a href="javascript:void(0)" id="aw-eskilmo-product-update" onclick="return confirm('Are you sure?')">Product Update ( Update All product price, quantity as Eskimo ) </a>
						</div>
						<div>
							<a href="javascript:void(0)" id="aw-eskilmo-image-import" onclick="return confirm('Are you sure?')">Images Import</a> |
						</div>
					</div>
				<?php endif; ?>
			<?php endif ?>

			<h2>Product Fix & Update</h2>
			<h4 scope="row">Missing eskimo Identifier List</h4>
			<table class="form-table">
				<tbody>
					<tr>
						<?php
							$content = $this->read_file( AW_STS_DIR . '/eskimo_cron/missing_identifier.txt' );
							$content_arr = explode( "\n" , $content );
						?>
						<td>
							<?php if ( !empty( $content_arr ) ): ?>
								<ul id="missing_identifier_list">
									<?php foreach ($content_arr as $identifier ): ?>
										<?php if ( $identifier != '' ): ?>
											<li data-identifier="<?php echo $identifier; ?>">
												<?php echo $identifier; ?>
											</li>
										<?php endif ?>
									<?php endforeach ?>	
								</ul>
							<?php else: ?>
								No missing Eskimo Identifier
							<?php endif; ?>

						<a href="javascript:void(0)" id="aw-eskilmo-pd-fix" onclick="return confirm('Are you sure?')">Fix</a>
						</td>
					</tr>
				</tbody>
			</table>

			<h2>Taxonomy Tools</h2>
			<table class="form-table">
				<tbody>
					<tr>
						<td>
							<a href="javascript:void(0)" id="aw-eskilmo-sc-update" onclick="return confirm('Are you sure?')">Taxonomy Update ( Update schools and category )</a>
						</td>
					</tr>
					<tr>
						<td>
							<a href="javascript:void(0)" id="aw-eskilmo-sc-fix" onclick="return confirm('Are you sure?')">School Fix ( Map missing product to school ) </a>
						</td>
					</tr>
				</tbody>
			</table>
		</div>

		<?php
	}

	// Register the Eskimo settings with WordPress.
	public function eskimo_settings_save() {
		if ( isset( $_POST['aw_eskimo_settings'] ) ) {
			update_option( 'aw_eskimo_settings', $_POST['aw_eskimo_settings'] );
		}
	}
	
	public function getOAuthParameters()  {
		return array(
			'username' => $this->username,
			'password' => $this->password,
			'grant_type' => 'password',
		);
	}

	public function getAPIURL()  {
		return $this->api_url;
	}
	
	
	// Request an OAuth token for subsequent Eskimo API calls.
	public function getAccessToken( $secondary = null ) {
		// Secondary is another warehouse, this been use to send order and adjust stock based on order sending to which warehouse
		if ( $secondary ) {
			$oauth_data = array(
				'username' => '',
				'password' => '',

				'grant_type' => 'password',
			);
		} else {
			$oauth_data = $this->getOAuthParameters();
		}

		// Exchange the configured account credentials for an access token.
		$access_token_url = $this->getAPIURL() . 'token';

		$response = wp_remote_post( $access_token_url, array( 
			'headers'  => array(
				'Expires' => '60',
				'Content-type' => 'application/x-www-form-urlencoded',
			),
			'body' => $oauth_data,
		) );



		if ( !is_wp_error( $response ) ) {
			$body = wp_remote_retrieve_body( $response );
			$result = json_decode( $body );
			$access_token = $result->access_token;
			return $access_token;
		} else {
			return null;
		}
	}
	
	
	function apiError($curl) {
		if($this->debug)
		{
			var_dump($curl->request_headers);
			var_dump($curl->response_headers);
		}
		$arr['Error'] = $curl->Message;
		if(isset($curl->ExceptionMessage))
			$arr['ErrorException'] = $curl->ExceptionMessage;
		return $arr;
		exit;
	}
	
	// Fetch an API response body for the caller to decode.
	function getData(  $api_url, $access_token, $options = null ) 	{
		if ( $access_token ) {
			$response = wp_remote_get( $api_url, array(
				'timeout' 		=> 1200,
				'user-agent'	=> 'Eskimo/1.0',
				'headers'  => array(
					'Accept' 		=> 'application/json',
					'Authorization'	=> 'Bearer ' . $access_token
				),
			) );
		}

		if ( !is_wp_error( $response ) ) {
			$body = wp_remote_retrieve_body( $response );
			return $body;
		} else {
			return null;
		}
	}
	
	
	function postData( $api_url, $access_token, $options = null ) {

		$response = wp_remote_post( $api_url, array( 
			'timeout' 		=> 1200,
			'user-agent'	=> 'Eskimo/1.0',
			'headers'  => array(
				'Content-type' 		=> 'application/x-www-form-urlencoded',
				'Authorization'	=> 'Bearer ' . $access_token
			),
			'body' => $options,
		) );


		if ( !is_wp_error( $response ) ) {
			$body = wp_remote_retrieve_body( $response );
			$result = json_decode( $body );
			return $result;
		} else {
			return null;
		}

	}

	// Send a request to Eskimo and decode the response for sync and order callers.
	function post_status( $api_url, $access_token, $options = null ) {

		$response = wp_remote_post( $api_url, array( 
			'timeout' 		=> 1200,
			'method'		=> 'POST',
			'user-agent'	=> 'Eskimo/1.0',
			'headers'  => array(
				'Content-Type' 	=> 'application/json',
				'Accept' 		=> 'application/json',
				'Authorization'	=> 'Bearer ' . $access_token
			),
			'body' => $options,
		) );

		if ( !is_wp_error( $response ) ) {
			$body = wp_remote_retrieve_body( $response );
			$result = json_decode( $body );
			return $result;
		} else {
			return null;
		}

	}
	// =============================================================================================================================

	// Taxonomy including school, category

	// School based by customer
	// Entry point for the admin and cron taxonomy import.
	public function import_taxonomy( $start = null, $end = null ) {
		$access_token = $this->getAccessToken();
		if ( $access_token ) {
			// Import School and Category First
			$category = $this->taxonomy( $access_token );
		}

		return  $category;
	}

	// Fetch Eskimo categories and route school records and product categories to their import helpers.
	public function taxonomy( $access_token ) {
		// Fetch category records for initial school and category setup or later updates.
		$catgory_url = $this->api_url . 'api/Categories/All';
		$raw_data = $this->getData( $catgory_url, $access_token );
		$api_data = json_decode( $raw_data );

		$update = array();
		$parent = $child = $school = $primary = $secondary = array();




		foreach ( $api_data as $api_cat ) {



			// Product Categories Only... Change depending on implementation
			if ( ! preg_match( '/product$/i', $api_cat->Eskimo_Category_ID ) ) { continue; }

			// remove school category
			if ( 'schools' == $api_cat->URL_Path_Component ) { continue; }

			if ( '7' == $api_cat->Channel_ID ) { continue; }

			// prevent duplicate 
			if ( !empty( $api_cat->Web_ID ) && $api_cat->Web_ID !== '0' ) {
				if ( $this->debug ) { error_log( 'Cat ID[' . $api_cat->Eskimo_Category_ID . '] Exists [' . $api_cat->Web_ID . ']' ); }
				// if ( 'schools' == substr( $api_cat->URL_Path, 0, 7 ) && 'plain' != $api_cat->URL_Path_Component ) {
				// 	$update['school'][] = $api_cat;
				// } else {
				// 	$update['category'][] = $api_cat;
				// }
				continue;
			}

			// Use category: parent or child?
			// seperate school and product category
			if ( empty( $api_cat->ParentID ) || 'plain' == $api_cat->URL_Path_Component ) {
				$parent[] = $api_cat; // parent
			} else {
				if ( 'schools' == substr( $api_cat->URL_Path, 0, 7 )  ) {

					$school[] = $api_cat; // primary school

				} else {
					$child[] = $api_cat; // child
				}
			}
		}

		// category for import

		// create all category without web ID
		// Create Schools
		$eskimo_schools = array();

		if ( !empty( $school ) ) {
			$eskimo_schools = $this->create_school( $access_token, $school );
		}

		// var_dump( $child );
		// die();

		// Create Category
	   	$eskimo_category = array();
		if ( !empty( $parent ) || !empty( $child ) ) {
			$eskimo_category =  $this->create_categories( $parent, $child );
		}
		// web ID map
		if ( !empty( $eskimo_schools ) && !empty( $eskimo_category ) ) {
			$update_product_arr = array_merge( $eskimo_schools, $eskimo_category );
		} else if (  !empty( $eskimo_schools ) ) {
			$update_product_arr = $eskimo_schools;
		} else if (  !empty( $eskimo_category ) ) {
			$update_product_arr = $eskimo_category;
		} else {
			$update_product_arr = array();
		}

		if ( ! empty( $update_product_arr ) ) {
			 $this->category_web_id_map( $update_product_arr, $access_token );
		}
		
		return $eskimo_schools;
	}

	// create school
	// Create local school records from the Eskimo category data.
	function create_school( $access_token, $schools ) {
		global $aw_school;
		$result = array();
		if ( !empty( $schools ) ) {
			foreach ( $schools as $s_school ) {
				$new_school = $aw_school->_add_school( $s_school );
				if ( $new_school ) {
					add_post_meta( $new_school, '_web_id', $this->school_prefix . $new_school, true );
					add_post_meta( $new_school, '_eskimo_category', $s_school->Eskimo_Category_ID, true );
					// get school info from trade customer
					$this->migrate_user( $access_token, $new_school, $s_school->ShortDescription );
					$result[] = array(
						'Eskimo_Category_ID' => $s_school->Eskimo_Category_ID,
						'Web_ID' => $this->school_prefix . $new_school,
					);
				}
			}
		}
		return $result;
	}

	// map school with user ID from ESKIMO
	// Migrate school associations for WordPress users during school creation.
	function migrate_user( $access_token, $new_school, $name ) {
		// Look up an Eskimo customer before migration or order export.
		$user_sear_link  = $this->api_url . 'api/Customers/Search';
		$options = array( 'CompanyName' => $name );
		$result = $this->postData( $user_sear_link, $access_token, $options  );
		if ( $result ) {
			foreach ( $result  as $res ) {
				if ( 0 == $res->CustomerType ) {
					$user = $res;
					add_post_meta( $new_school, '_unique_user_id', $user->ID, true );
					add_post_meta( $new_school, 'school_country', $user->CountryCode, true );
					add_post_meta( $new_school, 'school_postcode', $user->PostCode, true );
					add_post_meta( $new_school, 'school_address', $user->Address, true );

					$raw_school_website = $user->WebsiteAddress;
					$school_website = explode( '#', $raw_school_website );
					if ( !empty( $school_website ) ) {
						add_post_meta( $new_school, 'school_website', $school_website[0], true );
					}
					add_post_meta( $new_school, 'text_email', $user->EmailAddress, true );
					add_post_meta( $new_school, 'school_phone', $user->Telephone, true );
				}
			}

		}
	}

	function update_user( $access_token, $school_id, $name ) {
		// Look up an Eskimo customer before migration or order export.
		$user_sear_link  = $this->api_url . 'api/Customers/Search';
		$options = array( 'CompanyName' => $name );
		$result = $this->postData( $user_sear_link, $access_token, $options  );
		if ( $result ) {
			foreach ( $result  as $res ) {
				if ( 0 == $res->CustomerType ) {
					$user = $res;
					update_post_meta( $school_id, '_unique_user_id', $user->ID );
					update_post_meta( $school_id, 'school_country', $user->CountryCode );
					update_post_meta( $school_id, 'school_postcode', $user->PostCode );
					update_post_meta( $school_id, 'school_address', $user->Address );

					$raw_school_website = $user->WebsiteAddress;
					$school_website = explode( '#', $raw_school_website );
					if ( !empty( $school_website ) ) {
						update_post_meta( $school_id, 'school_website', $school_website[0] );
					}
					update_post_meta( $school_id, 'text_email', $user->EmailAddress );
					update_post_meta( $school_id, 'school_phone', $user->Telephone );
				}
			}

		}

	}

	// Create Product Category
	// Create the local product categories from the parent and child category data.
	function create_categories( $parent, $child ) {
		// No need to check category due to wordpress not allow to create same slug taxonomy
		// import parent category first
		if ( !empty( $parent ) && !empty( $child ) ) {
					$map_arr = $parent;
			foreach ( $parent as $key => $p ) {
				$cat_arr = array();
				foreach ( $child as $c ) {
					if ( $c->ParentID == $p->Eskimo_Category_ID ) {
						$cat_arr[] = $c;
					}
				}
				$map_arr[ $key ]->child = $cat_arr;
			}

			$result = array();

			// return $map_array for easy create term
			foreach ( $map_arr as $cat ) {

				// add parent category
				$parent_cat = wp_insert_term( $cat->ShortDescription, 'product_cat', array( 'slug' => sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $cat->Eskimo_Category_ID ) ) );
				add_term_meta( $parent_cat['term_id'], '_web_id', $this->taxanomy_prefix . $parent_cat['term_id'], true ); // unique ID prevent duplicate
				add_term_meta( $parent_cat['term_id'], '_web_slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $cat->Eskimo_Category_ID ), true );

				$result[] = array(
					'Eskimo_Category_ID' => $cat->Eskimo_Category_ID,
					'Web_ID' => $this->taxanomy_prefix . $parent_cat['term_id'],
				);
				
				// add child category
				$child = $cat->child;
				if ( !empty( $child ) ) {
					foreach ( $child as $c_cat ) {
						$child_cate = wp_insert_term( $c_cat->ShortDescription, 'product_cat', array( 'parent' => $parent_cat['term_id'], 'slug' => sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->Eskimo_Category_ID ) ) );
						add_term_meta( $child_cate['term_id'], '_web_id', $this->taxanomy_prefix . $child_cate['term_id'], true ); // unique ID prevent duplicate
						add_term_meta( $child_cate['term_id'], '_web_slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->Eskimo_Category_ID ), true );

						$result[] = array(
							'Eskimo_Category_ID' => $c_cat->Eskimo_Category_ID,
							'Web_ID' => $this->taxanomy_prefix . $child_cate['term_id'],
						);
					}
				}
			}
		} else if ( empty( $parent ) && !empty( $child ) ) {
			// this mean parent exist.
			foreach ( $child as $c_cat ) {
				// $parent_cat = get_term_by( 'slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->ParentID ), 'product_cat', ARRAY_A );

				$args = array(
					'hide_empty' => false, // also retrieve terms which are not used yet
					'meta_query' => array(
					    array(
					       'key'       => '_web_slug',
					       'value'     => sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->ParentID ),
					       'compare'   => 'LIKE'
					    )
					),
				'taxonomy'  => 'product_cat',
				);

				$parent_cat_terms = get_terms( $args );
				if ( !empty( $parent_cat_terms ) ) {
					$parent_cat = $parent_cat_terms[0];
				} else {
					$parent_cat = null;
				}


				if ( $parent_cat ) {
					$child_cate = wp_insert_term( $c_cat->ShortDescription, 'product_cat', array( 'parent' => $parent_cat->term_id, 'slug' => sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->Eskimo_Category_ID ) ) );
					add_term_meta( $child_cate['term_id'], '_web_id', $this->taxanomy_prefix . $child_cate['term_id'], true ); // unique ID prevent duplicate
					add_term_meta( $child_cate['term_id'], '_web_slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $c_cat->Eskimo_Category_ID ), true );

					$result[] = array(
						'Eskimo_Category_ID' => $c_cat->Eskimo_Category_ID,
						'Web_ID' => $this->taxanomy_prefix . $child_cate['term_id'],
					);
				}

				
			}
		} else if ( !empty( $parent ) && empty( $child ) ) {
			foreach ( $parent  as $p_cat) {
				$parent_cat = wp_insert_term( $p_cat->ShortDescription, 'product_cat', array( 'slug' => sanitize_title_with_dashes( $this->taxanomy_prefix . '-' . $p_cat->Eskimo_Category_ID ) ) );
				add_term_meta( $parent_cat['term_id'], '_web_id', $this->taxanomy_prefix . $parent_cat['term_id'], true ); // unique ID prevent duplicate
				add_term_meta( $parent_cat['term_id'], '_web_slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $p_cat->Eskimo_Category_ID ), true );
				$result[] = array(
					'Eskimo_Category_ID' => $p_cat->Eskimo_Category_ID,
					'Web_ID' => $this->taxanomy_prefix . $parent_cat['term_id'],
				);
			}
		}

		return $result;
	}

	// Send WordPress category IDs back to Eskimo as web IDs.
	function category_web_id_map( $result, $access_token ) {
		// Write local category IDs back before importing products that reference them.
		$map_url = $this->api_url . 'api/Categories/UpdateCartIDs';
		$res = $this->post_status( $map_url, $access_token, json_encode( $result ) );
		// if ( !$res ) {
		// 	var_dump('Cannot Map!');
		// }
	}

	// Apply changes to schools and categories that already have web IDs.
	function update_taxonomy( $categories, $access_token ) {
		$schools = $categories['school'];
		$categories = $categories['category'];

		if ( !empty( $schools ) ) {
			foreach ( $schools as $school ) {
				$this->update_school( $school, $access_token );
			}
		}
		if ( !empty( $categories ) ) {
			foreach ( $categories as $category ) {
				$this->update_category( $category );
			}
		}
	}

	function update_school( $school, $access_token ) {
		$web_id = $school->Web_ID;
		$eskimo_name = $school->ShortDescription;
		$school_id = str_replace( $this->school_prefix , '', $web_id );

		$khalsa_school = get_post( $school_id );
		if ( $khalsa_school ) {
			wp_update_post( array( 'ID' => $school_id, 'post_title' => $eskimo_name  ) );
			$name = $khalsa_school->post_title;
			$this->update_user( $access_token, $school_id, $name );
		}
	}

	function update_category( $category ) {
		$web_id = $category->Web_ID;
		$eskimo_name = $category->ShortDescription;
		$term_id = str_replace( $this->taxanomy_prefix , '', $web_id );
		$term = get_term_by( 'term_id', $term_id, 'product_cat' );
		if ( $term->name != $eskimo_name ) {
			wp_update_term( $term_id, 'product_cat', array( 'name' => $eskimo_name ) );
		}
	}

	// ==========================================================================================================================================================================



	// Run a full or incremental catalog import, send ID mappings, and save the import timestamp.
	// With over 10,000 products in the catalogue, cron normally uses part mode.
	// This sends the last import timestamp as TimeStampFrom when available.
	// Use full mode for an initial import into a fresh database. It omits the
	// timestamp filter.
	// R2 - Cron normally calls part. I use the previous timestamp so we process fewer records.
	public function import_products( $type ) {
		$access_token = $this->getAccessToken();

		if ( $access_token ) {
			// Import products
			switch ( $type ) {
				case 'part':
					$wc_products = $this->products( $access_token, true );
					break;
				
				case 'full':
					$wc_products = $this->products( $access_token, false );
					break;
			}

			
			$result = $this->process_product_import( $wc_products );

			if ( !empty( $result ) ) {
				// If there is result ( we will map the web_id back to eskimo )
				$this->product_web_id_map( $result, $access_token );
			}
			// Update timestamp
			update_option( '_eskimo_import_time', date("Y-m-d H:i:s")  );
		}
		
		return $result;
	}

	// Fetch Eskimo product data, using the previous import timestamp for incremental requests.
	// R3 - Products/All gives me the styles. Then I fetch the SKUs for each candidate.
	public function products( $access_token, $timeStamp = false ) {

		// save this date to option :  date(DATE_ATOM,mktime(0,0,0,10,3,1975));
		$options = array(
			'StartPosition' => 1,
			'RecordCount' => 10000,
		);

		

		// 2020-06-26 00:00:23
		if ( $timeStamp ) {
			$start_time = get_option( '_eskimo_import_time', false );
			if ( $start_time ) {
				$options['TimeStampFrom'] = $start_time;
			}
		}

		// Fetch product styles and category links. Incremental runs use TimeStampFrom when available.
		$url = $this->api_url . 'api/Products/All';
		$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );


		// var_dump( $api_data );
		// die();

		// Remove product by channel

		// Remove product already imported ( product have web_id )
		foreach ( $api_data as $k=>$v ) {
			if ( !empty( $v->web_id ) && $v->web_id !== '0' ) {
				// remove products
				unset( $api_data[ $k ] );
			}
		} 


		// foreach ( $api_data as $k=>$v ) {
		// 	if ( $v->web_id != 'mprod-26539' ) {
		// 		// remove products
		// 		unset( $api_data[ $k ] );
		// 	}
		// } 

		// foreach ( $api_data as $k=>$v ) {
		// 	if ( $v->web_id !== 'mprod-' ) {
		// 		// remove products
		// 		unset( $api_data[ $k ] );
		// 	}
		// } 



		foreach ( $api_data as $k=>$v ) {
			// calling to get Skus
			$v_skus = $this->skus_specific_ID( $v->eskimo_identifier, $access_token );
			if ( $v_skus ) {
				$v->sku = $v_skus ;
			} else {
				// Create log if the sku data is missing so we can trace back ( if we store the eskimo_identifier, we can fetch the sku data again using api/SKUs/SpecificIdentifier )
				$this->create_log( $v->eskimo_identifier );
			}

		}

		// var_dump( $api_data );
		// die();

		return $api_data;
	}
	public function skus_specific_ID( $id, $access_token ) {
		// Fetch the sellable SKUs and stock for a single product identifier.
		$api_url    = $this->api_url . 'api/SKUs/SpecificIdentifier/' . $id;
		$api_data   = $this->getData( $api_url, $access_token );

		if ( $api_data ) {
			return json_decode( $api_data );
		} else {
			return null;
		}

		
	}

	// Process the fetched catalog records and collect WordPress IDs for mapping back to Eskimo.
	// R4 - Main section. I match the style first, then link the existing product or create one.
	function process_product_import( $wc_products ) {
		if ( $wc_products ) {
			
			foreach ( $wc_products as $key => $api_prod ) {

				// Product Categories Only
				if ( ! preg_match( '/product$/i', $api_prod->eskimo_category_id ) ) {
					 unset($wc_products[ $key ]);
				}

				// Requires that the Eskimo Category has been imported ( normally we run the category imported first this to map the product to category or school, there also a manual tool/action we created to sync the product to school/category )
				if ( empty( $api_prod->web_category_id ) || $api_prod->web_category_id === '0' ) { 
					if ( $this->debug ) { error_log( 'Cat ID[' . $api_prod->eskimo_category_id . '] NOT Exists Cat Web_ID' ); }
					unset( $wc_products[ $key ] );
					continue; 
				}

				// Requires that the Eskimo Product has NOT been imported
				// APi change one 17 May
				if ( !empty( $api_prod->web_id ) && $api_prod->web_id !== '0' ) { 
					unset($wc_products[ $key ]);
				}
				// OK add products
			}

			
			// var_dump( $wc_products );
			// die()
			
			$result = array();
			if ( !empty( $wc_products ) ) {
				foreach ( $wc_products as $api_prod ) {
					// Same style ref imported product to get category
					// Some time they add a new color in to an existed product, when import to Woocommerce, thats product is existed, so we need to find that product based on the style_reference
					// School is a post type, Product is a post type, they need to map to each other by saving their ids as array under each other ( not like category ( terms ) ). A product can belong to Multiple school ( blank product can display at different school page. It can also come down to variable level like an M white shirt can belong to school A but a L white shirt can belong to School B. however they are one Product in Woocommerce )
					$products = array();
					if ( $api_prod->style_reference ) {
						$products = get_posts( 
							array(
								'post_type' => 'product',
								'meta_key'   => '_eskimo_style_ref',
								'meta_value' => $api_prod->style_reference,
							)
						);
					} else {
						$eskimo_identifier_arr = explode( '|' , $api_prod->eskimo_identifier );
						$identifier =  $eskimo_identifier_arr[1];
						$products = get_posts( 
							array(
								'post_type' => 'product',
								'meta_key'   => '_eskimo_style_ref',
								'meta_value' => $identifier,
							)
						);
					}


					if ( !empty( $products ) ) { // dealing with duplicate product on multiple category

						if ( empty( $api_prod->sku ) ) {
							// If no Sku_data we need to create log to trace back
							$this->create_log( $api_prod->eskimo_identifier );
						} else {
							$product = $products[0];
							$category = $api_prod->web_category_id;

							$prefix = substr( $category, 0, 5);

							
							if ( $prefix == $this->school_prefix ) {
								$sku_count = count( $api_prod->sku );
								$this->map_product_to_school( $product->ID, $category, $sku_count > 1 ? $api_prod->sku : array(), 'update' );
							} else if ( $prefix == $this->taxanomy_prefix ) {
								// is category
								$term_id = str_replace( $this->taxanomy_prefix , '', $category );
								wp_set_post_terms( $product->ID, array( $term_id ) , 'product_cat', true );
							}


							// add eskimo Identifier
							add_post_meta( $product->ID, 'aw-eskimo-identifier', $api_prod->eskimo_identifier , false  );

							// Load into response list
							$result[] = [
								'Eskimo_Identifier' => $api_prod->eskimo_identifier,
								'Web_ID'            => $this->product_prefix . $product->ID,
							];
						}
					} else {
						// This is straight forward as it new product
						if ( empty( $api_prod->sku ) ) {
							$this->create_log( $api_prod->eskimo_identifier );
						} else {
							// create manufacturer
							global $aw_manufacturer;
							$supplier = array( 'eskimo_id' => $api_prod->supplier_id, 'name' => $api_prod->supplier_name );
							$manufacturer = $aw_manufacturer->process_manufacture( $supplier );

							$sku_count = count( $api_prod->sku );

							if ( $sku_count > 1 ) {
								$product = $this->import_variable_product( $api_prod );
							} else {
								$product = $this->import_single_product( $api_prod );
							}

							$product_id = $product['id'];
							if ( $api_prod->style_reference ) {
								add_post_meta( $product_id, '_eskimo_style_ref', $api_prod->style_reference );
							} else {
								$eskimo_identifier_arr = explode( '|' , $api_prod->eskimo_identifier );
								$identifier =  $eskimo_identifier_arr[1];
								add_post_meta( $product_id, '_eskimo_style_ref', $identifier );
							}
							

							$category = $api_prod->web_category_id;
							

							$prefix = substr( $category, 0, 5);

							// Switch by prefix case if school need to map it
							if ( $prefix == $this->school_prefix ) {
								$this->map_product_to_school( $product_id, $category, $sku_count > 1 ? $api_prod->sku : array(), 'add' );
							}



							// map the product to school
							// just need to map product belong to school
							// $name = $product['name'];

							// $name_arr = explode( '-' , $name);
							// if ( count( $name_arr ) > 1 ) {
							// 	$school_name = $name_arr[0];
							// 	$school_query = get_posts( array( 'post_type' => 'aw-school', 's' => $school_name ) );
							// 	if ( !empty( $school_query ) ) {
							// 		$school = $school_query[0];
							// 		// save product belong to school
							// 		add_post_meta( $product_id, 'aw-school', $school->ID ,true  );
							// 		// save school have product for Display purpose
							// 		add_post_meta( $school->ID, '_product', $product_id ,false  );
							// 	}
							// }

							// =================================================================================

							// map the product to manufacturer
							add_post_meta( $product_id, 'aw-manufacture', $manufacturer ,true  );

							// save the identifier
							add_post_meta( $product_id, 'aw-eskimo-identifier', $api_prod->eskimo_identifier , false  );

							// Load into response list
							$result[] = [
								'Eskimo_Identifier' => $api_prod->eskimo_identifier,
								'Web_ID'            => $this->product_prefix . $product_id
							];
						}
					}
				}
			}

			var_dump( $result );
			// OK, done
			return $result;
		}
	}

	// Link an imported product and its matching variations to one school.
	// Each Eskimo record represents one association, so retain other schools.
	// R5 - One product can serve several schools, and each school can have different sizes.
	function map_product_to_school( $product_id, $category, $skus, $log = '' ) {
		$school_id = absint( substr( $category, strlen( $this->school_prefix ) ) );
		if ( ! $product_id || ! $school_id || 'aw-school' !== get_post_type( $school_id ) ) {
			return;
		}

		$schools = (array) get_post_meta( $product_id, 'aw-school', true );
		$schools = array_filter( $schools );
		if ( ! in_array( $school_id, $schools ) ) {
			$schools[] = (string) $school_id;
			update_post_meta( $product_id, 'aw-school', $schools );
		}

		$old_products = get_post_meta( $school_id, '_products', true );
		$products = maybe_unserialize( $old_products );
		$products = is_array( $products ) ? $products : array();
		if ( ! in_array( $product_id, $products ) ) {
			$products[] = $product_id;
			// School storefront readers expect a serialized product list.
			$new_products = serialize( $products );
			update_post_meta( $school_id, '_products', $new_products );
			if ( 'update' === $log ) {
				$this->create_products_import_update_log( $school_id, $new_products, is_array( $old_products ) ? serialize( $old_products ) : ( $old_products ?: null ) );
			} elseif ( 'add' === $log ) {
				$this->create_products_import_add_log( $school_id, $new_products, is_array( $old_products ) ? serialize( $old_products ) : ( $old_products ?: null ) );
			}
		}

		foreach ( $skus as $sku ) {
			$variation_id = wc_get_product_id_by_sku( $sku->sku_code );
			if ( ! $variation_id || 'product_variation' !== get_post_type( $variation_id ) || (int) wp_get_post_parent_id( $variation_id ) !== (int) $product_id ) {
				continue;
			}

			$schools = array_filter( (array) get_post_meta( $variation_id, '_variation_schools', true ) );
			if ( ! in_array( $school_id, $schools ) ) {
				$schools[] = (string) $school_id;
				update_post_meta( $variation_id, '_variation_schools', $schools );
			}
		}
	}

	// R6 - This handles one record. The checked-in cron calls the bulk import entry point.
	function _import_single_product( $api_prod ) {
		$products = array();
		if ( $api_prod->style_reference ) {
			$products = get_posts( 
				array(
					'post_type' => 'product',
					'meta_key'   => '_eskimo_style_ref',
					'meta_value' => $api_prod->style_reference,
				)
			);
		} else {
			$eskimo_identifier_arr = explode( '|' , $api_prod->eskimo_identifier );
			$identifier =  $eskimo_identifier_arr[1];
			$products = get_posts( 
				array(
					'post_type' => 'product',
					'meta_key'   => '_eskimo_style_ref',
					'meta_value' => $identifier,
				)
			);
		}


		if ( !empty( $products ) ) { // dealing with duplicate product on multiple category

			if ( empty( $api_prod->sku ) ) {
				$this->create_log( $api_prod->eskimo_identifier );
			} else {
				$product = $products[0];
				$category = $api_prod->web_category_id;

				$prefix = substr( $category, 0, 5);

				if ( $prefix == $this->school_prefix ) {
					$sku_count = count( $api_prod->sku );
					$this->map_product_to_school( $product->ID, $category, $sku_count > 1 ? $api_prod->sku : array() );
				} else if ( $prefix == $this->taxanomy_prefix ) {
					// is category
					$term_id = str_replace( $this->taxanomy_prefix , '', $category );
					wp_set_post_terms( $product->ID, array( $term_id ) , 'product_cat', true );
				}


				// add eskimo Identifier
				add_post_meta( $product->ID, 'aw-eskimo-identifier', $api_prod->eskimo_identifier , false  );

				// Load into response list
				$result[] = [
					'Eskimo_Identifier' => $api_prod->eskimo_identifier,
					'Web_ID'            => $this->product_prefix . $product->ID,
				];
			}
		} else {

			if ( empty( $api_prod->sku ) ) {
				$this->create_log( $api_prod->eskimo_identifier );
			} else {
				// create manufacturer
				global $aw_manufacturer;
				$supplier = array( 'eskimo_id' => $api_prod->supplier_id, 'name' => $api_prod->supplier_name );
				$manufacturer = $aw_manufacturer->process_manufacture( $supplier );

				$sku_count = count( $api_prod->sku );



				if ( $sku_count > 1 ) {
					$product = $this->import_variable_product( $api_prod );
				} else {
					$product = $this->import_single_product( $api_prod );
				}

				$product_id = $product['id'];
				if ( $api_prod->style_reference ) {
					add_post_meta( $product_id, '_eskimo_style_ref', $api_prod->style_reference );
				} else {
					$eskimo_identifier_arr = explode( '|' , $api_prod->eskimo_identifier );
					$identifier =  $eskimo_identifier_arr[1];
					add_post_meta( $product_id, '_eskimo_style_ref', $identifier );
				}
				

				$category = $api_prod->web_category_id;
				

				$prefix = substr( $category, 0, 5);

				// Switch by prefix case if school need to map it
				if ( $prefix == $this->school_prefix ) {
					$this->map_product_to_school( $product_id, $category, $sku_count > 1 ? $api_prod->sku : array() );
				}



				// map the product to school
				// just need to map product belong to school
				// $name = $product['name'];

				// $name_arr = explode( '-' , $name);
				// if ( count( $name_arr ) > 1 ) {
				// 	$school_name = $name_arr[0];
				// 	$school_query = get_posts( array( 'post_type' => 'aw-school', 's' => $school_name ) );
				// 	if ( !empty( $school_query ) ) {
				// 		$school = $school_query[0];
				// 		// save product belong to school
				// 		add_post_meta( $product_id, 'aw-school', $school->ID ,true  );
				// 		// save school have product for Display purpose
				// 		add_post_meta( $school->ID, '_product', $product_id ,false  );
				// 	}
				// }

				// =================================================================================

				// map the product to manufacturer
				add_post_meta( $product_id, 'aw-manufacture', $manufacturer ,true  );

				// save the identifier
				add_post_meta( $product_id, 'aw-eskimo-identifier', $api_prod->eskimo_identifier , false  );

				return $product_id;
			}
		}
	}

	function import_variable_product( $data ) {

		$args = array(
			'name'              => $data->title,
			'type'              => 'variable',
			'description'       => ( empty( $data->long_description ) ) ? $data->short_description : $data->long_description,
			'short_description' => $data->short_description,
			'manage_stock'      => false, 
			'parent_id'         => 0
		);

		$cat_id = $this->get_category_by_id( $data );
		if ( !empty( $cat_id ) ) {
			$args['categories'] = $cat_id;
		}

		// $args['sku']	= $data->style_reference;
		$args['stock_quantity']     = $this->get_product_variable_stock( $data );
		$args['attributes']         = $this->get_product_variable_attributes( $data );
		$args['default_attributes'] = $this->get_product_variable_attributes_default( $data );

		$wp_rest_request = new WP_REST_Request( 'POST' );
		$wp_rest_request->set_body_params( $args );
		
		// Set up REST product controller for insert
		$products_controller = new WC_REST_Products_Controller();
		$res = $products_controller->create_item( $wp_rest_request );
		// Add product variations
		foreach ( $data->sku as $sku ) {
			$sku->product_id = $res->data['id'];
			$res_var = $this->add_category_product_variation( $sku, $data );
		}

		return is_wp_error( $res ) ? false : $res->data;
	}

	function import_single_product( $data ) {

		// Single SKU OK?
		$sku = array_shift( $data->sku );

		// Set term args
		$args = [ 
			'name'              => $data->title,
			'type'              => 'simple',
			'description'       => ( empty( $data->long_description ) ) ? $data->short_description : $data->long_description,
			'short_description' => $data->short_description,
			'regular_price'     => $data->from_price,
			'manage_stock'      => true,
			'parent_id'         => 0
		];            

		// Set product category
		$cat_id = $this->get_category_by_id( $data );
		if ( !empty( $cat_id ) ) {
			$args['categories'] = $cat_id;
		}

		// Update product attributes, sku, stock for Simple products
		$args['sku']            = $sku->sku_code;
		$args['stock_quantity'] = $sku->StockAmount;
		$args['tax_class']      = $this->get_product_tax_class( $sku );
		$args['attributes']     = $this->get_product_attributes( $sku );

		if ( $this->debug ) { error_log( print_r( $args, true ) ); }

		// Set up REST process
		$products_controller = new WC_REST_Products_Controller();
		$wp_rest_request = new WP_REST_Request( 'POST' );
		$wp_rest_request->set_body_params( $args );
		$res = $products_controller->create_item( $wp_rest_request );
		
		if ( $this->debug && is_wp_error( $res ) ) { error_log( 'Error:' .  $res->get_error_message() . ']' ); }

		return is_wp_error( $res ) ? false : $res->data;
	}

	function get_category_by_id( $data ) {
		$cat_ids = array();

		$prefix_id = $data->web_category_id;
		if ( $prefix_id && '' != $prefix_id ) {

			$term = str_replace( $this->taxanomy_prefix , '', $prefix_id );

			// current category
			$cat_ids[] = array( 'id' => $term );

			// parent category
			$cur_term = get_term_by( 'id', $term, 'product_cat' );

			$cat_ids[] = array( 'id' => $cur_term->parent );

			return $cat_ids;
		} else {
			return $cat_ids;
		}

	}

	protected function get_product_variable_stock( $data ) {

		// Init stock
		$stock = 0;

		// Iterate SKU and get stock values
		foreach ( $data->sku as $sku ) {
			$stock += (int) $sku->StockAmount;
		}

		// OK, done
		return $stock;
	}

	protected function get_product_variable_attributes( $data ) {

		// Colour
		$colour = [
			'id'        => $this->get_product_attribute_id( 'colour' ),
			'visible'   => true, 
			'variation' => true, 
			'options'   => array_unique( array_map( function($a) { return $a->ColourName; }, $data->sku ) )
		];

		// Add size
		$size = [
			'id'        => $this->get_product_attribute_id( 'size' ),
			'visible'   => true, 
			'variation' => true, 
			'options'   => array_unique( array_map( function($a) { return $a->Size; }, $data->sku ) )
		];

		// OK done
		return [ $colour, $size ];
	}

	protected function get_product_variable_attributes_default( $data ) {

		// Get first SKU
		$sku = $data->sku[0];

		// Colour
		$colour = [
			'id'        => $this->get_product_attribute_id( 'colour' ),
			'option'    => $sku->ColourName
		];

		// Add size
		$size = [
			'id'        => $this->get_product_attribute_id( 'size' ),
			'option'    => $sku->Size
		];

		// OK done
		return [ $colour, $size ];
	}

	protected function get_product_attribute_id( $name ) {
		// Get attribute list
		$attr = wc_get_attribute_taxonomies();

		// Iterate and get id
		foreach ( $attr as $k=>$v ) {
			if ( $name === $v->attribute_name ) {
				return $v->attribute_id;
			}
		}
		return 0;
	}

	protected function add_category_product_variation( $sku, $data ) {
		if ( $this->debug ) { error_log( __CLASS__ . ':' . __METHOD__ . ': ID[' . $sku->product_id . ']' ); }

		// Set variation args
		$args = [ 
			'product_id'        => $sku->product_id,
			'name'              => $data->title,
			'description'       => ( empty( $data->long_description ) ) ? $data->short_description : $data->long_description,
			'regular_price'     => $sku->SellPrice,
			'manage_stock'      => true
		];            

		// Update product attributes, sku, stock for Simple products
		$args['sku']            = $sku->sku_code;
		$args['stock_quantity'] = $sku->StockAmount;
		$args['tax_class']      = $this->get_product_tax_class( $sku );
		$args['attributes']     = $this->get_product_attributes( $sku, true );

		if ( $this->debug ) { error_log( print_r( $args, true ) ); }



		// Set up REST process
		$wp_rest_request = new WP_REST_Request( 'POST' );
		$wp_rest_request->set_body_params( $args );

		// Set up REST product controller for update
		$products_controller = new WC_REST_Product_Variations_Controller();
		$res = $products_controller->create_item( $wp_rest_request );

		if ( $this->debug && is_wp_error( $res ) ) { error_log( 'Error:' .  $res->get_error_message() . ']' ); }
		
		return is_wp_error( $res ) ? false : $res->data;
	}

	protected function get_product_tax_class( $sku ) {
		if ( $this->debug ) { error_log( __CLASS__ . ':' . __METHOD__ ); }

		// EPOS defaults
		$epos = [
			'1' => 'standard', 		// Standard
			'2'	=> 'zero-rate',		// Zero Rated
			'3'	=> 'reduced-rate',	// Reduced Rate
		];

		// Get tax code as string
		$tax_code = trim( $sku->TaxCodeID );

		// Map tax code
		return ( array_key_exists( $tax_code, $epos ) ) ? $epos[$tax_code] : '';
	}

	protected function get_product_attributes( $sku, $variation = false ) {
		if ( $this->debug ) { error_log( __CLASS__ . ':' . __METHOD__ . ':  Variation[' . (int) $variation . ']' ); }

		// Add color
		$colour = [
			'id'        => $this->get_product_attribute_id( 'colour' ),
			'visible'   => true
		];

		// Add size
		$size = [
			'id'        => $this->get_product_attribute_id( 'size' ),
			'visible'   => true
		];

		// Simple or Variation options
		if ( $variation ) {
			$colour['option']  = $sku->ColourName;
			$size['option']    = $sku->Size;
		} else {
			$colour['options'] = [ $sku->ColourName ];
			$size['options']   = [ $sku->Size ];
		}

		// OK, done
		return [ $colour, $size ];
	}

	// Send WooCommerce product IDs back to Eskimo.
	// Review 07 - I send the WooCommerce IDs back so Eskimo can recognise mapped records next time.
	function product_web_id_map( $result, $access_token ) {
		// Send local WooCommerce product IDs back to Eskimo after import.
		$map_url = $this->api_url . 'api/Products/UpdateCartIDs';
		$res = $this->post_status( $map_url, $access_token, json_encode( $result ) );
		// if ( !$res ) {
		// 	var_dump('Cannot Map!');
		// }
	}


	// ==========================================================================================================================================================================


	// Image Import

	// Run the image import entry point. Only the taxonomy image importer is currently called.
	public function import_images( $start = null, $end = null ) {
		$access_token = $this->getAccessToken();
		if ( $access_token ) {
			// Import images
			$images = $this->images( $access_token );

			if ( $images ) {
				// import school image
				// $school_img = $images['logo'];
				// if ( !empty( $school_img ) ) {
				// 	$this->import_school_img( $school_img );
				// }

				// import category image
				$taxonomy_img = $images['taxonomy'];
				$tax_res = array();
				if ( !empty( $taxonomy_img ) ) {
					$tax_res = $this->import_taxonomy_img( $taxonomy_img, $access_token );
				}

				// import style ref
				// $style_img = $images['ref'];
				// $ref_res = array();
				// if ( !empty( $style_img ) ) {
				// 	$ref_res = $this->import_style_img( $style_img, $access_token );
				// }

				// import sku ( variation )
				// $sku_img = $images['sku'];
				// $sku_res = array();
				// if ( !empty( $sku_img ) ) {
					// $sku_res = $this->import_sku_img( $sku_img, $access_token );
				// }
			}

			$result = array_merge( $tax_res, $ref_res, $sku_res);

			if ( !empty( $result ) ) {
				$this->image_web_id_map( $result, $access_token );
			}

		}
		die();
	}

	public function images( $access_token ) {
		// save this date to option :  date(DATE_ATOM,mktime(0,0,0,10,3,1975));
		$options = array(
			'StartPosition' => 1,
			'RecordCount' => 1000,
		);

		// Fetch links between Eskimo images and catalogue records.
		$url = $this->api_url . 'api/ImageLinks/All';
		$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );
		// 100 -> sku ( variation )
		// 150 -> style ref ( product )
		// 200 --> category 
		// 300 --> logo for school\
		if ( $api_data ) {
			$images = array();
			foreach ( $api_data as $img ) {
				if ( !empty( $img->WebImageID ) && $img->WebImageID !== '0' ) {
						continue; 
				}
				if ( 100 == $img->ImageLinkType ) {
					$images['sku'][] = $img;
				} else if ( 150 == $img->ImageLinkType ) {
					$images['ref'][] = $img;
				} else if ( 200 == $img->ImageLinkType ) {
					$images['taxonomy'][] = $img;
				} else if ( 300 == $img->ImageLinkType ) {
					$images['logo'] = $img;
				}
			}
			return $images;
		} else {
			return false;
		}
		
	}

	function import_school_img( $images ) {
		var_dump($images);
		die();
	}
	// Process Eskimo category images for the local taxonomy.
	function import_taxonomy_img( $images, $access_token ) {
		global $aw_school;
		$result = array();
		$eskimo_schools = array();
		$imported_schools = $aw_school->schools;
		foreach ( $imported_schools as $school ) {
			$eskimo_id = get_post_meta( $school->ID, '_eskimo_category', true );
			$eskimo_schools[] = $eskimo_id;
		}
		
		$tax_arr = array();
		foreach ( $images as $image ) {
			if ( in_array( $image->ObjectID , $eskimo_schools ) ) {
				$tax_arr['school'][] = $image;
			} else {
				$tax_arr['category'][] = $image;
			}
		}

		// import school image
		if ( !empty( $tax_arr['school'] ) ) {
			$image_schools = $tax_arr['school'];
			foreach ( $image_schools as $is ) {
				$eskimo_cat = $is->ObjectID;
				$khalsal_schools = get_posts( array(
							'post_type' => 'aw-school',
							'meta_key'   => '_eskimo_category',
							'meta_value' => $eskimo_cat,
				) );
				if ( !empty( $khalsal_schools ) ) {
					$image_data = $this->_get_img_data( $is->EskimoImageID, $access_token );
					$attachment = $this->save_image( $image_data, $is->EskimoImageID );
					update_post_meta( $khalsal_schools[0]->ID, '_thumbnail_id', $attachment ); // add variation product thumbnail


					$result[] = array(
						'Eskimo_Image_ID' => $is->EskimoImageID,
						'Web_Image_ID' => $this->image_prefix . $attachment,
						'MarkAsReceived' => true,
					);
				}
			}
		}

		
		// import category
		// if ( !empty( $tax_arr['category'] ) ) {
		// 	$image_cateogry = $tax_arr['category'];
		// 	foreach ( $image_cateogry as $ic ) {
		// 		$eskimo_cat = $ic->ObjectID;
		// 		// $woocommerce_cat = get_term_by( 'slug', sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $eskimo_cat ), 'product_cat' );

		// 		$args = array(
		// 			'hide_empty' => false, // also retrieve terms which are not used yet
		// 			'meta_query' => array(
		// 			    array(
		// 			       'key'       => '_web_slug',
		// 			       'value'     => sanitize_title_with_dashes( $this->taxanomy_prefix . ' ' . $eskimo_cat ),
		// 			       'compare'   => 'LIKE'
		// 			    )
		// 			),
		// 		'taxonomy'  => 'product_cat',
		// 		);

		// 		$woocommerce_cat_terms = get_terms( $args );
		// 		if ( !empty( $woocommerce_cat_terms ) ) {
		// 			$woocommerce_cat = $woocommerce_cat_terms[0];
		// 		} else {
		// 			$woocommerce_cat = null;
		// 		}

		// 		if ( $woocommerce_cat ) {
		// 			$image_data = $this->_get_img_data( $ic->EskimoImageID, $access_token );
		// 			$attachment = $this->save_image( $image_data, $ic->EskimoImageID );
		// 			update_woocommerce_term_meta( $woocommerce_cat->term_id, 'thumbnail_id', $attachment );


		// 			$result[] = array(
		// 				'Eskimo_Image_ID' => $ic->EskimoImageID,
		// 				'Web_Image_ID' => $this->image_prefix . $attachment,
		// 				'MarkAsReceived' => true,
		// 			);
		// 		}
		// 	}
		// }

		return $result;
		die();
	}


	function import_style_img( $images, $access_token ) {
		$result = array();
		$ref_style = array();
		foreach ( $images as $img ) {
			$obj_arr = explode( '|' , $img->ObjectID );
			$sku = $obj_arr[1];
			$image_data = $this->_get_img_data( $img->EskimoImageID, $access_token );
			$attachment = $this->save_image( $image_data, $img->EskimoImageID );

			$result[] = array(
				'Eskimo_Image_ID' => $img->EskimoImageID,
				'Web_Image_ID' => $this->image_prefix . $attachment,
				'MarkAsReceived' => true,
			);

			$ref_style[ $sku ][] = $attachment;
		}

		if ( !empty( $ref_style ) ) {
			foreach ( $ref_style as $ref => $img ) {
				if ( !empty( $img ) ) {
					$product = get_posts( 
						array(
							'post_type' => 'product',
							'meta_key'   => '_eskimo_style_ref',
							'meta_value' => $ref,
						)
					);
					if ( !empty( $product  ) ) {
						$product_thumb = get_post_meta( $product[0]->ID, '_thumbnail_id', true  );
						if ( !$product_thumb || $product_thumb == '' ) {
							update_post_meta( $product[0]->ID, '_thumbnail_id', $img[0] );	// add product thumbnail
						} else {
							// update_post_meta( $product[0]->ID, '_product_image_gallery', implode(',', $img ) ); // add product gallery
						}
					}
				}
			}
		}

		return $result;

	}

	function import_sku_img( $images, $access_token ) {
		$result = array();
		$variation = array();

		foreach ( $images as $img ) {
			$obj_arr = explode( '|' , $img->ObjectID );
			if ( '0' == $obj_arr[0] ) {
				// single product
				$sku_code = $img->sku_code;
				$woocommerce_sku = $sku_code;
				$product = get_posts( 
					array(
						'post_type' => 'product',
						'meta_key'   => '_sku',
						'meta_value' => $woocommerce_sku,
					)
				);
			} else {
				// variation product
				$sku = $obj_arr[1];
				$sku_code = $img->sku_code;
				$woocommerce_sku = $sku_code;
				$product = get_posts( 
					array(
						'post_type' => 'product_variation',
						'meta_key'   => '_sku',
						'meta_value' => $woocommerce_sku,
					)
				);
			}

			if ( !empty( $product  ) ) {
				$image_data = $this->_get_img_data( $img->EskimoImageID, $access_token );
				$attachment = $this->save_image( $image_data, $img->EskimoImageID );
				update_post_meta( $product[0]->ID, '_thumbnail_id', $attachment ); // add variation product thumbnail

				$result[] = array(
					'Eskimo_Image_ID' => $img->EskimoImageID,
					'Web_Image_ID' => $this->image_prefix . $attachment,
					'MarkAsReceived' => true,
				);
			}
		}

		return $result;
		die();
	}

	function _get_img_data( $id, $access_token ) {
		// Fetch the image data for the supplied Eskimo image ID.
		$url = $this->api_url . 'api/Images/ImageData/' . $id;
		$image_data = $this->getData( $url, $access_token );
		return $image_data;
	} 

	// Save Eskimo image data as a WordPress media attachment.
	function save_image( $img_data, $title ) {

		require_once( ABSPATH . 'wp-admin/includes/image.php' );
		// Upload dir.
		$upload_dir  = wp_upload_dir();
		$upload_path = str_replace( '/', DIRECTORY_SEPARATOR, $upload_dir['path'] ) . DIRECTORY_SEPARATOR;

		$filename        =  'eskimo_' . $title . '.jpeg';
		$file_type       = 'image/jpeg';
		// $hashed_filename = md5( $filename . microtime() ) . '_' . $filename;

		// Save the image in the uploads directory.
		$upload_file = file_put_contents( $upload_path . $filename, $img_data );

		$attachment = array(
			'post_mime_type' => $file_type,
			'post_title'     => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
			'post_content'   => preg_replace( '/\.[^.]+$/', '', basename( $filename ) ),
			'post_status'    => 'inherit',
			'guid'           => $upload_dir['url'] . '/' . basename( $filename )
		);

		$attach_id = wp_insert_attachment( $attachment, $upload_dir['path'] . '/' . $filename );
		$attach_data = wp_generate_attachment_metadata( $attach_id, $filename );
		wp_update_attachment_metadata( $attach_id, $attach_data );

		return $attach_id;
	}

	// Send WordPress attachment IDs back to Eskimo.
	function image_web_id_map( $result, $access_token ) {
		// Send local media attachment IDs back to Eskimo.
		$map_url = $this->api_url . 'api/Images/UpdateCartIDs';
		$res = $this->post_status( $map_url, $access_token, json_encode( $result ) );
		// if ( !$res ) {
		// 	var_dump('Cannot Map!');
		// }
	}


	// ==========================================================================================================================================================================
	// Product Update to check product change daily ( stock change )

	// Fetch SKU changes since the stock sync timestamp, update known SKUs, and handle new variations.
	function update_products() {
		$access_token = $this->getAccessToken();

		$result = array();
		if ( $access_token ) {
			$start_time = get_option( '_eskimo_update_time', false );

			// first update
			$options = array(
				'IncludeStockAdjustments' => true,
				'StartPosition' => 1,
				'RecordCount' => 10000,
			);
			// 2020-06-29 10:00:23
			if( $start_time )  {
				$options['TimeStampFrom'] = $start_time;
			}
			// var_dump( $start_time );

			// Fetch SKU changes and stock adjustments for the WooCommerce refresh.
			$url = $this->api_url . 'api/SKUs/All';
			$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );

			// $dev = isset( $_GET['cron_dev'] ) ? $_GET['cron_dev'] : null;
			// if( $dev ) {
				// var_dump( $api_data );
				// die();
			// }

			

			$new_skus = array();
			foreach ( $api_data as $api_sku ) {
				$sku_product = wc_get_product_id_by_sku( $api_sku->sku_code );
				// product already imported
				if ( $sku_product  ) {
					$product = wc_get_product( $sku_product );
					$data = array(
						'salePrice' => $api_sku->SellPrice,
						'stock' => $api_sku->StockAmount,
						'taxcodeID' => $api_sku->TaxCodeID,
					);

					$this->_update( $product, $data );

					$result[] = [
						'Eskimo_Product_Identifier' => $api_sku->eskimo_product_identifier,
						'Eskimo_SKU_Code' => $api_sku->sku_code,
						'Web_ID'            => $this->sku_prefix . $sku_product,
					];
				} else {
					$new_skus[ $api_sku->Style_Reference ][ $api_sku->sku_code ][ 'data' ] = array(
						'sku' => $api_sku->sku_code,
						'stock_qty' => $api_sku->StockAmount,
						'salePrice' => $api_sku->SellPrice,
						'taxcodeID' => $api_sku->TaxCodeID,
						'attributes' => array(
					        'size'  => $api_sku->Size,
					        'colour' => $api_sku->ColourName,
					    ),
					);

					// map to schools
					$new_skus[ $api_sku->Style_Reference ][ $api_sku->sku_code ][ 'identifiers' ][] = $api_sku->eskimo_product_identifier;

					$result[] = [
						'Eskimo_Product_Identifier' => $api_sku->eskimo_product_identifier,
						'Eskimo_SKU_Code' => $api_sku->sku_code,
						'Web_ID'            => $this->sku_prefix . $api_sku->sku_code,
					];
				}
			}


			if ( !empty( $new_skus ) ) {

				foreach ($new_skus as $style_ref => $new_sku ) {

					$products = get_posts( array( 'post_type' => 'product', 'meta_key' => '_eskimo_style_ref', 'meta_value' => $style_ref ) );
					if ( $products ) {
					 	$product = $products[0];
					 	$parent_id = $product->ID;
					 	$sku = reset($new_sku);
					 	$data = $sku['data'];


						//The variation data
						$variation_data =  array(
						    'attributes' => $data['attributes'],
						    'sku'           => $data['sku'],
						    'regular_price' => $data['salePrice'],
						    'sale_price'    => '',
						    'stock_qty'     => $data['stock_qty'],
						);

						$school_ids = array();
						$raw_terms = $sku['identifiers'];
						foreach ($raw_terms as $raw_term ) {
							$raw_term_arr = explode( '|' , $raw_term );
							$term_id = $raw_term_arr[2];

							$schools = get_posts( array( 'post_type' => 'aw-school', 'meta_key' => '_eskimo_category', 'meta_value' => $term_id.'|product' ) );

							if ( $schools ) {
								$school_ids[] = $schools[0]->ID;
							}

						}

						//The function to be run
						$variation_id = $this->_add_new_variation( $parent_id, $variation_data, $school_ids );

					}
				}
			}

			$this->product_sku_web_id_map( $result, $access_token );
		}


		// update time to run 
		
		update_option( '_eskimo_update_time', date("Y-m-d H:i:s")  );
		die();
	}

	// Apply the incoming SKU values to an existing WooCommerce product or variation.
	function _update( $product, $data ) {
		$product->set_regular_price( $data['salePrice'] );
		$product->set_price( $data['salePrice'] );
		$product->set_stock_quantity( $data['stock'] );
		if ( $data['stock'] == 0 ) {
			$product->set_stock_status('outofstock');
		} else {
			$product->set_stock_status('instock');
		}

		$epos = [
			'1' => 'standard', 		// Standard
			'2'	=> 'zero-rate',		// Zero Rated
			'3'	=> 'reduced-rate',	// Reduced Rate
		];

		switch ( $data['taxcodeID'] ) {
			case '1':
				$tax = 'standard';
				break;
			
			case '2':
				$tax = 'zero-rate';
				break;

			case '3':
				$tax = 'reduced-rate';
				break;
		}

		$product->set_tax_class( $tax );
		$product->save();

	}

	// Add a WooCommerce variation for an Eskimo SKU.
	function _add_new_variation( $product_id, $variation_data, $school_ids ) {
	    // Get the Variable product object (parent)
	    $product = wc_get_product($product_id);

	    $variation_post = array(
	        'post_title'  => $product->get_name(),
	        'post_name'   => $product->get_name(),
	        'post_status' => 'publish',
	        'post_parent' => $product_id,
	        'post_type'   => 'product_variation',
	        'guid'        => $product->get_permalink()
		);
		

	    // Creating the product variation
		$variation_id = wp_insert_post( $variation_post );

	    // Get an instance of the WC_Product_Variation object
	    $variation = new WC_Product_Variation( $variation_id );

	    // Iterating through the variations attributes
	    foreach ($variation_data['attributes'] as $attribute => $term_name )
	    {
	        $taxonomy = 'pa_'.$attribute; // The attribute taxonomy

	        // If taxonomy doesn't exists we create it (Thanks to Carl F. Corneil)
	        if( ! taxonomy_exists( $taxonomy ) ){
	            register_taxonomy(
	                $taxonomy,
	               'product_variation',
	                array(
	                    'hierarchical' => false,
	                    'label' => ucfirst( $attribute ),
	                    'query_var' => true,
	                    'rewrite' => array( 'slug' => sanitize_title($attribute) ), // The base slug
	                ),
	            );
	        }

	        // Check if the Term name exist and if not we create it.
	        if( ! term_exists( $term_name, $taxonomy ) )
	            wp_insert_term( $term_name, $taxonomy ); // Create the term

	        $term_slug = get_term_by('name', $term_name, $taxonomy )->slug; // Get the term slug

	        // Get the post Terms names from the parent variable product.
	        $post_term_names =  wp_get_post_terms( $product_id, $taxonomy, array('fields' => 'names') );

	        // Check if the post term exist and if not we set it in the parent variable product.
	        if( ! in_array( $term_name, $post_term_names ) )
	            wp_set_post_terms( $product_id, $term_name, $taxonomy, true );

	        // Set/save the attribute data in the product variation
	        update_post_meta( $variation_id, 'attribute_'.$taxonomy, $term_slug );
	    }

	    ## Set/save all other data

	    // SKU
	    if( ! empty( $variation_data['sku'] ) )
	        $variation->set_sku( $variation_data['sku'] );

	    // Prices
	    if( empty( $variation_data['sale_price'] ) ){
	        $variation->set_price( $variation_data['regular_price'] );
	    } else {
	        $variation->set_price( $variation_data['sale_price'] );
	        $variation->set_sale_price( $variation_data['sale_price'] );
	    }
	    $variation->set_regular_price( $variation_data['regular_price'] );

	    // Stock
	    if( ! empty($variation_data['stock_qty']) ){
	        $variation->set_stock_quantity( $variation_data['stock_qty'] );
	        $variation->set_manage_stock(true);
	        $variation->set_stock_status('');
	    } else {
	        $variation->set_manage_stock(false);
	    }

	    $variation->set_weight(''); // weight (reseting)

	    $variation->save(); // Save the data

	    if ( !empty( $school_ids ) ) {
	    	add_post_meta( $variation_id, '_variation_schools', $school_ids , true );
	    }

	}



	// Send local SKU mappings back to Eskimo.
	function product_sku_web_id_map( $result, $access_token ) {
		// Send local SKU mappings back to Eskimo.
		$map_url = $this->api_url . 'api/SKUs/UpdateCartIDs';
		$res = $this->post_status( $map_url, $access_token, json_encode( $result ) );
		// var_dump( $res );
		// if ( !$res ) {
		// 	var_dump('Cannot Map!');
		// }
	}


	// ==========================================================================================================================================================================

	// assign warehouse based on order
	// Send warehouse allocation information to Eskimo for an exported order.
	function _eskimo_assign_warehouse( $access_token, $order ) {
		global $aw_Woocommecer_extend;

		$items = $order->get_items();
		$adjustments = array();
		$adjustmentReason = get_post_meta( $order->get_id(), '_note_warehouse', true );
		$skus = array();
		
		foreach ( $items as $item ) {
			$product_id = $item['product_id'];
			$product_variation_id = $item['variation_id'];
			$product_qty = $item['qty'];
			$product = $order->get_product_from_item( $item );
			
		
			$sku = $product->get_sku();
				
			if( !in_array( $sku, $skus ) ) {
				$skus[] = $sku;
				$adjustments[] = array(
					'SKU_Code' => $sku,
					'StockLocation' => 1,
					'AdjustmentType' => 2,
					'Amount' => - $product_qty,
					'AdjustmentReason' => 'Web Order - '. $order->get_id() . ' : ' .$adjustmentReason,
					'Identifier' => $sku . '_' . date("Y-m-d_H:i:s"),
				);
			} else {
				foreach( $adjustments as $key => $adjustment ) {
					if( $sku == $adjustment['SKU_Code'] ) {
						$new_amount = $adjustment['Amount'] - $product_qty;
						$adjustments[ $key ]['Amount'] = $new_amount;
					}
				}
			}

		}


		// Submit stock deductions grouped by SKU after the sale is accepted.
		$url = $this->api_url . 'api/Stock/MultiAdjust';
		$options = array(
			'Adjustments' => $adjustments,
			'ReturnStockLevels' => true,
			'OperatorID'	=> '',
		);

	
		$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );

		if( $api_data ) {
			$note = 'Items has been deducted in Eskimo : ' . $adjustmentReason ;
		} else {
			$note = 'Items HAS NOT been deduced in Eskimo : ' . $adjustmentReason ;
		}
		$order->add_order_note( $note );

	}

	// after payment processing, send order to eskimo
	
	// Export eligible paid orders when WooCommerce selects processing as the payment status.
	function woocommerce_after_payment_success( $status, $order_id, $that ) {
		if ( 'processing' == $status ) {
			global $aw_Woocommecer_extend;
			$is_exchanged_order = get_post_meta( $order_id, '_is_exchanged_order', true );
			if( !$is_exchanged_order ) {
				$data = array();
				
				$order = wc_get_order( $order_id );
				$aw_Woocommecer_extend->assign_warehouse( $order );
				$order_data = $order->get_data();
				$stockLocation = get_post_meta( $order_id, '_collect_warehouse', true );

			
				switch ( $stockLocation ) {
					case '2':
						$access_token = $this->getAccessToken( true );
						break;
					
					default:
						$access_token = $this->getAccessToken();
						break;
				}
				if ( $access_token ) {
					$data = $this->_prepare_order_data( $access_token, $order );
					$send_marked = get_post_meta( $order_id, '_order_sended', true );
					if( !$send_marked ) { 
						$this->_insert_eskimo_order( $access_token, $data, $order );
					}
				}
			}
		}
	
		return $status;
	}

	// Handle exchange-related WooCommerce status transitions and the related Eskimo sync.
	function woocommerce_after_status_change( $order_id, $start, $change_to, $instance ) {
		global $aw_Woocommecer_extend;
		if ( ( 'exchange-approve' == $start && 'processing' == $change_to ) ) {
			$order = wc_get_order( $order_id );
			// remove discount
			$fees = $order->get_fees();
			foreach ( $fees as $fee ) {
				if( 'Discount' == $fee->get_name() ) {
					$order->remove_item( $fee->get_id() );
				}
			}
			$order->calculate_totals();
			// =======
			// Save a key
			add_post_meta( $order_id, '_exchange_completed', 1 );
			$aw_Woocommecer_extend->assign_warehouse( $order );
			// Add order to eskimo
			$stockLocation = get_post_meta( $order_id, '_collect_warehouse', true );
			switch ( $stockLocation ) {
				case '2':
					$access_token = $this->getAccessToken( true );
					break;
				
				default:
					$access_token = $this->getAccessToken();
					break;
			}
			if ( $access_token ) {
				$data = $this->_prepare_order_data( $access_token, $order );
				$send_marked = get_post_meta( $order_id, '_order_sended', true );
				if( !$send_marked ) { 
					$this->_insert_eskimo_order( $access_token, $data, $order );
				}
				
			}
		}
		// refund all
		if ( ( 'processing' == $start && 'cancelled' == $change_to ) || ( 'wc-picking' == $start && 'cancelled' == $change_to ) || ( 'completed' == $start && 'cancelled' == $change_to ) || ( 'on-hold' == $start && 'cancelled' == $change_to ) ) {
			$order = wc_get_order( $order_id );
			$refundProducts = array();

			foreach ($order->get_items() as $item_key => $item ) {
				$product_qty = $item['qty'];
				$product = $order->get_product_from_item( $item );
				$sku = $product->get_sku();

				$refundProducts[] = array(
					'SKU' => $sku,
					'Qty' => $product_qty,
				);
			}

			$data = array(
				'GoodwillGestureAmount' => 0.0,
				'CarriageAmountGross' => number_format( $order->get_shipping_total(), 2 ),
				'RefundProducts' => $refundProducts,
				'OrderExternalIdentifier' => 'woocommerce_'.$order_id,
				// 'ReturnExternalIdentifier' => $order_id,
				'ReturnDate' => date("Y-m-d H:i:s"),
				'Order_ID'	=>	$order_id,
				'OrderType'	=>	2,

			);

			// var_dump( $data );
			$stockLocation = get_post_meta( $order_id, '_collect_warehouse', true );
			switch ( $stockLocation ) {
				case '2':
					$access_token = $this->getAccessToken( true );
					break;
				
				default:
					$access_token = $this->getAccessToken();
					break;
			}

			if ( $access_token ) {
				$this->_insert_refund_order( $access_token, $data );
			}
		}
	}

	// Refund
	// Handle WooCommerce refunds when invoked. The constructor leaves this hook disabled.
	function action_woocommerce_order_refunded( $order_id, $refund_id ) {
			$order = wc_get_order( $order_id );
			$refund_ids = get_post_meta( $order_id, '_refund_ids', false );

			$refundProducts = array();

			$refunds_product = get_post_meta( $order_id, 'ced_rnx_return_product', true );

			if( $refunds_product && $refunds_product != '' ) {
				foreach ( $refunds_product as $item_key => $item ) {
					if( $item['status'] == 'complete' ) {
						foreach( $item['products'] as $p ) {
							$product_qty = $p['qty'];
							if( $p['variation_id'] && $p['variation_id'] != '' ) {
								$product = wc_get_product( $p['variation_id'] );
							} else {
								$product = wc_get_product( $p['product_id'] );
							}
							
							$sku = $product->get_sku();

							$refundProducts[] = array(
								'SKU' => $sku,
								'Qty' => $product_qty,
							);

						}
					}
				}
			}

			if( !empty( $refundProducts ) ) {
				$data = array(
					'GoodwillGestureAmount' => 0.0,
					'CarriageAmountGross' => number_format( $order->get_shipping_total(), 2 ),
					'RefundProducts' => $refundProducts,
					'OrderExternalIdentifier' => 'woocommerce_'.$order_id,
					// 'ReturnExternalIdentifier' => $order_id,
					'ReturnDate' => date("Y-m-d H:i:s"),
					'Order_ID'	=>	$order_id,
					'OrderType'	=>	2,
	
				);
	
	
				$stockLocation = get_post_meta( $order_id, '_collect_warehouse', true );
				switch ( $stockLocation ) {
					case '2':
						$access_token = $this->getAccessToken( true );
						break;
					
					default:
						$access_token = $this->getAccessToken();
						break;
				}
	
				if ( $access_token ) {
					$this->_insert_refund_order( $access_token, $data );
				}
			}
	}

	// Exchange

	// Build the Eskimo order data from the WooCommerce customer, addresses, and items.
	function _prepare_order_data( $access_token, $order ) {
		$order_id = $order->get_id();
		$data = array();
		$order_data = $order->get_data();
			
		if ( $access_token ) {
			
			// get eskimo user ID
			$eskimo_customer_id = $this->get_eskimo_user( $order_id, $access_token );
			$data['eskimo_customer_id'] = $eskimo_customer_id;

			$data['order_id'] = $order_id;
			$data['OrderType'] = 2; // web order
			
			if( $order_data['date_created'] ) {
				$data['order_date'] = $order_data['date_created']->date('Y-m-d H:i:s');
			} else {
				$data['order_date'] = date('Y-m-d H:i:s');
			}

			$i = 1;
			foreach ($order->get_items() as $item_key => $item ) {
				// Get an instance of corresponding the WC_Product object#
				$line_item = array();

				$item_data = $item->get_data();

				$quantity = $item_data['quantity'];
				$regular_price = $item_data['regular_price'];
				
				

				$product = $item->get_product();
				$product_sku = $product->get_sku();
				$product_price = $product->get_price();

				$line_item['lineID'] = $i;
				$line_item['sku_code'] = $product_sku;
				$line_item['qty_purchased'] = $quantity;
				$line_item['unit_price'] = $product_price;

				$real_sub = $quantity * $product_price;
				$discount = ( $real_sub - $item->get_total() );
				if( $discount > 0 ) {
					$unit_discount = $discount / $quantity;
					$line_item['unit_price'] = $product_price - $unit_discount;
				} else {
					$line_item['unit_price'] = $product_price;
				}

				
				$line_item['line_discount_amount'] = number_format( $real_sub - $item->get_total(), 2 ); 
				// $line_item['item_note'] = '';
				// $line_item['item_description'] = '';
				// $line_item['vat_rate'] = '';
				// $line_item['vat_id'] = '';
				$data['OrderedItems'][] = $line_item;

				$i++;
			}

			
			if( 'klarna_payments' == $order->get_payment_method()  ) {
				$real_pay = $order_data['total'] - 2;
			} else {
				$real_pay = $order_data['total'];
			}

			$data['invoice_amount'] = number_format( $real_pay, 2 );
			$data['amount_paid'] = number_format( $real_pay, 2 );


			$data['InvoiceAddress'] = array(
				'FAO' => $order_data['billing']['first_name'] . ' ' . $order_data['billing']['last_name'],
				'AddressLine1' =>  $order_data['billing']['address_1'],
				'AddressLine2' =>  $order_data['billing']['address_2'],
				'PostalTown' =>  $order_data['billing']['city'],
				'County' =>  '',
				'CountryCode' =>  'GB',
				'PostCode' =>  $order_data['billing']['postcode'],
			);

			$data['DeliveryAddress'] = array(
				'FAO' => $order_data['shipping']['first_name'] . ' ' . $order_data['shipping']['last_name'],
				'AddressLine1' =>  $order_data['shipping']['address_1'],
				'AddressLine2' =>  $order_data['shipping']['address_2'],
				'PostalTown' =>  $order_data['shipping']['city'],
				'County' =>  '',
				'CountryCode' =>  'GB',
				'PostCode' =>  $order_data['shipping']['postcode'],
			);


			$data['ShippingAmountGross'] = number_format( $order->get_shipping_total(), 2 );
		}
		return $data;
	}

	// Submit the order to Eskimo, log the result, and mark successful exports before sending warehouse allocation.
	function _insert_eskimo_order( $access_token, $data, $order ) {
		switch ( $data['ShippingAmountGross'] ) {
			case 0:
				$ShippingRateID = 1;
				break;

			case 5.50:
				$ShippingRateID = 2;
				break;

			case 10.50:
				$ShippingRateID = 3;
				break;

			case 16.00:
				$ShippingRateID = 4;
				break;

			case 4.95:
				$ShippingRateID = 5;
				break;
			
			default:
				$ShippingRateID = 1;
				break;
		}



		$options = array(
			'order_id' => $data['order_id'],
			'ExternalIdentifier' => 'woocommerce_' . $data['order_id'],
			'OrderType' => 2,
			'eskimo_customer_id' => $data['eskimo_customer_id'],
			'order_date' => $data['order_date'],
			'invoice_amount' => $data['invoice_amount'],
			'amount_paid' => $data['amount_paid'],
			'DeliveryAddress' => $data['DeliveryAddress'],
			'InvoiceAddress' =>  $data['InvoiceAddress'],
			'OrderedItems' =>  $data['OrderedItems'],
			'ShippingRateID' =>  $ShippingRateID,
			'ShippingAmountGross' =>  $data['ShippingAmountGross'],
		);

		// Submit the paid WooCommerce order with its external identifier.
		$url = $this->api_url . 'api/Orders/Insert';
		$result = $this->post_status( $url, $access_token, json_encode( $options ) );
		// echo '<br/>-------<br/>';
		// var_dump( $result );
		// die();
		// create a log sale component here
		if( $result ) {
			$this->create_sale_log( $data['order_id'], $result->order_date );
			if( $result->order_date != '' ) {
				add_post_meta( $data['order_id'], '_order_sended', $result->order_date );
				$this->_eskimo_assign_warehouse( $access_token, $order );
			}
		} else {
			$this->create_sale_log( $data['order_id'], 'false' );
		}
		
	}

	function create_sale_log( $order_id, $status ) {
		$file = AW_STS_DIR . '/eskimo_cron/sale_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);
		$order_stt = $order_id ."_". $status;

		$current .= $order_stt ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	// Submit the prepared refund to Eskimo and record the response.
	function _insert_refund_order( $access_token, $data ) {
		// Submit the prepared return to Eskimo.
		$url = $this->api_url . 'api/Orders/InsertReturn';
		$result = $this->post_status( $url, $access_token, json_encode( $data ) );

		if( $result ) {
			$order =  wc_get_order( $data['Order_ID'] );
			$stockLocation = get_post_meta(  $data['Order_ID'], '_collect_warehouse', true );
			$order->add_order_note( 'Refund order Created. Stock location: ' . $stockLocation );
			$this->create_refund_log( $data['Order_ID'], $result->ReceiptNumber );
		} else {
			$this->create_refund_log( $data['Order_ID'], 'false' );
		}

		// var_dump( $result );

		// echo "Data:";
		// var_dump( json_encode( $data ) );
		// echo "</br>";
		// echo "Result:";
		// var_dump( json_encode( $result ) );
		// die();
	}

	function create_refund_log( $order_id, $status ) {
		$file = AW_STS_DIR . '/eskimo_cron/refund_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);
		$order_stt = $order_id ."_". $status;

		$current .= $order_stt ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	function get_eskimo_user( $order_id, $access_token ) {
		$wp_user_id = get_post_meta( $order_id, '_customer_user', true);
		$user = get_user_by( 'id', $wp_user_id );
		$user_id = $this->search_eskimo_user(  $access_token, $user );
		return $user_id;
	}

	function search_eskimo_user(  $access_token, $user ) {
		$options = array(
			'EmailAddress' => $user->user_email,
		);
		// Look up an Eskimo customer before migration or order export.
		$url = $this->api_url . 'api/Customers/Search';
		$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );

		// No email - new customer
		if ( empty( $api_data ) ) {
			$user_id = $this->_creat_eskimo_customer( $access_token, $user );
		} else {
			$eskimo_user = $api_data[0];
			if( $eskimo_user ) {
				$user_id = $eskimo_user->ID;
			} else {
				$user_id = null;
			}
			
		}
		return $user_id;
	}

	function _creat_eskimo_customer( $access_token, $user  ) {
		$options = array(
			'Surname' => $user->display_name,
			'CustomerType' => 1,
			'ActiveAccount' => true,
			'CountryCode' => 'GB',
			'EmailAddress' => $user->user_email,
		);
		// Create an Eskimo customer for order export.
		$url = $this->api_url . 'api/Customers/Insert';
		$api_data = $this->post_status( $url, $access_token, json_encode( $options ) );
		return $api_data->ID;
	}


	// Retry catalog import for selected Eskimo identifiers that lack web IDs and retain identifiers still missing SKUs.
	function fix_product( $identifiers ) {
		$access_token = $this->getAccessToken();
		$wc_products = array();
		$unfix = array();
		foreach ($identifiers as $identifier ) {
			$api_prod = $this->prodcut_specific_ID( $identifier, $access_token );

			if ( $api_prod ) {
				if ( !empty( $api_prod->web_id ) && $api_prod->web_id !== '0' ) {
					// remove products
					// do nothing
				} else {
					// calling to get Skus
					$v_skus = $this->skus_specific_ID( $identifier, $access_token );
					if ( $v_skus ) {
						$api_prod->sku = $v_skus;
						$wc_products[] = $api_prod;
					} else {
						$unfix[] = $identifier;
					}
				}
			}
		}

		if ( !empty( $wc_products ) ) {
			$result = $this->process_product_import( $wc_products );
			if ( !empty( $result ) ) {
				$this->product_web_id_map( $result, $access_token );
				update_option( '_eskimo_import_time', date("Y-m-d H:i:s")  );
			}
		}

		$this->reset_log( $unfix );
		die(0);
	}

	public function prodcut_specific_ID( $id, $access_token ) {
		// Look up one Eskimo product during a repair run.
		$api_url = $this->api_url . 'api/Products/SpecificID/'. $id;
		$api_data = $this->getData( $api_url, $access_token );

		if ( $api_data ) {
			return json_decode( $api_data );
		} else {
			return null;
		}
	}

	function create_log( $identifier ) {
		$file = AW_STS_DIR . '/eskimo_cron/missing_identifier.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);

		$current .= $identifier ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	function reset_log( $unfix = null ) {
		$file = AW_STS_DIR . '/eskimo_cron/missing_identifier.txt';
		if ( !empty( $unfix ) ) {
			$new = implode( "\n" , $unfix );
			file_put_contents($file, $new);
		} else {
			file_put_contents($file, '');
		}
	}

	// Run the maintenance routine for school product associations.
	function school_fix() {
		$products = get_posts( array( 'post_type' => 'product', 'numberposts' => -1 ) );
		foreach ( $products as $product ) {
			$product_id = $product->ID;
			$old_schools = get_post_meta( $product_id, 'aw-school', true );

			foreach ( $old_schools as $old_school ) {
				$old_products = get_post_meta( $old_school, '_products', true );
				if ( !$old_products || $old_products == '' ) { // new product add to school
					$new_products[] = $product_id;
					$srl_newproduct = serialize( $new_products );
					add_post_meta( $old_school, '_products', $srl_newproduct );
					$this->create_products_fix_log( $old_school, $srl_newproduct, 'New' );
				} else {  // update new products belong to school
					$old_products_arr = unserialize( $old_products );
					$new_products_arr = $old_products_arr;
					if ( !in_array( $product_id , $old_products_arr ) ) {
						$new_products_arr[] = $product_id;
					}
					$srl_newproduct = serialize( $new_products_arr );
					update_post_meta( $old_school, '_products', $srl_newproduct, $old_products );
					$this->create_products_fix_log( $old_school, $srl_newproduct, $old_products );
				}
			}

		}
	}


	function create_products_import_add_log( $school, $new_products, $old_products = null ) {
		$school_name = get_the_title( $school );
		$new_products_arr = implode(',', unserialize( $new_products ) );
		if( $old_products ) {
			$old_products_arr = implode(',', unserialize( $old_products ) );
		} else {
			$old_products_arr = 'None';
		}

		$file = AW_STS_DIR . '/product_logs/school_add_product_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);

		$current .= $school_name . '__' . date("F j, Y, g:i a")  .'__'. $new_products_arr . '__' . $old_products_arr ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	function create_products_import_update_log( $school, $new_products, $old_products = null ) {
		$school_name = get_the_title( $school );
		$new_products_arr = implode(',', unserialize( $new_products ) );
		if( $old_products ) {
			$old_products_arr = implode(',', unserialize( $old_products ) );
		} else {
			$old_products_arr = 'None';
		}

		$file = AW_STS_DIR . '/product_logs/school_import_product_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);

		$current .= $school_name . '__' . date("F j, Y, g:i a")  .'__'. $new_products_arr . '__' . $old_products_arr ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	function create_products_fix_log( $school, $new_products, $old_products = null ) {
		$school_name = get_the_title( $school );
		$new_products_arr = implode(',', unserialize( $new_products ) );
		if( $old_products ) {
			$old_products_arr = implode(',', unserialize( $old_products ) );
		} else {
			$old_products_arr = 'None';
		}

		$file = AW_STS_DIR . '/product_logs/school_fix_product_log.txt';
		// Open the file to get existing content
		$current = file_get_contents($file);

		$current .= $school_name . '__' . date("F j, Y, g:i a")  .'__'. $new_products_arr . '__' . $old_products_arr ."\n";
		// Write the contents back to the file
		file_put_contents($file, $current);
	}

	// Fetch already mapped Eskimo categories and pass their changes to the school and category update helpers.
	function taxonomy_update() {
		$access_token = $this->getAccessToken();
		$update = array();
		// Fetch category records for initial school and category setup or later updates.
		$catgory_url = $this->api_url . 'api/Categories/All';
		$raw_data = $this->getData( $catgory_url, $access_token );
		$api_data = json_decode( $raw_data );

		
		foreach ( $api_data as $api_cat ) {

			// Product Categories Only... Change depending on implementation
			if ( ! preg_match( '/product$/i', $api_cat->Eskimo_Category_ID ) ) { continue; }

			// remove school category
			if ( 'schools' == $api_cat->URL_Path_Component ) { continue; }

			// prevent duplicate 
			if ( !empty( $api_cat->Web_ID ) && $api_cat->Web_ID !== '0' ) {
				if ( $this->debug ) { error_log( 'Cat ID[' . $api_cat->Eskimo_Category_ID . '] Exists [' . $api_cat->Web_ID . ']' ); }
				if ( 'schools' == substr( $api_cat->URL_Path, 0, 7 ) && 'plain' != $api_cat->URL_Path_Component ) {
					$update['school'][] = $api_cat;
				} else {
					$update['category'][] = $api_cat;
				}
				continue;
			}
		}

		if ( !empty( $update ) ) {
			$this->update_taxonomy( $update, $access_token );
		}
		die(0);
	}

	function read_file( $path ) {
		$content = file_get_contents( $path );
		return $content;
	}
}
$GLOBALS['aw_eskimo'] = new AW_ESKIMO();