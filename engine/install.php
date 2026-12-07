<?php
// Adapted from the OCA Community Store importer, 2026-12-07.
namespace OCA\Universal;
defined( 'ABSPATH' ) || exit;

function checked( $value ) {
    if ( is_wp_error( $value ) ) {
        throw new \RuntimeException( $value->get_error_message() );
    }
    return $value;
}

// Save each category ID so a merchant can rename its label or slug.
function category_id( string $profile, int $index ): int {
    $id = (int) get_option( 'oca_universal_cat_' . $profile . '_' . $index );
    return $id && term_exists( $id, 'product_cat' ) ? $id : 0;
}

function category( string $profile, int $index, string $name, int $parent = 0 ): int {
    $id = category_id( $profile, $index );
    if ( $id ) {
        return $id;
    }
    $slug = 'oca-' . $profile . ( $index < 0 ? '' : '-' . ( $index + 1 ) );
    $term = get_term_by( 'slug', $slug, 'product_cat' );
    if ( $term ) {
        throw new \RuntimeException( 'Zajęty identyfikator kategorii: ' . $slug );
    }
    $result = checked( wp_insert_term( $name, 'product_cat', array( 'slug' => $slug, 'parent' => $parent ) ) );
    update_option( 'oca_universal_cat_' . $profile . '_' . $index, $result['term_id'], false );
    return (int) $result['term_id'];
}

function catalogue_page(): int {
    $id = (int) get_option( PAGE );
    if ( $id && 'page' === get_post_type( $id ) && 'trash' !== get_post_status( $id ) ) {
        return $id;
    }
    $id = checked( wp_insert_post( array(
        'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Kolekcje',
        'post_name' => 'kolekcje', 'post_content' => '[' . SHORTCODE . ']',
    ), true ) );
    update_option( PAGE, $id );
    return $id;
}

function media_id( array $pack, string $key ): int {
    $option = 'oca_universal_img_' . $pack['id'] . '_' . $key;
    $existing = (int) get_option( $option );
    if ( $existing && 'attachment' === get_post_type( $existing ) ) {
        return $existing;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    $source = $pack['dir'] . '/' . $key . '.webp';
    $tmp = wp_tempnam( $key );
    try {
        if ( ! $tmp || ! copy( $source, $tmp ) ) {
            throw new \RuntimeException( 'Nie udało się skopiować zdjęcia produktu.' );
        }
        $id = checked( media_handle_sideload( array( 'name' => $pack['id'] . '-' . $key . '.webp', 'tmp_name' => $tmp ), 0 ) );
        update_option( $option, $id, false );
        return $id;
    } finally {
        if ( $tmp && file_exists( $tmp ) ) {
            wp_delete_file( $tmp );
        }
    }
}

function downloadable( $product, array $pack, array $row ): void {
    $uploads = wp_upload_dir();
    $source = $pack['dir'] . '/samples/' . $row['file'];
    $folder = '/woocommerce_uploads/oca-demos/';
    $file = substr( wp_hash( $pack['id'] . '/' . $row['key'] ), 0, 20 ) . '-' . basename( $source );
    $target = $uploads['basedir'] . $folder . $file;
    if ( $uploads['error'] || ! wp_mkdir_p( dirname( $target ) ) || ! copy( $source, $target ) ) {
        throw new \RuntimeException( 'Błąd zapisu demonstracyjnego pliku do pobrania.' );
    }
    $download = new \WC_Product_Download();
    $download->set_id( md5( $pack['id'] . '/' . $row['key'] ) );
    $download->set_name( $row['file'] );
    $download->set_file( $uploads['baseurl'] . $folder . $file );
    $product->set_virtual( true );
    $product->set_downloadable( true );
    $product->set_downloads( array( $download ) );
    if ( ! $product->get_downloads() ) {
        throw new \RuntimeException( 'WooCommerce odrzucił plik ' . $row['file'] . '. Sprawdź dozwolone katalogi pobierania.' );
    }
}

function example_ids( string $profile ): array {
    return get_posts( array(
        'post_type' => 'product', 'post_status' => array_keys( get_post_stati() ), 'fields' => 'ids',
        'posts_per_page' => -1, 'meta_key' => '_oca_universal_profile', 'meta_value' => $profile,
    ) );
}

// The marker belongs to an unfinished first import. Once cleared, merchant edits win.
function finish_variations( int $parent_id, array $row ): void {
    $axis = $row['variation_attribute'];
    $attribute = sanitize_title( $axis );
    $parent = wc_get_product( $parent_id );
    foreach ( $row['attributes'][ $axis ] as $index => $value ) {
        $sku = $parent->get_sku() . '-' . sanitize_title( $value );
        $existing = wc_get_product_id_by_sku( $sku );
        if ( $existing ) {
            $child = wc_get_product( $existing );
            if ( ! $child || ! $child->is_type( 'variation' ) || $child->get_parent_id() !== $parent_id ||
                ( $child->get_attributes()[ $attribute ] ?? null ) !== $value ) {
                throw new \RuntimeException( 'SKU wariantu jest już zajęte: ' . $sku );
            }
            continue;
        }
        $child = new \WC_Product_Variation();
        $child->set_parent_id( $parent_id );
        $child->set_attributes( array( $attribute => $value ) );
        $child->set_sku( $sku );
        $child->set_regular_price( $row['price'] );
        $child->set_menu_order( $index );
        $child->set_status( 'publish' );
        if ( ! $child->save() ) {
            throw new \RuntimeException( 'Nie udało się utworzyć wariantu ' . $sku );
        }
    }
    \WC_Product_Variable::sync( $parent_id );
    delete_post_meta( $parent_id, '_oca_universal_building_variants' );
}

function prepare_examples( array $pack, array $categories ): void {
    $known = array();
    foreach ( example_ids( $pack['id'] ) as $id ) {
        $known[ get_post_meta( $id, '_oca_universal_key', true ) ] = $id;
    }
    foreach ( $pack['products'] as $row ) {
        $axis = $row['variation_attribute'] ?? '';
        if ( isset( $known[ $row['key'] ] ) ) {
            $id = (int) $known[ $row['key'] ];
            if ( $axis && get_post_meta( $id, '_oca_universal_building_variants', true ) && 'draft' === get_post_status( $id ) ) {
                finish_variations( $id, $row );
            }
            continue;
        }
        $sku = strtoupper( 'OCA-' . $pack['id'] . '-' . $row['key'] );
        if ( wc_get_product_id_by_sku( $sku ) ) {
            throw new \RuntimeException( 'SKU zajęte przez inny produkt: ' . $sku );
        }
        $product = $axis ? new \WC_Product_Variable() : new \WC_Product_Simple();
        $product->set_name( $row['name'] );
        $product->set_sku( $sku );
        if ( $axis ) {
            $product->update_meta_data( '_oca_universal_building_variants', 'yes' );
        } else {
            $product->set_regular_price( $row['price'] );
        }
        $product->set_short_description( $row['description'] );
        $product->set_category_ids( array( $categories[ $row['category'] ] ) );
        $product->set_image_id( media_id( $pack, $row['key'] ) );
        $attributes = array();
        foreach ( $row['attributes'] as $name => $value ) {
            $attribute = new \WC_Product_Attribute();
            $attribute->set_name( $name );
            $attribute->set_options( (array) $value );
            $attribute->set_variation( $axis === $name );
            $attribute->set_visible( true );
            $attributes[] = $attribute;
        }
        $product->set_attributes( $attributes );
        if ( isset( $row['file'] ) ) {
            downloadable( $product, $pack, $row );
        } else {
            $product->set_weight( wc_get_weight( (float) $row['weight_kg'], get_option( 'woocommerce_weight_unit', 'kg' ), 'kg' ) );
        }
        $product->set_status( 'draft' );
        $product->update_meta_data( '_oca_universal_profile', $pack['id'] );
        $product->update_meta_data( '_oca_universal_key', $row['key'] );
        $product->update_meta_data( '_oca_universal_staged', 'yes' );
        $id = $product->save();
        if ( ! $id ) {
            throw new \RuntimeException( 'Nie udało się zapisać produktu ' . $sku );
        }
        if ( $axis ) {
            finish_variations( $id, $row );
        }
    }
}

function switch_examples( string $profile, bool $resume, bool $publish_staged = false ): void {
    foreach ( example_ids( $profile ) as $id ) {
        $status = get_post_status( $id );
        $paused = 'yes' === get_post_meta( $id, '_oca_universal_resume', true );
        $staged = $publish_staged && 'yes' === get_post_meta( $id, '_oca_universal_staged', true );
        if ( $resume && 'draft' === $status && ( $paused || $staged ) ) {
            checked( wp_update_post( array( 'ID' => $id, 'post_status' => 'publish' ), true ) );
            delete_post_meta( $id, '_oca_universal_resume' );
            delete_post_meta( $id, '_oca_universal_staged' );
        } elseif ( ! $resume && 'publish' === $status ) {
            update_post_meta( $id, '_oca_universal_resume', 'yes' );
            checked( wp_update_post( array( 'ID' => $id, 'post_status' => 'draft' ), true ) );
        }
    }
}

function activate_profile( string $id, bool $examples, bool $front ) {
    $pack = profiles()[ $id ] ?? null;
    if ( ! $pack || ! class_exists( '\WC_Product_Simple' ) ) {
        return new \WP_Error( 'dependency', 'Włącz WooCommerce oraz wtyczkę wybranego profilu.' );
    }
    global $wpdb;
    $lock = 'oca_store_' . md5( DB_NAME . $wpdb->prefix );
    if ( '1' !== (string) $wpdb->get_var( $wpdb->prepare( 'SELECT GET_LOCK(%s, 0)', $lock ) ) ) {
        return new \WP_Error( 'busy', 'Inny import jest w toku. Spróbuj ponownie.' );
    }
    $transaction = false;
    try {
        $root = category( $id, -1, $pack['name'] );
        $categories = array();
        foreach ( $pack['categories'] as $index => $name ) {
            $categories[] = category( $id, $index, $name, $root );
        }
        if ( $examples ) {
            prepare_examples( $pack, $categories );
        }
        $page = catalogue_page();
        $old = get_option( ACTIVE, '' );
        if ( false === $wpdb->query( 'START TRANSACTION' ) ) {
            throw new \RuntimeException( 'Baza danych nie rozpoczęła transakcji.' );
        }
        $transaction = true;
        if ( $old && $old !== $id ) {
            switch_examples( $old, false );
        }
        switch_examples( $id, true, $examples );
        update_option( ACTIVE, $id );
        if ( $front ) {
            update_option( 'page_on_front', $page );
            update_option( 'show_on_front', 'page' );
        }
        if ( false === $wpdb->query( 'COMMIT' ) ) {
            throw new \RuntimeException( 'Baza danych nie zatwierdziła zmiany profilu.' );
        }
        $transaction = false;
        return true;
    } catch ( \Throwable $error ) {
        if ( $transaction ) {
            $wpdb->query( 'ROLLBACK' );
            wp_cache_flush();
        }
        return new \WP_Error( 'profile_import', $error->getMessage() );
    } finally {
        $wpdb->get_var( $wpdb->prepare( 'SELECT RELEASE_LOCK(%s)', $lock ) );
    }
}
