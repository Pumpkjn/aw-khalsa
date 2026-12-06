<?php
// add Children
// Function map
// - Profile requests: insert_child(), update_child(), delete_child().
// - Storage and sizing: aw_children_posttype(), get_children(), shoes_size().
Class AW_CHILDREN {

	public $post_type = 'aw-children';

	public function __construct() {
		add_action( 'init', array( $this, 'aw_children_posttype' ) );
		add_action( 'wp_loaded', array( $this, 'insert_child') );
		add_action( 'wp_loaded', array( $this, 'update_child') );
		add_action( 'wp_loaded', array( $this, 'delete_child') );
		add_action( 'aw_after_add_child_form' ,array($this, 'child_figure_enqueue_scipt' ) );
		add_action( 'aw_after_child_form' ,array($this, 'child_figure_enqueue_scipt' ) );

		add_action( 'admin_menu', array( $this, 'child_menu_page' ) );
		add_action( 'admin_init', array( $this, 'child_settings_save' ) );
	}


	public function child_menu_page(){
		add_submenu_page( 'options-general.php', __( 'Sizing settings', AW_TEXTDOMAIN ), __( 'Sizing settings', AW_TEXTDOMAIN ), 'manage_options', 'aw-sizing-settings', array( $this, 'child_setting_layout' )  );

	}
	function child_setting_layout() {
		$options = get_option( 'aw_child_settings', array() );
		$shop_page = isset( $options['shop-page'] ) ? $options['shop-page'] : null;
		?>
		<div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<form method="post">
				<h2>Settings</h2>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">Child Page</th>
							<td>
								<p>
									<?php 
										$child_page = array(
									        'selected'         => $shop_page,
									        'name'             => 'aw_child_settings[shop-page]',
									        'show_option_none' => __('None'),
									        'sort_column'      => 'menu_order, post_title',
									        'echo'	=> 1,
									    );
										wp_dropdown_pages( $child_page );

									?>
								</p>
							</td>
						</tr>
					</tbody>
				</table>
			<button type="submit" class="button button-primary"><?php esc_attr_e( 'Save Changes', 'aw-custom-tmce-upload' ) ?></button>
			</form>
		</div>

		<?php
	}

	public function child_settings_save() {
		if ( isset( $_POST['aw_child_settings'] ) ) {
			update_option( 'aw_child_settings', $_POST['aw_child_settings'] );
		}
	}

	function aw_children_posttype()
	{
		register_post_type( $this->post_type, array(
			'rewrite' => array(
				'slug' => 'child'
			),
			'has_archive' => true,
			'query_var' => true,
			'publicly_queryable' => true,
			// 'public' => true,
			)
		 );
	}

	function insert_child() {

		$action = isset( $_POST['aw-action'] ) ? sanitize_text_field( $_POST['aw-action'] ) : null;
		if ( 'add-child' !== $action ) {
			return false;
		}

		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( esc_html(  $_POST['_wpnonce'] ), '_aw_add_new_child' ) ) {
			return false;
		}

		$parent = get_current_user_id();
		$name = isset( $_POST['child-name'] ) ? $_POST['child-name'] : null;
		$lastname = isset( $_POST['child-lastname'] ) ? $_POST['child-lastname'] : null;
		$school = isset( $_POST['child-school'] ) ? $_POST['child-school'] : null;
		$year = isset( $_POST['child-year'] ) ? $_POST['child-year'] : null;
		$gender = isset( $_POST['child-gender'] ) ? $_POST['child-gender'] : null;
		$dob = isset( $_POST['child-dob'] ) ? $_POST['child-dob'] : null;
		$measureType = isset( $_POST['measureType'] ) ? $_POST['measureType'] : null;
		$height = isset( $_POST['real-height'] ) ? $_POST['real-height'] : null;
		$neck = isset( $_POST['real-neck'] ) ? $_POST['real-neck'] : null;
		$chest = isset( $_POST['real-chest'] ) ? $_POST['real-chest'] : null;
		$waist = isset( $_POST['real-waist'] ) ? $_POST['real-waist'] : null;
		$arm = isset( $_POST['real-arm'] ) ? $_POST['real-arm'] : null;
		$leg = isset( $_POST['real-leg'] ) ? $_POST['real-leg'] : null;
		$shoe = isset( $_POST['child-shoe'] ) ? $_POST['child-shoe'] : null;

		$child_data = array(
			'parent' => $parent,
			'name' => $name,
			'lastname' => $lastname,
			'school' => $school,
			'year' => $year,
			'gender' => $gender,
			'dob' => $dob,
			'measureType' => $measureType,
			'height' => $height,
			'neck' => $neck,
			'chest' => $chest,
			'waist' => $waist,
			'arm' => $arm,
			'leg' => $leg,
			'shoe' => $shoe
		);

		$this->_insert_child( $child_data );
		wp_safe_redirect( get_permalink( get_option('woocommerce_myaccount_page_id') ) . "family"  );
		exit;
	}

	function _insert_child( $child ) {

		$arr = array(
			'post_author' => $child['parent'],
			'post_title' => $child['name']." ".$child['lastname'],
			'post_type' => $this->post_type,
			'post_status' => 'publish',
		);

		$new_child = wp_insert_post( $arr );
		add_post_meta( $new_child, '_name', $child['name'], true );
		add_post_meta( $new_child, '_lastname', $child['lastname'], true );
		add_post_meta( $new_child, '_parent', $child['parent'], true );
		add_post_meta( $new_child, '_school', $child['school'], true );
		add_post_meta( $new_child, '_year', $child['year'], true );
		add_post_meta( $new_child, '_gender', $child['gender'], true );
		add_post_meta( $new_child, '_dob', $child['dob'], true );
		add_post_meta( $new_child, '_measureType', $child['measureType'], true );
		add_post_meta( $new_child, '_height', $child['height'], true );
		add_post_meta( $new_child, '_neck', $child['neck'], true );
		add_post_meta( $new_child, '_chest', $child['chest'], true );
		add_post_meta( $new_child, '_waist', $child['waist'], true );
		add_post_meta( $new_child, '_arm', $child['arm'], true );
		add_post_meta( $new_child, '_leg', $child['leg'], true );
		add_post_meta( $new_child, '_shoe', $child['shoe'], true );
		add_post_meta( $new_child, '_modify_date', current_time( 'timestamp' ), true );
		add_user_meta( $child['parent'], '_children', $new_child, false );
	}


	function update_child() {

		$action = isset( $_POST['aw-action-update'] ) ? sanitize_text_field( $_POST['aw-action-update'] ) : null;
		if ( 'update-child' !== $action ) {
			return false;
		}

		if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( esc_html(  $_POST['_wpnonce'] ), '_aw_update_child' ) ) {
			return false;
		}

		$child_id =  isset( $_POST['aw-child'] ) ? $_POST['aw-child'] : null;
		$name = isset( $_POST['child-name'] ) ? $_POST['child-name'] : null;
		$lastname = isset( $_POST['child-lastname'] ) ? $_POST['child-lastname'] : null;
		$school = isset( $_POST['child-school'] ) ? $_POST['child-school'] : null;
		$year = isset( $_POST['child-year'] ) ? $_POST['child-year'] : null;
		$gender = isset( $_POST['child-gender'] ) ? $_POST['child-gender'] : null;
		$dob = isset( $_POST['child-dob'] ) ? $_POST['child-dob'] : null;
		$measureType = isset( $_POST['measureType'] ) ? $_POST['measureType'] : null;
		$height = isset( $_POST['real-height'] ) ? $_POST['real-height'] : null;
		$neck = isset( $_POST['real-neck'] ) ? $_POST['real-neck'] : null;
		$chest = isset( $_POST['real-chest'] ) ? $_POST['real-chest'] : null;
		$waist = isset( $_POST['real-waist'] ) ? $_POST['real-waist'] : null;
		$arm = isset( $_POST['real-arm'] ) ? $_POST['real-arm'] : null;
		$leg = isset( $_POST['real-leg'] ) ? $_POST['real-leg'] : null;
		$shoe = isset( $_POST['real-shoe'] ) ? $_POST['real-shoe'] : null;

		$child_data = array(
			'id'	=> $child_id,
			'name' => $name,
			'lastname' => $lastname,
			'school' => $school,
			'year' => $year,
			'gender' => $gender,
			'dob' => $dob,
			'measureType' => $measureType,
			'height' => $height,
			'neck' => $neck,
			'chest' => $chest,
			'waist' => $waist,
			'arm' => $arm,
			'leg' => $leg,
			'shoe' => $shoe
		);
		$this->_update_child( $child_data );
		wp_safe_redirect( add_query_arg ('id', $child_id, get_permalink( get_option('woocommerce_myaccount_page_id') ) . "child") );
		exit;
	}

	function _update_child( $child ) {
		update_post_meta( $child['id'], '_parent', $child['parent'] );
		update_post_meta( $child['id'], '_school', $child['school'] );
		update_post_meta( $child['id'], '_year', $child['year'] );
		update_post_meta( $child['id'], '_gender', $child['gender'] );
		update_post_meta( $child['id'], '_measureType', $child['measureType'] );
		update_post_meta( $child['id'], '_height', $child['height'] );
		update_post_meta( $child['id'], '_neck', $child['neck'] );
		update_post_meta( $child['id'], '_chest', $child['chest'] );
		update_post_meta( $child['id'], '_waist', $child['waist'] );
		update_post_meta( $child['id'], '_arm', $child['arm'] );
		update_post_meta( $child['id'], '_leg', $child['leg'] );
		update_post_meta( $child['id'], '_shoe', $child['shoe'] );
		update_post_meta( $child['id'], '_modify_date', current_time( 'timestamp' ) );
	}

 	function delete_child(){
		$action = isset( $_GET['action'] ) ? ( $_GET['action'] ) : null;
		if ( $action && 'aw-delete-child' == $action ) {
		$child_id =  isset( $_GET['id'] ) ? $_GET['id'] : null;
		$child = get_post( $child_id );
		$parent = $child->post_author;

		$child_data = array(
			'id'	=> $child_id,
			'parent' => $parent,
		);

		$this->_delete_child( $child_data );
		wp_safe_redirect( get_permalink( get_option('woocommerce_myaccount_page_id') ) . "family"  );
		exit;
	}
	}

	function _delete_child($child){
		wp_delete_post($child['id'], true);
		delete_user_meta($child['parent'], '_children', $child[id]);

	}

	// Look up child profiles associated with the supplied parent.
	function get_children( $parent ) {
		$children_id = get_user_meta( $parent, '_children', false );
		$children = array();
		if ( !empty( $children_id ) ) {
			foreach ( $children_id as $c_id ) {
				$children[] = get_post( $c_id );
			}
		} else {
			$children = null;
		}
		return $children;
	}

	function shoes_size() {
		$size = array(
			'2' => 'UK 2',
			'2.5' => 'UK 2.5',
			'3' => 'UK 3',
			'3.5' => 'UK 3.5',
			'4' => 'UK 4',
			'4.5' => 'UK 4.5'
		);
		return $size;
	}

	function child_figure_enqueue_scipt( $is_page_sizing = null ) {
		wp_enqueue_script( 'aw-child-figure-js', AW_STS_URI . '/assets/js/child-figure.js', array('aw-fabric-js'), '', true );
		if ( !$is_page_sizing ) {
			$is_page_sizing = false;
		}
		$awSizing = array(
			'ajax_url'      => admin_url( 'admin-ajax.php' ),
			'site_url'      => site_url(),
			'site_sts_dir' 		=> AW_STS_DIR,
			'site_sts_uri' 		=> AW_STS_URI,
			'is_page_sizing' => $is_page_sizing,
		);



		wp_localize_script( 'aw-child-figure-js', 'awSizing', $awSizing );
	}

	function more_than_3m( $date ) {
		if ( $date <  strtotime('-3 months') ) {
			return true;
		} else {
			return false; 
		}
	}

}
$GLOBALS['aw_children'] = new AW_CHILDREN();
