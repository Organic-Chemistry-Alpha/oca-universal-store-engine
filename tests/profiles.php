<?php
// Run with wp eval-file tests/profiles.php on a disposable WooCommerce installation.
if ( ! defined( 'WP_CLI' ) || ! WP_CLI || '1' !== getenv( 'OCA_DISPOSABLE_TEST' ) ) {
    throw new RuntimeException( 'Set OCA_DISPOSABLE_TEST=1 on a disposable installation.' );
}
function oca_assert( $ok, $message ) {
    if ( is_wp_error( $ok ) ) { throw new RuntimeException( $message . ': ' . $ok->get_error_message() ); }
    if ( ! $ok ) { throw new RuntimeException( $message ); }
}
$packs = OCA\Universal\profiles();
oca_assert( 18 === count( $packs ), 'Expected 18 active profile plugins' );
$previous = array();
$variant_count = 0;
foreach ( $packs as $id => $pack ) {
    oca_assert( OCA\Universal\activate_profile( $id, true, true ), $id );
    $ids = OCA\Universal\example_ids( $id );
    oca_assert( 4 === count( $ids ), 'Expected 4 products for ' . $id );
    foreach ( $previous as $old ) { oca_assert( 'draft' === get_post_status( $old ), 'Inactive sample published' ); }
    foreach ( $ids as $pid ) {
        $p = wc_get_product( $pid );
        oca_assert( 'publish' === $p->get_status() && $p->get_image_id() && is_file( get_attached_file( $p->get_image_id() ) ), 'Missing image or product' );
        oca_assert( count( $p->get_attributes() ) === 2, 'Product attributes' );
        if ( $p->is_type( 'variable' ) ) {
            $children = $p->get_children();
            oca_assert( count( $children ) === 4, 'Four size choices on ' . $p->get_name() );
            foreach ( $children as $cid ) {
                $child = wc_get_product( $cid );
                oca_assert( $child->is_purchasable() && $child->get_sku() && count( $child->get_attributes() ) === 1, 'Usable variation' );
            }
            $variant_count += count( $children );
        }
        if ( 'pharmacy' === $id ) {
            oca_assert( '' === $p->get_price() && ! $p->is_purchasable(), 'Catalogue sample became purchasable' );
        }
        if ( 'digital-products' === $id ) {
            $downloads = $p->get_downloads();
            oca_assert( $p->is_virtual() && $p->is_downloadable() && 1 === count( $downloads ), 'Digital flags or file' );
            $url = reset( $downloads )->get_file();
            $upload = wp_upload_dir();
            oca_assert( file_exists( str_replace( $upload['baseurl'], $upload['basedir'], $url ) ), 'Missing download' );
        } else {
            oca_assert( $p->needs_shipping() && $p->get_weight() > 0, 'Shipping or weight' );
        }
    }
    oca_assert( OCA\Universal\activate_profile( $id, true, false ), 'Repeat import' );
    oca_assert( $ids === OCA\Universal\example_ids( $id ), 'Duplicate or replaced products' );
    $html = do_shortcode( '[oca_storefront]' );
    oca_assert( str_contains( $html, $pack['headline'] ) && 4 === substr_count( $html, 'data-catalog-item' ), 'Catalogue ' . $id );
    $previous = $ids;
    WP_CLI::log( $id . ' — OK' );
}
oca_assert( 48 === $variant_count, 'Expected 48 child variations' );
$ids = OCA\Universal\example_ids( 'luxury-fashion' );
$product = wc_get_product( $ids[0] );
$product->set_regular_price( '723.45' );
$product->save();
oca_assert( OCA\Universal\activate_profile( 'luxury-fashion', true, true ), 'Return to fashion' );
oca_assert( '723.45' === wc_get_product( $ids[0] )->get_regular_price(), 'Preserve manual change' );
oca_assert( (int) get_option( 'page_on_front' ) === (int) get_option( OCA\Universal\PAGE ), 'Front page' );
WP_CLI::success( '18 profiles, 72 products and 48 variations, repeat import, switch and restore verified.' );
