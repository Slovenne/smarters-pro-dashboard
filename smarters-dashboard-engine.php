<?php
/**
 * Plugin Name: Smarters Pro SaaS Dashboard & Scarcity Engine
 * Description: Advanced client area automation layer managing profile security nonces and temporal marketing urgency loops.
 * Version: 1.0.0
 * Author: So9digi
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

class Smarters_Pro_Dashboard_Core {

    public function __construct() {
        // Core dashboard hooks and form submission handlers
        add_action( 'admin_post_smarters_update_profile', array( $this, 'process_secured_profile_mutation' ) );
        add_action( 'admin_post_nopriv_smarters_update_profile', array( $this, 'process_secured_profile_mutation' ) );
        
        // Hooks for filter metrics mapping dynamic price matrices
        add_filter( 'woocommerce_product_get_price', array( $this, 'evaluate_temporal_scarcity_pricing' ), 10, 2 );
    }

    /**
     * Anti-CSRF Cryptographic validation handler for user configuration data updates
     */
    public function process_secured_profile_mutation() {
        // 1. Verify Request Origin Integrity (Anti-CSRF Nonce Check)
        if ( ! isset( $_POST['smarters_nonce_token'] ) || ! wp_verify_nonce( $_POST['smarters_nonce_token'], 'smarters_profile_action' ) ) {
            wp_die( esc_html__( 'Security signature verification failure. Authorization rejected.', 'smarters-pro' ), 403 );
        }

        // 2. Process account details updates securely
        if ( ! is_user_logged_in() ) {
            wp_redirect( home_url( '/login' ) );
            exit;
        }

        $user_id = get_current_user_id();
        if ( isset( $_POST['client_phone'] ) ) {
            update_user_meta( $user_id, 'billing_phone', sanitize_text_field( $_POST['client_phone'] ) );
        }

        // 3. Automated redirection pathway
        wp_redirect( home_url( '/my-account/dashboard/?status=success' ) );
        exit;
    }

    /**
     * Evaluates server-side timestamps enforcing strict 2-hour pricing scarcity rollbacks
     */
    public function evaluate_temporal_scarcity_pricing( $price, $product ) {
        if ( ! is_user_logged_in() ) {
            return $price;
        }

        $user_id = get_current_user_id();
        $user_data = get_userdata( $user_id );
        
        if ( ! $user_data ) {
            return $price;
        }

        // Calculate dynamic scarcity timeline mapping account creation logs
        $registration_timestamp = strtotime( $user_data->user_registered );
        $expiration_window = $registration_timestamp + ( 2 * HOUR_IN_SECONDS ); // Rigid 2-Hour Window
        $current_timestamp = current_time( 'timestamp' );

        // If context matches, roll back product base prices dynamically ($89.99 -> $80.99 conversion example metrics)
        if ( $current_timestamp <= $expiration_window ) {
            if ( $product->get_id() === 999 ) { // Specific core membership product tracking ID
                return 80.99; 
            }
        }

        return $price;
    }
}

// Instantiate the SaaS automation controller securely
if ( class_exists( 'Smarters_Pro_Dashboard_Core' ) ) {
    new Smarters_Pro_Dashboard_Core();
}
