<?php
global $sigma;
if ($sigma['add_cart_mobile'] == 'enable') {
    global $product;
    if ($product->is_type('variable')) { ?>

        <div class="sgm_sticky_cart">
            <a href="#buybox_area"><i class="fal fa-shopping-bag"></i><?php echo __('Add To Cart', 'sigma-theme'); ?>
            </a>
        </div>

    <?php } else { ?>
        <div class="sgm_sticky_cart">
            <a href="<?php echo get_post_permalink(); ?>?add-to-cart=<?php echo the_ID(); ?>"><i
                        class="fal fa-shopping-bag"></i><?php echo __('Add To Cart', 'sigma-theme'); ?></a>
        </div>
    <?php }
} ?>