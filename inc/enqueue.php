<?php

function okko_is_heromap_page() {
    return is_front_page() || is_page_template( 'templates/page-booking.php' );
}

function okko_enqueue_theme_assets() {
    $directory = get_template_directory();
    $uri = get_template_directory_uri();

    $style_path = $directory . '/assets/css/style.min.css';
    wp_enqueue_style( 'okko-style', $uri . '/assets/css/style.min.css', array(), filemtime( $style_path ) );

    $main_path = $directory . '/assets/js/main.min.js';
    wp_enqueue_script( 'okko-main', $uri . '/assets/js/main.min.js', array(), filemtime( $main_path ), false );

    if ( okko_is_heromap_page() ) {
        wp_enqueue_script( 'okko-heromap', $uri . '/assets/js/heromap.min.js', array(), null, false );
    }

    if ( is_front_page() ) {
        $advantages_path = $directory . '/assets/js/advantages.min.js';
        wp_enqueue_script( 'okko-advantages', $uri . '/assets/js/advantages.min.js', array( 'okko-heromap' ), filemtime( $advantages_path ), false );
    }

    if ( is_page_template( 'templates/page-roadside.php' ) || is_singular( 'service' ) ) {
        $faq_path = $directory . '/assets/js/faq.min.js';
        wp_enqueue_script( 'okko-faq', $uri . '/assets/js/faq.min.js', array(), filemtime( $faq_path ), false );
    }
}
add_action( 'wp_enqueue_scripts', 'okko_enqueue_theme_assets' );

function okko_module_script_tag( $tag, $handle ) {
    if ( ! in_array( $handle, array( 'okko-main', 'okko-heromap', 'okko-advantages', 'okko-faq' ), true ) ) {
        return $tag;
    }

    return str_replace( '<script ', '<script type="module" ', $tag );
}
add_filter( 'script_loader_tag', 'okko_module_script_tag', 10, 2 );

function okko_preload_theme_modules() {
    $module_uri = get_template_directory_uri() . '/assets/js/';
    printf( '<link rel="modulepreload" crossorigin href="%s">' . "\n", esc_url( $module_uri . 'common.min.js' ) );

    if ( okko_is_heromap_page() ) {
        printf( '<link rel="modulepreload" crossorigin href="%s">' . "\n", esc_url( $module_uri . 'heromap.min.js' ) );
    }
}
add_action( 'wp_head', 'okko_preload_theme_modules', 1 );

function okko_disable_emojis() {
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    remove_action( 'admin_print_styles', 'print_emoji_styles' );
}
add_action( 'init', 'okko_disable_emojis' );

function okko_load_textdomain() {
    load_theme_textdomain( 'okko', get_template_directory() . '/languages' );
}
add_action( 'after_setup_theme', 'okko_load_textdomain' );

function okko_enqueue_messengers() {
    $path = get_template_directory() . '/assets/css/messengers.css';
    wp_enqueue_style( 'okko-messengers', get_template_directory_uri() . '/assets/css/messengers.css', array( 'okko-style' ), filemtime( $path ) );
}
add_action( 'wp_enqueue_scripts', 'okko_enqueue_messengers' );

function okko_enqueue_popup_banner() {
    if ( ! okko_popup_banner_data() ) {
        return;
    }

    $directory = get_template_directory();
    $uri = get_template_directory_uri();
    $style_path = $directory . '/assets/css/popup-banner.css';
    $script_path = $directory . '/assets/js/popup-banner.js';

    wp_enqueue_style( 'okko-popup-banner', $uri . '/assets/css/popup-banner.css', array( 'okko-style' ), filemtime( $style_path ) );
    wp_enqueue_script( 'okko-popup-banner', $uri . '/assets/js/popup-banner.js', array(), filemtime( $script_path ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'okko_enqueue_popup_banner' );

function okko_enqueue_legal() {
    if ( ! is_page() || is_front_page() ) {
        return;
    }
    $template = get_page_template_slug();
    if ( 'templates/page-legal.php' !== $template && '' !== $template ) {
        return;
    }

    $path = get_template_directory() . '/assets/css/legal.css';
    wp_enqueue_style( 'okko-legal', get_template_directory_uri() . '/assets/css/legal.css', array( 'okko-style' ), filemtime( $path ) );
}
add_action( 'wp_enqueue_scripts', 'okko_enqueue_legal' );

function okko_enqueue_404() {
    if ( ! is_404() ) {
        return;
    }

    $path = get_template_directory() . '/assets/css/404.css';
    wp_enqueue_style( 'okko-404', get_template_directory_uri() . '/assets/css/404.css', array( 'okko-style' ), filemtime( $path ) );
}
add_action( 'wp_enqueue_scripts', 'okko_enqueue_404' );
