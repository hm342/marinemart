<?php
/**
 * Hello Elementor Child (MarineMart) functions.
 * Kept strictly PHP 8.2+ compatible.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style(
        'hello-elementor-child-style',
        get_stylesheet_directory_uri() . '/style.css',
        array( 'hello-elementor-theme-style' ),
        '1.2.2'
    );
}, 999 );

/**
 * Add WooCommerce theme support cleanly.
 */
add_action( 'after_setup_theme', function () {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );
} );
