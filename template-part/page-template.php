<?php while (have_posts()) : the_post(); ?>

<div class="content-single page-single">
    <div class="container">
        <div class="breadcrumb_post">
            <?php
            $args = array(
                'delimiter' => ' <i></i> ',
                'home' => __('home', 'sigma-theme'));
            woocommerce_breadcrumb($args); ?>
        </div>

        <div class="postholder pageholder">
            <h1 class="entry-title"><?php the_title(); ?></h1>
            <?php the_content(); ?>
        </div>
    </div>
</div>

<?php endwhile; ?>