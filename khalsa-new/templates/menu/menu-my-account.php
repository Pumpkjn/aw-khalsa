<?php if ( is_user_logged_in() ): ?>
    <div class="container-fluid">
        <div class="row col-md-2 offset-md-1">
            <ul>
<!--             <li>
                <span class="rigid-header-user-data">
                    <?php echo get_avatar($current_user->ID, 60); ?>
                    <small><?php echo esc_html($current_user->display_name); ?></small>
                </span>
            </li> -->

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
        </div>
    </div>
<?php else: ?>
    <div class="my-account-container">
        <div class="my-account-menu">
            <div class="login">
                <h5>My Account</h5>
                <div class="row mt-3">
                    <div class="col-12">
                    <p>Create an account or log in to view your orders, return or adjust your personal information</p>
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
<?php endif ?>


