<?php
// Function map
// - Order messaging: extra_button().
// - Conversation lookup and account hook registration are commented out.
Class aw_Wooconvo_extend {

	public $convos;

	public function __construct() {
		// $this->convos = $this->get_all_convo();
		// add_filter( 'woocommerce_my_account_my_orders_actions', array( $this, 'extra_button' ), 10, 2 );
	
	}

	function get_all_convo() {
		// global $wpdb;
		// $convos = array();

		// $myrows = $wpdb->get_results( "SELECT * FROM ".$wpdb->prefix . NM_PLUGIN_WooConvo::$tbl_convo."	");
				

		// foreach( $myrows as $convo ) {
		// 	$convos[] = $convo->order_id;
		// }

		// die();
	}

	// Add a Message Us action pointing to the customer's order view.
	function extra_button( $actions, $order ) {

		$actions['name'] = array(
			'url'  => $order->get_view_order_url(),
			'name' => 'Message Us',
		);
		return $actions;
	}
	


}
$GLOBALS['aw_Wooconvo_extend'] = new aw_Wooconvo_extend();


