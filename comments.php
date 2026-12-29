<div class="clear"></div>

<div id="commentsarea">
    <h4><i class="fa fa-comment"></i> <?php __('users comments', 'sigma-theme'); ?> </h4>
    <?php if (post_password_required()) : ?>
    <p class="nopassword"> <?php _('you need to enter your password for this post.', 'sigma-theme'); ?></p>
</div>
<?php return;
endif; ?>
<?php if (get_option('comment_registration') && !is_user_logged_in()) : ?>
    <ol class="commentlist posts"><?php wp_list_comments(array('callback' => 'comment_loop_cd')); ?></ol>
    <p class="nopassword posts"><?php _('Sorry! You have to', 'sigma-theme'); ?> <a id="show_login" href="#"><?php _(' log in first!', 'sigma-theme'); ?></a>
    </p>
    </div>
    <?php return; endif; ?>
<?php if (have_comments()) : ?>

<?php elseif (!comments_open() && !is_page() && post_type_supports(get_post_type(), 'comments')) : ?>
    <p class="nocomments"><?php _('you don\'t have permission to write a comment!', 'sigma-theme'); ?></p>
<?php endif; ?>

<?php if (have_comments()) : ?>

<ol class="commentlist posts"><?php wp_list_comments(array('callback' => 'comment_loop_cd')); ?></ol>


<?php endif; ?>


<?php if (get_comment_pages_count() > 1 && get_option('page_comments')) : ?>
    <nav id="comment-nav-above">
    <?php
    		if ( get_comment_pages_count() > 1 && get_option( 'page_comments' ) ) :
    			echo '<nav class="woocommerce-pagination">';
    			paginate_comments_links(
    				apply_filters(
    				'woocommerce_comment_pagination_args',
    				array(
                    		'prev_text'    => '<i class="fa fa-angle-double-right" aria-hidden="true"></i>',
                    		'next_text'    => '<i class="fa fa-angle-double-left" aria-hidden="true"></i>',
    					'type'      => 'list',
    				)
    				)
    			);
    			echo '</nav>';
    		endif;
    		?>
    </nav>
<?php endif; ?>

<?php comment_form(); ?>
<div class="clear"></div>
</div>
<div class="clear"></div>