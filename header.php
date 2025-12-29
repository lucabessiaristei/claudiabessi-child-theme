<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <header id="header_main" class="fixed top-0 left-0 w z-50 w-full">
        <div class="container mx-auto">
            <div class="flex justify-between items-center header-inner">
                <?php if (has_custom_logo()): ?>
                    <div class="header-logo-wrapper">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else: ?>
                    <a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a>
                <?php endif; ?>

                <nav>
                    <?php wp_nav_menu(array(
                        'theme_location' => 'menu-1',
                        'menu_class' => 'menu',
                        'walker' => new Image_Menu_Walker()
                    )); ?>
                </nav>
            </div>
        </div>
    </header>

    <main>