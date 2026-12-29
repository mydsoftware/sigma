<?php
?>
<div class="top-footer">
    <div><a id="back2Top" title="<?php _e('Back to top', 'sigma-theme'); ?>"
            href="#top"><i class="fa fa-chevron-up"></i></a></div>

    <div class="container">
        <div class="row">

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer05.png">
                <p><?php echo do_shortcode("[product_count]"); ?></p>
                <span><?php _e('Product for sale', 'sigma-theme'); ?></span>
            </div>

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer04.png">
                <p><?php echo do_shortcode("[user_count]"); ?></p>
                <span><?php _e('Active users', 'sigma-theme'); ?></span>
            </div>

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer02.png">
                <p><?php echo do_shortcode("[total_posts]"); ?></p>
                <span><?php _e('Published posts', 'sigma-theme'); ?></span>
            </div>

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer06.png">
                <p><?php $comments_count = wp_count_comments();
                    echo $comments_count->approved . ""; ?></p>
                <span><?php _e('Totall comment', 'sigma-theme'); ?></span>
            </div>

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer01.png">
                <p style="font-size:18px;"><?php _e('598,000', 'sigma-theme'); ?></p>
                <span><?php _e('Totall earning', 'sigma-theme'); ?></span>
            </div>

            <div class="col-lg-2 footer_v2_counter col-sm-4 col-4">
                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/footer03.png">
                <p><?php _e('999', 'sigma-theme'); ?></p>
                <span><?php _e('Totall support ticket', 'sigma-theme'); ?></span>
            </div>

        </div>
    </div>
</div>