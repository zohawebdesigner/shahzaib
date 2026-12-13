<?php
/**
 * Vehicle Custom Theme Functions
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'VEHICLE_THEME_VERSION', '1.0.0' );
define( 'VEHICLE_THEME_DIR', get_template_directory() );
define( 'VEHICLE_THEME_URI', get_template_directory_uri() );

/* ── Theme Setup ── */
function vehicle_theme_setup() {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption' ) );
    add_theme_support( 'woocommerce' );

    register_nav_menus( array(
        'primary'   => __( 'Primary Menu', 'vehicle-custom' ),
        'footer'    => __( 'Footer Menu', 'vehicle-custom' ),
    ) );
}
add_action( 'after_setup_theme', 'vehicle_theme_setup' );

/* ── Enqueue Styles & Scripts ── */
function vehicle_enqueue_assets() {
    // Google Fonts — Poppins + Barlow Condensed
    wp_enqueue_style(
        'vehicle-google-fonts',
        'https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@400;500;600;700;800;900&family=Poppins:wght@300;400;500;600&display=swap',
        array(),
        null
    );

    // Main stylesheet
    wp_enqueue_style(
        'vehicle-main-style',
        VEHICLE_THEME_URI . '/assets/css/main.css',
        array(),
        VEHICLE_THEME_VERSION
    );

    // WordPress default stylesheet
    wp_enqueue_style(
        'vehicle-style',
        get_stylesheet_uri(),
        array( 'vehicle-main-style' ),
        VEHICLE_THEME_VERSION
    );

    // GSAP from CDN
    wp_enqueue_script(
        'gsap',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js',
        array(),
        '3.12.5',
        true
    );

    wp_enqueue_script(
        'gsap-scrolltrigger',
        'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/ScrollTrigger.min.js',
        array( 'gsap' ),
        '3.12.5',
        true
    );

    // Main JS
    wp_enqueue_script(
        'vehicle-main-js',
        VEHICLE_THEME_URI . '/assets/js/main.js',
        array( 'gsap', 'gsap-scrolltrigger' ),
        VEHICLE_THEME_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'vehicle_enqueue_assets' );

/* ── WooCommerce Support ── */
function vehicle_woocommerce_support() {
    add_theme_support( 'woocommerce' );
}
add_action( 'after_setup_theme', 'vehicle_woocommerce_support' );

/* ── Custom Page Templates ── */
function vehicle_add_page_templates( $templates ) {
    $templates['page-about.php']   = 'About Us';
    $templates['page-contact.php'] = 'Contact';
    $templates['page-login.php']   = 'Login';
    $templates['page-signup.php']  = 'Sign Up';
    return $templates;
}
add_filter( 'theme_page_templates', 'vehicle_add_page_templates' );

/* ── Body Classes ── */
function vehicle_body_classes( $classes ) {
    if ( is_front_page() ) {
        $classes[] = 'is-front-page';
    }
    return $classes;
}
add_filter( 'body_class', 'vehicle_body_classes' );

/* ── Excerpt Length ── */
function vehicle_excerpt_length( $length ) {
    return 20;
}
add_filter( 'excerpt_length', 'vehicle_excerpt_length' );
