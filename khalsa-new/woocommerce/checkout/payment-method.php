<?php
/**
 * Output a single payment method
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/payment-method.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.woocommerce.com/document/template-structure/
 * @package     WooCommerce/Templates
 * @version     3.5.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<?php

	if( 'ppec_paypal' == $gateway->id ) { ?>
		<?php 
			wp_enqueue_script( 'wc-gateway-ppec-smart-payment-buttons' );
		?>
		<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">
			
			<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />
			<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
				<img src="<?php site_url() ?>/wp-content/themes/khalsa//assets/img/paypal-logo.png" alt="Paypal">
				<!-- <p style="font-size:12px;">Choose to pay by PayPal or click on your card type to pay by credit/debit card from below:</p> -->
					<?php if( is_wc_endpoint_url( 'order-pay' ) ) { ?>
					<!-- <img src="<?php site_url() ?>/wp-content/themes/khalsa//assets/img/paypal-logo.png" alt="Paypal"> -->
					<?php } else { ?>
						<!-- <div id="woo_pp_ec_button_checkout"></div> -->
					<?php } ?>
			</label>
			
			<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>">
				<div id="woo_pp_ec_button_checkout"></div>
			</div>

			

		</li>
	<?php } else if ( 'klarna_payments_pay_later' == $gateway->id ) { ?>
		<?php if( !is_wc_endpoint_url( 'order-pay' ) ) { ?>
		<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">
			<p style="font-size:12px;">Klarna available:</p>
			<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />
			<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
				<?php 
					if( $gateway->id == 'kco' ) { ?>
						<p>Or Click here to pay with</p>
					<?php }
				
				?>
				<?php echo $gateway->get_icon(); /* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */ ?>
			</label>
			<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
				<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>style="display:none;"<?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>
					<?php $gateway->payment_fields(); ?>
				</div>
			<?php endif; ?>
		</li>
		<?php } ?>
	<?php } else { ?>
		<li class="wc_payment_method payment_method_<?php echo esc_attr( $gateway->id ); ?>">
			<input id="payment_method_<?php echo esc_attr( $gateway->id ); ?>" type="radio" class="input-radio" name="payment_method" value="<?php echo esc_attr( $gateway->id ); ?>" <?php checked( $gateway->chosen, true ); ?> data-order_button_text="<?php echo esc_attr( $gateway->order_button_text ); ?>" />
			<label for="payment_method_<?php echo esc_attr( $gateway->id ); ?>">
				<?php 
					if( $gateway->id == 'kco' ) { ?>
						<p>Or Click here to pay with</p>
					<?php }
				
				?>
				<?php echo $gateway->get_icon(); /* phpcs:ignore WordPress.XSS.EscapeOutput.OutputNotEscaped */ ?>
			</label>
			<?php if ( $gateway->has_fields() || $gateway->get_description() ) : ?>
				<div class="payment_box payment_method_<?php echo esc_attr( $gateway->id ); ?>" <?php if ( ! $gateway->chosen ) : /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>style="display:none;"<?php endif; /* phpcs:ignore Squiz.ControlStructures.ControlSignature.NewlineAfterOpenBrace */ ?>>
					<?php $gateway->payment_fields(); ?>
				</div>
			<?php endif; ?>
		</li>


	<?php }

