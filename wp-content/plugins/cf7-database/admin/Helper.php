<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit( 'Direct\'s not allowed' );
}
if ( ! function_exists( 'cf7d_get_capability' ) ) {
	/**
	 * Capability required for an action on the Database page.
	 *
	 * @param string $action read|edit|delete.
	 * @return string
	 */
	function cf7d_get_capability( $action = 'read' ) {
		switch ( $action ) {
			case 'edit':
				return apply_filters( 'cf7d_edit_capabilities', 'wpcf7_edit_contact_forms' );
			case 'delete':
				return apply_filters( 'cf7d_delete_capabilities', 'wpcf7_delete_contact_forms' );
			default:
				return apply_filters( 'cf7d_options_page_capabilities', 'wpcf7_read_contact_forms' );
		}
	}
}
if ( ! function_exists( 'cf7d_current_user_can' ) ) {
	function cf7d_current_user_can( $action = 'read' ) {
		return current_user_can( cf7d_get_capability( $action ) );
	}
}
if ( ! function_exists( 'cf7d_checkNonce' ) ) {
	/**
	 * Verify the AJAX nonce and the current user's capability.
	 *
	 * @param string $action read|edit|delete.
	 */
	function cf7d_checkNonce( $action = 'read' ) {
		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';
		if ( ! wp_verify_nonce( $nonce, 'cf7d-nonce' ) ) {
			wp_send_json_error( array( 'mess' => 'Nonce is invalid' ), 403 );
		}
		if ( ! cf7d_current_user_can( $action ) ) {
			wp_send_json_error( array( 'mess' => __( 'You do not have permission to do this.', 'cf7-database' ) ), 403 );
		}
	}
}
