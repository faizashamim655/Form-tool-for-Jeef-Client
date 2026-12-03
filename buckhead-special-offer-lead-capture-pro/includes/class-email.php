<?php
/**
 * Email handler.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Email {

	/**
	 * Send notification email.
	 *
	 * @param array $data Lead data.
	 * @return bool True on success, false on failure.
	 */
	public function send_notification( $data ) {
		$to = 'intake@saxtonfirm.com, gmb@caseengine.ai, developer@caseengine.ai';

		$subject = 'New Special Offer Lead Received';

		$message  = "New Lead Received\n\n";
		$message .= "First Name: {$data['first_name']}\n\n";
		$message .= "Last Name: {$data['last_name']}\n\n";
		$message .= "Email: {$data['email']}\n\n";
		$message .= "Phone: {$data['phone']}\n\n";
		$message .= "Message: {$data['message']}\n\n";
		$message .= "Source: {$data['source']}\n\n";
		$message .= "Landing Page: {$data['landing_url']}\n\n";
		$message .= "Current URL: {$data['current_url']}\n\n";
		$message .= "IP Address: {$data['ip_address']}\n\n";
		$message .= "Browser: {$data['browser']}\n\n";
		$message .= "Timestamp: {$data['timestamp']}\n\n";

		$headers = array( 'Content-Type: text/plain; charset=UTF-8' );

		return wp_mail( $to, $subject, $message, $headers );
	}
}
