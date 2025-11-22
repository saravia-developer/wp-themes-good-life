<?php

require_once GL_INCLUDES . "/gl_loader.php";
require_once GL_PUBLIC . "/gl_fonts.php";
require_once GL_PUBLIC . "/gl_libraries.php";
require_once GL_PUBLIC . "/gl_public_load_resource.php";
require_once GL_PUBLIC . "/woocommerce/wc-single-product.php";

class GL_Public
{
  public $loader;

  public function __construct()
  {
    $this->loader = GL_Loader::get_instance();
    $this->gl_custom_fonts();
    $this->gl_wp_libraries();
    $this->gl_public_load_resource();
    $this->gl_wc_single_product();
  }

  public function gl_custom_fonts()
  {

    $fonts = new GL_Public_Fonts();

    $this->loader->add_action('wp_head', $fonts, 'add_fonts_google');
  }

  public function gl_public_load_resource() {

    $resources = new GL_Public_Load_Resource();

    $this->loader->add_action('wp_enqueue_scripts', $resources, 'gl_public_wp_enqueue_scripts', 11);
    $this->loader->add_action('wp_enqueue_scripts', $resources, 'gl_public_wp_enqueue_styles', 10);
  }

  public function gl_wp_libraries() {
    $libraries = new GL_Libraries();

    $this->loader->add_action('wp_enqueue_scripts', $libraries,  'gl_libraries_wp_enqueue_scripts');
    $this->loader->add_action('wp_enqueue_scripts', $libraries, 'gl_libraries_wp_enqueue_styles');
  } 

  public function gl_wc_single_product() {
    $wc_single_product = new WC_Single_Product();

    $this->loader->add_action('woocommerce_add_to_cart', $wc_single_product, 'message_add_to_cart', 10, 3);
  }
}