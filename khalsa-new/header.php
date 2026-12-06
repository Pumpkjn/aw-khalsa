<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" <?php language_attributes(); ?>>

<head>
  <meta http-equiv="Content-Type" content="<?php bloginfo('html_type'); ?>; charset=<?php bloginfo('charset'); ?>" />
  <meta name="viewport" content="width=device-width, maximum-scale=1" />
  <link rel="profile" href="http://gmpg.org/xfn/11" />
  <link rel="pingback" href="<?php esc_url(bloginfo('pingback_url')); ?>" />
  <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
  <?php if (rigid_get_option('show_preloader')) : ?>
	<div class="preloader mask">
		<div class="loader">
			<div class="loader--dot"></div>
			<div class="loader--dot"></div>
			<div class="loader--dot"></div>
			<div class="loader--dot"></div>
<!-- 			<div class="loader--dot"></div>
			<div class="loader--dot"></div> -->
		</div>
	</div>
  <?php endif; ?>

  <?php if (rigid_get_option('add_to_cart_sound')) : ?>
	<audio id="cart_add_sound" controls preload="auto" hidden="hidden">
	  <source src="<?php echo get_template_directory_uri(); ?>/js/cart_add.wav" type="audio/wav">
	</audio>
  <?php endif; ?>

  <?php
  global $rigid_is_blank;

  // Set main menu as mobile if no mobile menu was set
  $mobile_menu_id  = 'primary';
  if (has_nav_menu('mobile')) {
	$mobile_menu_id = "mobile";
  }



  // Are search or cart enabled or is account page
  $rigid_is_search_or_cart_or_account = false;
  if (rigid_get_option('show_searchform') || (RIGID_IS_WOOCOMMERCE && rigid_get_option('show_shopping_cart')) || (RIGID_IS_WOOCOMMERCE && get_option('woocommerce_myaccount_page_id'))) {
	$rigid_is_search_or_cart_or_account = true;
  }

  $rigid_is_left_header = false;

  $rigid_general_layout = rigid_get_option('general_layout');
  $rigid_specific_layout = get_post_meta(get_queried_object_id(), 'rigid_layout', true);

  if ($rigid_general_layout == 'rigid_header_left' || $rigid_specific_layout == 'rigid_header_left') {
	$rigid_is_left_header = true;
  }

  $rigid_meta_show_pre_header = get_post_meta(get_queried_object_id(), 'rigid_top_header', true);
  if (!$rigid_meta_show_pre_header) {
	$rigid_meta_show_pre_header = 'default';
  }

  $rigid_featured_slider = get_post_meta(get_queried_object_id(), 'rigid_rev_slider', true);
  if (!$rigid_featured_slider) {
	$rigid_featured_slider = 'none';
  }

  $rigid_rev_slider_before_header = get_post_meta(get_queried_object_id(), 'rigid_rev_slider_before_header', true);
  if (!$rigid_rev_slider_before_header) {
	$rigid_rev_slider_before_header = 0;
  }
  ?>
  
	<?php if ( is_front_page() ): ?>
		<div id="cv-banner" class="cv-banner">
			<div class="cv-bn-content">
				<div class="noti">
					<h4>CHRISTMAS ORDER DEADLINE</h4>
					<p>Due to Royal Mail strikes, please place orders no later than Tuesday 13th December to ensure dispatch before Christmas.</p>
					<br>
					<h4>ONLINE ORDER DELAYS</h4>
					<p>DUE TO THE ONGOING POSTAL STRIKES USUAL DELIVERY TIMES NO LONGER APPLY. PLEASE PURCHASE INSTORE WHERE POSSIBLE OR ALLOW EXTRA TIME FOR ONLINE ORDERS TO ARRIVE.</p>
					<br>
					<h4>FESTIVE CLOSING TIMES</h4>
					<p>We will  be closing over the festive period.</p>
					<br>
					<h5>Bethnal Green Store</h5>
					<p>18th December to 27th December: Closed</p>
					<p>28th December: 10:30am to 4:00pm</p>
					<p>29th December to 1st January:   Usual Opening Hours</p>
					<p>2nd January:  11:00am to 4:00pm</p>
					<br>
					<h5>Crayford Store</h5>
					<p>18th December to 28th December: Closed</p>
					<p>29th December to 1st January:   Usual Opening Hours</p>
					<p>2nd January:  Usual Opening Hours</p>
					
				</div>
				<button type="button" id="cv-shopping" class="khalsa-home-btn btn btn-primary khalsa-cta-button">Continue shopping</button>
			</div>
		</div>

	<?php endif ?>

  <!-- MAIN WRAPPER -->
  <div id="container">
	<!-- If it is not a blank page template -->
	<?php if (!$rigid_is_blank) : ?>
	  <?php if (is_page() && $rigid_featured_slider != 'none' && function_exists('putRevSlider') && $rigid_rev_slider_before_header) : ?>
		<!-- FEATURED REVOLUTION SLIDER -->
		<div class="rigid-intro slideshow">
		  <div class="inner">
			<?php putRevSlider($rigid_featured_slider) ?>
		  </div>
		</div>
		<!-- END OF FEATURED REVOLUTION SLIDER -->
    <?php endif; ?>
    
	  <!-- HEADER -->
	  <div id="header">
      <!--- COOKIE POLICY --->
      <div id="cookie-policy-container" style="display: none">
        <div id="cookie-policy-text">
           <p>We use cookies to improve your experience on our site and to show you personalised advertising. To find out more, read our privacy policy and cookie policy.</p>
        </div>
        <div id="cookie-policy-accept">
          <button type="button" id="policy-accept">Okay!</button>
        </div>
      </div>


		<!--- PROMOTION SLIDER --->
		<?php
		  $promotion_options = get_option( 'aw_promotion_menu', array() );

		  $first_promo_color = isset( $promotion_options['first_color'] ) ? $promotion_options['first_color'] : 'black';
		  $first_promo_text = isset( $promotion_options['first_text'] ) ? $promotion_options['first_text'] : 'ABOUT US';
		  $first_promo_link = isset( $promotion_options['first_link'] ) ? $promotion_options['first_link'] : site_url() . '/about';

		  $second_promo_color = isset( $promotion_options['second_color'] ) ? $promotion_options['second_color'] : 'black';
		  $second_promo_text =  isset( $promotion_options['second_text'] ) ? $promotion_options['second_text'] : 'CONTACT US';
		  $second_promo_link = isset( $promotion_options['second_link'] ) ? $promotion_options['second_link'] : site_url() . '/contact';
		?>
		<div id="promotion-slider">
		  <a href="<?php echo esc_url( $first_promo_link ); ?>" class="promotion" style="background-color: <?php echo esc_attr( $first_promo_color) ?>;">
			<div class="promotion-text first-promo">
      <?php echo esc_attr( $first_promo_text ); ?>
      <!-- <div class="underline"></div> -->
			</div>
		  </a>
		  <div class="divider">
		  <?xml version="1.0" encoding="UTF-8"?>
			<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 50 50" width="35px" height="35px" preserveAspectRatio="xMidYMid meet" x="0" y="0" id="divider-svg">
			  <defs>
				  <style>
					.divider-bottom{fill: <?php echo $second_promo_color ?>;}
					.divider-top{fill:<?php echo $first_promo_color ?>;}
				  </style>
			  </defs>
			  <g id="divider-svg-group">
				  <g id="Layer_1-2">
					<polygon class="divider-top" points="50 0 0 50 0 0 50 0" />
					<polygon class="divider-bottom" points="0 50 50 0 50 50 0 50" />
					<line class="divider-line" x1="50" y1="0" x2="0" y2="50" />
				  </g>
			  </g>
			</svg>         
		  </div>
		  <a href="<?php echo esc_url( $second_promo_link ) ?>" class="promotion" style="background-color: <?php echo esc_attr( $second_promo_color ) ?>;">
			<div class="promotion-text second-promo">
      <?php echo esc_attr( $second_promo_text ) ?>
      <!-- <div class="underline"></div> -->
			</div>
		  </a>
		</div>
		<!--- NAV BAR --->
		<div class="inner main_menu_holder fixed">
		  <div class="modal-overlay"></div>
		  <?php
		  if (!$rigid_is_blank) {
			// Top mobile menu
			$rigid_top_nav_mobile_args = array(
			  'theme_location' => $mobile_menu_id,
			  'container' => 'div',
			  'container_class' => 'reveal-menu',
			  'container_id' => 'khalsa_menu_mobile',
			  'menu_id' => 'mobile-menu',
			  'items_wrap' => rigid_build_mobile_menu_items_wrap(),
			  'fallback_cb' => '',
			  'walker' => new RigidMobileMenuWalker()
			);
			wp_nav_menu($rigid_top_nav_mobile_args);
		  }

		  $rigid_theme_logo_img = rigid_get_option('theme_logo');
		  $rigid_transparent_theme_logo_img = rigid_get_option('transparent_theme_logo');
		  $rigid_mobile_logo_img = rigid_get_option('mobile_theme_logo');

		  // If there is no secondary logo add 'persistent_logo' class to the main logo
		  $rigid_persistent_logo_class = $rigid_transparent_theme_logo_img ? '' : 'persistent_logo';

		  if (!$rigid_theme_logo_img && !$rigid_transparent_theme_logo_img && (get_bloginfo('name') || get_bloginfo('description'))) {
			$rigid_is_text_logo = true;
		  } else {
			$rigid_is_text_logo = false;
		  }
		  ?>
		  <a class="mob-menu-toggle" href="#"><i class="fa fa-bars"></i></a>


		  <?php
		  // Top menu
		  $rigid_top_menu_container_class = 'menu-main-menu-container';
		  if (rigid_get_option('menu_accent_style')) {
			$rigid_top_menu_container_class .= ' ' . rigid_get_option('menu_accent_style');
		  }
		  // $rigid_top_nav_args = array(
		  //        'theme_location' => 'primary',
		  //        'container' => 'div',
		  //        'container_id' => 'main-menu',
		  //        'container_class' => $rigid_top_menu_container_class,
		  //        'menu_id' => 'main_nav',
		  //        'fallback_cb' => '',
		  //        'walker' => new RigidFrontWalker()
		  // );
		  // wp_nav_menu($rigid_top_nav_args);
		  // menu toogle
		  ?>
		  <div class="khalsa-menu-container nav-menu-item menu-main-menu-container rigid-strikethrough-accent">
			<a class="khalsa-menu-toggle reveal-menu-trigger" href="#" data-target="khalsa_menu_mobile">
				<div class="hamburger">
					<div class="bar bar-top"></div>
					<div class="bar bar-middle"></div>
					<div class="bar bar-bottom"></div>
				</div>
			</a>
		  </div>

		  <?php

		  // modify menu
            global $khalsa_svg;

		  $khalsal_top_menu = array(
			'theme_location' => 'sub-menu',
			'container' => 'div',
			'container_id' => 'main-menu',
			'container_class' => $rigid_top_menu_container_class,
			'menu_id' => 'main_nav',
			'fallback_cb' => '',
			'walker' => new RigidFrontWalker()
		  );
		  wp_nav_menu($khalsal_top_menu);


		  ?>
		  <div <?php if ($rigid_is_text_logo) echo 'class="rigid_text_logo"' ?> id="logo">
			<a href="<?php echo esc_url(rigid_wpml_get_home_url()); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home">
			  <?php

			  global $khalsa_svg;
			  // BIG LOGO
			  // if ($rigid_transparent_theme_logo_img) {
			  if ( wp_is_mobile() ) {
			  	 $khalsa_svg->print_big_logo( 'mobile' );
			  } else {
			  	 $khalsa_svg->print_big_logo();
			  }
			  // }
			  // SMALL LOGO
			  // if ($rigid_theme_logo_img) {
			  // echo wp_get_attachment_image($rigid_theme_logo_img, 'full', false, array('class' => 'mini-logo'));
			  $khalsa_svg->print_small_logo();
			  // }

			  // Mobile logo
			  // if ($rigid_mobile_logo_img) {
			  //   echo wp_get_attachment_image($rigid_mobile_logo_img, 'full', false, array('class' => 'rigid_mobile_logo'));
			  // }
			  ?>
			  <?php if ($rigid_is_text_logo) : ?>
				<span class="rigid-logo-title"><?php bloginfo('name') ?></span>
				<span class="rigid-logo-subtitle"><?php bloginfo('description') ?></span>
			  <?php endif; ?>
			</a>
		  </div>

		  <?php if ($rigid_is_search_or_cart_or_account) : ?>
			<div class="rigid-search-cart-holder">
			  <?php global $current_user; ?>
			  <?php $rigid_has_content_woocommerce_my_account = false; ?>

			  <?php if (isset($post->post_content) && has_shortcode($post->post_content, 'woocommerce_my_account')) : ?>
				<?php $rigid_has_content_woocommerce_my_account = true; ?>
			  <?php endif; ?>

			  <?php if (rigid_should_show_account_icon() && (is_user_logged_in() || (!is_user_logged_in() && !$rigid_has_content_woocommerce_my_account))) : ?>
				<?php wp_get_current_user(); ?>
				<?php
				$rigid_account_holder_classes = array();
				if (is_user_logged_in()) {
				  $rigid_account_holder_classes[] = 'rigid-user-is-logged';
				} else {
				  $rigid_account_holder_classes[] = 'rigid-user-not-logged';
        }
        
				?>

				<!-- Account and Cart Tab -->
				<?php if ( !is_cart() && !is_checkout() ): ?>
					<div id="rigid-account-holder" <?php if (count($rigid_account_holder_classes)) echo 'class="nav-menu-item khalsal-account-trigger nav-menu-item' . implode(' ', $rigid_account_holder_classes) . '"' ?>>

					  <?php if (RIGID_IS_WOOCOMMERCE && rigid_get_option('show_shopping_cart')) : ?>
							<?php
							$cart_count = WC()->cart->get_cart_contents_count(); 
						?>
						<span id="cart-module" class="site-header-cart <?php if ( $cart_count > 0 ) { echo 'has-items'; } ?>">
						  <a id="rigid_quick_cart_link" class="cart-contents reveal-menu-trigger" data-target="cart-menu" href="#" title="<?php esc_attr_e('View your shopping cart', 'rigid'); ?>">
							<span class="count"><?php echo $cart_count ?></span>
							<!-- <?php echo esc_url(wc_get_cart_url()); ?> -->
						  </a>
						</span>
				  <?php endif; ?>
				</div>
				<?php endif ?>
				<div id="rigid-account-holder" <?php if (count($rigid_account_holder_classes)) echo 'class="nav-menu-item khalsal-account-trigger ' . implode(' ', $rigid_account_holder_classes) . '"' ?>>
				  <a id="khalsa-account-link" data-panel="account-panel" data-target="my-account-menu" class="reveal-menu-trigger d-none d-md-inline-block" href="#" title="<?php esc_attr_e('My Account', 'rigid'); ?>">
            <span>My Account</span>
          </a>
          <a id="khalsa-account-link" data-panel="account-panel"  class="d-inline-block d-md-none" href="<?php echo esc_url(get_permalink(get_option('woocommerce_myaccount_page_id'))); ?>" title="<?php esc_attr_e('My Account', 'rigid'); ?>">
            <span class="nav-icon ">
              <?php 
              $khalsa_svg->print_account_svg(); ?>
            </span>
          </a>
				</div>
			  <?php endif; ?>

			  <!-- Help -->
				<div class="rigid-help-trigger nav-menu-item">
          <a href="#" title="<?php echo esc_attr__('Help', 'rigid') ?>" data-target="customer-care" class="reveal-menu-trigger d-none d-md-block">
          <span>Help</span>
          </a>
				</div>


			  <!-- Search -->
			  <?php if (rigid_get_option('show_searchform')) : ?>
				<div class="rigid-search-trigger nav-menu-item">
          <a href="#" title="<?php echo esc_attr__('Search', 'rigid') ?>" data-target="search-menu" class="reveal-menu-trigger d-none d-md-block">
          <span>Search</span>
        </a>
				</div>
			  <?php endif; ?>




			</div>
			<?php do_action('khalsa_nav_hook'); ?>
		  <?php endif; ?>
		</div>
	  </div>
	  <!-- END OF HEADER -->
	<?php endif; ?>

