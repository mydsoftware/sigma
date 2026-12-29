<?php get_template_part('template-part/headers/header-v1/topbar');
get_template_part('template-part/headers/header-v1/headbar');
get_template_part('template-part/headers/header-v1/menubar');
global $sigma;
get_template_part($sigma['cart_style'] );
get_template_part($sigma['social_style'] );