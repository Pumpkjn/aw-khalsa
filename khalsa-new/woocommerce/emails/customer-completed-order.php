<?php
/**
 * Customer completed order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-completed-order.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates/Emails
 * @version 3.7.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/*
 * @hooked WC_Emails::email_header() Output the email header
 */
do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php 
foreach( $order->get_items( 'shipping' ) as $item_id => $shipping_item_obj ){
    $order_item_name             = $shipping_item_obj->get_name();
    $order_item_type             = $shipping_item_obj->get_type();
    $shipping_method_title       = $shipping_item_obj->get_method_title();
    $shipping_method_id          = $shipping_item_obj->get_method_id(); // The method ID
}

?>

<?php /* translators: %s: Customer first name */ ?>
<p><?php printf( esc_html__( 'Dear %s,', 'woocommerce' ), esc_html( $order->get_billing_first_name() ) ); ?></p>
<?php /* translators: %s: Site title */ ?>
<?php

switch ( $shipping_method_id ) {
	case 'school_free_shipping':
		echo '<p>Great news, your order has been completed and will be ready for you to collect from the school reception this Thursday.</p>';

		echo '<p>If you have any questions about your order please contact us quoting your order number at <a href="mailto:sales@khalsaschoolwear.co.uk">sales@khalsaschoolwear.co.uk</a> or call us on <a href="tel:020 7729 3286">020 7729 3286</a>.( Monday – Saturday @ 10.00am-5.00pm )</p>';

		break;
	case 'khalsa_click_and_collect':
		echo '<p>Great news, your order has been completed and is ready for you to collect from your chosen store (store name & address below). Please ensure your order is collected within 5 working days.</p>';

		echo '<p>IT IS IMPORTANT YOU TAKE THE FOLLOWING ITEMS TO THE STORE TO REDEEM YOUR ORDER:<ul><li>A PRINT OUT OF THIS EMAIL OR A COPY OF IT ON A PHONE</li><li>A PHOTO ID OF THE PERSON COLLECTING THE ORDER</li></ul>.</p>';

		echo '<p>If you have any questions about your order please contact us quoting your order number at <a href="mailto:sales@khalsaschoolwear.co.uk">sales@khalsaschoolwear.co.uk</a> or call us on <a href="tel:020 7729 3286">020 7729 3286</a>.( Monday – Saturday @ 10.00am-5.00pm )</p> ';


		break;
	
	default:
		echo '<p>Great news, your order has been completed and is already on its way to you.</p>';
		echo '<p>You will have already received a SMS text message from our courier; DPD confirming what day delivery will be made and of the options available to you to change it if required.</p>';
		echo '<p>You will on the day of delivery receive another SMS text message informing you of what time delivery will be made and the options available to you to change it if required.</p>';
		echo '<p><strong>Please note you can track the progress of your delivery at any time by following the instructions on the SMS text message.</strong></p>';
		break;
}


/*
 * @hooked WC_Emails::order_details() Shows the order details table.
 * @hooked WC_Structured_Data::generate_order_data() Generates structured data.
 * @hooked WC_Structured_Data::output_structured_data() Outputs structured data.
 * @since 2.5.0
 */
do_action( 'woocommerce_email_order_details', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::order_meta() Shows order meta data.
 */
do_action( 'woocommerce_email_order_meta', $order, $sent_to_admin, $plain_text, $email );

/*
 * @hooked WC_Emails::customer_details() Shows customer details
 * @hooked WC_Emails::email_address() Shows email address
 */
do_action( 'woocommerce_email_customer_details', $order, $sent_to_admin, $plain_text, $email );

/**
 * Show user-defined additonal content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

/*
 * @hooked WC_Emails::email_footer() Output the email footer
 */
do_action( 'woocommerce_email_footer', $email );
