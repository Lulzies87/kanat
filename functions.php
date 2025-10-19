<?php
function kanat_enqueue_styles()
{
    wp_enqueue_style(
        'assistant-font',
        'https://fonts.googleapis.com/css2?family=Assistant:wght@200..800&display=swap',
        array(),
        null
    );

    wp_enqueue_style('kanat-style', get_template_directory_uri() . '/scss/dist/style.css');
}
add_action('wp_enqueue_scripts', 'kanat_enqueue_styles');

function kanat_display_hero_section()
{
    get_template_part('template-parts/hero-section');
}
