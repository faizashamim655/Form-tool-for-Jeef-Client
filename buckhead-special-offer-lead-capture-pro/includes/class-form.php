<?php
/**
 * Form handler and shortcode.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Form {

	/**
	 * Initialize form hooks.
	 */
	public function init() {
		add_shortcode( 'bhg_special_offer_lead_form', array( $this, 'render_shortcode' ) );
		add_action( 'wp_enqueue_scripts', array( $this, 'register_scripts' ) );

		add_action( 'wp_ajax_bhg_so_submit_form', array( $this, 'handle_ajax_submission' ) );
		add_action( 'wp_ajax_nopriv_bhg_so_submit_form', array( $this, 'handle_ajax_submission' ) );
	}

	/**
	 * Register scripts and styles.
	 */
	public function register_scripts() {
		wp_register_style( 'bhg-so-lead-style', BHG_SO_PLUGIN_URL . 'assets/css/style.css', array(), BHG_SO_VERSION );
		wp_register_script( 'bhg-so-lead-script', BHG_SO_PLUGIN_URL . 'assets/js/form.js', array(), BHG_SO_VERSION, true );

		wp_localize_script( 'bhg-so-lead-script', 'bhgSoLeadData', array(
			'ajax_url' => admin_url( 'admin-ajax.php' ),
			'nonce'    => wp_create_nonce( 'bhg_so_form_nonce' ),
		) );
	}

	/**
	 * Render the shortcode form.
	 *
	 * @return string HTML output.
	 */
	public function render_shortcode() {
		wp_enqueue_style( 'bhg-so-lead-style' );
		wp_enqueue_script( 'bhg-so-lead-script' );

		ob_start();
		?>
		<div class="bhg-so-lead-form-container">
			<form id="bhg-so-lead-form" method="post">
				<div class="bhg-so-lead-form-row">
					<div class="bhg-so-lead-form-group">
						<label for="bhg-so-lead-first-name">First Name *</label>
						<input type="text" id="bhg-so-lead-first-name" name="first_name" required>
					</div>
					<div class="bhg-so-lead-form-group">
						<label for="bhg-so-lead-last-name">Last Name *</label>
						<input type="text" id="bhg-so-lead-last-name" name="last_name" required>
					</div>
				</div>
				<div class="bhg-so-lead-form-row">
					<div class="bhg-so-lead-form-group">
						<label for="bhg-so-lead-email">Email *</label>
						<input type="email" id="bhg-so-lead-email" name="email" required>
					</div>
					<div class="bhg-so-lead-form-group">
						<label for="bhg-so-lead-phone">Phone Number *</label>
						<input type="tel" id="bhg-so-lead-phone" name="phone" required>
					</div>
				</div>
				<div class="bhg-so-lead-form-group">
					<label for="bhg-so-lead-message">Case Details / Message</label>
					<textarea id="bhg-so-lead-message" name="message" placeholder="Tell us briefly about your case" rows="4"></textarea>
				</div>

				<!-- Honeypot -->
				<div class="bhg-so-lead-form-group bhg-so-lead-hidden">
					<label for="bhg-so-lead-website">Website</label>
					<input type="text" id="bhg-so-lead-website" name="website" tabindex="-1" autocomplete="off">
				</div>

				<input type="hidden" name="landing_url" id="bhg-so-lead-landing-url" value="">
				<input type="hidden" name="current_url" id="bhg-so-lead-current-url" value="">
				<input type="hidden" name="referrer" id="bhg-so-lead-referrer" value="">
				<input type="hidden" name="page_title" id="bhg-so-lead-page-title" value="">

				<div class="bhg-so-lead-form-submit">
					<button type="submit" id="bhg-so-lead-submit-btn">Get Started</button>
				</div>
				<div id="bhg-so-lead-form-messages"></div>
			</form>
		</div>
		<?php
		return ob_get_clean();
	}

	/**
	 * Handle AJAX form submission.
	 */
	public function handle_ajax_submission() {
		// Verify Nonce.
		if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['nonce'] ) ), 'bhg_so_form_nonce' ) ) {
			wp_send_json_error( array( 'message' => 'Security check failed. Please refresh the page and try again.' ) );
		}

		// Honeypot check.
		if ( ! empty( $_POST['website'] ) ) {
			wp_send_json_error( array( 'message' => 'Spam detected.' ) );
		}

		// Sanitize Inputs.
		$first_name = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
		$last_name  = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
		$email      = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
		$phone      = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
		$message    = sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) );

		$landing_url = esc_url_raw( wp_unslash( $_POST['landing_url'] ?? '' ) );
		$current_url = esc_url_raw( wp_unslash( $_POST['current_url'] ?? '' ) );
		$referrer    = esc_url_raw( wp_unslash( $_POST['referrer'] ?? '' ) );
		$page_title  = sanitize_text_field( wp_unslash( $_POST['page_title'] ?? '' ) );

		// Validate required fields.
		if ( empty( $first_name ) || empty( $last_name ) || empty( $email ) || empty( $phone ) ) {
			wp_send_json_error( array( 'message' => 'Please fill in all required fields.' ) );
		}

		if ( ! is_email( $email ) ) {
			wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ) );
		}

		// Determine Source based on page title.
		$source = 'Special Offer Landing Page';
		if ( ! empty( $page_title ) ) {
			// Clean up site title if it's appended (e.g. "Page Title - Site Name")
			$clean_title = explode( ' - ', $page_title );
			$clean_title = explode( ' | ', $clean_title[0] );
			$source = 'Special Offer for ' . trim( $clean_title[0] );
		}

		$ip_address = $this->get_client_ip();
		$browser    = sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ?? '' );
		$timestamp  = current_time( 'mysql' );

		// Rate limiting: max 5 submissions per IP per 10 minutes.
		$transient_key = 'bhg_so_rate_limit_' . md5( $ip_address );
		$submissions   = get_transient( $transient_key );
		if ( false === $submissions ) {
			$submissions = 0;
		}
		if ( $submissions >= 5 ) {
			wp_send_json_error( array( 'message' => 'Too many submissions. Please try again later.' ) );
		}

		// Duplicate submission protection.
		$duplicate_key = 'bhg_so_dup_' . md5( $email . $first_name . $last_name );
		if ( get_transient( $duplicate_key ) ) {
			wp_send_json_error( array( 'message' => 'You have already submitted this form.' ) );
		}

		// Extract UTM params from current URL if present.
		$parsed_url = wp_parse_url( $current_url );
		$query_args = array();
		if ( isset( $parsed_url['query'] ) ) {
			wp_parse_str( $parsed_url['query'], $query_args );
		}

		$utm_source   = sanitize_text_field( $query_args['utm_source'] ?? '' );
		$utm_medium   = sanitize_text_field( $query_args['utm_medium'] ?? '' );
		$utm_campaign = sanitize_text_field( $query_args['utm_campaign'] ?? '' );
		$gclid        = sanitize_text_field( $query_args['gclid'] ?? '' );
		$fbclid       = sanitize_text_field( $query_args['fbclid'] ?? '' );

		$utm_data_array = array(
			'utm_source'   => $utm_source,
			'utm_medium'   => $utm_medium,
			'utm_campaign' => $utm_campaign,
			'gclid'        => $gclid,
			'fbclid'       => $fbclid,
		);

		// Prepare Data.
		$lead_data = array(
			'first_name'  => $first_name,
			'last_name'   => $last_name,
			'email'       => $email,
			'phone'       => $phone,
			'message'     => $message,
			'source'      => $source,
			'landing_url' => $landing_url,
			'current_url' => $current_url,
			'referrer'    => $referrer,
			'ip_address'  => $ip_address,
			'browser'     => $browser,
			'timestamp'   => $timestamp, // For email/webhook payload
		);

		$db_data = array(
			'created_at'  => $timestamp,
			'first_name'  => $first_name,
			'last_name'   => $last_name,
			'email'       => $email,
			'phone'       => $phone,
			'message'     => $message,
			'source'      => $source,
			'landing_url' => $landing_url,
			'current_url' => $current_url,
			'referrer'    => $referrer,
			'ip_address'  => $ip_address,
			'browser'     => $browser,
			'utm_data'    => wp_json_encode( $utm_data_array ),
			'full_payload' => wp_json_encode( array_merge( $lead_data, $utm_data_array ) ),
			'zapier_status' => 'pending',
			'crm_status'    => 'pending',
		);

		// Save to Database.
		$lead_id = BHG_SO_Database::insert_lead( $db_data );

		if ( ! $lead_id ) {
			wp_send_json_error( array( 'message' => 'Failed to save lead.' ) );
		}

		// Update rate limit and duplicate protection.
		set_transient( $transient_key, $submissions + 1, 10 * MINUTE_IN_SECONDS );
		set_transient( $duplicate_key, true, 1 * HOUR_IN_SECONDS );

		// Send Email.
		$email_handler = new BHG_SO_Email();
		$email_handler->send_notification( $lead_data );

		// Send Zapier Webhook.
		$webhook_handler = new BHG_SO_Webhook();
		$zapier_payload  = array(
			'firstName'   => $first_name,
			'lastName'    => $last_name,
			'email'       => $email,
			'phoneNumber' => $phone,
			'description' => $message,
			'source'      => $source,
			'landingPage' => $landing_url,
			'currentUrl'  => $current_url,
			'referrer'    => $referrer,
			'ipAddress'   => $ip_address,
			'browser'     => $browser,
			'timestamp'   => $timestamp,
			'utmSource'   => $utm_source,
			'utmMedium'   => $utm_medium,
			'utmCampaign' => $utm_campaign,
			'gclid'       => $gclid,
			'fbclid'      => $fbclid,
		);
		$zapier_status = $webhook_handler->send( $zapier_payload );
		BHG_SO_Database::update_lead_status( $lead_id, array( 'zapier_status' => $zapier_status ? 'sent' : 'failed' ) );

		// Send Intaker CRM.
		$intaker_handler = new BHG_SO_Intaker();
		$crm_status      = $intaker_handler->create_lead( array_merge( $lead_data, array( 'note' => $message ) ) );
		BHG_SO_Database::update_lead_status( $lead_id, array( 'crm_status' => $crm_status ? 'success' : 'failed' ) );

		// Send Success Response.
		wp_send_json_success( array(
			'redirect_url' => 'https://buckheadlawgroup.com/thank-you',
		) );
	}

	/**
	 * Get client IP address safely.
	 */
	private function get_client_ip() {
		$ipaddress = '';
		if ( isset( $_SERVER['HTTP_CLIENT_IP'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['HTTP_CLIENT_IP'] ) );
		} else if ( isset( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED_FOR'] ) );
		} else if ( isset( $_SERVER['HTTP_X_FORWARDED'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['HTTP_X_FORWARDED'] ) );
		} else if ( isset( $_SERVER['HTTP_FORWARDED_FOR'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['HTTP_FORWARDED_FOR'] ) );
		} else if ( isset( $_SERVER['HTTP_FORWARDED'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['HTTP_FORWARDED'] ) );
		} else if ( isset( $_SERVER['REMOTE_ADDR'] ) ) {
			$ipaddress = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) );
		} else {
			$ipaddress = 'UNKNOWN';
		}
		return $ipaddress;
	}
}
