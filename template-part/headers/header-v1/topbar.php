<div class="topbar_v3" style="background: #4f4f4f;" id="menu-for-fix">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">
                <div class="menubar_v3">
                    <nav id="menu">

                        <?php if (has_nav_menu('top-menu')): ?>

                            <?php
                            wp_nav_menu(array(
                                'menu' => 'Main Navigation',
                                'container_id' => 'sigma-topbar',
                                'theme_location' => 'top-menu',
                                'walker' => new CSS_Menu_Maker_Walker()
                            ));
                            ?>

                        <?php else: ?>

                            <div class="no-menu">
                                <a class="nav-link" href="<?php echo esc_url(admin_url('nav-menus.php')); ?>" target="_blank"><?php _e('No menu selected. Click to create.', 'sigma-theme'); ?></a>
                            </div>

                        <?php endif; ?>




                        <?php
                        if (is_home()) {

                        } else { ?>

                            <div class="search-screen-v3">

                                <a class="search_screen" href="#" data-toggle="modal" data-target="#search_screen"><i
                                            class="la la-search"></i></a>
                                <div class="modal fade bd-example-modal-lg" id="search_screen" tabindex="-1"
                                     role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
                                    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                                <h5 class="modal-title" id="exampleModalLongTitle"><?php _e('Advanced search', 'sigma-theme'); ?></h5>
                                            </div>
                                            <div class="modal-body">
                                                <form class="form__holder_v3" id="thf_ajax_search">
                                                    <div class="input_search row">
                                                        <ul class="row">
                                                            <li class="col-lg-5">
                                                                <div class="row h-100">
                                                                    <div class="col-sm-6 px-0">
                                                                        <select name="post_type" id="thf_type">
                                                                            <option value="" disabled hidden
                                                                                    selected><?php _e('Search type', 'sigma-theme'); ?></option>
                                                                            <option value="all"><?php _e('all', 'sigma-theme'); ?></option>
                                                                            <option value="post"><?php _e('Posts', 'sigma-theme'); ?></option>
                                                                            <option value="product"><?php _e('Products', 'sigma-theme'); ?></option>
                                                                        </select>
                                                                    </div>
                                                                    <div class="col-sm-6 px-0">
                                                                        <select name="cat" id="thf_cat">
                                                                            <option value="" disabled hidden
                                                                                    selected><?php _e('Select category', 'sigma-theme'); ?></option>
                                                                            <?php $cats = thf_get_cats(); ?>
                                                                            <?php foreach ($cats as $cat): ?>
                                                                                <option value="<?= $cat->cat_ID ?>"><?= $cat->name ?></option>
                                                                            <?php endforeach; ?>
                                                                        </select>
                                                                    </div>
                                                                </div>
                                                            </li>
                                                            <li class="col-lg-5 px-0">
                                                                <input type="search" value="" name="s" id="thf_input"
                                                                       placeholder="<?php _e('Search in sigmaplus', 'sigma-theme'); ?>" autocomplete="off" required>
                                                            </li>
                                                            <li class="col-lg-2">
                                                                <input type="button" class="search-submit-home" id="thf_btn"
                                                                       value="<?php _e('Search', 'sigma-theme'); ?>">
                                                            </li>
                                                        </ul>
                                                    </div>
                                                    <div id="thf_result" class="mt-4">
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        <?php } ?>


                    </nav>


                </div>


            </div>

            <div class="col-lg-3">
                <div class="socialbar_v3" style="display:<?php
                global $sigma; echo $sigma['heaader_v1_0012']; ?>">
                    <a style="display:<?php
                    echo $sigma['heaader_v1_0015']; ?>" target="_blank" href="<?php
                    echo $sigma['heaader_v1_043']; ?>"><i class="<?php
                        echo $sigma['heaader_v1_037']; ?>"></i></a>
                    <a style="display:<?php
                    echo $sigma['heaader_v1_0014']; ?>" target="_blank" href="<?php
                    echo $sigma['heaader_v1_046']; ?>"><i class="<?php
                        echo $sigma['heaader_v1_038']; ?>"></i></a>
                    <a style="display:<?php
                    echo $sigma['heaader_v1_0016']; ?>" target="_blank" href="<?php
                    echo $sigma['heaader_v1_044']; ?>"><i class="<?php
                        echo $sigma['heaader_v1_039']; ?>"></i></a>
                    <a style="display:<?php
                    echo $sigma['heaader_v1_0013']; ?>" target="_blank" href="<?php
                    echo $sigma['heaader_v1_042']; ?>"><i class="<?php
                        echo $sigma['heaader_v1_040']; ?>"></i></a>
                    <a style="display:<?php
                    echo $sigma['heaader_v1_0017']; ?>" target="_blank" href="<?php
                    echo $sigma['heaader_v1_045']; ?>"><i class="<?php
                        echo $sigma['heaader_v1_041']; ?>"></i></a>

                </div>
            </div>
        </div>
    </div>
</div>