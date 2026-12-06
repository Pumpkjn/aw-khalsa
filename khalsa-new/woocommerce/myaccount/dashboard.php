<?php
/**
 * My Account Dashboard
 *
 * Shows the first intro screen on the account dashboard.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/myaccount/dashboard.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     2.6.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}
?>

<p><?php
	/* translators: 1: user display name 2: logout url */
	printf(
		__( '<div style="text-align:center;font-size:20px;letter-spacing:1.2px;"><strong>Hello %1$s </strong></div><div style="text-align:center;font-size:13px;font-weight:bold;">Not %1$s? <a class="dshb-a" href="%2$s">Log out</a></div>', 'woocommerce' ),
		'<strong>' . esc_html( $current_user->display_name ) . '</strong>',
		esc_url( wc_logout_url( wc_get_page_permalink( 'myaccount' ) ) )
	);
?></p>

<p style="margin-top:15px;font-size:15px;line-height:20px;">
	Thank you for registering an account.</br> From your account you can:
</p>
<div style="display:flex;justify-content:center;">
	<div style="width:550px;text-align:left;margin-top: 20px;">
		<ul style="list-style: none;">
			<!-- <li><i><a href="<?php echo wc_get_endpoint_url( 'family' ) ?>">Add and shop by child</a></i></li> -->
			<li><a class="dshb-a" href="<?php echo wc_get_endpoint_url( 'orders' ) ?>">+  View your order history</a></li>
			<li><a class="dshb-a" href="<?php echo wc_get_endpoint_url( 'edit-address' ) ?>">+  Add billing and shipping addresses to make checkout quick and easy</a></li>
			<li><a class="dshb-a" href="<?php echo wc_get_endpoint_url( 'edit-account' ) ?>">+  Change your account details and password at any time</a></li>
		</ul>
	</div>
</div>

<?php
	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );

/* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
