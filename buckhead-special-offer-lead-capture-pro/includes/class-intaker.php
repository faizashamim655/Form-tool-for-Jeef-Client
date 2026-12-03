<?php
/**
 * Intaker CRM Integration.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Intaker {

	/**
	 * Send lead to Intaker CRM.
	 *
	 * @param array $data Lead data.
	 * @return bool True on success, false on failure.
	 */
	public function create_lead( $data ) {
		// Mock Intaker API Endpoint.
		// Replace with actual API endpoint if provided or found.
		$api_url = 'https://api.intaker.com/v1/lead';

		$payload = array(
			'organization' => 'buckheadlawfirm',
			'lead'         => array(
				'first_name'   => $data['first_name'],
				'last_name'    => $data['last_name'],
				'email'        => $data['email'],
				'phone_number' => $data['phone'],
			),
			'contact'      => array(
				'first_name'   => $data['first_name'],
				'last_name'    => $data['last_name'],
				'email'        => $data['email'],
				'phone_number' => $data['phone'],
			),
			'additional_fields' => array(
				'source'        => $data['source'],
				'website'       => 'buckheadlawgroup.com',
				'landing_url'   => $data['landing_url'],
				'current_url'   => $data['current_url'],
				'referring_url' => $data['referrer'],
				'ip_address'    => $data['ip_address'],
				'type_of_case'  => 'Special Offer Lead',
				'note'          => $data['note'] ?? '',
			),
		);

		$args = array(
			'body'        => wp_json_encode( $payload ),
			'headers'     => array(
				'Content-Type' => 'application/json',
				// 'Authorization' => 'Bearer YOUR_TOKEN', // If needed
			),
			'timeout'     => 15,
			'data_format' => 'body',
		);

		$response = wp_remote_post( $api_url, $args );

		if ( is_wp_error( $response ) ) {
			return false;
		}

		$response_code = wp_remote_retrieve_response_code( $response );

		return ( $response_code >= 200 && $response_code < 300 );
	}
}
