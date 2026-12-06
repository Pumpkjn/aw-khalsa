<?php
/**
 * Customer new account email
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/emails/customer-new-account.php.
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

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_email_header', $email_heading, $email ); ?>

<?php /* translators: %s Customer username */ ?>
<p><?php printf( esc_html__( 'Dear %s,', AW_TEXTDOMAIN ), esc_html( $user_login ) ); ?></p>


<p><?php echo esc_html__( 'Thank you for registering, welcome to Khalsa Schoolwear. Your account is now active.', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'To log in when visiting our site just use your credentials below during checkout or via the My Account link at the top right of every page.', AW_TEXTDOMAIN ) ?></p>


<p><?php printf( esc_html__( 'User/Email: <a href="%1s">%2s<>,', AW_TEXTDOMAIN ), esc_url( wc_get_page_permalink( 'myaccount' ) ) ,esc_html( $user_login ) ); ?></p>
<p><?php printf( esc_html__( 'Password: %s', AW_TEXTDOMAIN ), esc_html( $user_pass ) ); ?></p>

<p><?php echo esc_html__( 'When logged in to your account, you will be able to:', AW_TEXTDOMAIN ) ?></p>

<ul>
	<li><?php echo esc_html__( 'Access our sizing assistant tool.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'Proceed through checkout faster when making a purchase.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'Check the status of orders.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'View past orders.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'Make changes to your account information.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'Change your password.', AW_TEXTDOMAIN ) ?></li>
	<li><?php echo esc_html__( 'Store alternative addresses (for shipping to multiple family members and friends).', AW_TEXTDOMAIN ) ?></li>
</ul>

<p><?php echo esc_html__( 'If you have any questions about your account or any other matter, please feel free to contact us at <a href="mailto:sales@khalsaschoolwear.co.uk">sales@khalsaschoolwear.co.uk</a> or by phone at <a href="tel:020 7729 3286">020 7729 3286</a>.', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'HOW DID WE DO?', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'Your satisfaction is important to us and so we’d really value your feedback. We know you’re busy, so have made our customer satisfaction survey quick and easy (Link)', AW_TEXTDOMAIN ) ?></p>

<p><?php echo esc_html__( 'JOIN OUR MAILING LIST &amp; RECEIVE SPECIAL OFFERS', AW_TEXTDOMAIN ) ?></p>



<?php
/**
 * Show user-defined additonal content - this is set in each email's settings.
 */
if ( $additional_content ) {
	echo wp_kses_post( wpautop( wptexturize( $additional_content ) ) );
}

do_action( 'woocommerce_email_footer', $email );
