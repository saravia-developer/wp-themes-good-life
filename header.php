<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta charset="<?php bloginfo('charset'); ?>">
    <title> <?php wp_title(); ?> </title>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <header data-elementor-type="header" class="header-principal">
        <div id="main-menu" class="container-menu">
            <div class="container-logo">
                <a href="<?php echo home_url('/') ?>">
                    <img src="<?php echo home_url('/') . "/wp-content/uploads/2025/05/good-life.png" ?>" alt="good-life">
                </a>
            </div>
            <nav class="menu">
                <ul>
                    <li><a href="<?php echo home_url('/') ?>">Home</a></li>
                    <li><a href="<?php echo home_url('/') . '/shop' ?>">Citas</a></li>
                    <li><a href="<?php echo home_url('/') . '/articulos' ?>">Artículos</a></li>
                    <li><a href="<?php echo home_url('/') . '/contact-us' ?>">Contacto</a></li>
                </ul>
            </nav>
        </div>
    </header>