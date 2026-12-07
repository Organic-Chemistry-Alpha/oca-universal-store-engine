<?php
defined( 'ABSPATH' ) || exit;
add_action( 'after_setup_theme', static function () {
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wp-block-styles' );
    add_theme_support( 'responsive-embeds' );
} );
add_action( 'wp_enqueue_scripts', static function () {
    wp_enqueue_style( 'oca-community-theme', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
