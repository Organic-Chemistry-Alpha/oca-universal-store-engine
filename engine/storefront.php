<?php
// Storefront and search adapted from OCA Community Store, 2026-12-07.
namespace OCA\Universal;
defined( 'ABSPATH' ) || exit;

add_action( 'wp_enqueue_scripts', static function () {
    if ( ! is_singular() || ! has_shortcode( (string) get_post_field( 'post_content', get_queried_object_id() ), SHORTCODE ) ) {
        return;
    }
    wp_enqueue_style( 'oca-universal-store', plugins_url( 'assets/store.css', __FILE__ ), array(), '1.0.0' );
    wp_enqueue_script( 'oca-universal-filter', plugins_url( 'assets/filter.js', __FILE__ ), array(), '1.0.0', true );
} );

function filter_url( string $base, array $args ): string {
    return add_query_arg( array_filter( $args, static fn( $v ) => '' !== $v && 0 !== $v ), $base ) . '#oca-katalog';
}

function storefront(): string {
    $pack = profiles()[ get_option( ACTIVE, '' ) ] ?? null;
    if ( ! $pack || ! function_exists( 'wc_get_product' ) ) {
        return '<p>Katalog jest w przygotowaniu.</p>';
    }
    $base = get_permalink( get_queried_object_id() );
    $root = category_id( $pack['id'], -1 );
    if ( ! $root ) {
        return '<p>Katalog jest w przygotowaniu.</p>';
    }
    $categories = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => $root, 'hide_empty' => false ) );
    $categories = is_wp_error( $categories ) ? array() : $categories;
    $term = absint( $_GET['oca_cat'] ?? 0 );
    if ( ! in_array( $term, array_map( 'intval', wp_list_pluck( $categories, 'term_id' ) ), true ) ) {
        $term = 0;
    }
    $page = max( 1, absint( $_GET['oca_pg'] ?? 1 ) );
    $query = isset( $_GET['oca_q'] ) && is_string( $_GET['oca_q'] ) ? sanitize_text_field( wp_unslash( $_GET['oca_q'] ) ) : '';
    $visibility = wc_get_product_visibility_term_ids();
    $excluded = array( $visibility['exclude-from-catalog'] );
    if ( 'yes' === get_option( 'woocommerce_hide_out_of_stock_items' ) ) {
        $excluded[] = $visibility['outofstock'];
    }
    $products = new \WP_Query( array(
        'post_type' => 'product', 'post_status' => 'publish', 'has_password' => false,
        'posts_per_page' => 12, 'paged' => $page, 's' => $query, 'fields' => 'ids',
        'orderby' => array( 'menu_order' => 'ASC', 'ID' => 'ASC' ),
        'tax_query' => array(
            array( 'taxonomy' => 'product_cat', 'field' => 'term_id', 'terms' => array( $term ?: $root ) ),
            array( 'taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id', 'terms' => array_filter( $excluded ), 'operator' => 'NOT IN' ),
        ),
    ) );
    $selected = array( 'oca_q' => $query, 'oca_cat' => $term );
    $style = '--oca-ink:' . sanitize_hex_color( $pack['ink'] ) . ';--oca-tint:' . sanitize_hex_color( $pack['tint'] );
    ob_start(); ?>
    <section class="cs-store oca-store" style="<?php echo esc_attr( $style ); ?>">
      <header class="oca-hero">
        <div><p class="oca-collection"><?php echo esc_html( $pack['name'] ); ?></p>
        <h1><?php echo esc_html( $pack['headline'] ); ?></h1>
        <p class="oca-intro"><?php echo esc_html( $pack['description'] ); ?></p>
        <a class="oca-cta" href="#oca-katalog">Zobacz kolekcję <span aria-hidden="true">↓</span></a></div>
        <img src="<?php echo esc_url( $pack['url'] . 'hero.webp' ); ?>" alt="" width="625" height="312" fetchpriority="high">
      </header>
      <div id="oca-katalog" class="oca-catalogue">
        <div class="oca-heading"><h2>Kolekcja</h2>
        <form class="oca-search" method="get" action="<?php echo esc_url( $base . '#oca-katalog' ); ?>" role="search" aria-label="Wyszukaj w kolekcji">
        <?php if ( ! get_option( 'permalink_structure' ) && ! is_front_page() ) : ?><input type="hidden" name="page_id" value="<?php echo esc_attr( get_queried_object_id() ); ?>"><?php endif; ?>
        <?php if ( $term ) : ?><input type="hidden" name="oca_cat" value="<?php echo esc_attr( $term ); ?>"><?php endif; ?>
        <input type="search" name="oca_q" value="<?php echo esc_attr( $query ); ?>" placeholder="Szukaj w kolekcji" aria-label="Szukaj w kolekcji"><button type="submit">Szukaj</button></form></div>
        <nav class="oca-filters" aria-label="Kategorie">
          <a <?php if ( ! $term ) { echo 'aria-current="true"'; } ?> href="<?php echo esc_url( filter_url( $base, array( 'oca_q' => $query ) ) ); ?>">Wszystko</a>
          <?php foreach ( $categories as $cat ) : ?><a <?php if ( $term === $cat->term_id ) { echo 'aria-current="true"'; } ?> href="<?php echo esc_url( filter_url( $base, array( 'oca_cat' => $cat->term_id, 'oca_q' => $query ) ) ); ?>"><?php echo esc_html( $cat->name ); ?></a><?php endforeach; ?>
        </nav>
        <div class="oca-grid"><?php foreach ( $products->posts as $id ) :
            $product = wc_get_product( $id );
            if ( ! $product ) { continue; }
            ?>
        <article class="oca-card" data-catalog-item>
          <a class="oca-card-link" href="<?php echo esc_url( $product->get_permalink() ); ?>">
            <?php echo wp_kses_post( $product->get_image( 'woocommerce_thumbnail', array( 'alt' => '', 'loading' => 'lazy' ) ) ); ?>
            <h3><?php echo esc_html( $product->get_name() ); ?></h3>
          </a>
          <p><?php echo esc_html( wp_strip_all_tags( $product->get_short_description() ) ); ?></p>
          <strong><?php echo wp_kses_post( $product->get_price_html() ); ?></strong>
        </article><?php endforeach; ?></div>
        <p data-no-results <?php if ( $products->post_count ) { echo 'hidden'; } ?>>Brak produktów dla tego wyboru. <a href="<?php echo esc_url( $base . '#oca-katalog' ); ?>">Pokaż całą kolekcję</a></p>
        <?php if ( $products->max_num_pages > 1 ) : ?><nav class="oca-pager" aria-label="Strony kolekcji">
        <?php if ( $page > 1 ) : ?><a href="<?php echo esc_url( filter_url( $base, $selected + array( 'oca_pg' => $page - 1 ) ) ); ?>">← Poprzednia</a><?php endif; ?>
        <span><?php echo esc_html( $page . ' / ' . $products->max_num_pages ); ?></span>
        <?php if ( $page < $products->max_num_pages ) : ?><a href="<?php echo esc_url( filter_url( $base, $selected + array( 'oca_pg' => $page + 1 ) ) ); ?>">Następna →</a><?php endif; ?>
        </nav><?php endif; ?>
      </div>
    </section>
    <?php return ob_get_clean();
}
add_shortcode( SHORTCODE, __NAMESPACE__ . '\\storefront' );
