<?php
global $sigma;
if ($sigma['popup_options_active'] == 'block') {
    ?><?php if (sgm_show_popup_newsletter()): ?>
        <div class="poparea">
            <div class="email-popup-con sigma-popup">
                <section class="container-newletter">
                    <section class="one">
                        <button id="sgm_btn_close_popup_newsletter" type="button" class="close" data-dismiss="modal"
                                aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                        <div class="logo">
                            <?php 
                            if ($sigma['icon_popup']['url'] != '') { ?>
                                <img src="<?php echo $sigma['icon_popup']['url']; ?>">
                            <?php } else { ?>
                                <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/newslatter.svg">
                            <?php } ?>
                        </div>
                        <h2 class="heading">
                            <?php 
                            echo $sigma['title_popup']; ?>
                        </h2>
                        <p> <?php 
                            echo $sigma['subtitle_popup']; ?>
                        </p>
                        <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('popup-newsletter')) : else : ?>
                        <?php endif; ?>
                    </section>
                </section>
            </div>
        </div>
    <?php endif; ?>
<?php } ?>