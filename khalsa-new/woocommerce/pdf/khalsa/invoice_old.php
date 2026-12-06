<?php if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly ?>
<?php global $khalsa_svg,$aw_Woocommecer_extend; ?>
<?php
	$order = $this->order;
	if (!empty( $order->get_items( 'shipping' ) )) {
		$shipping_id = reset( $order->get_items( 'shipping' ) )->get_method_id();
	}

	$is_exchanged_order = get_post_meta( $order->get_id(), '_is_exchanged_order', true );
?>
<!-- Picking List -->
<table class="head container">
	<tr>
		<td class="header" style="width: 100%;text-align: center;">
		<?php
		if( $this->has_header_logo() ) {
			$this->header_logo();
		} else {
			echo $this->get_title();
		}
		?>
		</td>
	</tr>
</table>

<h1 class="document-type-label">
	Picking List
	
	<?php 
		if ( $is_exchanged_order ) { ?>
			- ( Exchanged )
		<?php } 
	?>


<!-- <?php if( $this->has_header_logo() ) echo $this->get_title(); ?> -->
</h1>

<?php do_action( 'wpo_wcpdf_after_document_label', $this->type, $this->order ); ?>
<table class="order-data-addresses">
	<tr>
		<td class="address billing-address">
			<h3><?php _e( 'Billing Address:', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
			<?php do_action( 'wpo_wcpdf_before_billing_address', $this->type, $this->order ); ?>
			<?php $this->billing_address(); ?>
			<?php do_action( 'wpo_wcpdf_after_billing_address', $this->type, $this->order ); ?>
		</td>
		<td class="address shipping-address">
			<h3><?php _e( 'Shipping Address:', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
			<?php do_action( 'wpo_wcpdf_before_shipping_address', $this->type, $this->order ); ?>
			<?php $this->shipping_address(); ?>
			<?php do_action( 'wpo_wcpdf_after_shipping_address', $this->type, $this->order ); ?>
		</td>
		<td class="order-data">
			<table>
				<?php do_action( 'wpo_wcpdf_before_order_data', $this->type, $this->order ); ?>
				<tr class="order-number">
					<th><?php _e( 'Order Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->order_number(); ?></td>
				</tr>
				<?php 
					if ( $is_exchanged_order ) { ?>
						<tr class="order-number">
							<th><?php _e( 'Order Type:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php _e( 'Exchanged Order', 'woocommerce-pdf-invoices-packing-slips' ); ?></td>
						</tr>
					<?php } 
				?>
				<tr class="order-date">
					<th><?php _e( 'Order Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->order_date(); ?></td>
				</tr>
				<tr class="shipping-method">
					<th><?php _e( 'Shipping Method:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->shipping_method(); ?></td>
				</tr>
				<?php if ( 'school_free_shipping' == $shipping_id || 'popup_school_free_shipping' == $shipping_id || 'khalsa_click_and_collect' == $shipping_id ): ?>
					<?php if ( 'school_free_shipping' == $shipping_id ) { ?>
						<tr class="shipping-method">
							<th><?php _e( 'Shipping Option:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php echo ucfirst( get_post_meta( $order->get_id(), '_delivery_option' , true ) ) ?></td>
						</tr>
						<tr class="shipping-method">
							<th><?php _e( 'Child\'s name:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php echo ucfirst( get_post_meta( $order->get_id(), '_delivery_to_child' , true ) ) ?></td>
						</tr>
					<?php } else if ( 'popup_school_free_shipping' == $shipping_id ) { ?>
						<tr class="shipping-method">
							<th><?php _e( 'Shipping Time:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php echo get_post_meta( $order->get_id(), '_school_delivery_time' , true ) ?></td>
						</tr>
					<?php } else if ( 'khalsa_click_and_collect' == $shipping_id ) { ?>
						<tr class="shipping-method">
							<th><?php _e( 'Collect at Store:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php echo get_post_meta( $order->get_id(), '_deliver_to_store' , true ) ?></td>
						</tr>
					<?php } ?>
					
				<?php endif ?>
				
				<?php do_action( 'wpo_wcpdf_after_order_data', $this->type, $this->order ); ?>
			</table>			
		</td>
	</tr>
	<tr>
		<div  style="margin-bottom:20px;" class="billing-email"><strong>Email:</strong>  <?php $this->billing_email(); ?></div>
		<div class="billing-phone"><strong>Phone:</strong>  <?php $this->billing_phone(); ?></div>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->type, $this->order ); ?>

<table class="order-details">
	<thead>
		<tr style="background: #ED6044;">
			<th class="product" style="background-color: #ED6044;border: 1px solid #ED6044;"><?php _e('Product', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
			<th class="quantity" style="background-color: #ED6044;border: 1px solid #ED6044;"><?php _e('Quantity', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php $items = $this->get_order_items(); if( sizeof( $items ) > 0 ) : foreach( $items as $item_id => $item ) : ?>
		<?php
			$style_ref = get_post_meta( $item['product_id'], '_eskimo_style_ref', true );
			$hide_school = false;
			
			if ( has_term( $aw_Woocommecer_extend->plain->term_id, 'product_cat', $item['product_id'] ) ) {
				$hide_school = true;
			}
		?>
		<tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
			<td class="product">
				<?php if ( !$hide_school ): ?>
					<?php
						if ( !empty( $item['variation_id'] ) ) {
							$schools = get_post_meta( $item['variation_id'], '_variation_schools', true );
						} else {
							$schools = get_post_meta( $item['product_id'], 'aw-school', true );
						}
						if ( !empty( $schools ) ) {
							$school_name = array();
							foreach ( $schools as $school_id ) {
								$school = get_post( $school_id );
								$school_name[] = $school->post_title;
							} ?>
							<dl class="meta" style="font-weight: bold;">
								<?php $description_label = __( 'Schools', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
								<dt class="school" style="font-size: 13px;"><?php _e( 'Schools:', 'woocommerce-pdf-invoices-packing-slips' ); ?></dt><dd class="school" style="font-size: 13px;"><?php echo implode( ',' , $school_name ); ?></dd>
							</dl>
						<?php }
					?>
				<?php endif ?>

				<?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
				<span class="item-name"><?php echo $item['name']; ?></span>
				<?php do_action( 'wpo_wcpdf_before_item_meta', $this->type, $item, $this->order  ); ?>
				<span class="item-meta">
					<?php echo $item['meta']; ?>
					<ul class="wc-item-meta">
						<li><strong class="wc-item-meta-label">Style Reference:</strong> <p><?php echo $style_ref  ?></p></li>
						<?php if( !empty( $item['sku'] ) ) : ?>
							<li><strong class="wc-item-meta-label">Sku:</strong> <p><?php echo $item['sku']; ?></p></li>
						<?php endif; ?>
					</ul>
				</span>
				<?php do_action( 'wpo_wcpdf_after_item_meta', $this->type, $item, $this->order  ); ?>
			</td>
			<td class="quantity"><?php echo $item['quantity']; ?></td>
		</tr>
		<?php endforeach; endif; ?>
	</tbody>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php do_action( 'wpo_wcpdf_before_customer_notes', $this->type, $this->order ); ?>
<div class="customer-notes">
	<?php if( !$is_exchanged_order ) : ?>
		<?php if ( $this->get_shipping_notes() ) : ?>
			<h3><?php _e( 'Customer Notes', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
			<?php $this->shipping_notes(); ?>
		<?php endif; ?>
	<?php endif; ?>
</div>
<?php do_action( 'wpo_wcpdf_after_customer_notes', $this->type, $this->order ); ?>

<?php if ( $this->get_footer() ): ?>
<div id="footer" style="text-align: left;border-top: none;">
	<!-- <?php $this->footer(); ?> -->
</div><!-- #letter-footer -->
<?php endif; ?>

<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>



<p style="page-break-before: always"></p>
<!-- Return Form -->
<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>
<table class="head container">
	<tr>
		<td class="header" style="width: 100%;text-align: center;">
		<?php
		if( $this->has_header_logo() ) {
			$this->header_logo();
		} else {
			echo $this->get_title();
		}
		?>
		</td>
	</tr>
</table>

<h1 class="document-type-label">
	Returns Form
<!-- <?php if( $this->has_header_logo() ) echo $this->get_title(); ?> -->
</h1>

<?php do_action( 'wpo_wcpdf_after_document_label', $this->type, $this->order ); ?>
<div class="info-section" style="padding-bottom:10px;border-bottom:1px dashed #000;">
	<table class="order-data-addresses" style="margin-bottom:15px;">
		<tr>
			<td class="address billing-address">
				<h3 style="font-size:16px;float:right;">ORDER NO: <?php $this->order_number(); ?> </h3>
				<?php
					$formatted_full_name   = $order->get_billing_first_name();
					$formatted_full_name  .= ' ' . get_post_meta( $order->get_id(), '_billing_voornaam_1_24', true );
					$formatted_full_name  .= ' ' . $order->get_billing_last_name(); 
				?>
				<div class="customer-name">Customer name: <?php echo $formatted_full_name; ?></div>
				<div class="customer-contact-number">Customer contact number: <?php $this->billing_phone(); ?></div>
			</td>
		</tr>
	</table>

	<table class="order-details" style="margin-bottom:15px;">
		<thead>
			<tr style="background: #ED6044;">
				<th style="background: #ED6044;width:100%;height:20px;color:#fff;border: 1px solid #ED6044;">All returns/exchanges must be arranged online</th>
			</tr>
		</thead>
	</table>

	<?php do_action( 'wpo_wcpdf_before_order_details', $this->type, $this->order ); ?>
	<p style="margin-bottom:15px;">We want you to be fully satisfied with your purchase and go to great lengths to ensure exactly that, however if for any reason you wish to return or exchange an item we are here to help.</p>
	<h4 style="margin-bottom:5px;">IMPORTANT INFORMATION</h4>
	<p style="margin-top:0;">Please note that your right to return items does not apply to products which fall into the following categories unless they are faulty.</p>
	<ul style="margin-top:5px;padding-left:20px;margin-bottom:20px;border-bottom:1px solid #dee2e6;padding-bottom:20px;">
		<li style="margin:0 3px;">&bull;&nbsp;&nbsp;&nbsp;Items personalised with pupil's initials or name including name tags.</li>
		<li style="margin:0 3px;">&bull;&nbsp;&nbsp;&nbsp;Socks and tights removed from packaging.</li>
		<li style="margin:0 3px;">&bull;&nbsp;&nbsp;&nbsp;Under garments and mouth guards.</li>
		<li style="margin:0 3px;">&bull;&nbsp;&nbsp;&nbsp;Swimsuits and swimming trunks.</li>
	</ul>

	<h4 style="margin-bottom:5px;">HOW TO RETURN/EXCHANGE AN ITEM:</h4>
	<ol style="margin-top:0px;margin-left:20px;padding-left:20px;margin-bottom:15px;list-style-type: decimal;">
		<li style="margin:5px 3px 0;">Login to your account and go to the “Order” section.</li>
		<li style="margin:5px 3px;">Go to the relevant order that you wish to arrange a return/exchange for.</li>
		<li style="margin:5px 3px;">Click on the “Arrange Refund” button or “Arrange Exchange” button and follow the on-screen instructions.</li>
		<li style="margin:5px 3px;">Once your request has been submitted, cut, and affix the return address below to the outside of your package.</li>
		<li style="margin:5px 3px;font-weight:bold;">Make sure you enclose the remainder of the returns form with the item(s) being returned. <span style="text-decoration:underline;">Items returned without the returns form (and therefore the order number) cannot be processed.</span></li>
		<li style="margin:5px 3px;">Returned items are your responsibility until they reach us at the address provided below. Please package items appropriately to avoid any damage and use a reputable postal service that will track and insure you for the value of the items.</li>
	</ol>
</div>
<div class="location-section" style="padding:20px 0;">
	<div class="return-to" style="margin:0 auto;width:350px;padding:20px;border:1px dashed #000;">
		<?php $warehouse = get_post_meta( $order->get_id(), '_collect_warehouse', true ); ?>
		<?php if( '2' == $warehouse ) :  ?>
			<h3 style="font-size:18px;line-heigh:18px;">Returns Department</h3>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">Khalsa Schoolwear</p>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">Unit 1, Crayford Commercial Centre</p>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">Greyhound Way</p>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">Crayford, DA1 4HF</p>
		<?php else: ?>
			<h3 style="font-size:18px;line-heigh:18px;">Returns Department</h3>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">Khalsa Schoolwear</p>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">388-390 Bethnal Green Road</p>
			<p style="font-size:18px;line-heigh:18px;margin:6px 0 0">London, E2 0AH</p>
		<?php endif; ?>
	</div>
</div>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>




<!-- <p style="page-break-before: always"></p> -->
<!-- Invoice -->
<?php do_action( 'wpo_wcpdf_before_document', $this->type, $this->order ); ?>
<table class="head container">
	<tr>
		<td class="header" style="width: 100%;text-align: center;">
		<?php
		if( $this->has_header_logo() ) {
			$this->header_logo();
		} else {
			echo $this->get_title();
		}
		?>
		</td>
	</tr>
</table>

<h1 class="document-type-label">
	Invoice
<?php if( $this->has_header_logo() ) echo $this->get_title(); ?>
</h1>

<?php do_action( 'wpo_wcpdf_after_document_label', $this->type, $this->order ); ?>

<table class="order-data-addresses">
	<tr>
		<td class="address billing-address">
			<h3><?php _e( 'Billing Address:', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
			<?php do_action( 'wpo_wcpdf_before_billing_address', $this->type, $this->order ); ?>
			<?php $this->billing_address(); ?>
			<?php do_action( 'wpo_wcpdf_after_billing_address', $this->type, $this->order ); ?>
			<?php if ( isset($this->settings['display_email']) ) { ?>
			<div class="billing-email"><?php $this->billing_email(); ?></div>
			<?php } ?>
			<?php if ( isset($this->settings['display_phone']) ) { ?>
			<div class="billing-phone"><?php $this->billing_phone(); ?></div>
			<?php } ?>
		</td>
		<td class="address shipping-address">
			<?php if ( isset($this->settings['display_shipping_address']) && $this->ships_to_different_address()) { ?>
			<h3><?php _e( 'Ship To:', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
			<?php do_action( 'wpo_wcpdf_before_shipping_address', $this->type, $this->order ); ?>
			<?php $this->shipping_address(); ?>
			<?php do_action( 'wpo_wcpdf_after_shipping_address', $this->type, $this->order ); ?>
			<?php } ?>
		</td>
		<td class="order-data">
			<table>
				<?php do_action( 'wpo_wcpdf_before_order_data', $this->type, $this->order ); ?>
				<?php if ( isset($this->settings['display_number']) ) { ?>
				<tr class="invoice-number">
					<th><?php _e( 'Invoice Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->invoice_number(); ?></td>
				</tr>
				<?php } ?>
				<?php if ( isset($this->settings['display_date']) ) { ?>
				<tr class="invoice-date">
					<th><?php _e( 'Invoice Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->invoice_date(); ?></td>
				</tr>
				<?php } ?>
				<tr class="order-number">
					<th><?php _e( 'Order Number:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->order_number(); ?></td>
				</tr>
				<?php 
					if ( $is_exchanged_order ) { ?>
						<tr class="order-number">
							<th><?php _e( 'Order Type:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
							<td><?php _e( 'Exchanged Order', 'woocommerce-pdf-invoices-packing-slips' ); ?></td>
						</tr>
					<?php } 
				?>
				<tr class="order-date">
					<th><?php _e( 'Order Date:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
					<td><?php $this->order_date(); ?></td>
				</tr>
				<tr class="payment-method">
					<th><?php _e( 'Payment Method:', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>

					<td>
						<?php $this->payment_method(); ?>
							
					</td>
				</tr>
				<?php do_action( 'wpo_wcpdf_after_order_data', $this->type, $this->order ); ?>
			</table>			
		</td>
	</tr>
</table>

<?php do_action( 'wpo_wcpdf_before_order_details', $this->type, $this->order ); ?>

<table class="order-details">
	<thead>
		<tr>
			<th class="product" style="background-color: #ED6044;border: 1px solid #ED6044;"><?php _e('Product', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
			<th class="quantity" style="background-color: #ED6044;border: 1px solid #ED6044;"><?php _e('Quantity', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
			<th class="price" style="background-color: #ED6044;border: 1px solid #ED6044;"><?php _e('Price', 'woocommerce-pdf-invoices-packing-slips' ); ?></th>
		</tr>
	</thead>
	<tbody>
		<?php $items = $this->get_order_items(); if( sizeof( $items ) > 0 ) : foreach( $items as $item_id => $item ) : ?>
		<tr class="<?php echo apply_filters( 'wpo_wcpdf_item_row_class', $item_id, $this->type, $this->order, $item_id ); ?>">
			<td class="product">
				<?php $description_label = __( 'Description', 'woocommerce-pdf-invoices-packing-slips' ); // registering alternate label translation ?>
				<span class="item-name"><?php echo $item['name']; ?></span>
				<?php do_action( 'wpo_wcpdf_before_item_meta', $this->type, $item, $this->order  ); ?>
				<span class="item-meta">
					<?php echo $item['meta']; ?>
					<ul class="wc-item-meta">
						<?php if( !empty( $item['sku'] ) ) : ?>
							<li><strong class="wc-item-meta-label">Sku:</strong> <p><?php echo $item['sku']; ?></p></li>
						<?php endif; ?>
					</ul>
				</span>

				<?php do_action( 'wpo_wcpdf_after_item_meta', $this->type, $item, $this->order  ); ?>
			</td>
			<td class="quantity"><?php echo $item['quantity']; ?></td>
			<td class="price"><?php echo $item['order_price']; ?></td>
		</tr>
		<?php endforeach; endif; ?>
	</tbody>
	<tfoot>
		<tr class="no-borders">
			<td class="no-borders">
				<div class="customer-notes">
					<?php if( !$is_exchanged_order ) : ?>
						<?php do_action( 'wpo_wcpdf_before_customer_notes', $this->type, $this->order ); ?>
						<?php if ( $this->get_shipping_notes() ) : ?>
							<h3><?php _e( 'Customer Notes', 'woocommerce-pdf-invoices-packing-slips' ); ?></h3>
							<?php $this->shipping_notes(); ?>
						<?php endif; ?>
						<?php do_action( 'wpo_wcpdf_after_customer_notes', $this->type, $this->order ); ?>
					<?php endif; ?>
				</div>				
			</td>
			<td class="no-borders" colspan="2">
				<table class="totals">
					<tfoot>
						<?php foreach( $this->get_woocommerce_totals() as $key => $total ) : ?>
						<?php if( $key == "shipping" ) { ?>
							<?php if( $total['value'] == "Fortnighly or monthly delivery to school" ) { ?>
								<tr class="<?php echo $key; ?>">
									<td class="no-borders"></td>
									<th class="description"><?php echo $total['label']; ?></th>
									<td class="price"><span class="totals-price"><?php echo $total['value']; ?></span></td>
								</tr>
								<tr class="<?php echo $key; ?>-method">
									<td class="no-borders"></td>
									<th class="description">Shipping Option</th>
									<td class="price"><span class="totals-price"><?php echo ucfirst( get_post_meta( $order->get_id(), '_delivery_option' , true ) ) ?></span></td>
								</tr>
							<?php } else { ?>
								<tr class="<?php echo $key; ?>">
									<td class="no-borders"></td>
									<th class="description"><?php echo $total['label']; ?></th>
									<td class="price"><span class="totals-price"><?php echo $total['value']; ?></span></td>
								</tr>
							<?php } ?>
						<?php } else { ?>
							<tr class="<?php echo $key; ?>">
								<td class="no-borders"></td>
								<th class="description"><?php echo $total['label']; ?></th>
								<td class="price"><span class="totals-price"><?php echo $total['value']; ?></span></td>
							</tr>
						<?php } ?>
						<?php endforeach; ?>
					</tfoot>
				</table>
			</td>
		</tr>
	</tfoot>
</table>

<?php do_action( 'wpo_wcpdf_after_order_details', $this->type, $this->order ); ?>

<?php if ( $this->get_footer() ): ?>
<div id="footer" style="text-align: left;border-top: none;">
	<?php $this->footer(); ?>
</div><!-- #letter-footer -->
<?php endif; ?>
<?php do_action( 'wpo_wcpdf_after_document', $this->type, $this->order ); ?>


