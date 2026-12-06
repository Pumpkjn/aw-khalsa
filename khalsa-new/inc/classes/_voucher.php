<?php
// add Children
// Function map
// - Coupon editor: delivery_date(), add_coupon_school_select(), save_coupon_options().
// - Cart shipping: action_woocommerce_applied_coupon(), action_woocommerce_removed_coupon().
Class AW_VOUCHER {

	public $post_type = 'shop_coupon';

	public function __construct() {
		add_action( 'woocommerce_coupon_options', array( $this, 'delivery_date' ), 10, 0 );
		add_action( 'woocommerce_coupon_options_usage_restriction', array( $this, 'add_coupon_school_select' ), 10, 0 );
		add_action( 'woocommerce_coupon_options_save', array( $this, 'save_coupon_options' ) );

		// auto shipping choose
		add_action( 'woocommerce_applied_coupon', array( $this, 'action_woocommerce_applied_coupon' ), 10, 1 ); 
		add_action( 'woocommerce_removed_coupon', array( $this, 'action_woocommerce_removed_coupon' ), 10, 1 ); 
	}

	function delivery_date() {
		$checkbox_options = array(
			'id' => 'custom_delivery',
			'name' => 'custom_delivery',
			'label' => __( 'Enable Custom Delivery', 'woocommerce' ),
			'description' => __( 'Custom delivery to school', 'woocommerce' ),
		);

		woocommerce_wp_checkbox( $checkbox_options );

		$input_options = array(
			'id' => 'delivery_date',
			'label' => __( 'Delivery Date', 'woocommerce' ),
			'description' => __( 'Delivery date for school', 'woocommerce' ),
			'type' => 'text',
			'name' => 'delivery_date',
			'placeholder'       => 'DD/MM @ HH:MM – HH:MM',
			'class' => 'short',
		);

		woocommerce_wp_text_input( $input_options );
	}

	function add_coupon_school_select() { 
		global $aw_school;
		$schools = $aw_school->schools;
		foreach ( $schools as $school ) {
			$school_list[ $school->ID ] = $school->post_title;
		}

		$options = array(
			'id' => 'school_include',
			'label' => __( 'Schools apply', 'woocommerce' ),
			'placeholder'       => __( 'No school', 'woocommerce' ),
			'name' => 'school_include',
			'class' => 'wc-enhanced-select short',
			'options' => $school_list,
			'custom_attributes' => array(
				// 'multiple' => 'multiple',
			),
		);

   		// $this->woocommerce_wp_select_multiple( $options );
   		woocommerce_wp_select( $options );
	}

	function save_coupon_options( $post_id ) {
		$custom_delivery = isset( $_POST['custom_delivery'] ) ? 'yes' : 'no';
		if ( $custom_delivery ) {
			update_post_meta( $post_id, 'custom_delivery', $custom_delivery );
		}

		$delivery_date = isset( $_POST['delivery_date'] ) ? $_POST['delivery_date'] : null;
		if ( $delivery_date ) {
			update_post_meta( $post_id, 'delivery_date', $delivery_date );
		} else {
			delete_post_meta( $post_id, 'delivery_date' );
		}
    


	    $school_include = isset( $_POST['school_include'] ) ? $_POST['school_include'] : null;
	    if ( $school_include ) {
	    	update_post_meta( $post_id, 'school_include', $school_include );
	    } else {
	    	delete_post_meta( $post_id, 'school_include' );
	    }
	}

	// Select pop-up school shipping when a custom-delivery coupon is applied.
	function action_woocommerce_applied_coupon( $coupon_code ) {
		global $woocommerce;
		$c = new WC_Coupon($coupon_code);
   		if ( $c  ) {
   			$coupon_id = $c->get_id();
   			$coupon_type = get_post_meta( $coupon_id, 'custom_delivery', true );
			if ( $coupon_type == 'yes' ) {
				WC()->session->set('chosen_shipping_methods', array( 'popup_school_free_shipping' ) );
			}
   		}
	}


	function action_woocommerce_removed_coupon( $coupon_code ) { 
	    $c = new WC_Coupon($coupon_code);
   		if ( $c  ) {
   			$coupon_id = $c->get_id();
   			$coupon_type = get_post_meta( $coupon_id, 'custom_delivery', true );
			if ( $coupon_type == 'yes' ) {
				WC()->session->set('chosen_shipping_methods', array( 'flat_rate:5' ) );
			}
   		}

	}
         
// add the action 

         

}
$GLOBALS['aw_voucher'] = new AW_VOUCHER();
