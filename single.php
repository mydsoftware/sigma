<?php
if (have_posts()): setPostViews(get_the_ID());
SigmaCore\SigmaTemplateBuilder\SigmaTemplateBuilder::GetInstance()->RenderSingular();
endif;
get_template_part($sigma['cart_style'] );
get_template_part($sigma['social_style'] );