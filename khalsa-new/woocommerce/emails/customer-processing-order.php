<?php
/**
 * Customer processing order email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-processing-order.php.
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

<?php /* translators: %s: Customer first name */ ?>
<p><?php printf( esc_html__( 'Dear %s,', 'woocommerce' ), esc_html( $order->get_billing_first_name() ) ); ?></p>

<?php

foreach( $order->get_items( 'shipping' ) as $item_id => $shipping_item_obj ){
    $order_item_name             = $shipping_item_obj->get_name();
    $order_item_type             = $shipping_item_obj->get_type();
    $shipping_method_title       = $shipping_item_obj->get_method_title();
    $shipping_method_id          = $shipping_item_obj->get_method_id(); // The method ID
}

switch ( $shipping_method_id ) {
	case 'school_free_shipping':
		echo '<p>Thank you for your web order. We are busy processing it for you now. We will email you again once your order is packed and ready for delivery to the school. You can check the status of your order at any time by <a href="'.wc_get_page_permalink( 'myaccount' ).'">logging into your account.</a></p>';
		break;
	case 'khalsa_click_and_collect':
		echo '<p>Thank you for your web order. We are busy processing it for you now. We will email you again (usually within 1-3 days) once your order is packed and ready for collection from your chosen store. <strong>PLEASE DO NOT ATTEMPT COLLECTION UNTIL YOU HAVE RECEIVED A SECOND EMAIL FROM US INFORMING YOU THAT YOUR ORDER IS READY FOR COLLECTION</strong>. You can check the status of your order at any time by <a href="'.wc_get_page_permalink( 'myaccount' ).'">logging into your account.</a></p>';


		break;
	
	default:
		echo '<p>Thank you for your web order. We are busy processing it for you now. We will email you again with tracking information once your order is packed and ready for delivery (per your delivery selection). You can check the status of your order at any time by <a href="'.wc_get_page_permalink( 'myaccount' ).'">logging into your account.</a></p>';
		break;
}
?>

<p>If you have any questions about your order please contact us quoting your order number at <a href="mailto:sales@khalsaschoolwear.co.uk">sales@khalsaschoolwear.co.uk</a> or call us on <a href="tel:020 7729 3286">020 7729 3286</a> (Monday – Saturday @ 10.00am-5.00pm)</p>

<p>JOIN OUR MAILING LIST &amp; RECEIVE SPECIAL OFFERS</p>

<?php /* translators: %s: Order number */ ?>
<p><?php printf( esc_html__( 'Your Order Number is #%s', 'woocommerce' ), esc_html( $order->get_order_number() ) ); ?></p>
<p><?php printf( esc_html__( 'Date: %s', 'woocommerce' ), esc_html( $order->order_date  ) ); ?></p>
<?php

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

?>

<p><?php echo esc_html__( 'HOW DID WE DO?', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'Your satisfaction is important to us and so we’d really value your feedback. We know you’re busy, so have made our customer satisfaction survey quick and easy', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'JOIN OUR MAILING LIST &amp; RECEIVE SPECIAL OFFERS', AW_TEXTDOMAIN ) ?></p>

<?php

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
