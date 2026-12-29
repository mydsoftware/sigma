<div class="footer-sgm-main">
    <?php
    global $sigma;
    $obj_id = get_queried_object_id();
    $footer_value = ___get_term_meta_text($obj_id, '__term_footer_id');


    if ($footer_value && $footer_value != 'none') {
        if ($footer_value && $footer_value != 'null') {

            if (is_front_page() || is_page())
                get_template_part('template-part/footers/footer-v1');

            elseif (is_tax() || is_archive() || is_tag() || is_search()) {
                if (!$footer_value || $footer_value == 'null')
                    get_template_part('template-part/footers/footer-v1');
                else
                    if (class_exists("\\Elementor\\Plugin")) {


                        $pluginElementor = \Elementor\Plugin::instance();
                        $contentElementor = $pluginElementor->frontend->get_builder_content($footer_value);
                        echo $contentElementor;

                    }
            } elseif (is_single()) {

                if (class_exists("\\Elementor\\Plugin")) {

                    $pluginElementor = \Elementor\Plugin::instance();
                    $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_footer_all_pages']);
                    echo $contentElementor;

                }

            }
        } elseif ($sigma['def_footer_all_pages_activator'] == "enable" && $sigma['def_footer_all_pages']) {
            if (class_exists("\\Elementor\\Plugin")) {
                $pluginElementor = \Elementor\Plugin::instance();
                $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_footer_all_pages']);
                echo $contentElementor;

            } else
                get_template_part('template-part/footers/footer-v1');

        } else
            get_template_part('template-part/footers/footer-v1');

    } else {
        if ($footer_value != 'none') {
            if (is_shop()) {
                $shop_page = get_option('woocommerce_shop_page_id');

                $shop_defualt_footer = get_post_meta($shop_page, 'sigma_footer_section', true)['default_footer'];

                if ($shop_defualt_footer != 'no_footer' && $shop_defualt_footer != 'sigma_default_layout') {

                    if (class_exists("\\Elementor\\Plugin")) {
                        $pluginElementor = \Elementor\Plugin::instance();
                        $contentElementor = $pluginElementor->frontend->get_builder_content($shop_defualt_footer);
                        echo $contentElementor;

                    }
                } else
                    if ($shop_defualt_footer == 'sigma_default_layout')
                        if ($sigma['def_footer_all_pages_activator'] == "enable" && $sigma['def_footer_all_pages']) {
                            $pluginElementor = \Elementor\Plugin::instance();
                            $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_footer_all_pages']);
                            echo $contentElementor;

                        } else
                            get_template_part('template-part/footers/footer-v1');


            } else
                if ($sigma['def_footer_all_pages_activator'] == "enable" && $sigma['def_footer_all_pages']) {
                    if (class_exists("\\Elementor\\Plugin")) {
                        $pluginElementor = \Elementor\Plugin::instance();
                        $contentElementor = $pluginElementor->frontend->get_builder_content($sigma['def_footer_all_pages']);
                        echo $contentElementor;

                    } else
                        get_template_part('template-part/footers/footer-v1');

                } else
                    get_template_part('template-part/footers/footer-v1');
        }
    }

    ?>
</div>