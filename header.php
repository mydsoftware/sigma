<html <?php language_attributes(); ?> class="<?php global $sigma; echo $sigma['dark_version']; ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, maximum-scale=1.0, user-scalable=no">
    <meta name="author" content="hamkarwp">
    <meta charset="utf-8">
    <?php wp_head(); ?>
    <style><?php echo $sigma['custom_css']; ?></style>
    <?php get_template_part('template-part/style'); ?>
</head>

<body <?php body_class('class-name'); ?>>
<div id="sigma-fast-load">
    <div class="sigma-fast-load-close"></div>
    <div class="sigma-fast-load-content"></div>
</div>
<?php if ($sigma['page_loader'] == 'inherit') { ?>
<div style="background:<?php echo $sigma['page_loader_bg']['background-color']; ?>" id="load" class="spinner-loader">
    <i class="<?php echo $sigma['page_loader_style']; ?>" style="color:<?php echo $sigma['page_loader_icon']; ?>"></i>
    <?php
    if ($sigma['page_custom_loader'] == 'disable') {
        echo '<div class="load-wrap"></div>';
    } else {
        echo '<div class="load-wrap-custom">';
        if ($sigma['page_custom_loader_imga']['url'] != '') { ?>
            <img src="<?php echo $sigma['page_custom_loader_imga']['url']; ?>">
        <?php } else { ?>
            <img alt="" src="<?php bloginfo('template_directory'); ?>/assets/img/favicon-sigma.png">
        <?php }
        echo '</div>';
    }
    ?>
</div>
<?php } ?>