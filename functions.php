<?php

//Aktivera meny
add_action("init", "register_my_menus");

function register_my_menus() {
  register_nav_menus(
    array(
      "main-menu" => __("Main menu"),
      "secondary-menu" => __("Secondary menu"),
    )
  );
}

//Aktivera utvald bild 
add_theme_support("post-thumbnails");

// Aktivera widgets
function mytheme_widgets_init() {
    register_sidebar( array(
        'name'          => 'Sidfot Widget',
        'id'            => 'sidfot-widget',
        'before_widget' => '<div class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ) );
}
add_action( 'widgets_init', 'mytheme_widgets_init' );