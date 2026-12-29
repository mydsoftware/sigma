<div class="logobar-v1" id="for_fixed_v1_logo">
    <div class="container">
        <div class="row">
            <div class="col-lg-2">
                <a href="<?php bloginfo('url'); ?>">
                        <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/logo.png">
                </a>
            </div>

            <div class="col-lg-6">
                <?php get_template_part('template-part/searchform-v1'); ?>
            </div>

            <div class="col-lg-4 userbar-v1">

                <?php if (is_user_logged_in()) { ?>

                    <div class="panel-top-v2">

                        <div class="row top-panel-v2">

                            <div class="col-lg-9 user-top-right">

                                <ul class="nav navbar-nav">
                                    <li class="dropdown">
                                        <a href="javascript:void(0);"
                                           class="dropdown-toggle" data-toggle="dropdown" role="button"
                                           aria-haspopup="true" aria-expanded="false"><i class="fal fa-user"></i>

                                            <?php $current_user = wp_get_current_user();
                                            echo '' . $current_user->display_name . ''; ?>


                                            <?php
                                            if (class_exists('WooWallet')) {
                                                echo ' '. _e('Wallet balance:', 'sigma-theme') .' ' . woo_wallet()->wallet->get_wallet_balance(get_current_user_id());
                                            } else {

                                            }
                                            ?>

                                            <span class="caret"></span>
                                        </a>
                                        <ul class="dropdown-menu-3">
                                            <?php wp_nav_menu(array('theme_location' => 'users-top-menu')); ?>
                                        </ul>
                                    </li>
                                </ul>

                            </div>


                            <div class="col-lg-3 user-top-left">
                                <a href="<?php echo wp_logout_url(home_url()); ?>"><?php _e('Log out', 'sigma-theme'); ?></a>
                            </div>
                        </div>
                    </div>

                <?php } else { ?>
                <div class="nologin-btn">
                    <a href="<?php echo get_permalink( wc_get_page_id( 'myaccount' ) ); ?>" target="_blank" class="login-v1">
                    <i class="fal fa-users" aria-hidden="true"></i>
                        <?php _e('Login', 'sigma-theme'); ?>
                    </a>
                        
                    <a href="<?php echo get_permalink( wc_get_page_id( 'myaccount' ) ); ?>/register" target="_blank" class="reg-v1">
                        <i class="fal fa-user" aria-hidden="true"></i>
                        <?php _e('Register', 'sigma-theme'); ?>
                    </a>
                    
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</div>