<?php

//Aktivera meny
add_action("init", "register_my_menus");

function register_my_menus() {
  register_nav_menus(
    array(
      "main-menu" => __("Main menu")
    )
  );
}

//Aktivera utvald bild 
add_theme_support("post-thumbnails");