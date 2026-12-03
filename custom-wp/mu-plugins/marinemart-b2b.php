<?php
/**
 * Plugin Name: MarineMart B2B & WooCommerce Core
 * Description: Marine spare parts & PHE B2B enhancements: _mpn/_hsn_code/_class_approval/_inquiry_mode, SKU/MPN search, heavy-freight shipping guard, Gujarat GSTIN checkout fields, and hybrid Cart/RFQ/WhatsApp UI.
 * Version: 1.1.0
 * Requires PHP: 8.2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

define( 'MARINEMART_WHATSAPP_NUMBER', '919727970078' );

/**
 * 0. Clean Shop Archive Configuration (single H1, 3-column grid, no redundant Additional Info tab)
 */
add_filter( 'woocommerce_show_page_title', '__return_false' );

add_filter( 'loop_shop_columns', function () {
    return 3;
}, 99 );

add_filter( 'woocommerce_product_tabs', function ( $tabs ) {
    unset( $tabs['additional_information'] );
    return $tabs;
}, 98 );

/**
 * 1. Register Custom Product Meta Fields in WP-Admin (Product Data > General)
 */
add_action( 'woocommerce_product_options_general_product_data', function () {
    echo '<div class="options_group">';
    woocommerce_wp_text_input( array(
        'id'          => '_mpn',
        'label'       => __( 'OEM Part No. (MPN)', 'marinemart' ),
        'placeholder' => 'e.g. 7W-2743, 00209273, MBC 5100',
        'desc_tip'    => true,
        'description' => __( 'Exact manufacturer part number indexed for buyer search.', 'marinemart' ),
    ) );
    woocommerce_wp_text_input( array(
        'id'          => '_hsn_code',
        'label'       => __( 'Indian HSN Code', 'marinemart' ),
        'placeholder' => 'e.g. 84818090',
        'desc_tip'    => true,
        'description' => __( '8-digit HSN code for GST invoicing.', 'marinemart' ),
    ) );
    woocommerce_wp_text_input( array(
        'id'          => '_class_approval',
        'label'       => __( 'Class / Test Status', 'marinemart' ),
        'placeholder' => 'e.g. DNV / LR / Bench Tested OK',
        'desc_tip'    => true,
        'description' => __( 'Marine classification or workshop test status.', 'marinemart' ),
    ) );
    woocommerce_wp_select( array(
        'id'          => '_inquiry_mode',
        'label'       => __( 'Purchase / Inquiry Mode', 'marinemart' ),
        'options'     => array(
            'standard'   => __( 'Standard (Add to Cart)', 'marinemart' ),
            'hybrid'     => __( 'Hybrid (Add to Cart + RFQ & WhatsApp)', 'marinemart' ),
            'quote_only' => __( 'Quote Only (Hide Cart, RFQ & WhatsApp)', 'marinemart' ),
        ),
        'desc_tip'    => true,
        'description' => __( 'Controls Cart vs Request-a-Quote behavior on Shop and Single Product pages.', 'marinemart' ),
    ) );
    echo '</div>';
} );

add_action( 'woocommerce_process_product_meta', function ( $post_id ) {
    $fields = array( '_mpn', '_hsn_code', '_class_approval', '_inquiry_mode' );
    foreach ( $fields as $key ) {
        if ( isset( $_POST[ $key ] ) ) {
            $val = sanitize_text_field( wp_unslash( $_POST[ $key ] ) );
            if ( '_inquiry_mode' === $key && ! in_array( $val, array( 'standard', 'hybrid', 'quote_only' ), true ) ) {
                $val = 'hybrid';
            }
            update_post_meta( $post_id, $key, $val );
        }
    }
} );

function marinemart_get_inquiry_mode( WC_Product $product ): string {
    $mode = (string) $product->get_meta( '_inquiry_mode' );
    if ( ! in_array( $mode, array( 'standard', 'hybrid', 'quote_only' ), true ) ) {
        $mode = $product->get_price() === '' ? 'quote_only' : 'hybrid';
    }
    if ( $product->get_price() === '' && ! $product->is_type( 'variable' ) ) {
        return 'quote_only';
    }
    return $mode;
}

/**
 * 2. Suppress Purchasability & Customize Price HTML for quote_only Products
 */
add_filter( 'woocommerce_is_purchasable', function ( $purchasable, $product ) {
    if ( $product instanceof WC_Product && 'quote_only' === marinemart_get_inquiry_mode( $product ) ) {
        return false;
    }
    return $purchasable;
}, 10, 2 );

add_filter( 'woocommerce_get_price_html', function ( $price_html, $product ) {
    if ( $product instanceof WC_Product && 'quote_only' === marinemart_get_inquiry_mode( $product ) ) {
        return '<span class="mm-price-request">' . esc_html__( 'Price on Request', 'marinemart' ) . '</span>';
    }
    return $price_html;
}, 10, 2 );

/**
 * Suppress WooCommerce's duplicate "Read more" loop button on quote_only cards
 */
add_filter( 'woocommerce_loop_add_to_cart_link', function ( $html, $product ) {
    if ( $product instanceof WC_Product && 'quote_only' === marinemart_get_inquiry_mode( $product ) ) {
        return '';
    }
    return $html;
}, 20, 2 );

/**
 * 3. Clean Typographic Card Meta (Quiet Inline Line — Zero Pill Slop)
 */
add_action( 'woocommerce_after_shop_loop_item_title', function () {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    $mpn       = (string) $product->get_meta( '_mpn' );
    $brand     = $product->get_attribute( 'pa_oem_brand' );
    $condition = $product->get_attribute( 'pa_condition' );
    $cond_short = str_replace(
        array( 'Refurbished / Ship-Removed Tested', 'New (OEM Boxed)', 'Unused Surplus' ),
        array( 'Tested Surplus', 'New OEM', 'Unused Surplus' ),
        (string) $condition
    );

    $parts = array();
    if ( $brand ) {
        $parts[] = esc_html( $brand );
    }
    if ( $cond_short ) {
        $parts[] = esc_html( $cond_short );
    }

    echo '<div class="mm-card-meta-line">';
    if ( $product->is_in_stock() ) {
        echo '<span class="mm-dot-stock" aria-label="In Stock"></span>';
    }
    echo implode( ' &middot; ', $parts );
    echo '</div>';

    if ( $mpn ) {
        echo '<div class="mm-mpn-line mm-mpn">MPN <strong>' . esc_html( $mpn ) . '</strong></div>';
    }
}, 5 );

/**
 * 4. Archive & Single Product Hybrid RFQ + WhatsApp CTAs
 */
function marinemart_get_quote_urls( WC_Product $product ): array {
    $title     = $product->get_name();
    $sku       = $product->get_sku();
    $mpn       = (string) $product->get_meta( '_mpn' );
    $condition = $product->get_attribute( 'pa_condition' );
    $perm      = get_permalink( $product->get_id() );

    $wa_text = sprintf(
        'Hi MarineMart, please share quote & availability for: %s | SKU: %s | MPN: %s | Condition: %s | Link: %s',
        $title,
        $sku ? $sku : 'N/A',
        $mpn ? $mpn : 'N/A',
        $condition ? $condition : 'Standard',
        $perm
    );

    $rfq_url = add_query_arg(
        array(
            'rfq_product' => rawurlencode( $title ),
            'rfq_sku'     => rawurlencode( $sku ),
            'rfq_mpn'     => rawurlencode( $mpn ),
        ),
        home_url( '/contact-us/' )
    );

    return array(
        'whatsapp' => 'https://wa.me/' . MARINEMART_WHATSAPP_NUMBER . '?text=' . rawurlencode( $wa_text ),
        'rfq'      => $rfq_url,
    );
}

add_action( 'woocommerce_after_shop_loop_item', function () {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    if ( 'quote_only' === marinemart_get_inquiry_mode( $product ) ) {
        $urls = marinemart_get_quote_urls( $product );
        echo '<a class="button mm-card-rfq-btn" href="' . esc_url( $urls['rfq'] ) . '">' . esc_html__( 'Request Quote', 'marinemart' ) . '</a>';
    }
}, 15 );

add_action( 'woocommerce_single_product_summary', function () {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }
    $mode      = marinemart_get_inquiry_mode( $product );
    $mpn       = (string) $product->get_meta( '_mpn' );
    $hsn       = (string) $product->get_meta( '_hsn_code' );
    $approval  = (string) $product->get_meta( '_class_approval' );
    $condition = $product->get_attribute( 'pa_condition' );
    $brand     = $product->get_attribute( 'pa_oem_brand' );

    $meta_items = array_filter( array( $brand, $condition, $approval ) );
    if ( ! empty( $meta_items ) ) {
        echo '<div class="mm-single-meta"><span class="mm-dot-stock"></span>' . esc_html( implode( '  ·  ', $meta_items ) ) . '</div>';
    }

    if ( $mpn || $hsn ) {
        echo '<div class="mm-single-ids">';
        if ( $mpn ) {
            echo '<span class="mm-mpn">Part No (MPN): <strong>' . esc_html( $mpn ) . '</strong></span>';
        }
        if ( $hsn ) {
            echo '<span>HSN: <strong>' . esc_html( $hsn ) . '</strong></span>';
        }
        echo '</div>';
    }

    if ( in_array( $mode, array( 'hybrid', 'quote_only' ), true ) ) {
        $urls = marinemart_get_quote_urls( $product );
        echo '<div class="mm-cta-stack">';
        echo '<a class="mm-btn-outline" href="' . esc_url( $urls['rfq'] ) . '">' . esc_html__( 'Request Formal Quote', 'marinemart' ) . '</a>';
        echo '<a class="mm-btn-whatsapp" target="_blank" rel="noopener" href="' . esc_url( $urls['whatsapp'] ) . '">' . esc_html__( 'WhatsApp Desk', 'marinemart' ) . '</a>';
        echo '</div>';
    }
}, 32 );

/**
 * 5. Clean Hairline Technical Specifications List (No Boxed/Zebra Table Slop)
 */
add_action( 'woocommerce_after_single_product_summary', function () {
    global $product;
    if ( ! $product instanceof WC_Product ) {
        return;
    }

    $rows = array();
    if ( $product->get_sku() ) {
        $rows[] = array( 'SKU', $product->get_sku() );
    }
    $mpn = (string) $product->get_meta( '_mpn' );
    if ( $mpn ) {
        $rows[] = array( 'Manufacturer Part Number (MPN)', $mpn );
    }
    $hsn = (string) $product->get_meta( '_hsn_code' );
    if ( $hsn ) {
        $rows[] = array( 'HSN Code', $hsn );
    }
    $approval = (string) $product->get_meta( '_class_approval' );
    if ( $approval ) {
        $rows[] = array( 'Inspection / Class Approval', $approval );
    }

    foreach ( $product->get_attributes() as $attr ) {
        $label = wc_attribute_label( $attr->get_name() );
        if ( $attr->is_taxonomy() ) {
            $terms = wc_get_product_terms( $product->get_id(), $attr->get_name(), array( 'fields' => 'names' ) );
            $val   = implode( ', ', $terms );
        } else {
            $val = implode( ', ', $attr->get_options() );
        }
        if ( $val ) {
            $rows[] = array( $label, $val );
        }
    }

    $rows[] = array( 'Dispatch Location', 'Bhavnagar / Alang, Gujarat, India (Worldwide Export)' );

    echo '<section class="mm-specs-section">';
    echo '<h2 class="mm-specs-heading">' . esc_html__( 'Technical Specifications', 'marinemart' ) . '</h2>';
    echo '<dl class="mm-specs-list">';
    foreach ( $rows as $r ) {
        echo '<div class="mm-spec-row"><dt>' . esc_html( $r[0] ) . '</dt><dd>' . esc_html( $r[1] ) . '</dd></div>';
    }
    echo '</dl></section>';
}, 8 );

/**
 * 6. Native Archive Banner & Clean Sidebar
 */
add_action( 'woocommerce_before_main_content', function () {
    if ( ! is_shop() && ! is_product_taxonomy() ) {
        return;
    }
    echo '<div class="mm-shop-banner">';
    echo '<h1 class="mm-shop-title">' . esc_html( woocommerce_page_title( false ) ) . '</h1>';
    echo '<p>' . esc_html__( 'Ready-stock marine automation, hydraulic & pneumatic valves, pumps, and Plate Heat Exchanger spares from Bhavnagar & Alang.', 'marinemart' ) . '</p>';
    echo '</div>';
    echo '<div class="mm-archive-layout">';
    echo '<aside class="mm-filter-sidebar" aria-label="Product Filters">';

    echo '<h3>' . esc_html__( 'Equipment Categories', 'marinemart' ) . '</h3>';
    $cats = get_terms( array( 'taxonomy' => 'product_cat', 'parent' => 0, 'hide_empty' => false ) );
    if ( ! is_wp_error( $cats ) && ! empty( $cats ) ) {
        echo '<ul class="mm-filter-list">';
        echo '<li><a href="' . esc_url( wc_get_page_permalink( 'shop' ) ) . '"><span>All Categories</span></a></li>';
        foreach ( $cats as $c ) {
            if ( 'uncategorized' === $c->slug ) {
                continue;
            }
            $link = get_term_link( $c );
            if ( ! is_wp_error( $link ) ) {
                echo '<li><a href="' . esc_url( $link ) . '"><span>' . esc_html( $c->name ) . '</span><span class="mm-count">' . intval( $c->count ) . '</span></a></li>';
            }
        }
        echo '</ul>';
    }

    foreach ( array( 'pa_oem_brand' => 'OEM Brands', 'pa_condition' => 'Condition' ) as $tax => $heading ) {
        if ( ! taxonomy_exists( $tax ) ) {
            continue;
        }
        $terms = get_terms( array( 'taxonomy' => $tax, 'hide_empty' => true ) );
        if ( ! is_wp_error( $terms ) && ! empty( $terms ) ) {
            echo '<h3>' . esc_html( $heading ) . '</h3><ul class="mm-filter-list">';
            foreach ( $terms as $t ) {
                $filter_key = 'filter_' . str_replace( 'pa_', '', $tax );
                $url        = add_query_arg( $filter_key, $t->slug, wc_get_page_permalink( 'shop' ) );
                echo '<li><a href="' . esc_url( $url ) . '"><span>' . esc_html( $t->name ) . '</span><span class="mm-count">' . intval( $t->count ) . '</span></a></li>';
            }
            echo '</ul>';
        }
    }

    echo '</aside><div class="mm-archive-results">';
}, 15 );

add_action( 'woocommerce_after_main_content', function () {
    if ( ! is_shop() && ! is_product_taxonomy() ) {
        return;
    }
    echo '</div></div>';
}, 15 );

/**
 * 7. Extend Search to Index _sku and _mpn
 */
add_filter( 'posts_join', function ( $join, $query ) {
    global $wpdb;
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $join .= " LEFT JOIN {$wpdb->postmeta} AS mm_pm ON ({$wpdb->posts}.ID = mm_pm.post_id AND mm_pm.meta_key IN ('_sku', '_mpn')) ";
    }
    return $join;
}, 10, 2 );

add_filter( 'posts_search', function ( $search, $query ) {
    global $wpdb;
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() && ! empty( $search ) ) {
        $term = $query->get( 's' );
        if ( $term ) {
            $like       = '%' . $wpdb->esc_like( $term ) . '%';
            $extra      = $wpdb->prepare( " OR (mm_pm.meta_value LIKE %s)", $like );
            $pw_pattern = '/\)\s*(\s+AND\s+\(\s*' . preg_quote( $wpdb->posts, '/' ) . '\.post_password\s*=\s*\'\'\s*\)\s*)$/';
            if ( preg_match( $pw_pattern, $search ) ) {
                $search = preg_replace( $pw_pattern, $extra . ')$1', $search, 1 );
            } else {
                $search = preg_replace( '/\)\s*$/', $extra . ')', $search, 1 );
            }
        }
    }
    return $search;
}, 10, 2 );

add_filter( 'posts_distinct', function ( $distinct, $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        return 'DISTINCT';
    }
    return $distinct;
}, 10, 2 );

/**
 * 8. Exclude `heavy-freight` Shipping Class from Free Shipping
 */
add_filter( 'woocommerce_package_rates', function ( $rates, $package ) {
    $has_heavy = false;
    if ( ! empty( $package['contents'] ) ) {
        foreach ( $package['contents'] as $item ) {
            if ( isset( $item['data'] ) && $item['data'] instanceof WC_Product ) {
                if ( 'heavy-freight' === $item['data']->get_shipping_class() ) {
                    $has_heavy = true;
                    break;
                }
            }
        }
    }
    if ( $has_heavy ) {
        foreach ( $rates as $rate_id => $rate ) {
            if ( 'free_shipping' === $rate->method_id ) {
                unset( $rates[ $rate_id ] );
            }
        }
    }
    return $rates;
}, 20, 2 );

/**
 * 9. B2B Checkout Fields (Company GSTIN, Vessel/IMO, PO Ref) + Validation + Order Display
 */
add_filter( 'woocommerce_checkout_fields', function ( $fields ) {
    $fields['billing']['billing_gstin'] = array(
        'label'       => __( 'GSTIN (Optional — for B2B Tax Invoice)', 'marinemart' ),
        'placeholder' => '24ABCDE1234F1Z5',
        'required'    => false,
        'class'       => array( 'form-row-wide' ),
        'priority'    => 35,
    );
    $fields['billing']['billing_vessel_imo'] = array(
        'label'       => __( 'Vessel Name / IMO Number (Optional)', 'marinemart' ),
        'placeholder' => 'e.g. MV Ocean Star / IMO 9123456',
        'required'    => false,
        'class'       => array( 'form-row-first' ),
        'priority'    => 115,
    );
    $fields['billing']['billing_po_ref'] = array(
        'label'       => __( 'Purchase Order (PO) Reference (Optional)', 'marinemart' ),
        'placeholder' => 'e.g. PO-2026-084',
        'required'    => false,
        'class'       => array( 'form-row-last' ),
        'priority'    => 116,
    );
    return $fields;
} );

add_action( 'woocommerce_checkout_process', function () {
    if ( ! empty( $_POST['billing_gstin'] ) ) {
        $gstin = strtoupper( sanitize_text_field( wp_unslash( $_POST['billing_gstin'] ) ) );
        if ( ! preg_match( '/^[0-9]{2}[A-Z]{5}[0-9]{4}[A-Z]{1}[1-9A-Z]{1}Z[0-9A-Z]{1}$/', $gstin ) ) {
            wc_add_notice( __( 'Please enter a valid 15-character Indian GSTIN (or leave blank).', 'marinemart' ), 'error' );
        }
    }
} );

add_action( 'woocommerce_checkout_update_order_meta', function ( $order_id ) {
    $order = wc_get_order( $order_id );
    if ( ! $order ) {
        return;
    }
    foreach ( array( 'billing_gstin', 'billing_vessel_imo', 'billing_po_ref' ) as $f ) {
        if ( ! empty( $_POST[ $f ] ) ) {
            $val = sanitize_text_field( wp_unslash( $_POST[ $f ] ) );
            if ( 'billing_gstin' === $f ) {
                $val = strtoupper( $val );
            }
            $order->update_meta_data( '_' . $f, $val );
        }
    }
    $order->save();
} );

add_action( 'woocommerce_admin_order_data_after_billing_address', function ( $order ) {
    foreach ( array( '_billing_gstin' => 'GSTIN', '_billing_vessel_imo' => 'Vessel / IMO', '_billing_po_ref' => 'PO Reference' ) as $k => $lbl ) {
        $v = $order->get_meta( $k );
        if ( $v ) {
            echo '<p><strong>' . esc_html( $lbl ) . ':</strong> ' . esc_html( $v ) . '</p>';
        }
    }
} );

add_filter( 'woocommerce_email_order_meta_fields', function ( $fields, $sent_to_admin, $order ) {
    foreach ( array( '_billing_gstin' => 'GSTIN', '_billing_vessel_imo' => 'Vessel / IMO', '_billing_po_ref' => 'PO Reference' ) as $k => $lbl ) {
        $v = $order->get_meta( $k );
        if ( $v ) {
            $fields[ $k ] = array( 'label' => $lbl, 'value' => $v );
        }
    }
    return $fields;
}, 10, 3 );

/**
 * 10. Pre-fill RFQ Contact Form from Query Params (React-compatible for MetForm)
 */
add_action( 'wp_footer', function () {
    if ( empty( $_GET['rfq_product'] ) ) {
        return;
    }
    $p   = sanitize_text_field( wp_unslash( $_GET['rfq_product'] ) );
    $sku = isset( $_GET['rfq_sku'] ) ? sanitize_text_field( wp_unslash( $_GET['rfq_sku'] ) ) : '';
    $mpn = isset( $_GET['rfq_mpn'] ) ? sanitize_text_field( wp_unslash( $_GET['rfq_mpn'] ) ) : '';
    $msg = sprintf( "Quote Request:\nProduct: %s\nSKU: %s\nMPN: %s\nQuantity: 1\nDelivery Port / City:", $p, $sku, $mpn );
    ?>
    <script>
    (function () {
      var rfqMsg = <?php echo wp_json_encode( $msg ); ?>;
      function applyRfqPrefill() {
        var ta = document.querySelector('textarea[name="mf-textarea"], .metform-form-content textarea, textarea[name*="textarea"]');
        if (!ta) return false;
        if (ta.value && ta.value.indexOf('Quote Request:') !== -1) return true;
        var setter = Object.getOwnPropertyDescriptor(window.HTMLTextAreaElement.prototype, 'value');
        if (setter && setter.set) {
          setter.set.call(ta, rfqMsg);
        } else {
          ta.value = rfqMsg;
        }
        ta.dispatchEvent(new Event('input', { bubbles: true }));
        ta.dispatchEvent(new Event('change', { bubbles: true }));
        return true;
      }
      document.addEventListener('DOMContentLoaded', function () {
        if (applyRfqPrefill()) return;
        var tries = 0;
        var timer = setInterval(function () {
          tries++;
          if (applyRfqPrefill() || tries > 30) clearInterval(timer);
        }, 200);
      });
    })();
    </script>
    <?php
} );

/**
 * 11. Keep Header "Our Products" Dropdown Synced Dynamically with WooCommerce Categories
 */
add_filter( 'wp_get_nav_menu_items', function ( $items, $menu ) {
    if ( is_admin() || ! is_array( $items ) || ! taxonomy_exists( 'product_cat' ) ) {
        return $items;
    }
    $products_parent_id = 0;
    foreach ( $items as $it ) {
        if ( isset( $it->title ) && 'Our Products' === wp_strip_all_tags( $it->title ) && empty( $it->menu_item_parent ) ) {
            $products_parent_id = (int) $it->ID;
            break;
        }
    }
    if ( ! $products_parent_id ) {
        return $items;
    }
    $terms = get_terms( array(
        'taxonomy'   => 'product_cat',
        'parent'     => 0,
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
    ) );
    if ( is_wp_error( $terms ) || empty( $terms ) ) {
        return $items;
    }

    $filtered = array();
    $inserted = false;
    foreach ( $items as $it ) {
        if ( (int) $it->menu_item_parent === $products_parent_id ) {
            continue;
        }
        $filtered[] = $it;
        if ( (int) $it->ID === $products_parent_id && ! $inserted ) {
            $inserted = true;
            $idx      = 1;
            foreach ( $terms as $term ) {
                if ( 'uncategorized' === $term->slug ) {
                    continue;
                }
                $tlink = get_term_link( $term );
                if ( is_wp_error( $tlink ) ) {
                    continue;
                }
                $virtual                   = new stdClass();
                $virtual->ID               = 900000 + (int) $term->term_id;
                $virtual->db_id            = $virtual->ID;
                $virtual->menu_item_parent = (string) $products_parent_id;
                $virtual->object_id        = (string) $term->term_id;
                $virtual->object           = 'product_cat';
                $virtual->type             = 'taxonomy';
                $virtual->type_label       = 'Product Category';
                $virtual->title            = $term->name;
                $virtual->url              = $tlink;
                $virtual->target           = '';
                $virtual->attr_title       = '';
                $virtual->description      = '';
                $virtual->classes          = array( 'menu-item', 'menu-item-type-taxonomy', 'menu-item-object-product_cat' );
                $virtual->xfn              = '';
                $virtual->menu_order       = $idx++;
                $filtered[]                = new WP_Post( (object) array( 'ID' => $virtual->ID, 'post_type' => 'nav_menu_item', 'post_status' => 'publish', 'post_title' => $term->name ) );
                $last_idx                  = count( $filtered ) - 1;
                foreach ( get_object_vars( $virtual ) as $k => $v ) {
                    $filtered[ $last_idx ]->$k = $v;
                }
            }
        }
    }
    $seq = 1;
    foreach ( $filtered as $item ) {
        $item->menu_order = $seq++;
    }
    return $filtered;
}, 20, 2 );
