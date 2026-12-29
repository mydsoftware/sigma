<style>
<?php global $sigma; ?>
.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button {background-image: linear-gradient(90deg,<?php echo  $sigma['woo_bg_btn']['from']; ?>,<?php echo  $sigma['woo_bg_btn']['to']; ?>); color:<?php  echo $sigma['woo_color_btn']; ?> !important;font-size: <?php echo $sigma['woo_size_btn'];?>}
.woocommerce form input {color:<?php  echo $sigma['woo_input_color']; ?>;font-size: <?php echo $sigma['woo_input_size'];?>!important}
.woocommerce form label {color:<?php  echo $sigma['woo_label_color']; ?> !important;font-size: <?php echo $sigma['woo_label_size'];?>!important}
.sgm_products_single_warp p, .edc_products_single_content p, .dgs_sigma_product_single .woocommerce-Tabs-panel p, .dgs_single_products_tabs p {font-size:<?php  echo $sigma['single_product_des_font_size']; ?>;}
.dark-sigma .dgs_sigma_product_single table.shop_attributes td, .dark-sigma .more_content_area table.shop_attributes td, .dark-sigma .dgs_sigma_product_single table.shop_attributes th, .dark-sigma .more_content_area table.shop_attributes th, .dark-sigma .dgs_sigma_product_single table.shop_attributes th, .dark-sigma .more_content_area table.shop_attributes th { background: #293241; }	
.navbar .dropdown .dropdown-menu li a,.nav-primary ul.nav>li>a,.menu-panel-v1 ul li a,.top__user__profile_d5 ul.dropdown-menu-3,li{font-family:<?php  echo $sigma['lists_font']; ?>!important}
.course_edc_lists_single ul li span , a,h1, h2, h3, h4, h5, h6, input, textarea, pre {font-family:<?php  echo $sigma['head_font']; ?>;}
body {overflow-x: hidden;font-family:<?php  echo $sigma['body_font']; ?>!important;background:<?php  echo  $sigma['body_back']['background-color']; ?>;}
.z { border: 8px solid <?php  echo $sigma['page_loader_icon']; ?>;border-right: 12px solid transparent;}
.priceholder,.readmore { display: <?php  echo $sigma['show_price']; ?>; }
.load-wrap {background: url(<?php echo get_template_directory_uri(); ?>/assets/img/loading/Preloader<?php  echo $sigma['page_loader_style']; ?>.gif) !important; }
.one .heading {color:<?php  echo $sigma['popup_color_title']; ?>;}
section.one p , .one input[type="email"]::placeholder {color:<?php  echo $sigma['popup_color_subtitle']; ?>;}
.poparea {display: <?php  echo $sigma['popup_options_active']; ?> !important;}
.one input[type="email"] {border-bottom: 3px solid <?php  echo $sigma['popup_color_border']; ?>;} .one .btn {background:<?php  echo $sigma['popup_color']['background-color']; ?>}
.mm-menu a, .mm-menu a:active, .mm-menu a:hover, .mm-menu a:link, .mm-menu a:visited {color:<?php  echo $sigma['mobilemenu_iteme']; ?> !important;}
.mm-panel:not(.mm-hidden),.mm-navbar,.mm-menu_offcanvas.mm-menu_opened {background-image: linear-gradient(45deg,<?php  echo  $sigma['mobilemenu_bg']['from']; ?>,<?php  echo  $sigma['mobilemenu_bg']['to']; ?>)}
@media only screen and (max-width: 576px) { .menu_fixed_v1_logo , .menu_fixed_v2_logo , .fixed_menu_v3 ,.menu_fixed_v1 , .menu_fixed_v2 { display: none; }.cartfix-light , cartfix {display: <?php  echo $sigma['cart_active_mobile']; ?> !important;}.socialfix-light , .socialfix {display: <?php  echo $sigma['socials_box_mobile']; ?> !important;} .poparea {display: <?php  echo $sigma['popup_options_active_mobile']; ?> !important;}}
@media screen and (max-width: 970px) and (min-width: 577px) { .menu_fixed_v1_logo ,.menu_fixed_v2_logo , .fixed_menu_v3 ,.menu_fixed_v1 , .menu_fixed_v2 { display: none; }.cartfix-light , cartfix{display: <?php  echo $sigma['cart_active_mobile']; ?> !important;} .socialfix-light , .socialfix{display: <?php  echo $sigma['socials_box_mobile']; ?> !important;}.poparea {display: <?php  echo $sigma['popup_options_active_mobile']; ?> !important;}}

<?php if(is_singular('product')) { ?>
.fss_single_product_sidebar_meta_alone span ,
.fss_single_tab_area .edc_share_meta_single a ,
.fss_short_url_single_products a ,
.fss_add_to_wishlist a ,
.fss_single_sales_counter i,
.fss_single_price_holder i ,
.fss_single_price_holder p.price span span,
.fss_single_price_holder p.price ins span span,
.fss_single_sales_div span ,
.fss_single_sales_div .sgm_free_product_label ,
.fss_single_products_small_meta_alone span b ,
.fss_signle_product_tabs .dgs_seller_name h2 ,
.fss_single_cart_area h1 {
    color: <?php echo $sigma['single_product_color1_v4']; ?>;
}
.freedl_sgm,
.fss_single_products_tags ul li a,
.fss_seller_tab_content .dgs_seller_meta i ,
.fss_signle_product_tabs .tab_title_bar h2:after ,
.fss_related_products .tab_title_bar h2:after ,
.fss_signle_product_tabs .edc_single_comments_lists.border_line_left h3:after,
.fss_signle_product_tabs .edc_comments_number_total a,
.fss_signle_product_tabs input#submit ,
.fss_signle_product_tabs .edc_single_comments_lists.border_line_left .reply a ,
.fss_card_products_price ,
.fss_card_products_seller i ,
.fss_card_products_buy a ,
.fss_single_products_btn_buy a ,
.fss_single_products_short_url i.copy ,
.fss_single_products_tabs_inline a.active ,
.fss_single_products_btn_meta .single_add_to_cart_button, .fss_single_products_btn_buy a ,
.fss_single_products_btn_buy_sidebar a , 
.fss_single_products_btn_buy a , 
.fss_single_products_notes ul li:after {
    background: <?php echo $sigma['single_product_color1_v4']; ?> !important;
}
.fss_single_cart_area {
    border-bottom: 4px solid <?php echo $sigma['single_product_color1_v4']; ?> !important;    
}
.edc_special_price p span,
.dgs_single_products_total_sell p i,
#buybox_area p ins bdi,
.dgs_products_buybox ul li span ,
.dgs_products_content small ,
.dgs_single_products_meta ul li:last-child:before , 
.dgs_single_products_meta ul li:first-child:before {
    color: <?php echo $sigma['single_product_color1_v2']; ?>;
}
.freedl_sgm,
.dgs_products_buybox button.single_add_to_cart_button.button.alt ,
.dgs_single_products_report a i ,
.dgs_products_offer_number ,
.dgs_products_buybox button.single_add_to_cart_button.button.alt ,
.dgs_ready_to_send p i ,
.dgs_single_products_tabs_inline a.active, .dgs_single_products_tabs_inline a:hover ,
.tab_title_bar h2:after ,
.dgs_single_products_tags ul li a,
.woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button {
  background: <?php echo $sigma['single_product_color1_v2']; ?> !important;  
}
.fss_single_products_btn_demo a.dgs-en-demo {
  background: <?php echo $sigma['single_product_demo_en_v4']; ?>;  
}
.fss_single_products_btn_demo a {
  background: <?php echo $sigma['single_product_color2_v2']; ?>;  
}
.dgs_single_products_description ul li:after ,
.dgs_single_products_total_sell p i {
  color: <?php echo $sigma['single_product_color2_v2']; ?>;  
}
<?php } 

if ( is_product() ){ ?>
@media only screen and (max-width: 576px) {
a.cart-sigma {
    bottom: 35px;
}    
span.cart-counter {
    bottom: 72px;
}
}

<?php } ?>    


.title-post h2 a {
    color: <?php echo $sigma['tite_loop_color_v1']; ?>;
}
.post-meta p {
    color: <?php echo $sigma['des_loop_color_v1']; ?>;
}
.cat-post a , .cat-post {
    color: <?php echo $sigma['cat_loop_color_v1']; ?>;
}
a.more-post {
    color: <?php echo $sigma['btn_loop_color_v1']; ?>;
}
.card__post__hv2 h2 a {
    color: <?php echo $sigma['tite_loop_color_v2']; ?>;
}
.card__post__hv2 p {
    color: <?php echo $sigma['des_loop_color_v2']; ?>;
}
.card__post__hv2__meta , span.comment__nummber a {
    color: <?php echo $sigma['cat_loop_color_v2']; ?>;
}
a.readmore {
    color: <?php echo $sigma['btn_loop_color_v2']; ?>;
}
.last_blog_index_warp h3 , .last_blog_index_warp h3 a {
    color: <?php echo $sigma['tite_loop_color_v3']; ?>;
}
.last_blog_index_warp p {
    color: <?php echo $sigma['author_loop_color_v3']; ?>;
}
.archive-sigma .last_blog_edc_meta li span , .archive-sigma .last_blog_edc_meta li span a {
    color: <?php echo $sigma['meta_loop_color_v3']; ?>;
}
.archive-sigma .last_blog_edc_meta li i  {
    color: <?php echo $sigma['meta_icon_loop_color_v3']; ?>;
}
.archive-sigma .last_blog_edc_tags a  {
    background: <?php  echo  $sigma['cat_loop_bg_v3']['background-color']; ?> ;
    color: <?php echo $sigma['cat_loop_color_v3']; ?>;
}
.archive-sigma .fss_last_blog_box h3 {
    color: <?php echo $sigma['tite_loop_color_v4']; ?>;
}
.archive-sigma .fss_last_blog_box p {
    color: <?php echo $sigma['des_loop_color_v4']; ?>;
}
.archive-sigma .fss_last_blog_meta p , .fss_last_blog_meta p a {
    color: <?php echo $sigma['meta_loop_color_v4']; ?>;
}
.archive-sigma .fss_last_blog_meta i  {
    color: <?php echo $sigma['meta_icon_loop_color_v4']; ?>;
}
.archive-sigma .fss_last_blog_more a {
    background: <?php  echo  $sigma['btn_loop_bg_v4']['background-color']; ?> ;
    color: <?php echo $sigma['btn_loop_color_v4']; ?>;
}
.archive-sigma .fss_last_blog_date {
    color: <?php echo $sigma['date_loop_color_v4']; ?>;
}
.dark-sigma .sgm_header_element {
    background-color: transparent;
    -webkit-box-shadow: 0 0 10px 0 #252525;
    box-shadow: 0 0 10px 0 #252525;
    background-image: linear-gradient(-45deg, #ff9b18, #ff9b18)!important;  
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma {
    background-color: transparent !important;
    background-image: linear-gradient(-45deg, #313c4e, #313c4e)!important;    
    -webkit-transition: all .3s ease;
    -moz-transition: all .3s ease;
    -o-transition: all .3s ease ;
    transition: all .3s ease ;
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma .edc_newsletter_footer form , .dark-sigma .dgs_footer_cols.dgs_footer_newslatter , .dark-sigma card , .dark-sigma nav  , .dark-sigma section , .dark-sigma h6 , .dark-sigma h5 , .dark-sigma h4 , .dark-sigma h3 , .dark-sigma h2 , .dark-sigma h1 ,  .dark-sigma p ,  .dark-sigma ul li ,  .dark-sigma li ,  .dark-sigma ul ,  .dark-sigma span ,  .dark-sigma small ,  .dark-sigma strong ,  .dark-sigma b {
    color: #bbbbbb !important;    
    background-color: transparent !important;
    border-color: transparent !important;
    box-shadow: 0 1px 1px transparent !important;;
    background-image: linear-gradient(-45deg, #283142, #283142)!important;    
}
.dark-sigma div , .sigma-dark .elementor-widget-container {
    background-image: linear-gradient(-45deg, #283142, #283142)!important;      
    color: #bbbbbb;
    background-color: transparent !important;
    border-color: transparent !important;
    box-shadow: 0 1px 1px transparent !important;;
}

.dark-sigma .post-sidebar ,
.dark-sigma .post-sidebar div , 
.dark-sigma .post-sidebar span ,
.dark-sigma .post-sidebar h1 ,
.dark-sigma .post-sidebar h2 ,
.dark-sigma .post-sidebar h3 ,
.dark-sigma .post-sidebar h4 ,
.dark-sigma .post-sidebar h5 ,
.dark-sigma .post-sidebar h6 ,
.dark-sigma .post-sidebar span ,
.dark-sigma .post-sidebar small ,
.dark-sigma .post-sidebar p ,
.dark-sigma .post-sidebar b ,
.dark-sigma .post-sidebar strong ,
.dark-sigma .post-sidebar ul ,
.dark-sigma .post-sidebar li ,
.dark-sigma .post-sidebar nav ,
.dark-sigma .post-sidebar section,
.dark-sigma .short_url_post ,
.dark-sigma .short_url_post div , 
.dark-sigma .short_url_post span ,
.dark-sigma .short_url_post h1 ,
.dark-sigma .short_url_post h2 ,
.dark-sigma .short_url_post h3 ,
.dark-sigma .short_url_post h4 ,
.dark-sigma .short_url_post h5 ,
.dark-sigma .short_url_post h6 ,
.dark-sigma .short_url_post small ,
.dark-sigma .short_url_post p ,
.dark-sigma .short_url_post b ,
.dark-sigma .short_url_post strong ,
.dark-sigma .short_url_post ul ,
.dark-sigma .short_url_post li ,
.dark-sigma .short_url_post nav ,
.dark-sigma .short_url_post section,
.dark-sigma .breadcrumb_post ,
.dark-sigma .breadcrumb_post div , 
.dark-sigma .breadcrumb_post span ,
.dark-sigma .breadcrumb_post h1 ,
.dark-sigma .breadcrumb_post h2 ,
.dark-sigma .breadcrumb_post h3 ,
.dark-sigma .breadcrumb_post h4 ,
.dark-sigma .breadcrumb_post h5 ,
.dark-sigma .breadcrumb_post h6 ,
.dark-sigma .breadcrumb_post small ,
.dark-sigma .breadcrumb_post p ,
.dark-sigma .breadcrumb_post b ,
.dark-sigma .breadcrumb_post strong ,
.dark-sigma .breadcrumb_post ul ,
.dark-sigma .breadcrumb_post li ,
.dark-sigma .breadcrumb_post nav ,
.dark-sigma .breadcrumb_post section,
.dark-sigma .left-sidebar ,
.dark-sigma .left-sidebar div , 
.dark-sigma .left-sidebar span ,
.dark-sigma .left-sidebar h1 ,
.dark-sigma .left-sidebar h2 ,
.dark-sigma .left-sidebar h3 ,
.dark-sigma .left-sidebar h4 ,
.dark-sigma .left-sidebar h5 ,
.dark-sigma .left-sidebar h6 ,
.dark-sigma .left-sidebar small ,
.dark-sigma .left-sidebar p ,
.dark-sigma .left-sidebar b ,
.dark-sigma .left-sidebar strong ,
.dark-sigma .left-sidebar ul ,
.dark-sigma .left-sidebar li ,
.dark-sigma .left-sidebar nav ,
.dark-sigma .left-sidebar section
.dark-sigma footer ,
.dark-sigma footer div , 
.dark-sigma footer span ,
.dark-sigma footer h1 ,
.dark-sigma footer h2 ,
.dark-sigma footer h3 ,
.dark-sigma footer h4 ,
.dark-sigma footer h5 ,
.dark-sigma footer h6 ,
.dark-sigma footer small ,
.dark-sigma footer p ,
.dark-sigma footer b ,
.dark-sigma footer strong ,
.dark-sigma footer ul ,
.dark-sigma footer li ,
.dark-sigma footer nav ,
.dark-sigma footer section,
.dark-sigma .darkeble ,
.dark-sigma .darkeble div , 
.dark-sigma .darkeble span ,
.dark-sigma .darkeble h1 ,
.dark-sigma .darkeble h2 ,
.dark-sigma .darkeble h3 ,
.dark-sigma .darkeble h4 ,
.dark-sigma .darkeble h5 ,
.dark-sigma .darkeble h6 ,
.dark-sigma .darkeble small ,
.dark-sigma .darkeble p ,
.dark-sigma .darkeble b ,
.dark-sigma .darkeble strong ,
.dark-sigma .darkeble ul ,
.dark-sigma .darkeble li ,
.dark-sigma .darkeble card ,
.dark-sigma .darkeble nav ,
.dark-sigma .darkeble section , 
.dark-sigma .price__holder span,
.dark-sigma .elementor-widget-wp-widget-woocommerce_product_categories h5 , .dark-sigma .elementor-widget-wp-widget-woocommerce_product_categories ul li , .dark-sigma .elementor-widget-wp-widget-woocommerce_product_categories ul , .dark-sigma .elementor-widget-wp-widget-nav_menu h5 ,  .dark-sigma .elementor-widget-wp-widget-nav_menu ul ,  .dark-sigma .elementor-widget-wp-widget-nav_menu ul li , .dark-sigma .elementor-widget-wp-widget-tag_cloud h5 , .dark-sigma .elementor-widget-wp-widget-tag_cloud ul , .dark-sigma .elementor-widget-wp-widget-tag_cloud div ,  .dark-sigma .elementor-widget-wp-widget-tag_cloud ul li ,  .dark-sigma .elementor-widget-wp-widget-woocommerce_product_search h5 ,  .dark-sigma .elementor-widget-wp-widget-woocommerce_product_search form , .dark-sigma .elementor-widget-wp-widget-search h5 , .dark-sigma .elementor-widget-wp-widget-recent-posts h5 , .dark-sigma .elementor-widget-wp-widget-recent-comments h5 , .dark-sigma .elementor-widget-wp-widget-categories h5 
{
    background-color: #313c4e !important;
    color: #bbbbbb !important;
    border-color: #313c4e !important;
    background-image: linear-gradient(-45deg, #313c4e, #313c4e)!important;   
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma #hexagon i:before {
    color: #fff;
}
.dark-sigma form.form__holder_v3  , .dark-sigma .fss_site_slide_seo form , .dark-sigma .load-item-content span , .dark-sigma .input_search ul , .dark-sigma input::placeholder, .dark-sigma select , .dark-sigma .footer_apps_lists ul li a , .dark-sigma .copyright_style_01 , .dark-sigma .ol.commentlist.posts li , .dark-sigma ol.commentlist.posts li div , .dark-sigma ol.commentlist.posts li span , .dark-sigma ol.commentlist.posts li h1 , .dark-sigma ol.commentlist.posts li h2 , .dark-sigma ol.commentlist.posts li h3 , .dark-sigma ol.commentlist.posts li h4 , .dark-sigma ol.commentlist.posts li h5 , .dark-sigma ol.commentlist.posts li h6 , .dark-sigma ol.commentlist.posts li span , .dark-sigma ol.commentlist.posts li small , .dark-sigma ol.commentlist.posts li p , .dark-sigma ol.commentlist.posts li b , .dark-sigma ol.commentlist.posts li strong , .dark-sigma ol.commentlist.posts li ul , .dark-sigma ol.commentlist.posts li li , .dark-sigma ol.commentlist.posts li nav , .dark-sigma ol.commentlist.posts li section , .dark-sigma ol.commentlist.posts li , .dark-sigma input , .dark-sigma textarea , .dark-sigma .post-meta {
    background-color:#44506b !important;
    border-color: transparent !important;
    box-shadow: 0 1px 1px transparent !important;; 
    color: #bbbbbb !important;
    background-image: linear-gradient(-45deg, #43516b, #43516b)!important;    
}
.dark-sigma select {
    border-radius:0;     
}
.dark-sigma span.cart-counter-light , .dark-sigma .dgs_cart_shop span , .dark-sigma .designer_footer_edc a i , .dark-sigma .top-panel-v2 , .dark-sigma .top-panel-v2 div , .dark-sigma .top-panel-v2 div a , .dark-sigma .top-panel-v2 div a i , .dark-sigma .simga-mini-cart-container .mini-cart-header ul a , .dark-sigma .dgs_sign_in_top , .dark-sigma .dgs_sign_in_top i , .dark-sigma .readmore a , .dark-sigma .readmore a i , .dark-sigma .more__posts__e6 a , .dark-sigma .elementor-button a , .dark-sigma .elementor-button span , .dark-sigma .elementor-button , .dark-sigma .last_blog_edc_tags a , .dark-sigma .edc_button_single ul li a , .dark-sigma .edc_button_single ul li a i,  .dark-sigma .get_products_page_color a , .dark-sigma .get_products_page_color a i , .dark-sigma .fss_last_blog_more a , .dark-sigma .price-table__ribbon-inner , .dark-sigma  .table__price a , .dark-sigma input.search-submit-home , .dark-sigma p.woocommerce-mini-cart__buttons.buttons a , .dark-sigma a.more-post i , .dark-sigma a.more-post , .dark-sigma .fas_best_seller_go_store a i , .dark-sigma .fas_best_seller_go_store a , .dark-sigma .fss_countdown_past p , .dark-sigma .fss_specials_products_button a , .dark-sigma .fss_specials_products_button a i  , .dark-sigma .fss_card_products_buy a , .dark-sigma button , .dark-sigma button i , .dark-sigma button span {
    background-color: transparent !important;
    background: #ff9b18 !important;
    color:#ffffff !important;
    border-color: transparent !important;
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma .fss_single_off_discount span.onsale , .dark-sigma .fss_single_off_discount  {
    background: #ff9b18 !important;
    color: #fff;
}
.dark-sigma .price span ,.dark-sigma .price p , .dark-sigma i , .dark-sigma .edc_n_student_big b{
    color: #ff9b18 !important;
    background: transparent !important;    
    border-color: transparent !important;
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma .fss_single_products_btn_meta a {
    background: #ff9b18 !important;
    color: #fff !important;
    text-align: center !important;
}
.dark-sigma .fss_site_slide_seo .input_search ul {
    border-radius: 100px;
    padding: 4px 6px;
}
.dark-sigma .fss_single_products_badges ul li .badge-tooltip {
    color: #fff !important;
}
.dark-sigma .woo-go-wishlist , .dark-sigma .dgs_Wishlist_shop span , .dark-sigma span.cart-counter {
    background: #ff9b18 !important;
    color:#fff !important;
}
.dark-sigma .post__expect__v3__elementor hr , .dark-sigma ul.post-categories , .dark-sigma .last_blog_photo i ,  .dark-sigma .last_blog_photo , .dark-sigma .last_blog_bg_over {
    color: #c1c1c1 !important;
    background-color: transparent !important;
    border:none !important;
    background-image: none  !important;
    background: none  !important;
    position: relative;
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma .last_blog_edc_avatar {
    border-radius: 100px;    
}
.dark-sigma .dgs_user_name ,.dark-sigma .dgs_panel_active , .dark-sigma .dgs_user_avatar , .dark-sigma .sigma-wc-add-to-cart , .dark-sigma .dgs_specials_prodcust_nav:after , .dark-sigma a {
    color: #c1c1c1 !important;
    background-color: transparent !important;
    border:none !important;
    background-image: none  !important;
    background: none  !important;
    box-shadow: 0 1px 1px transparent !important;; 
}
.dark-sigma img {
    filter: <?php echo $sigma['dark_version_img_filter']; ?>;
}
.dark-sigma .fss_site_slide_seo form#thf_ajax_search {
    background-color: transparent !important;
    background-image: linear-gradient(-45deg, #293142, #293142)!important;
}
.darl-sigma .slider-main-sigma .owl-dots , .dark-sigma div#wpadminbar ul , .dark-sigma div#wpadminbar  ul li , .dark-sigma div#wpadminbar span , .dark-sigma .special_bookmark.single_bookmark , .dark-sigma .flip-box-back {
    background-image: none  !important;
    background-color: transparent !important;
}
.dark-sigma .last_blog_bg_over { position: unset !IMPORTANT; }

</style>