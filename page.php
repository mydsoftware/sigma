<?php
$current_url = (isset($_SERVER['HTTPS']) ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
$dashboard_url = get_permalink(get_option('woocommerce_myaccount_page_id'));
$custom_endpoint = $dashboard_url == $current_url;

if (is_wc_endpoint_url('lost-password')) {
    get_template_part('dashboard/last-password-woo');
} else if (is_account_page() && $custom_endpoint) {
    get_template_part('dashboard/my-account');
} else if (is_account_page() && !$custom_endpoint && !is_user_logged_in()) {
    get_template_part('dashboard/my-account');
} else if (is_account_page() && !$custom_endpoint) {
    get_template_part('dashboard/panel');
} else if (is_page()) {
    SigmaCore\SigmaTemplateBuilder\SigmaTemplateBuilder::GetInstance()->RenderSingular();
    get_template_part($sigma['cart_style']);
    get_template_part($sigma['social_style']);
}