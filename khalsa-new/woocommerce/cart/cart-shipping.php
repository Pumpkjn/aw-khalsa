<?php
/**
 * Shipping Methods Display
 *
 * In 2.1 we show methods per package. This allows for multiple methods per order if so desired.
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart-shipping.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;
global $aw_Woocommecer_extend;
// Coupon check
foreach ( WC()->cart->get_coupons() as $code => $coupon ) :
	$coupon_id = $coupon->get_id();
	$coupon_type = get_post_meta( $coupon_id, 'custom_delivery', true );
	$coupon_school = get_post_meta( $coupon_id, 'school_include', true );
	if ( $coupon_type == 'yes' ) {
		$school = get_post( $coupon_school );
		$school_coupon = $school->post_title;
		$delivery_time = get_post_meta( $coupon_id, 'delivery_date', true );
	} else {
		$coupon_school = null;
	}
endforeach;
if ( !is_checkout() ) {
$formatted_destination    = isset( $formatted_destination ) ? $formatted_destination : WC()->countries->get_formatted_address( $package['destination'], ', ' );
$has_calculated_shipping  = ! empty( $has_calculated_shipping );
$show_shipping_calculator = ! empty( $show_shipping_calculator );
$calculator_text          = '';
?>
<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo wp_kses_post( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( $available_methods ) : ?>
			<ul id="shipping_method" class="woocommerce-shipping-methods">
				<?php foreach ( $available_methods as $method ) : ?>
						<?php
						if ( 1 < count( $available_methods ) ) {
							if ( $method->id == 'popup_school_free_shipping' ) {
								if ( $coupon_school && $coupon_school != '' ) {
									echo '<li>';
									printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // WPCS: XSS ok.
									$shipping_detail = '';
									printf( '<label for="shipping_method_%1$s_%2$s">%3$s: %4$s ON %5$s %6$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ), $school_coupon, $delivery_time, $shipping_detail ); // WPCS: XSS ok.
									echo '</li>';
								}
							} else {
								if ( $coupon_school && $coupon_school != '' ) {
									// remove other option
								} else {
									if (  $method->id == 'school_free_shipping' ) {
										echo '<li>';
										printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // WPCS: XSS ok.
										$shipping_detail = '';
										printf( '<label for="shipping_method_%1$s_%2$s">%3$s : FREE DELIVERY %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ) , $shipping_detail );
										echo '</li>';
									} else {
										echo '<li>';
										printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // WPCS: XSS ok.
										$shipping_detail = '';
										printf( '<label for="shipping_method_%1$s_%2$s">%3$s %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ) , $shipping_detail );
										echo '</li>';
									}
									
								}
							}
							
						} else {

							if (  $method->id == 'school_free_shipping' ) {
								echo '<li>';
								printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ) ); // WPCS: XSS ok.
								$shipping_detail = '';
								printf( '<label for="shipping_method_%1$s_%2$s">%3$s : FREE DELIVERY %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ), $shipping_detail ); 
								echo '</li>';
							} else {
								echo '<li>';
								printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ) ); // WPCS: XSS ok.
								$shipping_detail = '';
								printf( '<label for="shipping_method_%1$s_%2$s">%3$s %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ), $shipping_detail ); 
								echo '</li>';
							}
						}
						
						do_action( 'woocommerce_after_shipping_rate', $method, $index );
						?>
				<?php endforeach; ?>
			</ul>
			<?php if ( is_cart() ) : ?>
				<!-- <p class="woocommerce-shipping-destination">
					<?php
					if ( $formatted_destination ) {
						// Translators: $s shipping destination.
						printf( esc_html__( 'Shipping to %s.', 'woocommerce' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' );
						$calculator_text = esc_html__( 'Change address', 'woocommerce' );
					} else {
						echo wp_kses_post( apply_filters( 'woocommerce_shipping_estimate_html', __( 'Shipping options will be updated during checkout.', 'woocommerce' ) ) );
					}
					?>
				</p> -->
			<?php endif; ?>
			<?php
		elseif ( ! $has_calculated_shipping || ! $formatted_destination ) :
			echo wp_kses_post( apply_filters( 'woocommerce_shipping_may_be_available_html', __( 'Enter your address to view shipping options.', 'woocommerce' ) ) );
		elseif ( ! is_cart() ) :
			echo wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' ) ) );
		else :
			// Translators: $s shipping destination.
			echo wp_kses_post( apply_filters( 'woocommerce_cart_no_shipping_available_html', sprintf( esc_html__( 'No shipping options were found for %s.', 'woocommerce' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' ) ) );
			$calculator_text = esc_html__( 'Enter a different address', 'woocommerce' );
		endif;
		?>

		<?php if ( $show_package_details ) : ?>
			<?php echo '<p class="woocommerce-shipping-contents"><small>' . esc_html( $package_details ) . '</small></p>'; ?>
		<?php endif; ?>

		<?php if ( $show_shipping_calculator ) : ?>
			<?php woocommerce_shipping_calculator( $calculator_text ); ?>
		<?php endif; ?>
		<!-- <p><a href="http://khalsa.moot.ltd/shipping-information/" target="_blank">Shipping Info</a></p> -->
	</td>
</tr>
<?php } else { ?>

<tr class="woocommerce-shipping-totals shipping">
	<th><?php echo wp_kses_post( $package_name ); ?></th>
	<td data-title="<?php echo esc_attr( $package_name ); ?>">
		<?php if ( $available_methods ) : ?>
			<ul id="shipping_method" class="woocommerce-shipping-methods">
				<?php foreach ( $available_methods as $method ) : ?>
					<?php
					if ( 1 < count( $available_methods ) ) {
						if ( $method->id == $chosen_method ) {
							if ( $method->id == 'popup_school_free_shipping' ) {
								if ( $coupon_school && $coupon_school != '' ) {
									echo '<li>';
									printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // WPCS: XSS ok.
									$shipping_detail = '';
									printf( '<label for="shipping_method_%1$s_%2$s">%3$s: %4$s ON %5$s %6$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ), $school_coupon, $delivery_time, $shipping_detail );
									echo '</li>';
								}
							} else {
								if ( $coupon_school && $coupon_school != '' ) {
									// remove other option
								} else {
									echo '<li>';
									printf( '<input type="radio" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" %4$s />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ), checked( $method->id, $chosen_method, false ) ); // WPCS: XSS ok.
									$shipping_detail = '';
									printf( '<label for="shipping_method_%1$s_%2$s">%3$s %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ) , $shipping_detail );
									echo '</li>';
								}
							}
							do_action( 'woocommerce_after_shipping_rate', $method, $index );
							}
					} else { ?>
						<li>
							<?php 
						printf( '<input type="hidden" name="shipping_method[%1$d]" data-index="%1$d" id="shipping_method_%1$d_%2$s" value="%3$s" class="shipping_method" />', $index, esc_attr( sanitize_title( $method->id ) ), esc_attr( $method->id ) ); // WPCS: XSS ok.
						$shipping_detail = '';
						printf( '<label for="shipping_method_%1$s_%2$s">%3$s %4$s</label>', $index, esc_attr( sanitize_title( $method->id ) ), wc_cart_totals_shipping_method_label( $method ), $shipping_detail );
						?>
						</li>
						<?php
						do_action( 'woocommerce_after_shipping_rate', $method, $index );
					}
					
					
					?>
				<?php endforeach; ?>
			</ul>
			<?php
		elseif ( ! $has_calculated_shipping || ! $formatted_destination ) :
			echo wp_kses_post( apply_filters( 'woocommerce_shipping_may_be_available_html', __( 'Enter your address to view shipping options.', 'woocommerce' ) ) );
		elseif ( ! is_cart() ) :
			echo wp_kses_post( apply_filters( 'woocommerce_no_shipping_available_html', __( 'There are no shipping options available. Please ensure that your address has been entered correctly, or contact us if you need any help.', 'woocommerce' ) ) );
		else :
			// Translators: $s shipping destination.
			echo wp_kses_post( apply_filters( 'woocommerce_cart_no_shipping_available_html', sprintf( esc_html__( 'No shipping options were found for %s.', 'woocommerce' ) . ' ', '<strong>' . esc_html( $formatted_destination ) . '</strong>' ) ) );
			$calculator_text = esc_html__( 'Enter a different address', 'woocommerce' );
		endif;
		?>

		<?php if ( $show_package_details ) : ?>
			<?php echo '<p class="woocommerce-shipping-contents"><small>' . esc_html( $package_details ) . '</small></p>'; ?>
		<?php endif; ?>

		<?php if ( $show_shipping_calculator ) : ?>
			<?php woocommerce_shipping_calculator( $calculator_text ); ?>
		<?php endif; ?>
	</td>
</tr>

<?php } ?>


<tr id="shipping_detail">
	<td colspan="2" class="detail-container">
		<?php echo $aw_Woocommecer_extend->get_shipping_detail( $chosen_method ); ?>
	</td>
	
</tr>
