<?php
/**
 * Plugin Name: OCA Universal Store Engine
 * Description: Wspólny katalog i przełącznik profili branżowych WooCommerce.
 * Version: 1.1.0
 * Author: Organic Chemistry Alpha
 * Requires at least: 6.9
 * Requires PHP: 8.3
 * Requires Plugins: woocommerce
 * License: GPL-2.0-or-later
 */
namespace OCA\Universal;
defined( 'ABSPATH' ) || exit;

const ACTIVE = 'oca_universal_active';
const PAGE = 'oca_universal_page';
const SHORTCODE = 'oca_storefront';

function profiles(): array {
    static $profiles;
    if ( isset( $profiles ) ) {
        return $profiles;
    }
    $profiles = array();
    foreach ( apply_filters( 'oca_universal_profiles', array() ) as $id => $file ) {
        if ( ! is_readable( $file ) ) {
            continue;
        }
        $data = json_decode( file_get_contents( $file ), true );
        if ( ! is_array( $data ) || ! in_array( $data['schema'] ?? 0, array( 1, 2 ), true ) || ( $data['id'] ?? '' ) !== $id ) {
            continue;
        }
        $data['dir'] = dirname( $file );
        $data['url'] = plugin_dir_url( $file );
        $profiles[ $id ] = $data;
    }
    ksort( $profiles );
    return $profiles;
}

require_once __DIR__ . '/install.php';
require_once __DIR__ . '/storefront.php';
add_action( 'plugins_loaded', static function () {
    if ( ! function_exists( 'oca_steps_routes' ) && class_exists( 'WooCommerce' ) ) {
        require_once __DIR__ . '/features/oca-checkout-steps/oca-checkout-steps.php';
    }
}, 30 );

add_action( 'admin_menu', static function () {
    add_management_page( 'OCA Store Engine', 'OCA Store Engine', 'manage_options', 'oca-store-engine', __NAMESPACE__ . '\\settings' );
} );

function settings(): void {
    if ( ! current_user_can( 'manage_options' ) ) {
        return;
    }
    $packs = profiles();
    $result = null;
    if ( isset( $_POST['oca_apply'] ) ) {
        check_admin_referer( 'oca_profile_switch' );
        $id = sanitize_key( wp_unslash( $_POST['profile'] ?? '' ) );
        $result = activate_profile( $id, isset( $_POST['examples'] ), isset( $_POST['front'] ) );
    }
    $active = get_option( ACTIVE, '' );
    $page = (int) get_option( PAGE );
    ?>
    <div class="wrap"><h1>OCA Store Engine</h1>
    <?php if ( null !== $result ) : ?>
        <div class="notice <?php echo is_wp_error( $result ) ? 'notice-error' : 'notice-success'; ?>"><p><?php
        echo esc_html( is_wp_error( $result ) ? $result->get_error_message() : 'Zapisano profil. Witryna jest gotowa do podglądu.' ); ?></p></div>
    <?php endif; ?>
    <?php if ( empty( $packs ) ) : ?>
        <p>Zainstaluj i włącz przynajmniej jedną wtyczkę OCA Profile, a następnie wróć na tę stronę.</p>
    <?php else : ?>
    <p>Aktywny profil: <strong><?php echo esc_html( $packs[ $active ]['label'] ?? 'brak' ); ?></strong></p>
    <form method="post"><?php wp_nonce_field( 'oca_profile_switch' ); ?>
    <p><label for="oca-profile">Branża</label><br><select name="profile" id="oca-profile">
    <?php foreach ( $packs as $id => $pack ) : ?><option value="<?php echo esc_attr( $id ); ?>" <?php selected( $active, $id ); ?>><?php echo esc_html( $pack['label'] ); ?></option><?php endforeach; ?>
    </select></p>
    <p><label><input type="checkbox" name="examples" value="1"> Dodaj cztery przykładowe produkty do wybranego profilu. Ich ceny są demonstracyjne.</label></p>
    <p><label><input type="checkbox" name="front" value="1"> Ustaw stronę katalogu jako stronę główną WordPressa.</label></p>
    <p>Zmiana branży przenosi opublikowane przykłady poprzedniego profilu do szkiców. Powrót do profilu wznawia ich publikację. Własne produkty przypisz do kategorii danej branży w WooCommerce.</p>
    <?php submit_button( 'Zastosuj profil', 'primary', 'oca_apply' ); ?></form>
    <?php endif; ?>
    <?php if ( $page && 'publish' === get_post_status( $page ) ) : ?><p><a class="button" href="<?php echo esc_url( get_permalink( $page ) ); ?>">Otwórz witrynę sklepu</a></p><?php endif; ?>
    </div><?php
}
