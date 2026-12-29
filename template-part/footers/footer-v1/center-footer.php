<div class="centet-footer">
    <div class="container">
        <div class="row">
            <div class="newslatter-footer col-lg-6 col-sm-6">

                <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('footer-col1')) : else : ?><?php endif; ?>

                <div class="footer-mn">
                    <?php if (has_nav_menu('footer-menu')): ?>
                        <?php wp_nav_menu(array('theme_location' => 'footer-menu')); ?>
                    <?php else: ?>

                        <div class="no-menu">
                            <a class="nav-link" href="<?php echo esc_url(admin_url('nav-menus.php')); ?>"
                               target="_blank"><?php _e('No menu selected. Click to create.', 'sigma-theme'); ?></a>
                        </div>

                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-2 col-6 footer-menu col-sm-3">
                <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('footer-col2')) : else : ?><?php endif; ?>
            </div>
            <div class="col-lg-2 col-6 footer-menu col-sm-3">
                <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('footer-col3')) : else : ?><?php endif; ?>
            </div>
            <div class="col-lg-2 footer-app nopadding">
                <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('footer-col4')) : else : ?><?php endif; ?>
            </div>
        </div>
    </div>
</div>