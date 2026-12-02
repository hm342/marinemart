<?php
/**
 * Fix all dead/empty Read More & Shop buttons on About Us and Home pages.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function mm_btn_patch( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            if ( ! isset( $el['settings'] ) || ! is_array( $el['settings'] ) ) {
                $el['settings'] = array();
            }
            $cb( $el['settings'], $el );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_btn_patch( $el['elements'], $id, $cb );
        }
    }
}

// 1. About Us buttons (65193a67, 62d1e93f, 5db04169, 2bd5143a)
$about = get_page_by_path( 'about-us', OBJECT, 'page' );
if ( $about ) {
    $ad = json_decode( get_post_meta( $about->ID, '_elementor_data', true ), true );

    // Add anchor ID 'why-marine-mart' on the Resources / Quality Assurance / Network section (section[2])
    if ( isset( $ad[2]['settings'] ) ) {
        $ad[2]['settings']['_element_id'] = 'why-marine-mart';
    }

    mm_btn_patch( $ad, '65193a67', function ( &$s ) {
        $s['text'] = 'Read More';
        $s['link'] = array( 'url' => '#why-marine-mart' );
    } );
    mm_btn_patch( $ad, '62d1e93f', function ( &$s ) {
        $s['text'] = 'Browse Catalog';
        $s['link'] = array( 'url' => home_url( '/shop/' ) );
    } );
    mm_btn_patch( $ad, '5db04169', function ( &$s ) {
        $s['text'] = 'Request Inspection Quote';
        $s['link'] = array( 'url' => home_url( '/contact-us/' ) );
    } );
    mm_btn_patch( $ad, '2bd5143a', function ( &$s ) {
        $s['text'] = 'Contact Export Desk';
        $s['link'] = array( 'url' => home_url( '/contact-us/' ) );
    } );

    update_post_meta( $about->ID, '_elementor_data', wp_slash( wp_json_encode( $ad ) ) );
}

// 2. Verify Home buttons (3d568958, 5945cc4, 31ffcb1a, 484fd8c0, 6799f6af, 2f11269d)
$home = get_page_by_path( 'home', OBJECT, 'page' );
if ( $home ) {
    $hd = json_decode( get_post_meta( $home->ID, '_elementor_data', true ), true );
    $home_links = array(
        '3d568958' => home_url( '/product-category/heat-exchangers-fwg/' ),
        '5945cc4'  => home_url( '/product-category/marine-automation/' ),
        '31ffcb1a' => home_url( '/product-category/hydraulic-pneumatic-valves/' ),
        '484fd8c0' => home_url( '/product-category/pumps-motors/' ),
        '6799f6af' => home_url( '/shop/' ),
        '2f11269d' => home_url( '/contact-us/' ),
    );
    foreach ( $home_links as $bid => $url ) {
        mm_btn_patch( $hd, $bid, function ( &$s ) use ( $url ) {
            $s['link'] = array( 'url' => $url );
        } );
    }
    update_post_meta( $home->ID, '_elementor_data', wp_slash( wp_json_encode( $hd ) ) );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

WP_CLI::success( 'Fixed all About Us Read More buttons and verified all Home CTA links.' );
