<?php
global $sigma;
$obj_id = get_queried_object_id();
$header_value = ___get_term_meta_text($obj_id, '__term_header_id');

if ($header_value && $header_value != 'none') {

    if ($header_value && $header_value != 'null') {
        if (is_front_page() || is_page())
            get_template_part('template-part/headers/header-v1');

        elseif (is_tax() || is_archive() || is_tag() || is_product_category() || is_search()) {
            if (!$header_value || $header_value == 'null')
                get_template_part('template-part/headers/header-v1');
            else
                if (class_exists("\\Elementor\\Plugin")) {


                    $pluginElementor = \Elementor\Plugin::instance();
                    $contentElementor = $pluginElementor->frontend->get_builder_content($header_value);
                    echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

                }
        } elseif (is_single()) {

            if (class_exists("\\Elementor\\Plugin")) {

                $pluginElementor = \Elementor\Plugin::instance();
                $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_header_all_pages']);
                echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

            }

        }
    } elseif ($sigma['def_header_all_pages_activator'] == "enable" && $sigma['def_header_all_pages']) {

        if (class_exists("\\Elementor\\Plugin")) {

            $pluginElementor = \Elementor\Plugin::instance();
            $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_header_all_pages']);
            echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

        } else
            get_template_part('template-part/headers/header-v1');


    } else
        get_template_part('template-part/headers/header-v1');


} else
    if ($header_value != 'none') {
        if (is_shop()) {
            $shop_page = get_option('woocommerce_shop_page_id');

            $shop_defualt_header = get_post_meta($shop_page, 'sigma_header_section', true)['default_header'];

            if ($shop_defualt_header != 'no_header' && $shop_defualt_header != 'sigma_default_layout') {

                if (class_exists("\\Elementor\\Plugin")) {
                    $pluginElementor = \Elementor\Plugin::instance();
                    $contentElementor = $pluginElementor->frontend->get_builder_content($shop_defualt_header);
                    echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

                }
            } else
                if ($shop_defualt_header == 'sigma_default_layout')
                    if ($sigma['def_header_all_pages_activator'] == "enable" && $sigma['def_header_all_pages']) {
                        $pluginElementor = \Elementor\Plugin::instance();
                        $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_header_all_pages']);
                        echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

                    } else
                        get_template_part('template-part/headers/header-v1');


        } else
            if ($sigma['def_header_all_pages_activator'] == "enable" && $sigma['def_header_all_pages']) {
                if (class_exists("\\Elementor\\Plugin")) {
                    $pluginElementor = \Elementor\Plugin::instance();
                    $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_header_all_pages']);
                    echo '<div class="sgm_header_element">' . $contentElementor . '</div>';;

                } else
                    get_template_part('template-part/headers/header-v1');

            } else
                get_template_part('template-part/headers/header-v1');
    }