<?php global $sigma; if ($sigma['show_box_dl'] == 'inherit') { ?>

    <div class="post-sidebar">
        
        <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/download.png">
        <span class="title-dlbox"><?php echo $sigma['box_dl_title']; ?></span>
        <div class="license">
            <?php global $sigma;
            echo $sigma['box_dl_content']; ?>
        </div>

        <div class="dl_server1">
            <?php $mid_var = get_post_meta($post->ID, 'dl_server1', true);
            if (isset($mid_var) && !empty($mid_var)) : ?>            
            <div class="dl_server1">
                <a href="<?php echo get_post_meta($post->ID, 'dl_server1', true); ?>" target="_blank" class="dl_server1">
                    <?php _e('Download with direct link (server one)', 'sigma-theme'); ?>
                </a>
            </div>
            <?php endif; ?>
        </div>


        <div class="dl_server2">
            <?php $mid_var = get_post_meta($post->ID, 'dl_server2', true);
            if (isset($mid_var) && !empty($mid_var)) : ?>
                <div class="dl_server2">
                    <a href="<?php echo get_post_meta($post->ID, 'dl_server2', true); ?>" target="_blank" class="dl_server2">
                    <?php _e('Download with direct link (server two)', 'sigma-theme'); ?>
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <div class="siteurl">
            <?php $mid_var = get_post_meta($post->ID, 'siteurl', true);
            if (isset($mid_var) && !empty($mid_var)) : ?>
                <div class="siteurl">
                    <a href="<?php echo get_post_meta($post->ID, 'siteurl', true); ?>" target="_blank" class="siteurl">
                    <?php _e('Login to the Creator site', 'sigma-theme'); ?>    
                    </a>
                </div>
            <?php endif; ?>
        </div>

        <?php if ($sigma['show_box_pass'] == 'inherit') { ?>
        <div class="password_file">
            <?php $mid_var = get_post_meta($post->ID, 'password_file', true);
            if (isset($mid_var) && !empty($mid_var)) : ?>
                <div class="password_file2">
                    <i class="fa fa-lock"></i>
                    <span class="cpassword_file"><?php _e('File password', 'sigma-theme'); ?><?php echo get_post_meta($post->ID, 'password_file', true); ?>
                    </span>
                </div>
            <?php endif; ?>
        </div>
        <?php } ?>
        
        <?php if ($sigma['show_box_meta'] == 'inherit') { ?>
        <div class="info-box-dt">
		    <span class="date">
		        <i class="fa fa-file-o"></i>
		        <p><?php _e('File size', 'sigma-theme'); ?></p>
		        <strong>
		            <?php echo get_post_meta($post->ID, 'size', true); ?>
                    <?php $mid_var = get_post_meta($post->ID, 'size', true);
                    if (isset($mid_var) && !empty($mid_var)) : ?>
                    <?php endif; ?>
                </strong>
            </span>
        
        <span class="date">
            <i class="fa fa-file"></i>
		    <p><?php _e('File type', 'sigma-theme'); ?></p>
            <strong>
                <?php echo get_post_meta($post->ID, 'type', true); ?>
                <?php $mid_var = get_post_meta($post->ID, 'type', true);
                if (isset($mid_var) && !empty($mid_var)) : ?>
                <?php endif; ?>
            </strong>
        </span>
        </div>
        
        <?php } ?>        
        
    </div>
    
<?php } ?>


<div class="short_url_post">
    <span class="short-link"><i class="fa fa-link"></i><?php _e('Short url:', 'sigma-theme'); ?></span>
    <input type="text" class="ulink" value="<?php bloginfo('url'); ?>/?p=<?php the_ID(); ?>" id="myInput">
    <i class="fal fa-file copy" onclick="myFunction()" aria-hidden="true"></i>
</div>

<?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('left-sidebar')) : else : ?><?php endif; ?>


<?php if ($sigma['side_ads'] == 'inherit') { ?>

<div class="ads_sidebar">
    <a href="<?php echo $sigma['ads_side_link']; ?>" target="<?php echo $sigma['ads_side_target']; ?>">
        <?php 
        if ($sigma['ads_side_banner']['url'] != '') { ?>
            <img src="<?php echo $sigma['ads_side_banner']['url']; ?>">
        <?php } else { ?>
            <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/ads300-1.png">
        <?php } ?>
    </a>
</div>

<?php } ?>

<div id="permissions" class="owl-carousel owl-theme enamad">

    <?php if (function_exists('dynamic_sidebar') && dynamic_sidebar('permissions-sidebar')) : else : ?><?php endif; ?>

</div>