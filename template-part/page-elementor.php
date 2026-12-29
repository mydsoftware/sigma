<?php while (have_posts()) : the_post(); ?>
    <div class="content-single page-single">
        <?php the_content(); ?>
    </div>
<?php endwhile; ?>
