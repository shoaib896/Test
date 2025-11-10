<?php
/**
 * Bahaar Child Theme functions and definitions
 */

define( 'BAHAAR_CHILD_VERSION', '1.0.0' );

define( 'BAHAAR_CHILD_PATH', trailingslashit( get_stylesheet_directory() ) );
define( 'BAHAAR_CHILD_URI', trailingslashit( get_stylesheet_directory_uri() ) );

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'bahaar-child-fonts', 'https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700&family=Poppins:wght@300;400;500;600&display=swap', [], null );
    wp_enqueue_style( 'twentytwentythree-style', get_template_directory_uri() . '/style.css', [], wp_get_theme( get_template() )->get( 'Version' ) );
    wp_enqueue_style( 'bahaar-child-style', get_stylesheet_uri(), [ 'twentytwentythree-style' ], BAHAAR_CHILD_VERSION );
    wp_enqueue_style( 'bahaar-child-custom', BAHAAR_CHILD_URI . 'assets/css/custom.css', [ 'bahaar-child-style' ], BAHAAR_CHILD_VERSION );

    wp_enqueue_script( 'bahaar-child-custom', BAHAAR_CHILD_URI . 'assets/js/custom.js', [ 'jquery' ], BAHAAR_CHILD_VERSION, true );
} );

add_action( 'after_setup_theme', function () {
    register_nav_menus( [
        'primary'   => __( 'Primary Menu', 'bahaar-child' ),
        'secondary' => __( 'Secondary Menu', 'bahaar-child' ),
    ] );

    add_theme_support( 'custom-logo', [
        'height'      => 80,
        'width'       => 200,
        'flex-height' => true,
        'flex-width'  => true,
    ] );

    add_theme_support( 'post-thumbnails' );
} );

add_action( 'widgets_init', function () {
    register_sidebar( [
        'name'          => __( 'Footer Fragrance Widget', 'bahaar-child' ),
        'id'            => 'footer-fragrance',
        'description'   => __( 'Widgets in this area will be shown in the footer scent library section.', 'bahaar-child' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ] );
} );

require_once BAHAAR_CHILD_PATH . 'inc/template-tags.php';
