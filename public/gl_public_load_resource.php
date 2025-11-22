<?php

class GL_Public_Load_Resource
{

  public function gl_public_wp_enqueue_scripts()
  {
    $js_archive = glob(GL_PUBLIC . '/js/*.js');

    foreach ($js_archive as $js) {
      $name = explode('.j', basename($js))[0];
      $url = GL_PUBLIC_URI . "/js/$name.js";

      wp_enqueue_script("gl-$name", $url, [], time(), ['in_footer' => true]);
    }
  }
  
  public function gl_public_wp_enqueue_styles()
  {
  }

}