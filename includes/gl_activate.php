<?php

require_once GL_PUBLIC . "/gl_public.php";
require_once GL_ADMIN . "/gl_admin.php";

class GL_Activate
{

  public function __construct()
  {
    new GL_Public();
    new GL_Admin();
  }

  public function run()
  {
    $loader = GL_Loader::get_instance();
    // echo '<pre>';
    // var_dump($loader);
    // echo '</pre>';

    // wp_die();
    $loader->run();
  }
}