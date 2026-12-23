<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/html" lang="en">
<head>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-7HW0M2VP4Q"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        gtag('js', new Date());

        gtag('config', 'G-7HW0M2VP4Q');
    </script>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width">
    <link rel="icon" type="image/png" href="<?=get_template_directory_uri(). '/assets/images/favicon.png'?>" sizes="96x96" />
	<?php wp_head(); ?>
</head>
<body>

<div class="mx-auto w-full px-3 lg:max-w-[960px] xl:max-w-[1140px] 2xl:max-w-[1320px]">
    <header class="site-header">
        <div class="brand mr-auto flex">
            <div class="logo">
                <a href="<?= site_url() ?>">
                    <img src="<?= get_template_directory_uri() . "/assets/images/lsp_logo.svg" ?>"
                         alt="Stylised image of Latham's Snipe">
                </a>
            </div>
            <h1 class="self-center">
                <a href="<?= site_url() ?>">
                    Latham's<br>Snipe<br>Project
                </a>
            </h1>
        </div>

        <nav class="flex items-center px-3">
            <?php
            wp_nav_menu(
                array(
                    'menu_location'   => 'top-menu',
                    'container'       => 'nav',
                    'container_id'    => 'main-menu',
                    'container_class' => 'primary hidden lg:block',
                    'menu_class'      => 'nav',
                )
            );
            ?>
            <button id="mobile-menu-toggle" class="cursor-pointer rounded border-0 bg-transparent p-2 text-2xl text-black focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link lg:hidden"
                    type="button" aria-haspopup="dialog" aria-controls="mobile-menu" aria-label="Open navigation">
                <i class="fa-solid fa-bars"></i>
            </button>
        </nav>
    </header>

    <dialog class="mobile-menu" id="mobile-menu" aria-label="Navigation">
        <div class="flex items-start justify-between gap-4">
            <div class="brand flex">
                <div class="logo">
                    <a href="<?= site_url() ?>">
                        <img src="<?= get_template_directory_uri() . "/assets/images/lsp_logo.svg" ?>"
                             alt="Stylised image of Latham's Snipe">
                    </a>
                </div>
                <h1 class="self-center">
                    <a href="<?= site_url() ?>">
                        Latham's<br>Snipe<br>Project
                    </a>
                </h1>
            </div>
            <button type="button" class="cursor-pointer rounded border-0 bg-transparent p-2 text-2xl leading-none focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-link"
                    data-close-menu aria-label="Close navigation">&times;</button>
        </div>
        <?php
        wp_nav_menu(
            array(
                'menu_location'   => 'top-menu',
                'container'       => 'nav',
                'container_id'    => 'mobile-main-menu',
                'container_class' => 'primary pt-5 ',
                'menu_class'      => 'nav',
                'walker'          => new Mobile_Nav_Walker
            )
        );
        ?>
    </dialog>
    <main class="<?= get_active_template() . " slug-" . get_post_slug() ?>">

