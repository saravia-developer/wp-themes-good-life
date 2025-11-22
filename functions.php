<?php
// Exit if accessed directly
if (!defined('ABSPATH'))
    exit;

// BEGIN ENQUEUE PARENT ACTION
// AUTO GENERATED - Do not modify or remove comment markers above or below:

// Constants
define('GL_PUBLIC', get_stylesheet_directory() . '/public');
define('GL_ADMIN', get_stylesheet_directory() . '/admin');
define('GL_INCLUDES', get_stylesheet_directory() . '/includes');

define('GL_PUBLIC_URI', get_stylesheet_directory_uri() . '/public');
define('GL_ADMIN_URI', get_stylesheet_directory_uri() . '/admin');
define('GL_INCLUDES_URI', get_stylesheet_directory_uri() . '/includes');


require_once GL_PUBLIC . '/gl_public.php';
require_once GL_PUBLIC . '/gl_shortcodes.php';
require_once GL_INCLUDES . '/gl_activate.php';


class GoodLife
{
    public function __construct()
    {
        $shortcodes = new GL_Public_Shortcode();
        $activate = new GL_Activate();
        $activate->run();
        $this->run();
    }

    public function run()
    {
        add_action('wp_enqueue_scripts', [$this, 'child_theme_configurator_css']);
        add_filter('locale_stylesheet_uri', [$this, 'chld_thm_cfg_locale_css']);
    }

    public function child_theme_configurator_css()
    {

        wp_enqueue_style(
            'hello-elementor-style',
            get_template_directory_uri() . '/style.css'
        );

        wp_enqueue_style(
            'chld_thm_cfg_child',
            get_stylesheet_directory_uri() . '/style.css',
            array('hello-elementor', 'hello-elementor-theme-style', 'hello-elementor-header-footer'),
            time(),
            'all'
        );
    }

    public function chld_thm_cfg_locale_css($uri)
    {
        if (empty($uri) && is_rtl() && file_exists(get_template_directory() . '/rtl.css'))
            $uri = get_template_directory_uri() . '/rtl.css';
        return $uri;
    }
}

function init()
{
    // add_action('init', function () {
    //     $post_types = get_post_types([], 'objects');

    //     echo "<pre>";
    //     print_r($post_types);
    //     echo "</pre>";
    // });
    return new GoodLife();
}
init();
