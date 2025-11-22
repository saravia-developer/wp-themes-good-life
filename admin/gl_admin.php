<?php

require_once GL_INCLUDES . "/gl_loader.php";
require_once GL_ADMIN . "/gl_cpts.php";
require_once GL_ADMIN . "/gl_admin_load_resource.php";

class GL_Admin
{

  public $loader;

  public function __construct()
  {
    $this->loader = GL_Loader::get_instance();

    $this->gl_custom_post_types();
    $this->gl_admin_load_resource();
  }

  public function gl_custom_post_types()
  {

    $ctps = new GL_CTPS();

    $this->loader->add_action('init', $ctps, 'gl_scientific_articles_ctp');
  }

  public function gl_admin_load_resource()
  {
    $resource = new GL_Admin_Load_Resource();

    $this->loader->add_action('admin_enqueue_scripts', $resource, 'gl_admin_admin_enqueue_scripts');
    $this->loader->add_action('admin_enqueue_scripts', $resource, 'gl_admin_admin_enqueue_styles');
  }
}