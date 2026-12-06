<?php
if (!class_exists('RigidMobileMenuWalker')) {
	class RigidMobileMenuWalker extends Walker_Nav_Menu
	{

		public function start_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
		{
			// If is mega menu description item, don't show it in the mobile menu
			if (!get_post_meta($item->ID, '_rigid-menu-item-is_description', true)) {
				parent::start_el($output, $item, $depth, $args, $id);
			}
		}

		public function end_el(&$output, $item, $depth = 0, $args = array(), $id = 0)
		{
			// If is mega menu description item, don't show it in the mobile menu
			if (!get_post_meta($item->ID, '_rigid-menu-item-is_description', true)) {
				parent::end_el($output, $item, $depth, $args, $id);
			}
		}
	}
}

// menu cart link

if (!function_exists('rigid_cart_link')) {
	function rigid_cart_link()
	{
		if (is_cart()) {
			$class = 'current-menu-item';
		} else {
			$class = '';
		}
?>
		<li class="<?php echo sanitize_html_class($class); ?>">
			<a id="rigid-quick-cart-link" data-panel="cart-panel" class="cart-contents reveal-menu-trigger" data-target="cart-menu" href="#">
				<span class="count">
					<?php echo WC()->cart->get_cart_contents_count(); ?>
				</span>
				<!-- <?php echo esc_url(wc_get_cart_url()); ?>" title="<?php esc_attr_e('View your shopping cart', 'rigid'); ?> -->
			</a>
		</li>
	<?php
	}
}

// menu


if (!function_exists('rigid_build_mobile_menu_items_wrap')) {
	function rigid_build_mobile_menu_items_wrap()
	{
		global $post, $aw_template;
		ob_start();
		$current_user = wp_get_current_user();
	?>
		<div class="reveal-menu-inner top-menu-wrapper text-left ">
			<div id="rigid_mobile_menu_tab">
				<div id="main-menu-flex-container">
					<div class="link-panel header-padding desktop-only">
						<ul id="%1$s" class="%2$s desktop-only">%3$s</ul>
						<div class="menu-search-block  mt-3 mobile-only">
							<Label id="search-label">Search</Label>
							<a id="mobile-search-action" href="javascript:void(0)"></a>
							<div class="input-container">
								<!-- <input type="search" placeholder="What are you looking for" id="search-bar"> -->
							</div>
							<!-- <div id="mobile-search-holder"></div> -->
						</div>
						<div id="ctblk-hide" class="contact-block  mt-3">
							<!-- TURN THIS BLOCK INTO A "CONTACT" CLASS AND ADD SOCIAL MEDIA -->
                            <a href="<?php echo site_url() ?>/contact/">Email us</a><br>
							020 7729 3286<br>
						</div>
						<div class="media-block  mt-3">
						 <div class="rigid-social">
							 <ul>
								<li><a title="Follow on Facebook" class="facebook" target="_blank" href="http://facebook.com"><i class="fa fa-facebook"></i></a></li>
								<li><a title="Follow on Twitter" class="twitter" target="_blank" href="http://twitter.com"><i class="fa fa-twitter"></i></a></li>
								<li><a title="Follow on Instagram" class="instegram" target="_blank" href="http://instagram.com"><i class="fa fa-instagram"></i></a></li>
								<li><a title="Follow on Pinterest" class="pinterest" target="_blank" href="http://pinterest.com"><i class="fa fa-pinterest"></i></a></li>
							</ul>
						</div>
						</div>
					</div>
					<div class="link-panel header-padding mobile-only">
						<div class="back-arrow-container" id="link-panel-back-trigger"  style="display: none">
							<div class="back-arrow">
								<svg version="1.1" 
								xmlns="http://www.w3.org/2000/svg" 
								xmlns:xlink="http://www.w3.org/1999/xlink" 
								x="0px" y="0px" 
								style="width:100;height:100%"
								viewBox="0 0 17.8 17.7" 
								style="enable-background:new 0 0 17.8 17.7;" 
								xml:space="preserve">
									<g>
										<g>
											<line class="back-arrow-line" x1="17.8" y1="8.8" x2="1.1" y2="8.8" />
										</g>
										<polyline class="back-arrow-line" points="9.2,17.3 0.7,8.8 9.2,0.4 	" />
									</g>
								</svg>
							</div>

						</div>
						<ul id="%1$s" class="%2$s mobile-only">%3$s</ul>
						<!--  
							SHOULD YOU WANT TO PUSH THE CONTACT BLOCK DOWN:
						 <div class="spacer"></div> 
						-->
						<div class="menu-search-block  mt-3 mobile-only">
							<Label id="search-label">Search</Label>
							<a id="mobile-search-action" href="javascript:void(0)"></a>
							<div class="input-container">
								<input type="search" placeholder="What are you looking for" id="search-bar">
							</div>
							<div id="mobile-search-holder"></div>
						</div>
						<div id="ctblk-hide" class="contact-block  mt-3">
							<!-- INSERT THAT CONTACT CLASS HERE -->
							Email us<br>
							020 7729 3286<br>
						</div>
						<div class="media-block  mt-3">
							<div class="rigid-social">
								<ul>
									<li><a title="Follow on Facebook" class="facebook" target="_blank" href="http://facebook.com"><i class="fa fa-facebook"></i></a></li>
									<li><a title="Follow on Twitter" class="twitter" target="_blank" href="http://twitter.com"><i class="fa fa-twitter"></i></a></li>
									<li><a title="Follow on Instagram" class="instegram" target="_blank" href="http://instagram.com"><i class="fa fa-instagram"></i></a></li>
									<li><a title="Follow on Pinterest" class="pinterest" target="_blank" href="http://pinterest.com"><i class="fa fa-pinterest"></i></a></li>
								</ul>
							</div>
						</div>
					</div>
					<div class="content-panel header-padding">
						<?php $aw_template->aw_menu_template(); ?>
					</div>
				</div>
			</div>
		</div>

<?php
		return ob_get_clean();
	}
}
