<div class="megamenu" id="for_fixed_v1">
    <div class="container">
        <div class="row">
            <div class="col-lg-9">

                <?php
                $menuLocations = get_nav_menu_locations();
                $menuID = $menuLocations['header-menu'];
                $primary_menus = json_decode(json_encode(wp_get_nav_menu_items($menuID)), true);
                ?>

                <nav class="navbar navbar-expand-lg navbar-dark">
                    <?php if (has_nav_menu('header-menu')): ?>
                        <div class="collapse navbar-collapse" id="rt">
                            <ul class="navbar-nav mr-auto">
                                <?php foreach ($primary_menus

                                               as $menu) { ?>
                                    <?php if ($menu["menu_item_parent"] == 0) { ?>
                                        <?php if (!has_child($menu["ID"], $primary_menus)) { ?>
                                            <li class="nav-item">
                                                <a class="nav-link" href="<?= $menu["url"]; ?>"
                                                ><?= $menu["title"]; ?></a>
                                            </li>
                                        <?php } else { ?>
                                            <?php if (get_number_grandchild($menu["ID"], $primary_menus) < 2) { ?>
                                                <li class="nav-item dropdown" style="position: relative;"><i
                                                            class="fa fa-chevron-down"></i>
                                                    <a class="nav-link dropdown-toggle" href="<?= $menu["url"]; ?>"
                                                       role="button"
                                                       data-toggle="dropdown" aria-haspopup="true"
                                                       aria-expanded="false">
                                                        <?= $menu["title"]; ?>
                                                    </a>
                                                    <ul class="dropdown-menu animate slideIn"
                                                        style="position: absolute;">
                                                        <?php $childs = get_childs($menu["ID"], $primary_menus); ?>
                                                        <?php foreach ($childs as $child) { ?>
                                                            <?php if (has_child($child["ID"], $primary_menus)) { ?>
                                                                <li class="dropdown-submenu">
                                                                    <a class="dropdown-item"
                                                                       href="<?= $child["url"]; ?>"
                                                                    ><?= $child["title"]; ?> <span
                                                                                class="fa fa-chevron-left"
                                                                                style="margin-left: 0.2rem;"></span></a>
                                                                    <?php $sub_menu_items = get_childs($child["ID"], $primary_menus); ?>
                                                                    <ul class="dropdown-menu animate slideIn">
                                                                        <?php foreach ($sub_menu_items as $sub_menu_item) { ?>
                                                                            <li><a class="dropdown-item"
                                                                                   href="<?= $sub_menu_item["url"]; ?>"
                                                                                ><?= $sub_menu_item["title"]; ?></a>
                                                                            </li>
                                                                        <?php } ?>
                                                                    </ul>
                                                                </li>
                                                            <?php } else { ?>
                                                                <li><a class="dropdown-item"
                                                                       href="<?= $child["url"]; ?>"
                                                                    ><?= $child["title"]; ?></a></li>
                                                            <?php } ?>

                                                        <?php } ?>
                                                    </ul>
                                                </li>
                                            <?php } else { ?>
                                                <li class="nav-item dropdown"><i class="fa fa-chevron-down"></i>
                                                    <a class="nav-link dropdown-toggle" href="<?= $menu["url"]; ?>"
                                                       role="button"
                                                       data-toggle="dropdown"
                                                       aria-haspopup="true" aria-expanded="false">
                                                        <?= $menu["title"]; ?>
                                                    </a>
                                                    <div class="dropdown-menu mega_sigma animate slideIn"
                                                         style="width: 1140px !important;">
                                                        <div class="container">
                                                            <div class="row" style="padding-top: 0.8em;">
                                                                <?php $mega_menu_categories = get_childs($menu["ID"], $primary_menus); ?>
                                                                <?php foreach ($mega_menu_categories
                                                                               as $mega_menu_category) { ?>
                                                                    <div class="col-md-3">
                                                                        <h6 class="category_menu"
                                                                        ><?= $mega_menu_category["title"]; ?>
                                                                        </h6>
                                                                        <!--
                                                                        <div class="dropdown-divider"
                                                                             style="color: #ccc;width: 70%;"></div>
                                                                        -->
                                                                        <?php if (has_child($mega_menu_category["ID"], $primary_menus)) { ?>
                                                                            <!--
                                                                            <div class="dropdown-divider"
                                                                                 style="color: #ccc;width: 70%;"></div>
                                                                            -->
                                                                            <?php $mega_menu_items = get_childs($mega_menu_category["ID"], $primary_menus) ?>
                                                                            <ul class="nav flex-column">
                                                                                <?php foreach ($mega_menu_items as $mega_menu_item) { ?>
                                                                                    <li class="nav-item">
                                                                                        <a class="nav-link "
                                                                                           href="<?= $mega_menu_item["url"]; ?>"><?= $mega_menu_item["title"]; ?></a>
                                                                                    </li>
                                                                                <?php } ?>
                                                                            </ul>
                                                                        <?php } ?>
                                                                    </div>

                                                                <?php } ?>
                                                            </div>
                                                        </div>

                                                    </div>
                                                </li>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                <?php } ?>
                            </ul>
                        </div>
                    <?php else: ?>

                        <div class="no-menu">
                            <a class="nav-link" href="<?php echo esc_url(admin_url('nav-menus.php')); ?>"
                               target="_blank">هیچ منویی برای منوی اصلی انتخاب نشده است ، برای ایجاد کلیک کنید!</a>
                        </div>

                    <?php endif; ?>
                </nav>

            </div>

            <div class="col-lg-3 socialbar-v1">
                <a target="_blank" href="<?php global $sigma;
                echo $sigma['heaader_v1_043']; ?>"><i class="<?php global $sigma;
                    echo $sigma['heaader_v1_037']; ?> fb"></i></a>
                    
                <a target="_blank" href="<?php global $sigma;
                echo $sigma['heaader_v1_046']; ?>"><i class="<?php global $sigma;
                    echo $sigma['heaader_v1_038']; ?> in"></i></a>
                    
                <a target="_blank" href="<?php global $sigma;
                echo $sigma['heaader_v1_044']; ?>"><i class="<?php global $sigma;
                    echo $sigma['heaader_v1_039']; ?> tl"></i></a>
                    
                <a target="_blank" href="<?php global $sigma;
                echo $sigma['heaader_v1_042']; ?>"><i class="<?php global $sigma;
                    echo $sigma['heaader_v1_040']; ?> yt"></i></a>
                    
                <a target="_blank" href="<?php global $sigma;
                echo $sigma['heaader_v1_045']; ?>"><i class="<?php global $sigma;
                    echo $sigma['heaader_v1_041']; ?> tw"></i></a>

            </div>
        </div>
    </div>

</div>