<?php
/**
 * Plugin Name: OCA Checkout Steps
 * Description: Shipping and payment panels for the native WooCommerce block checkout.
 * Version: 1.0.0
 * Author: Organic Chemistry Alpha
 * Requires Plugins: woocommerce
 */
defined( 'ABSPATH' ) || exit;

// Adapted for OCA Universal Store Engine, 2026-12-07.
function oca_universal_steps_routes() {
    $id = (int) get_option( 'woocommerce_checkout_page_id' );
    if ( $id < 1 || 'publish' !== get_post_status( $id ) ) {
        return array();
    }
    $base = get_permalink( $id );
    if ( ! get_option( 'permalink_structure' ) ) {
        return array(
            'shipping' => add_query_arg( 'oca_step', 'shipping', $base ),
            'payment'  => add_query_arg( 'oca_step', 'payment', $base ),
        );
    }
    return array(
        'shipping' => trailingslashit( $base ) . user_trailingslashit( 'wysylka' ),
        'payment'  => trailingslashit( $base ) . user_trailingslashit( 'platnosc' ),
    );
}

// Serve both addresses using the actual checkout page, including its access and cart checks.
add_action( 'parse_request', static function ( $wp ) {
    if ( ! function_exists( 'WC' ) || ! get_option( 'permalink_structure' ) ) {
        return;
    }
    $id = (int) get_option( 'woocommerce_checkout_page_id' );
    if ( $id < 1 ) {
        return;
    }
    $base = trim( (string) get_page_uri( $id ), '/' );
    if ( ! in_array( trim( $wp->request, '/' ), array( $base . '/wysylka', $base . '/platnosc' ), true ) ) {
        return;
    }
    foreach ( array( 'error', 'pagename', 'name', 'attachment', 'attachment_id', 'p', 'post_type' ) as $key ) {
        unset( $wp->query_vars[ $key ] );
    }
    $wp->query_vars['page_id'] = $id;
    add_filter( 'redirect_canonical', '__return_false' );
} );

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! function_exists( 'is_checkout' ) || ! is_checkout() || is_wc_endpoint_url() ) {
        return;
    }
    if ( ! get_option( 'oca_universal_active' ) || ! WC()->cart || ! WC()->cart->needs_shipping() ) {
        return;
    }
    $routes = oca_universal_steps_routes();
    if ( ! $routes ) {
        return;
    }
    $url = plugin_dir_url( __FILE__ );
    wp_enqueue_style( 'oca-checkout-steps', $url . 'steps.css', array(), '1.0.0' );
    wp_enqueue_script( 'oca-checkout-steps', $url . 'steps.js', array(), '1.0.0.1', true );
    wp_add_inline_script( 'oca-checkout-steps', 'window.ocaCommunityCheckoutLanguage=' . wp_json_encode( substr( determine_locale(), 0, 2 ) ) . ';', 'before' );
    wp_add_inline_script( 'oca-checkout-steps', 'window.ocaCheckoutRoutes=' . wp_json_encode( $routes, JSON_HEX_TAG ) . ';', 'before' );
} );
