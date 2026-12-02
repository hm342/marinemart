<?php
/**
 * Align published WordPress pages with the live site's page set:
 * Keep Home, About Us, Shop (Our Products), Contact Us + WooCommerce utility & legal pages.
 * Move unused Chakta demo pages (Gallery, FAQ, News) to trash and remove dead links from Footer & Offcanvas.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

foreach ( array( 'gallery', 'faq', 'news' ) as $unused_slug ) {
    $p = get_page_by_path( $unused_slug, OBJECT, 'page' );
    if ( $p && 'trash' !== $p->post_status ) {
        wp_trash_post( $p->ID );
    }
}

function mm_sync_patch( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            if ( ! isset( $el['settings'] ) || ! is_array( $el['settings'] ) ) {
                $el['settings'] = array();
            }
            $cb( $el['settings'], $el );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_sync_patch( $el['elements'], $id, $cb );
        }
    }
}

// Update Footer Quick Links (only real live-aligned pages)
$footer = get_page_by_path( 'marinemart-footer', OBJECT, 'elementskit_template' );
if ( $footer ) {
    $fd = json_decode( get_post_meta( $footer->ID, '_elementor_data', true ), true );
    mm_sync_patch( $fd, '12939405', function ( &$s ) {
        $s['icon_list'] = array(
            array( '_id' => 'ql1', 'text' => 'Home',               'link' => array( 'url' => home_url( '/' ) ) ),
            array( '_id' => 'ql2', 'text' => 'About Us',           'link' => array( 'url' => home_url( '/about-us/' ) ) ),
            array( '_id' => 'ql3', 'text' => 'Our Products',       'link' => array( 'url' => home_url( '/shop/' ) ) ),
            array( '_id' => 'ql4', 'text' => 'Contact Us',         'link' => array( 'url' => home_url( '/contact-us/' ) ) ),
            array( '_id' => 'ql5', 'text' => 'Shipping & Returns', 'link' => array( 'url' => home_url( '/shipping-and-returns/' ) ) ),
            array( '_id' => 'ql6', 'text' => 'Privacy Policy',     'link' => array( 'url' => home_url( '/privacy-policy/' ) ) ),
            array( '_id' => 'ql7', 'text' => 'Terms & Conditions', 'link' => array( 'url' => home_url( '/terms-and-conditions/' ) ) ),
        );
    } );
    update_post_meta( $footer->ID, '_elementor_data', wp_slash( wp_json_encode( $fd ) ) );
}

// Update Offcanvas Drawer links (only real live-aligned pages)
$oc = get_page_by_path( 'dynamic-content-widget-2269f41-99', OBJECT, 'elementskit_content' );
if ( $oc ) {
    $od = json_decode( get_post_meta( $oc->ID, '_elementor_data', true ), true );
    mm_sync_patch( $od, 'mmoctxt', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart — Est. 2005 (Bhavnagar &amp; Alang)</strong><br>Plot No – 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar 364060, Gujarat.</p><ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li><li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">About Us</a></li><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Our Products</a></li><li><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Contact Us</a></li><li><a href="' . esc_url( home_url( '/my-account/' ) ) . '">My Account</a></li><li><a href="' . esc_url( home_url( '/cart/' ) ) . '">Parts Cart</a></li></ul><p><strong>WhatsApp:</strong> <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a><br><strong>Call:</strong> <a href="tel:+919374929806">+91 93749 29806</a><br><strong>Email:</strong> <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a><br><strong>Hours:</strong> Mon–Sat, 9am–8pm</p>';
    } );
    update_post_meta( $oc->ID, '_elementor_data', wp_slash( wp_json_encode( $od ) ) );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
flush_rewrite_rules();

$pages = get_posts( array( 'post_type' => 'page', 'post_status' => 'publish', 'numberposts' => -1, 'orderby' => 'menu_order title', 'order' => 'ASC' ) );
WP_CLI::line( 'Published pages (' . count( $pages ) . '):' );
foreach ( $pages as $pg ) {
    WP_CLI::line( "  - {$pg->post_title} (/{$pg->post_name}/)" );
}
WP_CLI::success( 'Page list aligned cleanly with live site.' );
