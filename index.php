<?php
if (!defined('ABSPATH')) exit;
get_header(); 

get_template_part('template-part/headers/head');

get_template_part('template-part/content/home/homepage');

get_template_part('template-part/footers/footer');
get_footer();