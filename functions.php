<?php
function hello_elementor_child_enqueue_assets() {

    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_uri(),
        [],
        wp_get_theme()->get('Version')
    );

    wp_enqueue_script(
        'hello-elementor-child-js',
        get_stylesheet_directory_uri() . '/assets/js/main.js',
        [],
        '1.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_enqueue_assets');
