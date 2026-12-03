<?php
/**
 * Fix MetForm 61 (Contact & RFQ Form) and MetForm 62 (Newsletter) settings:
 * - Replace dev@marinemart.local with the site's configured admin_email option
 * - Configure clean human-readable mf-select option values & labels
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$admin_email = sanitize_email( (string) get_option( 'admin_email', 'info@marinemartindia.in' ) );
if ( empty( $admin_email ) ) {
    $admin_email = 'info@marinemartindia.in';
}

function mm_mf_patch( array &$els, string $id, callable $cb ): void {
    foreach ( $els as &$el ) {
        if ( ( $el['id'] ?? '' ) === $id ) {
            if ( ! isset( $el['settings'] ) || ! is_array( $el['settings'] ) ) {
                $el['settings'] = array();
            }
            $cb( $el['settings'], $el );
        }
        if ( ! empty( $el['elements'] ) && is_array( $el['elements'] ) ) {
            mm_mf_patch( $el['elements'], $id, $cb );
        }
    }
}

$f61 = get_post( 61 );
if ( $f61 ) {
    $setting = get_post_meta( 61, 'metform_form__form_setting', true );
    if ( ! is_array( $setting ) ) {
        $setting = array();
    }
    $setting['form_title']                = 'MarineMart Contact & RFQ Form';
    $setting['success_message']           = 'Thank you! Our Bhavnagar / Alang engineering desk received your RFQ and will reply shortly.';
    $setting['store_entries']             = '1';
    $setting['enable_admin_notification'] = '1';
    $setting['admin_email_to']            = $admin_email;
    $setting['admin_email_subject']       = 'New MarineMart Spare Parts RFQ';
    $setting['admin_email_from']          = 'info@marinemartindia.in';
    $setting['admin_email_reply_to']      = 'mf-email';
    update_post_meta( 61, 'metform_form__form_setting', $setting );

    $d61 = json_decode( (string) get_post_meta( 61, '_elementor_data', true ), true );
    if ( is_array( $d61 ) ) {
        mm_mf_patch( $d61, '18fdd717', function ( &$s ) {
            $s['mf_input_list'] = array(
                array( 'mf_input_option_text' => 'PHE Plates & Gaskets RFQ',          'mf_input_option_value' => 'PHE Plates & Gaskets RFQ',          '_id' => '37aaee2' ),
                array( 'mf_input_option_text' => 'Marine Automation & Valves',        'mf_input_option_value' => 'Marine Automation & Valves',        '_id' => '3556da4' ),
                array( 'mf_input_option_text' => 'Pumps, Engines & Bulk Fleet RFQ',   'mf_input_option_value' => 'Pumps, Engines & Bulk Fleet RFQ',   '_id' => '46f31e8' ),
                array( 'mf_input_option_text' => 'General Equipment Inquiry',         'mf_input_option_value' => 'General Equipment Inquiry',         '_id' => '59a42f1' ),
            );
        } );
        update_post_meta( 61, '_elementor_data', wp_slash( wp_json_encode( $d61 ) ) );
    }
}

$f62 = get_post( 62 );
if ( $f62 ) {
    $s62 = get_post_meta( 62, 'metform_form__form_setting', true );
    if ( ! is_array( $s62 ) ) {
        $s62 = array();
    }
    $s62['store_entries']    = '1';
    $s62['admin_email_to']   = $admin_email;
    update_post_meta( 62, 'metform_form__form_setting', $s62 );
}

if ( class_exists( '\Elementor\Plugin' ) ) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}

WP_CLI::success( "Updated MetForm 61/62 admin_email_to to {$admin_email} and readable mf-select values." );
