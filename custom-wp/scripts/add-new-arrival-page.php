<?php
/**
 * Create /new-arrival/ page displaying latest local MarineMart arrivals,
 * and add "New Arrival" tab to Primary Menu, Footer Quick Links, and Offcanvas Drawer.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$media      = get_option( 'marinemart_seeded_media', array() );
$banner_img = $media['banner'] ?? array( 'id' => '', 'url' => '' );

$existing = get_page_by_path( 'new-arrival', OBJECT, 'page' );
$na_args  = array(
    'post_title'  => 'New Arrival',
    'post_name'   => 'new-arrival',
    'post_status' => 'publish',
    'post_type'   => 'page',
);
if ( $existing ) {
    $na_args['ID'] = $existing->ID;
    $na_id         = wp_update_post( $na_args );
} else {
    $na_id = wp_insert_post( $na_args );
}

$na_elements = array(
    array(
        'id'       => 'mmnaban',
        'elType'   => 'section',
        'settings' => array(
            'layout'                        => 'boxed',
            'content_width'                 => array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() ),
            'background_background'         => 'classic',
            'background_image'              => array( 'id' => $banner_img['id'], 'url' => $banner_img['url'] ),
            'background_position'           => 'center center',
            'background_size'               => 'cover',
            'background_overlay_background' => 'classic',
            'background_overlay_color'      => 'rgba(11, 31, 58, 0.84)',
            'padding'                       => array( 'unit' => 'px', 'top' => '56', 'right' => '24', 'bottom' => '56', 'left' => '24', 'isLinked' => false ),
        ),
        'elements' => array(
            array(
                'id'       => 'mmnabancol',
                'elType'   => 'column',
                'settings' => array( '_column_size' => 100 ),
                'elements' => array(
                    array(
                        'id'         => 'mmnabanh1',
                        'elType'     => 'widget',
                        'widgetType' => 'heading',
                        'settings'   => array(
                            'title'       => 'New Arrival',
                            'header_size' => 'h1',
                            'title_color' => '#FFFFFF',
                        ),
                    ),
                    array(
                        'id'         => 'mmnabanbc',
                        'elType'     => 'widget',
                        'widgetType' => 'text-editor',
                        'settings'   => array(
                            'editor' => '<p style="color:#CBD5E1;margin:0;">Latest tested marine automation, valves, pumps, and PHE spares arrived in our Bhavnagar &amp; Alang stock.</p>',
                        ),
                    ),
                ),
            ),
        ),
    ),
    array(
        'id'       => 'mmnagrid',
        'elType'   => 'section',
        'settings' => array(
            'layout'        => 'boxed',
            'content_width' => array( 'unit' => 'px', 'size' => 1200, 'sizes' => array() ),
            'padding'       => array( 'unit' => 'px', 'top' => '40', 'right' => '24', 'bottom' => '64', 'left' => '24', 'isLinked' => false ),
        ),
        'elements' => array(
            array(
                'id'       => 'mmnagridcol',
                'elType'   => 'column',
                'settings' => array( '_column_size' => 100 ),
                'elements' => array(
                    array(
                        'id'         => 'mmnashort',
                        'elType'     => 'widget',
                        'widgetType' => 'shortcode',
                        'settings'   => array(
                            'shortcode' => '[products limit="12" columns="3" orderby="date" order="DESC"]',
                        ),
                    ),
                ),
            ),
        ),
    ),
);

update_post_meta( $na_id, '_elementor_edit_mode', 'builder' );
update_post_meta( $na_id, '_elementor_template_type', 'wp-page' );
update_post_meta( $na_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
update_post_meta( $na_id, '_wp_page_template', 'elementor_header_footer' );
update_post_meta( $na_id, '_elementor_data', wp_slash( wp_json_encode( $na_elements ) ) );

// Rebuild Primary Menu cleanly with New Arrival tab
$menu_name = 'Primary Menu';
$menu_obj  = wp_get_nav_menu_object( $menu_name );
if ( $menu_obj ) {
    wp_delete_nav_menu( $menu_obj->term_id );
}
$menu_id = wp_create_nav_menu( $menu_name );

wp_update_nav_menu_item( $menu_id, 0, array(
    'menu-item-title'  => 'Home',
    'menu-item-url'    => home_url( '/' ),
    'menu-item-status' => 'publish',
    'menu-item-type'   => 'custom',
) );
wp_update_nav_menu_item( $menu_id, 0, array(
    'menu-item-title'  => 'About Us',
    'menu-item-url'    => home_url( '/about-us/' ),
    'menu-item-status' => 'publish',
    'menu-item-type'   => 'custom',
) );
$shop_menu_item = wp_update_nav_menu_item( $menu_id, 0, array(
    'menu-item-title'  => 'Our Products',
    'menu-item-url'    => home_url( '/shop/' ),
    'menu-item-status' => 'publish',
    'menu-item-type'   => 'custom',
) );
$parent_cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false ) );
if ( ! is_wp_error( $parent_cats ) ) {
    foreach ( $parent_cats as $pc ) {
        if ( 'uncategorized' === $pc->slug ) {
            continue;
        }
        wp_update_nav_menu_item( $menu_id, 0, array(
            'menu-item-title'     => $pc->name,
            'menu-item-url'       => get_term_link( $pc ),
            'menu-item-parent-id' => $shop_menu_item,
            'menu-item-status'    => 'publish',
            'menu-item-type'      => 'custom',
        ) );
    }
}
wp_update_nav_menu_item( $menu_id, 0, array(
    'menu-item-title'  => 'New Arrival',
    'menu-item-url'    => home_url( '/new-arrival/' ),
    'menu-item-status' => 'publish',
    'menu-item-type'   => 'custom',
) );
wp_update_nav_menu_item( $menu_id, 0, array(
    'menu-item-title'  => 'Contact Us',
    'menu-item-url'    => home_url( '/contact-us/' ),
    'menu-item-status' => 'publish',
    'menu-item-type'   => 'custom',
) );

// Helper to patch widget settings
function mm_na_patch( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            $cb( $el['settings'] );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_na_patch( $el['elements'], $id, $cb );
        }
    }
}

// Add New Arrival to Footer Quick Links
$footer = get_page_by_path( 'marinemart-footer', OBJECT, 'elementskit_template' );
if ( $footer ) {
    $fd = json_decode( get_post_meta( $footer->ID, '_elementor_data', true ), true );
    mm_na_patch( $fd, '12939405', function ( &$s ) {
        $s['icon_list'] = array(
            array( '_id' => 'ql1', 'text' => 'Home',               'link' => array( 'url' => home_url( '/' ) ) ),
            array( '_id' => 'ql2', 'text' => 'About Us',           'link' => array( 'url' => home_url( '/about-us/' ) ) ),
            array( '_id' => 'ql3', 'text' => 'Our Products',       'link' => array( 'url' => home_url( '/shop/' ) ) ),
            array( '_id' => 'ql8', 'text' => 'New Arrival',        'link' => array( 'url' => home_url( '/new-arrival/' ) ) ),
            array( '_id' => 'ql4', 'text' => 'Contact Us',         'link' => array( 'url' => home_url( '/contact-us/' ) ) ),
            array( '_id' => 'ql5', 'text' => 'Shipping & Returns', 'link' => array( 'url' => home_url( '/shipping-and-returns/' ) ) ),
            array( '_id' => 'ql6', 'text' => 'Privacy Policy',     'link' => array( 'url' => home_url( '/privacy-policy/' ) ) ),
            array( '_id' => 'ql7', 'text' => 'Terms & Conditions', 'link' => array( 'url' => home_url( '/terms-and-conditions/' ) ) ),
        );
    } );
    update_post_meta( $footer->ID, '_elementor_data', wp_slash( wp_json_encode( $fd ) ) );
}

// Add New Arrival to Offcanvas Drawer
$oc = get_page_by_path( 'dynamic-content-widget-2269f41-99', OBJECT, 'elementskit_content' );
if ( $oc ) {
    $od = json_decode( get_post_meta( $oc->ID, '_elementor_data', true ), true );
    mm_na_patch( $od, 'mmoctxt', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart — Est. 2005 (Bhavnagar &amp; Alang)</strong><br>Plot No – 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar 364060, Gujarat.</p><ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li><li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">About Us</a></li><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Our Products</a></li><li><a href="' . esc_url( home_url( '/new-arrival/' ) ) . '">New Arrival</a></li><li><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Contact Us</a></li><li><a href="' . esc_url( home_url( '/my-account/' ) ) . '">My Account</a></li><li><a href="' . esc_url( home_url( '/cart/' ) ) . '">Parts Cart</a></li></ul><p><strong>WhatsApp:</strong> <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a><br><strong>Call:</strong> <a href="tel:+919374929806">+91 93749 29806</a><br><strong>Email:</strong> <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a><br><strong>Hours:</strong> Mon–Sat, 9am–8pm</p>';
    } );
    update_post_meta( $oc->ID, '_elementor_data', wp_slash( wp_json_encode( $od ) ) );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
flush_rewrite_rules();

WP_CLI::success( "Created New Arrival page (ID={$na_id}) and added New Arrival to Primary Menu, Footer & Offcanvas." );
