<?php
global $product;
?>
<div class="container">
    <div class="dgs_sigma_product_single">
        <div class="dgs_single_products_warp">
            <div class="row">
                <div class="col-xl-4 col-lg-4 col-sm-12">
                    <div class="dgs_gallery_products_area">
                        <?php the_post_thumbnail('thumbnail'); ?>
                    </div>
                    <div class="dgs_single_product_button">
                        <ul>
                            <!--<li><a href="#"><i class="fal fa-random"></i></a></li>-->
                            <li><a href="#"><i class="fal fa-share"></i></a>
                                <div class="dgs_share_btn_more">
                                    <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo get_permalink(); ?>"><i
                                                class="fab fa-facebook"></i></a>
                                    <a href="https://telegram.me/share/url?url=<?php echo get_permalink(); ?>"><i
                                                class="fab fa-telegram"></i></a>
                                    <a href="https://twitter.com/intent/tweet?text=<?php echo get_permalink(); ?>"><i
                                                class="fab fa-twitter"></i></a>
                                    <a href="https://pinterest.com/pin/create/button/?url=<?php echo get_permalink(); ?>"><i
                                                class="fab fa-pinterest"></i></a>
                                </div>
                            </li>
                            <!--<li><a href="#"><i class="fal fa-chart-bar"></i></a></li> -->
                            <?php
                            if (!sigma_is_in_wishlist($post->ID)) {
                                ?>
                                <li><a class="sigma-add-to-wishlist" data-product-id="<?php the_ID(); ?>"><i
                                                class="fal fa-heart"></i></a></li>
                                <?php
                            } else {
                                ?>
                                <li><a href="<?php echo bloginfo('url'); ?>/wishlist" target="_blank"
                                       class="sigma-add-to-wishlist-added"
                                       data-product-id="<?php the_ID(); ?>"><span class="badge-tooltip-all"><?php _e('Get wishlist', 'sigma-theme'); ?></span><i
                                                class="fal fa-heart"></i></a></li>
                                <?php
                            }
                            ?>
                        </ul>
                    </div>
                    <?php
                    global $post, $product;
                    if ($product->is_on_sale() && $product->is_type('simple')) { ?>
                        <div class="dgs_products_offer_number">
                            <small><?php woocommerce_show_product_loop_sale_flash(); ?></small></div>
                    <?php } ?>
                </div>

                <div class="col-xl-5 col-lg-5 col-sm-12">
                    <div class="dgs_products_content">
                        <h1><?php the_title(); ?></h1>
                        <small><?php echo(get_post_meta(get_the_ID(), 'en_title_sigma', true)); ?></small>
                    </div>

                    <div class="dgs_single_products_description">
                        <p><?php echo __('Features of this product:', 'sigma-theme') ?></p>
                        <?php the_excerpt(); ?>
                    </div>

                    <div class="dgs_single_products_meta">
                        <ul>

                            <?php
                            $terms = get_the_terms(get_the_ID(), 'Brand');

                            if ($terms && !is_wp_error($terms)) :

                                $draught_links = array();

                                echo '<li> '. __('Brand:', 'sigma-theme') .' ';
                                foreach ($terms as $term) {
                                    $draught_links[] = $term->name;
                                    $draught_url[] = get_term_link($term->term_id);
                                }

                                $on_draught = join(" , ", $draught_links);
                                echo $on_draught;
                                echo '</li>';
                            endif; ?>


                            <li><?php _e('Category:', 'sigma-theme'); ?>
                                <?php
                                $terms = get_the_terms(get_the_ID(), 'product_cat');
                                $terms_count = count($terms);
                                foreach ($terms as $key => $term) {
                                    $sperator = $key !== ($terms_count - 1) ? '' : '';
                                    echo "<div class=''><a href='" . get_term_link($term->term_id) . "'>" . esc_html($term->name) . $sperator . "</a></div>";
                                }
                                ?>
                            </li>
                        </ul>
                        <div class="dgs_single_products_total_sell">
                            <?php
                            global $sigma;
                            if ($sigma['total_sale_sgm_active'] == 'block') {
                                ?>
                                <p><i class="fal fa-shield-check"></i>
                                    <?php echo(get_post_meta(get_the_ID(), 'total_sales', true)); ?><?php echo __('People have bought this product!', 'sigma-theme') ?>
                                </p>
                            <?php } ?>
                            <?php
                            global $sigma;
                            if ($sigma['gaurantee_time_active'] == 'block') {
                                ?>
                                <p class="redcolor"><i class="fal fa-truck-container"></i><?php global $sigma;
                                    echo $sigma['gaurantee_time_title']; ?></p>
                            <?php } ?>
                            <?php
                            $rating_count = $product->get_rating_count();
                            $review_count = $product->get_review_count();
                            $average = $product->get_average_rating();
                            echo '<p class="star-status-product"><i class="fal fa-star-half-alt"></i> '. __('This product', 'sigma-theme') .' ' . $average . ' '. __('Star from', 'sigma-theme') .' ' . $rating_count . ' '. __('Rating count', 'sigma-theme') .' ';
                            ?>
                        </div>
                    </div>
                </div>

                <div class="col-xl-3 col-lg-3 col-sm-12">
                    <div class="dgs_products_buybox">

                        <ul>
                            <?php
                            global $sigma;
                            if ($sigma['vendor_show_sgm'] == 'block') {
                                ?>
                                <li><i class="fal fa-store"></i><?php echo __('Seller:', 'sigma-theme') ?>
                                    <span><?php $user_author = get_the_author_meta('display_name');
                                        echo $user_author ?></span>
                                    <small><?php global $sigma;
                                        echo $sigma['vendor_sgm_subtitle']; ?></small>
                                </li>
                            <?php } ?>
                            <?php
                            global $sigma;
                            if ($sigma['stock_show_sgm'] == 'block') {
                                ?>
                                <li><i class="fal fa-check-square"></i><?php echo __('Inventory:', 'sigma-theme') ?>
                                    <?php
                                    global $product;
                                    if ($product->is_in_stock()) {
                                        echo '<span>' . __('In Stock', 'sigma-theme') . '</span><small>' ?><?php global $sigma;
                                        echo $sigma['stock_sgm_subtitle']; ?><?php echo '</small>';
                                    } else {
                                        if ($product->backorders_allowed()) {
                                            echo '<span class="dgs_red">' . __('Out of Stock', 'sigma-theme') . '</span><small>' ?><?php global $sigma;
                                            echo $sigma['out_stock_sgm_subtitle']; ?><?php echo '</small>';
                                        } else {
                                            echo '<span class="dgs_red">' . __('Out of Stock', 'sigma-theme') . '</span><small>' ?><?php global $sigma;
                                            echo $sigma['out_stock_sgm_subtitle']; ?><?php echo '</small>';
                                        }
                                    }
                                    ?>
                                </li>
                            <?php } ?>
                            <?php
                            global $sigma;
                            if ($sigma['guarantee_active'] == 'block') {
                                echo '<li><i class="fal fa-shield-check"></i>'; ?>
                                <?php global $sigma;
                                echo $sigma['guarantee_bold_title']; ?>
                                <?php echo '<span>' ?><?php global $sigma;
                                echo $sigma['guarantee_title']; ?><?php echo '</span><small>' ?><?php global $sigma;
                                echo $sigma['guarantee_subtitle']; ?><?php echo '</small></li>' ?>
                            <?php } ?>
                            <?php
                            global $sigma;
                            if ($sigma['delivery_active'] == 'block') {
                                echo '<li><i class="fal fa-shield-check"></i>'; ?>
                                <?php global $sigma;
                                echo $sigma['delivery_bold_title']; ?>
                                <?php echo '<span>' ?><?php global $sigma;
                                echo $sigma['delivery_title']; ?><?php echo '</span><small>' ?><?php global $sigma;
                                echo $sigma['delivery_subtitle']; ?><?php echo '</small></li>' ?>
                            <?php } ?>
                        </ul>
                        <div class="edc_special_price edc_single_price dgs_single_price dgs_signle_addcart">
                            <?php echo woocommerce_template_single_price();
                            if ('' === $product->get_price() || 0 == $product->get_price() && $sigma['free_products_checkout'] == 'disable') {
                                $downloads = $product->get_files();

                                foreach ($downloads as $key => $each_download) {
                                    echo '<button class="single_add_to_cart_button button alt freedl_sgm"><i class="fal fa-link"></i><a href="' . $each_download["file"] . '">' . $each_download["name"] . '</a></button>';
                                }
                            } else {
                                do_action('woocommerce_single_product_summary');
                            }
                            ?>
                        </div>
                        <div class="dgs_single_best_price">

                        </div>
                        <?php
                        global $sigma;
                        if ($sigma['country_send_active'] == 'block') {
                            ?>
                            <div class="dgs_ready_to_send">
                                <p><i class="fal fa-truck-couch"></i><?php global $sigma;
                                    echo $sigma['country_send_title']; ?>
                                </p>
                            </div>
                            <?php
                            global $sigma;
                            if ($sigma['badges_dgs_active'] == 'block') {
                                ?>
                                <div class="dgs_single_product_badge">
                                    <ul>
                                        <?php
                                        $id = get_the_ID();
                                        $medals = sigma_get_product_medals($id);
                                        if (false != $medals) {
                                            foreach ($medals as $medal) {
                                                ?>
                                                <li id="hexagon" class="badge_singel pink_badge"><img
                                                            src="<?php echo $medal['medal_pic'] ?>"
                                                            alt="<?php echo $medal['medal_name'] ?>"><span
                                                            class="badge-tooltip"><?php echo $medal['medal_name'] ?></span>
                                                </li>
                                                <?php
                                            }
                                        }
                                        ?>
                                    </ul>
                                </div>
                            <?php } ?>
                        <?php } ?>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>