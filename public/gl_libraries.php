<?php

/**
 * GL_Libraries is a class to save library with only CDN
 */
class GL_Libraries
{

  public function __construct()
  {
  }

  public function gl_libraries_wp_enqueue_scripts()
  {
    $wp_libraries = [
      "swiper-js" => "https://cdn.jsdelivr.net/npm/swiper@12.0.3/swiper-bundle.min.js"
    ];

    foreach($wp_libraries as $name_library => $wp_library) {
      wp_enqueue_script(
        "gl-$name_library",
        $wp_library,
        array(),
        time(),
        ['in_footer' => true]
      );
    }
  }
  public function gl_libraries_admin_enqueue_scripts()
  {
  }

  public function gl_libraries_wp_enqueue_styles()
  {
    $wp_libraries = [
      "swiper-css" => 'https://cdn.jsdelivr.net/npm/swiper@12/swiper-bundle.min.css'
    ];

    foreach($wp_libraries as $name_library => $wp_library) {
      wp_enqueue_style(
        "gl-$name_library",
        $wp_library,
        array(), 
        time(),
        'all'
      );
    }
  }

  public function gl_libraries_admin_enqueue_styles()
  {
  }

}