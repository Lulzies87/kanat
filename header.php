<!doctype html>
<html <?php language_attributes(); ?> dir="rtl">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title><?php wp_title('|', true, 'right'); ?></title>
    <?php wp_head(); ?>
</head>

<body>
    <header role="banner">
        <nav>
            <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/kanat.svg" alt="kanat-site-logo">
            <div class="menu-icons">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/iconSearch.svg" alt="Search" class="icon-search">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/iconTheme.svg" alt="Theme" class="icon-theme">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/iconMenu.svg" alt="Menu" class="icon-menu">
            </div>

        </nav>

        <div class="updates-bar-container">
            <div class="updates-bar">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/iconPause22.svg" alt="pause-updates-scrolling">
                <p class="updates-bar__title">חדשות ועדכונים</p>
                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/iconLine.svg" alt="line-separator">
                <p class="updates-bar__updates">כדי להמנע מהמתנה ממושכת במענה הטלפוני שלנו, אנחנו מזמינים אתכם לפנות אלינו בדיגיטל</p>
            </div>
        </div>
    </header>