<?php
/**
 * Webhook handler for Zapier.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Webhook {

	/**
	 * Send data to Zapier webhook.
	 *
	 * @param array $payload The data payload to send.
	 * @return bool True on success, false on failure.
	 */
	public function send( $payload ) {
		$webhook_url = 'https://hooks.zapier.com/hooks/catch/10706828/46uz4e4/';

		$args = array(
			'body'        => wp_json_encode( $payload ),
			'headers'     => array(
				'Content-Type' => 'application/json',
			),
			'timeout'     => 15,
			'data_format' => 'body',
		);

		$response = wp_remote_post( $webhook_url, $args );

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$response_code = wp_remote_retrieve_response_code( $response );

		return ( $response_code >= 200 && $response_code < 300 );
	}
}
