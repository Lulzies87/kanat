<?php
/**
 * Kanat Theme Functions
 * 
 * @package kanat
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Theme Setup
 */
function kanat_setup() {
    // Add theme support
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'custom-logo' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'script',
        'style',
    ) );

    // Register navigation menu
    register_nav_menus( array(
        'primary' => esc_html__( 'Primary Menu', 'kanat' ),
    ) );

    // Load text domain
    load_theme_textdomain( 'kanat', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'kanat_setup' );

/**
 * Enqueue styles and scripts
 */
function kanat_scripts() {
    // Enqueue main stylesheet
    wp_enqueue_style( 'kanat-style', get_stylesheet_uri(), array(), filemtime( get_template_directory() . '/style.css' ) );

    // Google Fonts
    wp_enqueue_style( 'kanat-fonts', 'https://fonts.googleapis.com/css2?family=Assistant:wght@400;600;700&family=Poppins:wght@400;600;700&display=swap' );

    // Enqueue main script
    wp_enqueue_script( 'kanat-main', get_template_directory_uri() . '/js/main.js', array(), filemtime( get_template_directory() . '/js/main.js' ), true );

    // Localize script
    wp_localize_script( 'kanat-main', 'kanatData', array(
        'ajaxurl' => admin_url( 'admin-ajax.php' ),
        'homeurl' => home_url( '/' ),
    ) );
}
add_action( 'wp_enqueue_scripts', 'kanat_scripts' );

/**
 * Custom logo support
 */
function kanat_custom_logo() {
    $custom_logo_id = get_theme_mod( 'custom_logo' );
    $html = sprintf(
        '<a href="%1$s" class="custom-logo-link" rel="home">%2$s</a>',
        esc_url( home_url( '/' ) ),
        wp_get_attachment_image( $custom_logo_id, 'full' )
    );

    return $html;
}

/**
 * Get theme option
 */
function kanat_get_option( $option, $default = '' ) {
    return get_theme_mod( $option, $default );
}

/**
 * Custom excerpt length
 */
function kanat_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'kanat_excerpt_length' );

/**
 * Custom excerpt more
 */
function kanat_excerpt_more( $more ) {
    return '...';
}
add_filter( 'excerpt_more', 'kanat_excerpt_more' );
