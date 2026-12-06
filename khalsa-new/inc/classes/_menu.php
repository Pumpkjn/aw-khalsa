<?php
// Menu Behaviour
// Function map
// - Navigation filters: my_wp_nav_menu_objects(), my_nav_menu_link_attributes().
// - Header controls: menu_help_holder(), khalsa_search_holder(), menu_account_holder(), menu_cart_holder(), menu_size_guide_holder().
// - Promotion settings: promotion_menu(), promotion_menu_setting_layout(), promption_settings_save().
class AW_unique_Menu
{

	// using ACF to add Page template menu

	public function __construct()
	{
		add_filter('wp_nav_menu_objects', array($this, 'my_wp_nav_menu_objects'), 10, 2);
		add_filter('nav_menu_link_attributes', array($this, 'my_nav_menu_link_attributes'), 10, 3);


		add_action('khalsa_nav_hook', array($this, 'menu_help_holder'));
		add_action('khalsa_nav_hook', array($this, 'khalsa_search_holder'));
		add_action('khalsa_nav_hook', array($this, 'menu_account_holder'));
		add_action('khalsa_nav_hook', array($this, 'menu_cart_holder'));

		add_action('khalsa_nav_hook', array($this, 'menu_size_guide_holder'));

		/* Promotion menu */

		add_action('admin_menu', array($this, 'promotion_menu'));
		add_action('admin_init', array($this, 'promption_settings_save'));
	}

	function my_wp_nav_menu_objects($items, $args)
	{
		// loop
		foreach ($items as &$item) {

			// vars
			$is_megamenu = get_field('megamenu_item', $item);

			if ($is_megamenu) {
				$page_template = get_field('page_template', $item);
				$classes = $item->classes;
				$classes[] = 'has-mega-menu-behaviour';
				// $classes[] = 'menu-' . $page_template;

				$item->classes = $classes;
			}
		}
		// return
		return $items;
	}

	function my_nav_menu_link_attributes($atts, $item, $args)
	{
		$is_megamenu = get_field('megamenu_item', $item);

		if ($is_megamenu) {
			$atts['data-menu'] = get_field('page_template', $item);
		}

		return $atts;
	}

	function menu_help_holder()
	{
?>
		<div id="customer-care" class="reveal-menu">
			<div class="reveal-menu-inner">
				<div class="top-menu-header">
				</div>
				<div class="help-content">
					<?php dynamic_sidebar('customer-care'); ?>
				</div>
			</div>
		</div>
		<?php
	}

	function khalsa_search_holder()
	{
		if (rigid_get_option('show_searchform')) : ?>
			<div id="search-menu" class="reveal-menu">
				<div class="reveal-menu-inner">
					<div class="top-menu-header">
					</div>
					<div class="mega-search-bar">
						<?php $rigid_search_options = rigid_get_option('search_options'); ?>
						<?php if (RIGID_IS_WOOCOMMERCE && isset($rigid_search_options['only_products']) && $rigid_search_options['only_products']) : ?>
							<?php get_product_search_form(true) ?>
						<?php else : ?>
							<?php get_search_form(); ?>
						<?php endif; ?>
					</div>
					<div class="search-inner">
						<div id="search-res-holder" style="overflow: hidden;">
							
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
	<?php }



	function menu_account_holder()
	{
		global $current_user; ?>
		<?php $rigid_has_content_woocommerce_my_account = false; ?>

		<?php if (isset($post->post_content) && has_shortcode($post->post_content, 'woocommerce_my_account')) : ?>
			<?php $rigid_has_content_woocommerce_my_account = true; ?>
		<?php endif; ?>


		<div class="_rigid-header-tools-tip  reveal-menu" id="my-account-menu">
			<div class="menu-tooltop-panel reveal-menu-inner">
				<div class="top-menu-header">

				</div>
				<!-- login-form -->
				<?php if (is_user_logged_in()) : ?>
					<ul>
						<li>
							<span class="rigid-header-user-data">
								<?php echo get_avatar($current_user->ID, 60); ?>
								<small><?php echo esc_html($current_user->display_name); ?></small>
							</span>
						</li>

						<?php if (RIGID_IS_WC_MARKETPLACE && is_user_wcmp_vendor($current_user)) : ?>
							<li class="rigid-header-account-wcmp-dash">
								<?php $rigid_wcmp_dashboard_page_link = wcmp_vendor_dashboard_page_id() ? get_permalink(wcmp_vendor_dashboard_page_id()) : '#'; ?>
								<?php echo apply_filters('wcmp_vendor_goto_dashboard', '<a href="' . esc_url($rigid_wcmp_dashboard_page_link) . '">' . esc_html__('Vendor Dashboard', 'rigid') . '</a>'); ?>
							</li>
						<?php elseif (RIGID_IS_WC_VENDORS_PRO && WCV_Vendors::is_vendor($current_user->ID)) : ?>
							<li class="rigid-header-account-vcvendors-pro-dash">
								<?php if (version_compare(WCV_PRO_VERSION, '1.4.4') >= 0) : ?>
									<?php $rigid_wcv_pro_dashboard_page = WCVendors_Pro_Dashboard::get_dashboard_page_url() ?>
								<?php else : ?>
									<?php $rigid_wcv_pro_dashboard_page = get_permalink(WCVendors_Pro::get_option('dashboard_page_id')); ?>
								<?php endif; ?>

								<?php if ($rigid_wcv_pro_dashboard_page) : ?>
									<a href="<?php echo esc_url($rigid_wcv_pro_dashboard_page); ?>"><?php echo esc_html__('Vendor Dashboard', 'rigid'); ?></a>
								<?php endif; ?>
							</li>
						<?php elseif (RIGID_IS_WC_VENDORS && WCV_Vendors::is_vendor($current_user->ID)) : ?>
							<li class="rigid-header-account-vcvendors-dash">
								<?php if (version_compare(WCV_VERSION, '2.0.0') >= 0) : ?>
									<?php $rigid_wcv_free_dashboard_page   = get_option('wcvendors_vendor_dashboard_page_id'); ?>
								<?php else : ?>
									<?php $rigid_wcv_free_dashboard_page   = WC_Vendors::$pv_options->get_option('vendor_dashboard_page'); ?>
								<?php endif; ?>

								<?php if ($rigid_wcv_free_dashboard_page) : ?>
									<a href="<?php echo esc_url(get_permalink($rigid_wcv_free_dashboard_page)); ?>"><?php echo esc_html__('Vendor Dashboard', 'rigid'); ?></a>
								<?php endif; ?>
							</li>
						<?php endif; ?>

						<?php foreach (wc_get_account_menu_items() as $endpoint => $label) : ?>
							<li class="<?php echo wc_get_account_menu_item_classes($endpoint); ?>">
								<a href="<?php echo esc_url(wc_get_account_endpoint_url($endpoint)); ?>"><?php echo esc_html($label); ?></a>
							</li>
						<?php endforeach; ?>

					</ul>
				<?php elseif (!$rigid_has_content_woocommerce_my_account) : ?>
					<div class="my-account-container">
					    <div class="my-account-menu">
					        <div class="login">
					            <h5>My Account</h5>
					            <div class="row mt-3">
					                <div class="col-12 my-account-text">
					                <p style="font-weight: 600;line-height: 20px;">Time is precious so don't waste it.</br>Registering now saves time later: </p>
					                <ul class="announce">
					                	<li>View your order history at any time, so knowing what size to purchase next time is simple & easy! </li>
					                	<li>Get unlimited access to our next generation sizing assistant.</li>
					                	<li>Receive special offers.</li>
					                </ul>

					                </div>
					            </div>
					            <div class="row mt-5">
					                <div class="col-md-6 col-6">
					                    <a href="/my-account/#register" class="btn btn-default menuCreate">Create account</a>
					                </div>
					                <div class="col-md-6 col-6">
					                    <a href="/my-account" class="btn btn-default menuLogIn" role="button">Log in</a>
					                </div>
					            </div>
					        </div>

					    </div>
					</div>

				<?php endif; ?>

			</div>

		</div><!-- Cart -->
	<?php }
	function menu_cart_holder()
	{
	?>
		<div id="cart-menu" class="reveal-menu">
			<div class="reveal-menu-inner">
				<div class="top-menu-header">

				</div>
				<li>
					<?php the_widget('WC_Widget_Cart', 'title='); ?>
				</li>
			</div>
		</div>
	<?php
	}

	function menu_size_guide_holder()
	{
		if ( is_singular( 'product' ) ) {
			global $product;
			$product_id = get_the_ID();
			$guides = get_post_meta( $product_id, 'aw-guide', true );
			if ( $guides && !empty( $guides ) ) { ?>
				<div id="size-guide-menu" class="reveal-menu w-100">
					<div class="reveal-menu-inner">
						<div class="top-menu-header">
						</div>
						<div id="size-guide-container">
							<a  class="guide-close" href="javascript:void(0)">
								<san class="bar bar-top"></san>
								<san class="bar bar-bottom"></san>
							</a>
							<?php foreach ( $guides as $guide ):
								$single_guide = get_post( $guide );
								$display_name = get_post_meta( $guide, '_eskimo_cat', true );
								$img_link = get_post_meta( $guide , '_imgURL', true);
								$htm = get_post_meta( $guide , '_htm', true);
								$chart = get_post_meta( $guide , '_chart', true);
								$chart_arr = preg_split('/\r\n|[\r\n]/', $chart );
								?>
								<div class="sg-block">
									<div class="sg-head-title">
										<?php echo esc_attr( $display_name) ?>
									</div>
									<div class="sg-container row">
										<div class="sg-table-container col-md-7 col-sm-12">
											<table class="sg-table">
												<?php $i = 0; ?>
												<?php foreach ( $chart_arr as $row ) : ?>
													<?php if ( $row != '' ): ?>
														<tr>
															<?php $col_arr = explode( ',', $row );  ?>
															<?php if ( !empty( $col_arr ) ): ?>
																<?php foreach ( $col_arr as $col ): ?>
																	<?php if ( $i == 0 ) : ?>
																		<th <?php if( $i==0 ) echo 'class="sg-size-cell"' ?> >
																			<p class="sg-title"><?php echo $col ?></p>
																		</th>
																	<?php else: ?>
																		<td class="sg-cell <?php if( $i ==0 ) echo ' sg-size-cell' ?>">
																			<?php echo $col ?>
																		</td>
																	<?php endif; ?>
																<?php endforeach ?>
															<?php endif ?>
														</tr>
													<?php endif ?>
													<?php $i++; ?>
												<?php endforeach; ?>
											</table>
										</div>

										<div id="sg-disclaimer-container" class="col-md-3 col-sm-12">
											<?php if ( $htm ): ?>
											<div class="sg-disclaimer-title"><?php _e( 'How To Measure', AW_TEXTDOMAIN ) ?></div>
												<?php $html_str = explode( '_____' , $htm ); ?>
												<?php foreach ( $html_str as $str ): ?>
													<p><?php echo esc_attr( str_replace( '_', '', $str) ); ?></p>
												<?php endforeach ?>
											<?php endif ?>
										</div>

										<div id="sg-image-container" class="col-lg-2 col-md-3 col-sm-12">
											<?php if ( $img_link ) { ?>
												<img src="<?php echo esc_url($img_link); ?>">
											<?php } ?>
											
										</div>
									</div>
								</div>
							<?php endforeach ?>
						</div>
					</div>
				</div>

				<?php
			}
		}
	}

	// Register the admin page for promotion menu settings.
	function promotion_menu()
	{
		add_submenu_page('options-general.php', __('Promotion menu settings', AW_TEXTDOMAIN), __('Promotion menu settings', AW_TEXTDOMAIN), 'manage_options', 'aw-promotion-menu-settings', array($this, 'promotion_menu_setting_layout'));
	}

	function promotion_menu_setting_layout()
	{
		$options = get_option('aw_promotion_menu', array());
		$first_text = isset($options['first_text']) ? $options['first_text'] : null;
		$first_color = isset($options['first_color']) ? $options['first_color'] : null;
		$first_link = isset($options['first_link']) ? $options['first_link'] : null;

		$second_text = isset($options['second_text']) ? $options['second_text'] : null;
		$second_color = isset($options['second_color']) ? $options['second_color'] : null;
		$second_link = isset($options['second_link']) ? $options['second_link'] : null;

	?>
		<div class="wrap">
			<h2><?php echo get_admin_page_title(); ?></h2>
			<form method="post">
				<h2>Promotion menu settings</h2>
				<table class="form-table">
					<tbody>
						<tr>
							<th scope="row">First text</th>
							<td>
								<input type="text" size="30" name="aw_promotion_menu[first_text]" value="<?php echo $first_text; ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">First Color</th>
							<td>
								<input type="color" size="30" name="aw_promotion_menu[first_color]" value="<?php echo $first_color; ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">First Link</th>
							<td>
								<input type="text" size="30" name="aw_promotion_menu[first_link]" value="<?php echo $first_link; ?>">
							</td>
						</tr>

						<tr>
							<th scope="row">Second text</th>
							<td>
								<input type="text" size="30" name="aw_promotion_menu[second_text]" value="<?php echo $second_text; ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">Second Color</th>
							<td>
								<input type="color" size="30" name="aw_promotion_menu[second_color]" value="<?php echo $second_color; ?>">
							</td>
						</tr>
						<tr>
							<th scope="row">Second Link</th>
							<td>
								<input type="text" size="30" name="aw_promotion_menu[second_link]" value="<?php echo $second_link; ?>">
							</td>
						</tr>
					</tbody>
				</table>
				<button type="submit" class="button button-primary"><?php esc_attr_e('Save Changes', 'aw-custom-tmce-upload') ?></button>
			</form>
		</div>
<?php
	}

	function promption_settings_save()
	{
		if (isset($_POST['aw_promotion_menu'])) {
			update_option('aw_promotion_menu', $_POST['aw_promotion_menu']);
		}
	}
}
$GLOBALS['aw_unique_Menu'] = new AW_unique_Menu();
