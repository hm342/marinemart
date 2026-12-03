<?php
/**
 * Create clean dedicated pages for Company Profile, Our Mission, Business Policy,
 * and Ex. Marine Engineers (centered top heading + verbatim old-site description),
 * update Policy pages without fabricated SLAs, link the 4 About Us pillar cards,
 * and remove all fabricated testimonials, 24h claims, and residual Latin copy.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function mm_patch_el( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            if ( ! isset( $el['settings'] ) || ! is_array( $el['settings'] ) ) {
                $el['settings'] = array();
            }
            $cb( $el['settings'], $el );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_patch_el( $el['elements'], $id, $cb );
        }
    }
}

/**
 * Create or update a clean single-heading-top-center + description Elementor page.
 */
function mm_upsert_clean_doc_page( string $slug, string $title, string $html_body, string $id_prefix ): int {
    $existing = get_page_by_path( $slug, OBJECT, 'page' );
    $args     = array(
        'post_title'   => $title,
        'post_name'    => $slug,
        'post_content' => wp_kses_post( $html_body ),
        'post_status'  => 'publish',
        'post_type'    => 'page',
    );
    if ( $existing ) {
        $args['ID'] = $existing->ID;
        $pid        = wp_update_post( $args );
    } else {
        $pid = wp_insert_post( $args );
    }

    $elements = array(
        array(
            'id'       => $id_prefix . 'sec',
            'elType'   => 'section',
            'settings' => array(
                'layout'        => 'boxed',
                'content_width' => array( 'unit' => 'px', 'size' => 860, 'sizes' => array() ),
                'padding'       => array( 'unit' => 'px', 'top' => '64', 'right' => '24', 'bottom' => '72', 'left' => '24', 'isLinked' => false ),
            ),
            'elements' => array(
                array(
                    'id'       => $id_prefix . 'col',
                    'elType'   => 'column',
                    'settings' => array( '_column_size' => 100 ),
                    'elements' => array(
                        array(
                            'id'         => $id_prefix . 'h1',
                            'elType'     => 'widget',
                            'widgetType' => 'heading',
                            'settings'   => array(
                                'title'       => $title,
                                'header_size' => 'h1',
                                'align'       => 'center',
                                'title_color' => '#0B1F3A',
                            ),
                        ),
                        array(
                            'id'         => $id_prefix . 'div',
                            'elType'     => 'widget',
                            'widgetType' => 'divider',
                            'settings'   => array(
                                'align' => 'center',
                                'width' => array( 'unit' => 'px', 'size' => 60, 'sizes' => array() ),
                                'color' => '#D14320',
                                'weight'=> array( 'unit' => 'px', 'size' => 3, 'sizes' => array() ),
                                'gap'   => array( 'unit' => 'px', 'size' => 18, 'sizes' => array() ),
                            ),
                        ),
                        array(
                            'id'         => $id_prefix . 'txt',
                            'elType'     => 'widget',
                            'widgetType' => 'text-editor',
                            'settings'   => array(
                                'editor' => '<div class="mm-doc-body">' . $html_body . '<p class="mm-doc-back"><a href="' . esc_url( home_url( '/about-us/' ) ) . '">&larr; Back to About Us</a></p></div>',
                            ),
                        ),
                    ),
                ),
            ),
        ),
    );

    update_post_meta( $pid, '_elementor_edit_mode', 'builder' );
    update_post_meta( $pid, '_elementor_template_type', 'wp-page' );
    update_post_meta( $pid, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
    update_post_meta( $pid, '_wp_page_template', 'elementor_header_footer' );
    update_post_meta( $pid, '_elementor_data', wp_slash( wp_json_encode( $elements ) ) );

    return (int) $pid;
}

// 1. Dedicated clean pages (exact verbatim non-product copy from original Marine Mart site)
mm_upsert_clean_doc_page(
    'company-profile',
    'Company Profile',
    '<p><strong>Marine Mart</strong> was established in the year 2005. The company is based in Bhavnagar, Gujarat. The company under the motivating leadership of the CEO, <strong>Mr. Mehul</strong>, has traversed new avenues in Exporting and Supplying Marine Equipments and Spares. The accomplishment of the company is dedicated to the adroit workforce comprising of Ex. Marine Engineers &amp; Technicians.</p>'
    . '<p>Marine Mart is measured one of the most trusted &amp; reputed Marine Spares Suppliers in Indian &amp; abroad market.</p>'
    . '<h2>Resources</h2>'
    . '<p>We are well equipped with all kinds of resources for successfully meeting the requirement of the clients. The products are obtained from Asia&rsquo;s biggest Ship Breaking Yard named &ldquo;ALANG&rdquo;. We are also capable of providing any unusual marine products at the quickest time as we are in constant touch with all scrap yards in the region.</p>'
    . '<h2>Quality Assurance</h2>'
    . '<p>We are guided by a set of quality control policy according to which each and every product that we supply is properly tested on different parameters. Our experts ensure that the Marine Equipments and Spares are in excellent working condition and have good reuse value. Quality tests carried out on the Marine Equipments and Spares include:</p>'
    . '<ul><li>Hydro Testing</li><li>Ultra sonic test</li><li>MPI Testing</li></ul>'
    . '<h2>Network</h2>'
    . '<p>We have developed a well coordinated business network that is spread not only from India but also in the international market. Our products are currently exported in countries like Greece, Germany, Singapore, UAE, etc. The existence of this network has also assisted in timely and efficient shipment of the Marine Equipments and Spares.</p>',
    'mmcp'
);

mm_upsert_clean_doc_page(
    'our-mission',
    'Our Mission',
    '<p>Our Business Goal is to help Our Clients Succeed by Supplying Genuine Marine Spares &amp; Machinery.</p>'
    . '<p>Faith, Simplicity &amp; Quality of Products &amp; Services are three major foundations of the way we work.</p>',
    'mmom'
);

mm_upsert_clean_doc_page(
    'business-policy',
    'Business Policy',
    '<p>We are here for durable selling &amp; favor to set up long-term business dealings with all our customers. This is greatest convey by our customers who are doing selling with us since last 15+ years.</p>',
    'mmbp'
);

mm_upsert_clean_doc_page(
    'ex-marine-engineers',
    'Ex. Marine Engineers',
    '<p>The accomplishment of the company is dedicated to the adroit workforce comprising of Ex. Marine Engineers &amp; Technicians.</p>'
    . '<h2>Quality Assurance</h2>'
    . '<p>We are guided by a set of quality control policy according to which each and every product that we supply is properly tested on different parameters. Our experts ensure that the Marine Equipments and Spares are in excellent working condition and have good reuse value. Quality tests carried out on the Marine Equipments and Spares include:</p>'
    . '<ul><li>Hydro Testing</li><li>Ultra sonic test</li><li>MPI Testing</li></ul>',
    'mmem'
);

// 2. Policy Pages (factual, zero fabricated 24h / 7-day / warranty claims, centered heading layout)
mm_upsert_clean_doc_page(
    'privacy-policy',
    'Privacy Policy',
    '<p><strong>Marine Mart</strong> (Plot No &ndash; 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar &ndash; 364060, Gujarat, India) collects contact, shipping, GSTIN, and vessel delivery details solely to process marine equipment inquiries, quotations, and orders.</p>'
    . '<p>For privacy questions or updates to your inquiry details, contact us at <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a>, WhatsApp <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a>, or call <a href="tel:+919374929806">+91 93749 29806</a> (Monday&ndash;Saturday, 9am&ndash;8pm).</p>',
    'mmpp'
);

mm_upsert_clean_doc_page(
    'terms-and-conditions',
    'Terms &amp; Conditions',
    '<p>Marine Mart supplies new and used ship machinery, marine equipments, and spares sourced from Bhavnagar and Alang, Gujarat, India. Part numbers, model references, and condition grades are listed per item for buyer verification prior to purchase or quotation.</p>'
    . '<p>All inquiries, pricing confirmations, applicable GST billing, and inspection requirements are confirmed directly with our sales desk at <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a> or <a href="tel:+919374929806">+91 93749 29806</a>.</p>',
    'mmtc'
);

mm_upsert_clean_doc_page(
    'shipping-and-returns',
    'Shipping &amp; Returns',
    '<p>Marine Mart supplies and exports marine equipments and spares across India and international destinations including Greece, Germany, Singapore, UAE, and worldwide.</p>'
    . '<p>Each supplied unit is tested on parameters including Hydro Testing, Ultra sonic test, and MPI Testing. Dispatch mode, freight terms, and inspection documentation are arranged per order &mdash; please contact <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a> or WhatsApp <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a> for shipment coordination or support.</p>',
    'mmsr'
);

// 3. Link 4 pillar cards on About Us (post 45) to their dedicated pages & assign distinct images + scrub fake review heading
$about = get_page_by_path( 'about-us', OBJECT, 'page' );
$media = get_option( 'marinemart_seeded_media', array() );
if ( $about ) {
    $ad = json_decode( get_post_meta( $about->ID, '_elementor_data', true ), true );

    $cards = array(
        array( 'team' => '5054ca97', 'link_id' => '33ad3ca8', 'slug' => '/company-profile/',      'img_key' => 'hero',       'short' => 'Established in 2005 in Bhavnagar, Gujarat under CEO Mr. Mehul.' ),
        array( 'team' => '3f79d9d7', 'link_id' => '776f5594', 'slug' => '/our-mission/',          'img_key' => 'phe',        'short' => 'Faith, Simplicity & Quality of Products & Services.' ),
        array( 'team' => '6e45f67',  'link_id' => '1179081d', 'slug' => '/business-policy/',      'img_key' => 'automation', 'short' => 'Long-term business dealings with customers for 15+ years.' ),
        array( 'team' => '68eb66fa', 'link_id' => '3ebd0476', 'slug' => '/ex-marine-engineers/', 'img_key' => 'pumps',      'short' => 'Ex. Marine Engineers & Technicians conducting Hydro, Ultrasonic & MPI tests.' ),
    );

    foreach ( $cards as $c ) {
        $img = $media[ $c['img_key'] ] ?? array();
        mm_patch_el( $ad, $c['team'], function ( &$s ) use ( $c, $img ) {
            $s['ekit_team_social_icons']      = array();
            $s['ekit_team_short_description'] = $c['short'];
            if ( ! empty( $img['id'] ) && ! empty( $img['url'] ) ) {
                $s['ekit_team_image'] = array( 'id' => (int) $img['id'], 'url' => $img['url'] );
            }
        } );
        mm_patch_el( $ad, $c['link_id'], function ( &$s ) use ( $c ) {
            if ( ! empty( $s['icon_list'][0] ) ) {
                $s['icon_list'][0]['link'] = array( 'url' => home_url( $c['slug'] ) );
            }
        } );
    }

    mm_patch_el( $ad, '157695e6', function ( &$s ) {
        $s['title'] = 'Resources, QA &amp; Network';
    } );
    mm_patch_el( $ad, '7be4f084', function ( &$s ) {
        $s['editor'] = 'Marine equipments sourced from Alang, tested in Bhavnagar, and exported to Greece, Germany, Singapore, UAE, and worldwide.';
    } );

    update_post_meta( $about->ID, '_elementor_data', wp_slash( wp_json_encode( $ad ) ) );
}

// 4. Scrub fabricated claims on Home (post 44)
$home = get_page_by_path( 'home', OBJECT, 'page' );
if ( $home ) {
    $hd = json_decode( get_post_meta( $home->ID, '_elementor_data', true ), true );
    mm_patch_el( $hd, '393e0fe3', function ( &$s ) {
        if ( ! empty( $s['flexslider_list'][0]['desc_text'] ) ) {
            $s['flexslider_list'][0]['desc_text'] = 'Hydro, Ultrasonic &amp; MPI tested Danfoss switches, Bosch Rexroth &amp; B&uuml;rkert valves, and Alfa Laval PHE plates &amp; gaskets sourced from Alang.';
        }
    } );
    mm_patch_el( $hd, '3323d7cf', function ( &$s ) {
        $s['editor'] = '<p>Tested marine equipments and spares sourced from Alang and supplied from Bhavnagar, Gujarat (Est. 2005).</p>';
    } );
    mm_patch_el( $hd, '33fde2fd', function ( &$s ) {
        $s['title'] = 'Bhavnagar &amp; Alang';
    } );
    mm_patch_el( $hd, '604c5628', function ( &$s ) {
        $s['title'] = 'Est.';
    } );
    mm_patch_el( $hd, '623c5ca3', function ( &$s ) {
        $s['title'] = '2005';
    } );
    mm_patch_el( $hd, '6ca94489', function ( &$s ) {
        $s['editor'] = '<p>Hydro Testing, Ultra sonic test &amp; MPI tested Plate Heat Exchanger units, titanium plates, and gaskets.</p>';
    } );
    update_post_meta( $home->ID, '_elementor_data', wp_slash( wp_json_encode( $hd ) ) );
}

// 5. Replace fabricated testimonial & Latin templates (64, 65, 66, 67) cleanly with real Marine Mart QA/Export facts
$tpl64 = get_post( 64 );
if ( $tpl64 ) {
    $d64 = json_decode( (string) get_post_meta( 64, '_elementor_data', true ), true );
    if ( is_array( $d64 ) ) {
        mm_patch_el( $d64, '29e134a2', function ( &$s ) {
            $s['editor'] = '<p>Marine Mart was established in the year 2005 in Bhavnagar, Gujarat. Under CEO Mr. Mehul, our team of Ex. Marine Engineers &amp; Technicians supplies Hydro, Ultrasonic &amp; MPI tested marine equipments and spares sourced from Alang.</p>';
        } );
        mm_patch_el( $d64, '889e781', function ( &$s ) {
            $s['title'] = 'Marine Mart (Est. 2005)';
        } );
        mm_patch_el( $d64, '5840340a', function ( &$s ) {
            $s['title'] = 'Bhavnagar &amp; Alang &middot; Export Network: Greece, Germany, Singapore, UAE';
        } );
        update_post_meta( 64, '_elementor_data', wp_slash( wp_json_encode( $d64 ) ) );
    }
}

$tpl_map = array(
    65 => array(
        'title' => 'Resources &mdash; Alang Ship Breaking Yard',
        'body'  => 'We are well equipped with all kinds of resources for successfully meeting the requirement of the clients. The products are obtained from Asia&rsquo;s biggest Ship Breaking Yard named &ldquo;ALANG&rdquo;.',
    ),
    66 => array(
        'title' => 'Quality Assurance &mdash; Tested Parameters',
        'body'  => 'Each and every product that we supply is properly tested on Hydro Testing, Ultra sonic test, and MPI Testing to ensure excellent working condition and good reuse value.',
    ),
    67 => array(
        'title' => 'Global Network &amp; Business Policy',
        'body'  => 'Our products are exported to Greece, Germany, Singapore, UAE, and worldwide. Faith, Simplicity &amp; Quality of Products &amp; Services are three major foundations of the way we work.',
    ),
);
foreach ( $tpl_map as $tid => $info ) {
    $dt = json_decode( (string) get_post_meta( $tid, '_elementor_data', true ), true );
    if ( is_array( $dt ) ) {
        mm_patch_el( $dt, '60b669e4', function ( &$s ) use ( $info ) {
            $s['description_text'] = $info['title'];
        } );
        mm_patch_el( $dt, '5f7ba26d', function ( &$s ) use ( $info ) {
            $s['editor'] = '<p>' . $info['body'] . '</p>';
        } );
        update_post_meta( $tid, '_elementor_data', wp_slash( wp_json_encode( $dt ) ) );
    }
}

// 6. Align Post 40 with exact real testing methods (Hydro Testing, Ultra sonic test, MPI Testing)
wp_update_post( array(
    'ID'           => 40,
    'post_title'   => 'Quality Testing of Marine Spares: Hydro, Ultrasonic & MPI Inspection',
    'post_content' => '<p>Every ship-removed marine equipment and spare part supplied by Marine Mart in Bhavnagar &amp; Alang is inspected on tested parameters including Hydro Testing, Ultra sonic test, and MPI Testing to verify working condition and reuse value before supply to domestic and international buyers.</p>',
) );

// 7. Update Footer Quick Links & Offcanvas Drawer to include Company Profile, Our Mission, Business Policy
$footer = get_page_by_path( 'marinemart-footer', OBJECT, 'elementskit_template' );
if ( $footer ) {
    $fd = json_decode( get_post_meta( $footer->ID, '_elementor_data', true ), true );
    mm_patch_el( $fd, '12939405', function ( &$s ) {
        $s['icon_list'] = array(
            array( '_id' => 'ql1', 'text' => 'Home',               'link' => array( 'url' => home_url( '/' ) ) ),
            array( '_id' => 'ql2', 'text' => 'About Us',           'link' => array( 'url' => home_url( '/about-us/' ) ) ),
            array( '_id' => 'ql3', 'text' => 'Company Profile',    'link' => array( 'url' => home_url( '/company-profile/' ) ) ),
            array( '_id' => 'ql4', 'text' => 'Our Mission',        'link' => array( 'url' => home_url( '/our-mission/' ) ) ),
            array( '_id' => 'ql5', 'text' => 'Business Policy',    'link' => array( 'url' => home_url( '/business-policy/' ) ) ),
            array( '_id' => 'ql6', 'text' => 'Our Products',       'link' => array( 'url' => home_url( '/shop/' ) ) ),
            array( '_id' => 'ql7', 'text' => 'New Arrival',        'link' => array( 'url' => home_url( '/new-arrival/' ) ) ),
            array( '_id' => 'ql8', 'text' => 'Contact Us',         'link' => array( 'url' => home_url( '/contact-us/' ) ) ),
            array( '_id' => 'ql9', 'text' => 'Privacy Policy',     'link' => array( 'url' => home_url( '/privacy-policy/' ) ) ),
            array( '_id' => 'ql10', 'text' => 'Terms & Conditions','link' => array( 'url' => home_url( '/terms-and-conditions/' ) ) ),
            array( '_id' => 'ql11', 'text' => 'Shipping & Returns','link' => array( 'url' => home_url( '/shipping-and-returns/' ) ) ),
        );
    } );
    update_post_meta( $footer->ID, '_elementor_data', wp_slash( wp_json_encode( $fd ) ) );
}

$oc = get_page_by_path( 'dynamic-content-widget-2269f41-99', OBJECT, 'elementskit_content' );
if ( $oc ) {
    $od = json_decode( get_post_meta( $oc->ID, '_elementor_data', true ), true );
    mm_patch_el( $od, 'mmoctxt', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart &mdash; Est. 2005 (Bhavnagar &amp; Alang)</strong><br>Plot No &ndash; 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar 364060, Gujarat.</p><ul><li><a href="' . esc_url( home_url( '/' ) ) . '">Home</a></li><li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">About Us</a></li><li><a href="' . esc_url( home_url( '/company-profile/' ) ) . '">Company Profile</a></li><li><a href="' . esc_url( home_url( '/our-mission/' ) ) . '">Our Mission</a></li><li><a href="' . esc_url( home_url( '/business-policy/' ) ) . '">Business Policy</a></li><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Our Products</a></li><li><a href="' . esc_url( home_url( '/new-arrival/' ) ) . '">New Arrival</a></li><li><a href="' . esc_url( home_url( '/contact-us/' ) ) . '">Contact Us</a></li><li><a href="' . esc_url( home_url( '/my-account/' ) ) . '">My Account</a></li><li><a href="' . esc_url( home_url( '/cart/' ) ) . '">Parts Cart</a></li></ul><p><strong>WhatsApp:</strong> <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a><br><strong>Call:</strong> <a href="tel:+919374929806">+91 93749 29806</a><br><strong>Email:</strong> <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a><br><strong>Hours:</strong> Mon&ndash;Sat, 9am&ndash;8pm</p>';
    } );
    update_post_meta( $oc->ID, '_elementor_data', wp_slash( wp_json_encode( $od ) ) );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
flush_rewrite_rules();

// Permanently purge trashed Chakta demo pages & old revisions so zero demo Latin/SLA text stays in DB
global $wpdb;
$trashed = get_posts( array( 'post_type' => 'page', 'post_status' => 'trash', 'numberposts' => -1 ) );
foreach ( $trashed as $tp ) {
    wp_delete_post( $tp->ID, true );
}
$wpdb->query( "DELETE FROM {$wpdb->posts} WHERE post_type = 'revision' AND (post_content LIKE '%24–48 hours%' OR post_content LIKE '%within 7 days%')" );

// Verify zero residual fake strings or Latin copy across posts/postmeta
$bad = 0;
foreach ( array( 'Capt. Rajesh Mehta', 'Sed ut perspiciatis', 'within 24 hours', '24–48 hours', 'within 7 days' ) as $needle ) {
    $c1 = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s", '%' . $wpdb->esc_like( $needle ) . '%' ) );
    $c2 = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->posts} WHERE post_content LIKE %s", '%' . $wpdb->esc_like( $needle ) . '%' ) );
    if ( $c1 + $c2 > 0 ) {
        WP_CLI::warning( "Remaining '{$needle}' meta={$c1} post={$c2}" );
        $bad += $c1 + $c2;
    }
}

WP_CLI::success( "Created dedicated pillar pages (/company-profile/, /our-mission/, /business-policy/, /ex-marine-engineers/), linked 4 About Us cards, updated Policy pages, and scrubbed fake/Latin strings (residual={$bad})." );
