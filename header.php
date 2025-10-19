<?php
/**
 * Kanat Header Template
 * 
 * @package kanat
 */

?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="page" class="page-wrapper">
        <!-- Top Menu Bar -->
        <header class="top-menu">
            <div class="menu-container">
                <!-- Logo Section -->
                <div class="logo">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/logo-209b47.png" alt="<?php bloginfo( 'name' ); ?>" class="logo-img">
                </div>
                
                <!-- Center Icons -->
                <div class="menu-icons">
                    <svg width="22" height="22" viewBox="0 0 22 22" fill="none" stroke="#452A7A" stroke-width="2">
                        <circle cx="11" cy="11" r="8"/>
                        <path d="M15 15L18 18" stroke-linecap="round"/>
                    </svg>
                    <svg width="20" height="20" viewBox="0 0 20 20" fill="none" stroke="#452A7A" stroke-width="2">
                        <path d="M10 2L12 8L18 9L13 14L14 20L10 17L6 20L7 14L2 9L8 8L10 2Z" fill="#452A7A"/>
                    </svg>
                </div>
                
                <!-- Hamburger Menu -->
                <div class="hamburger-menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
            </div>
        </header>

        <!-- Floating Action Button -->
        <button class="fab" aria-label="<?php esc_attr_e( 'צור קשר', 'kanat' ); ?>">
            <svg viewBox="0 0 32 30" xmlns="http://www.w3.org/2000/svg">
                <path d="M 3 2 C 2 2 1 3 1 4 L 1 16 C 1 17 2 18 3 18 L 6 21 L 6 18 L 21 18 C 22 18 23 17 23 16 L 23 4 C 23 3 22 2 21 2 L 3 2 Z" 
                      fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="5" y1="6" x2="19" y2="6" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="5" y1="10" x2="19" y2="10" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
                <line x1="5" y1="14" x2="15" y2="14" stroke="white" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </button>

        <!-- Contact Bar -->
        <div class="contact-bar">
            <span class="contact-label"><?php esc_html_e( 'חדשות ועדכונים', 'kanat' ); ?></span>
            <p><?php esc_html_e( 'כדי לעמוד בקצב המתרחש בעולם, אנחנו מזמינים אתכם להצטרף לניוזלטר שלנו ולקבל עדכונים שוטפים', 'kanat' ); ?></p>
        </div>
