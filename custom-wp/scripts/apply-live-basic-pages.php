<?php
/**
 * Apply authentic non-product basic page data (About Us, Contact Us, Footer,
 * Offcanvas, Header Topbar, Legal Pages & Social Links) from Marine Mart's live site.
 * Strictly NO product data imported.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function mm_live_patch( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            if ( ! isset( $el['settings'] ) || ! is_array( $el['settings'] ) ) {
                $el['settings'] = array();
            }
            $cb( $el['settings'], $el );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_live_patch( $el['elements'], $id, $cb );
        }
    }
}

$social_list = array(
    array( '_id' => 'soc1', 'social_icon' => array( 'value' => 'fab fa-facebook-f',  'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://www.facebook.com/Marine-Mart-151385528743882/', 'is_external' => 'on' ) ),
    array( '_id' => 'soc2', 'social_icon' => array( 'value' => 'fab fa-twitter',     'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://twitter.com/MarineMart21', 'is_external' => 'on' ) ),
    array( '_id' => 'soc3', 'social_icon' => array( 'value' => 'fab fa-linkedin-in', 'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://www.linkedin.com/in/marine-mart-9b13b0146/', 'is_external' => 'on' ) ),
    array( '_id' => 'soc4', 'social_icon' => array( 'value' => 'fab fa-pinterest-p', 'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://in.pinterest.com/MarineMart1/', 'is_external' => 'on' ) ),
    array( '_id' => 'soc5', 'social_icon' => array( 'value' => 'fab fa-youtube',     'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://www.youtube.com/channel/UCNc1SRp9saKqlLm6TOL0oCg', 'is_external' => 'on' ) ),
);

// 1. Update Header Topbar (WhatsApp & Bhavnagar)
$header = get_page_by_path( 'marinemart-header', OBJECT, 'elementskit_template' );
if ( $header ) {
    $hd = json_decode( get_post_meta( $header->ID, '_elementor_data', true ), true );
    mm_live_patch( $hd, '62bbfe5c', function ( &$s ) {
        $s['title'] = 'Marine Mart (Est. 2005) — Bhavnagar & Alang · WhatsApp: +91 97279 70078 · info@marinemartindia.in';
    } );
    update_post_meta( $header->ID, '_elementor_data', wp_slash( wp_json_encode( $hd ) ) );
}

// 2. Update Offcanvas Drawer (Real Bhavnagar Address, WhatsApp, Call, Email, Hours)
$oc = get_page_by_path( 'dynamic-content-widget-2269f41-99', OBJECT, 'elementskit_content' );
if ( $oc ) {
    $od = json_decode( get_post_meta( $oc->ID, '_elementor_data', true ), true );
    mm_live_patch( $od, 'mmochead', function ( &$s ) {
        $s['title'] = 'Marine Mart Desk';
    } );
    mm_live_patch( $od, 'mmoctxt', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart — Est. 2005 (Bhavnagar &amp; Alang)</strong><br>Plot No – 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar 364060, Gujarat.</p><ul><li><a href="' . esc_url( home_url( '/shop/' ) ) . '">Our Products</a></li><li><a href="' . esc_url( home_url( '/about-us/' ) ) . '">About Us</a></li><li><a href="' . esc_url( home_url( '/gallery/' ) ) . '">Equipment Gallery</a></li><li><a href="' . esc_url( home_url( '/faq/' ) ) . '">Technical FAQ</a></li><li><a href="' . esc_url( home_url( '/news/' ) ) . '">Marine Insights</a></li><li><a href="' . esc_url( home_url( '/my-account/' ) ) . '">My Account</a></li><li><a href="' . esc_url( home_url( '/cart/' ) ) . '">Parts Cart</a></li></ul><p><strong>WhatsApp:</strong> <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a><br><strong>Call:</strong> <a href="tel:+919374929806">+91 93749 29806</a><br><strong>Email:</strong> <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a><br><strong>Hours:</strong> Mon–Sat, 9am–8pm</p>';
    } );
    update_post_meta( $oc->ID, '_elementor_data', wp_slash( wp_json_encode( $od ) ) );
}

// 3. Update Global Footer (Real Bio, Socials, Address, Phone, Email, Copyright)
$footer = get_page_by_path( 'marinemart-footer', OBJECT, 'elementskit_template' );
if ( $footer ) {
    $fd = json_decode( get_post_meta( $footer->ID, '_elementor_data', true ), true );
    mm_live_patch( $fd, '542d67e1', function ( &$s ) {
        $s['editor'] = '<p>Established in 2005 in Bhavnagar, Gujarat, Marine Mart exports Hydro, Ultrasonic &amp; MPI tested marine spares and machinery sourced from Alang to Greece, Germany, Singapore, UAE, and worldwide.</p>';
    } );
    mm_live_patch( $fd, '2b841679', function ( &$s ) use ( $social_list ) {
        $s['social_icon_list'] = $social_list;
    } );
    mm_live_patch( $fd, '6daf4475', function ( &$s ) {
        $s['icon_list'] = array(
            array( '_id' => 'ct1', 'text' => 'Plot No – 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar 364060', 'selected_icon' => array( 'value' => 'fas fa-map-marker-alt', 'library' => 'fa-solid' ) ),
            array( '_id' => 'ct2', 'text' => 'info@marinemartindia.in', 'selected_icon' => array( 'value' => 'fas fa-envelope', 'library' => 'fa-solid' ), 'link' => array( 'url' => 'mailto:info@marinemartindia.in' ) ),
            array( '_id' => 'ct3', 'text' => 'WhatsApp: +91 97279 70078', 'selected_icon' => array( 'value' => 'fab fa-whatsapp', 'library' => 'fa-brands' ), 'link' => array( 'url' => 'https://wa.me/919727970078', 'is_external' => 'on' ) ),
            array( '_id' => 'ct4', 'text' => 'Call: +91 93749 29806 (Mon–Sat 9am–8pm)', 'selected_icon' => array( 'value' => 'fas fa-phone-alt', 'library' => 'fa-solid' ), 'link' => array( 'url' => 'tel:+919374929806' ) ),
        );
    } );
    mm_live_patch( $fd, '38c3afec', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart</strong></p>';
    } );
    mm_live_patch( $fd, '6d4595', function ( &$s ) {
        $s['editor'] = '<p>Bhavnagar, Gujarat, India (Est. 2005). All rights reserved.</p>';
    } );
    update_post_meta( $footer->ID, '_elementor_data', wp_slash( wp_json_encode( $fd ) ) );
}

// 4. Update About Us Page (Authentic Live Company Profile, CEO Mr. Mehul, Resources, QA, Network, Mission)
$about = get_page_by_path( 'about-us', OBJECT, 'page' );
if ( $about ) {
    $ad = json_decode( get_post_meta( $about->ID, '_elementor_data', true ), true );
    mm_live_patch( $ad, '6173f496', function ( &$s ) {
        if ( ! empty( $s['icon_list'][0] ) ) {
            $s['icon_list'][0]['link'] = array( 'url' => home_url( '/' ) );
        }
    } );
    mm_live_patch( $ad, '19b49b03', function ( &$s ) {
        $s['title'] = 'Company Profile';
    } );
    mm_live_patch( $ad, '79df03d', function ( &$s ) {
        $s['title'] = 'Marine Mart — Marine Equipment Supplier';
    } );
    mm_live_patch( $ad, '44e326e', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart</strong> was established in the year 2005. The company is based in Bhavnagar, Gujarat. The company under the motivating leadership of the CEO, <strong>Mr. Mehul</strong>, has traversed new avenues in Exporting and Supplying Marine Equipments and Spares. The accomplishment of the company is dedicated to the adroit workforce comprising of Ex. Marine Engineers &amp; Technicians.</p>';
    } );
    mm_live_patch( $ad, '1da03933', function ( &$s ) {
        $s['icon_list'] = array(
            array( '_id' => 'abchk1', 'text' => 'Hydro Testing', 'selected_icon' => array( 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ) ),
            array( '_id' => 'abchk2', 'text' => 'Ultra sonic test', 'selected_icon' => array( 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ) ),
            array( '_id' => 'abchk3', 'text' => 'MPI Testing', 'selected_icon' => array( 'value' => 'fas fa-check-circle', 'library' => 'fa-solid' ) ),
        );
    } );
    mm_live_patch( $ad, 'e3a0324', function ( &$s ) {
        $s['title'] = 'Why Marine Mart';
    } );
    mm_live_patch( $ad, 'c46b069', function ( &$s ) {
        $s['title'] = 'Resources, Quality Assurance<br>&amp; Global Network';
    } );
    mm_live_patch( $ad, '5dca13ea', function ( &$s ) {
        $s['icon_list'][0]['text'] = 'Resources';
    } );
    mm_live_patch( $ad, '1e0e43b3', function ( &$s ) {
        $s['editor'] = '<p>We are well equipped with all kinds of resources for successfully meeting the requirement of the clients. The products are obtained from Asia’s biggest Ship Breaking Yard named &ldquo;ALANG&rdquo;. We are also capable of providing any unusual marine products at the quickest time as we are in constant touch with all scrap yards in the region.</p>';
    } );
    mm_live_patch( $ad, '52a56d50', function ( &$s ) {
        $s['icon_list'][0]['text'] = 'Quality Assurance';
    } );
    mm_live_patch( $ad, '10a6cbab', function ( &$s ) {
        $s['editor'] = '<p>We are guided by a set of quality control policy according to which each and every product that we supply is properly tested on different parameters (Hydro Testing, Ultra sonic test, MPI Testing) to ensure excellent working condition and good reuse value.</p>';
    } );
    mm_live_patch( $ad, '2b6298e2', function ( &$s ) {
        $s['icon_list'][0]['text'] = 'Network';
    } );
    mm_live_patch( $ad, '507303', function ( &$s ) {
        $s['editor'] = '<p>We have developed a well coordinated business network that is spread not only from India but also in the international market. Our products are currently exported in countries like Greece, Germany, Singapore, UAE, etc., assisting in timely and efficient shipment.</p>';
    } );

    // Keep Chakta's 4-card section design, populated with real Marine Mart sections verbatim
    mm_live_patch( $ad, '7d4ae188', function ( &$s ) {
        $s['title'] = 'Marine Mart';
    } );
    mm_live_patch( $ad, '796eb5c7', function ( &$s ) {
        $s['title'] = 'Company Profile, Our Mission<br>&amp; Business Policy';
    } );
    $pillars = array(
        array( 'team' => '5054ca97', 'name' => '33ad3ca8', 'role' => '3157ded3', 't' => 'Company Profile',      'r' => 'Est. 2005 · CEO Mr. Mehul',     'd' => 'Marine Mart is measured one of the most trusted & reputed Marine Spares Suppliers in Indian & abroad market.' ),
        array( 'team' => '3f79d9d7', 'name' => '776f5594', 'role' => '451a272c', 't' => 'Our Mission',          'r' => 'Faith · Simplicity · Quality',  'd' => 'Our Business Goal is to help Our Clients Succeed by Supplying Genuine Marine Spares & Machinery. Faith, Simplicity & Quality of Products & Services are three major foundations of the way we work.' ),
        array( 'team' => '6e45f67',  'name' => '1179081d', 'role' => '36a4c71',  't' => 'Business Policy',      'r' => '15+ Years Long-Term Trust',     'd' => 'We are here for durable selling & favor to set up long-term business dealings with all our customers. This is greatest convey by our customers who are doing selling with us since last 15+ years.' ),
        array( 'team' => '68eb66fa', 'name' => '3ebd0476', 'role' => '6f998ca1', 't' => 'Ex. Marine Engineers', 'r' => 'Bhavnagar & Alang Technicians', 'd' => 'The accomplishment of the company is dedicated to the adroit workforce comprising of Ex. Marine Engineers & Technicians.' ),
    );
    foreach ( $pillars as $p ) {
        mm_live_patch( $ad, $p['team'], function ( &$s ) use ( $p ) {
            $s['ekit_team_description'] = $p['d'];
        } );
        mm_live_patch( $ad, $p['name'], function ( &$s ) use ( $p ) {
            $s['icon_list'][0]['text'] = $p['t'];
        } );
        mm_live_patch( $ad, $p['role'], function ( &$s ) use ( $p ) {
            $s['title'] = $p['r'];
        } );
    }
    mm_live_patch( $ad, '7be4f084', function ( &$s ) {
        $s['editor'] = 'Trusted by ship owners, fleet superintendents, and marine buyers across India, Greece, Germany, Singapore, and UAE.';
    } );
    mm_live_patch( $ad, '62841227', function ( &$s ) {
        $s['editor'] = 'Practical technical guides on marine PHE maintenance, automation spares, and Alang workshop testing.';
    } );

    $ad_json = wp_json_encode( $ad );
    $ad_json = preg_replace( '/A small river named Duden[^<"]*/', 'Precision-inspected marine components sourced from Alang and tested by Ex. Marine Engineers.', $ad_json );
    $ad_json = preg_replace( '/Quis autem[^<"]*/', 'Direct sourcing from Alang with Hydro, Ultrasonic, and MPI quality testing.', $ad_json );
    $ad = json_decode( $ad_json, true );
    update_post_meta( $about->ID, '_elementor_data', wp_slash( wp_json_encode( $ad ) ) );
}

// Clean any residual Latin subtitle in FAQ
$faq = get_page_by_path( 'faq', OBJECT, 'page' );
if ( $faq ) {
    $fq_json = get_post_meta( $faq->ID, '_elementor_data', true );
    $fq_json = preg_replace( '/Quis autem[^<"]*/', 'Frequently asked technical, quality-testing, GST billing, and shipping questions for Marine Mart buyers.', $fq_json );
    update_post_meta( $faq->ID, '_elementor_data', wp_slash( $fq_json ) );
}

// 5. Update Contact Us Page (Exact Live Address, WhatsApp, Call, Email, Hours, Map)
$contact = get_page_by_path( 'contact-us', OBJECT, 'page' );
if ( $contact ) {
    $cd = json_decode( get_post_meta( $contact->ID, '_elementor_data', true ), true );
    mm_live_patch( $cd, '7814928', function ( &$s ) {
        if ( ! empty( $s['icon_list'][0] ) ) {
            $s['icon_list'][0]['link'] = array( 'url' => home_url( '/' ) );
        }
    } );
    mm_live_patch( $cd, '4adce701', function ( &$s ) {
        $s['title'] = 'Bhavnagar Office Address';
    } );
    mm_live_patch( $cd, '5f7ee46c', function ( &$s ) {
        $s['editor'] = '<p><strong>Marine Mart</strong><br>Plot No – 14, Opp. Redreshwar Mahadev Temple,<br>Hill Park, Bhavnagar – 364060, Gujarat, India</p>';
    } );
    mm_live_patch( $cd, '65d6489a', function ( &$s ) {
        $s['title'] = 'Email &amp; Hours';
    } );
    mm_live_patch( $cd, '7da9f6bd', function ( &$s ) {
        $s['editor'] = '<p><strong>Email:</strong> <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a><br><strong>Mon–Sat:</strong> 9:00 AM – 8:00 PM | <strong>Sun:</strong> Closed</p>';
    } );
    mm_live_patch( $cd, '7ccc87ff', function ( &$s ) {
        $s['title'] = 'WhatsApp &amp; Phone';
    } );
    mm_live_patch( $cd, '409ca744', function ( &$s ) {
        $s['editor'] = '<p><strong>WhatsApp:</strong> <a href="https://wa.me/919727970078" target="_blank" rel="noopener">+91 97279 70078</a><br><strong>Call us on:</strong> <a href="tel:+919374929806">+91 93749 29806</a></p>';
    } );
    mm_live_patch( $cd, '7e96e19b', function ( &$s ) {
        $s['address'] = 'Hill Park, Bhavnagar 364060, Gujarat, India';
    } );
    update_post_meta( $contact->ID, '_elementor_data', wp_slash( wp_json_encode( $cd ) ) );
}

// 6. Update News / Legal Pages Contact References
$news = get_page_by_path( 'news', OBJECT, 'page' );
if ( $news ) {
    $nd = json_decode( get_post_meta( $news->ID, '_elementor_data', true ), true );
    mm_live_patch( $nd, '30f853c3', function ( &$s ) use ( $social_list ) {
        $s['social_icon_list'] = $social_list;
    } );
    mm_live_patch( $nd, '74820f00', function ( &$s ) {
        $s['title'] = 'Marine Mart (Est. 2005)';
    } );
    update_post_meta( $news->ID, '_elementor_data', wp_slash( wp_json_encode( $nd ) ) );
}

$privacy = get_page_by_path( 'privacy-policy', OBJECT, 'page' );
if ( $privacy ) {
    wp_update_post( array(
        'ID'           => $privacy->ID,
        'post_content' => '<p>Marine Mart (Plot No – 14, Opp. Redreshwar Mahadev Temple, Hill Park, Bhavnagar – 364060, Gujarat, India) collects contact, shipping, GSTIN, and vessel delivery information strictly to process spare parts orders, formal RFQs, and international/domestic dispatches. Inquiries can be sent to <a href="mailto:info@marinemartindia.in">info@marinemartindia.in</a>.</p>',
    ) );
}

// Audit residual demo strings across _elementor_data
global $wpdb;
$bad = 0;
foreach ( array( 'Bruce P. Lawrence', 'A small river named Duden', 'Sed perspiciatis', 'Quis autem', 'sales@marinemart.local', '99999' ) as $needle ) {
    $cnt = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$wpdb->postmeta} WHERE meta_key = '_elementor_data' AND meta_value LIKE %s", '%' . $wpdb->esc_like( $needle ) . '%' ) );
    if ( $cnt > 0 ) {
        WP_CLI::warning( "Remaining '{$needle}' count={$cnt}" );
        $bad += $cnt;
    }
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

WP_CLI::success( "Applied live non-product basic page data (About Us, Contact Us, Footer, Offcanvas, Header Topbar, Socials). Residual demo hits={$bad}." );
