<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class BHG_Accident_Intake_Pro_Webhook {

    public function process_lead( $insert_id, $data ) {
        $this->send_webhook( $insert_id, $data );
        $this->send_email( $insert_id, $data );
    }

    private function send_webhook( $insert_id, $data ) {
        $webhook_url = get_option( 'bhg_zapier_webhook_url', 'https://hooks.zapier.com/hooks/catch/10706828/463iagk/' );

        if ( empty( $webhook_url ) ) {
            return false;
        }

        $note_description = implode( " | ", array(
            "Incident Date: " . $data['incident_date'],
            "Vehicle Type: " . $data['vehicle_type'],
            "Injury Severity: " . $data['injury_severity'],
            "Medical Treatment: " . $data['medical_treatment'],
            "Ambulance: " . $data['ambulance_called'],
            "Property Damage: " . $data['property_damage'],
            "Fault: " . $data['fault_status'],
            "Description: " . $data['description']
        ) );

        $payload = array(
            "organization"      => "buckheadlawfirm",
            "lead_name"         => $data['first_name'] . ' ' . $data['last_name'],
            "lead_status"       => "New Lead",
            "create_task"       => true,
            "lead_assignee"     => "c-22936",
            "first_name"        => $data['first_name'],
            "last_name"         => $data['last_name'],
            "phone_number"      => $data['phone'],
            "email"             => $data['email'],
            "zip"               => $data['zip'],
            "pipeline"          => "Matter",
            "stage"             => "New",
            "note_description"  => $note_description,
            "type_of_case"      => $data['vehicle_type'],
            "source"            => "Website",
            "website"           => get_site_url(),
            "referring_url"     => $data['referring_url'],
            "landing_url"       => $data['landing_url'],
            "current_url"       => $data['current_url'],
            "ip_address"        => $data['ip_address'],
            "incident_date"     => $data['incident_date'],
            "vehicle_type"      => $data['vehicle_type'],
            "injury_severity"   => $data['injury_severity'],
            "medical_treatment" => $data['medical_treatment'],
            "ambulance_called"  => $data['ambulance_called'],
            "property_damage"   => $data['property_damage'],
            "fault_status"      => $data['fault_status'],
            "description"       => $data['description']
        );

        $response = wp_remote_post( $webhook_url, array(
            'headers'     => array( 'Content-Type' => 'application/json' ),
            'body'        => wp_json_encode( $payload ),
            'method'      => 'POST',
            'data_format' => 'body',
            'timeout'     => 15
        ) );

        $status = 'failed';
        if ( ! is_wp_error( $response ) ) {
            $code = wp_remote_retrieve_response_code( $response );
            if ( $code >= 200 && $code < 300 ) {
                $status = 'success';
            }
        }

        $plugin = BHG_Accident_Intake_Pro_Plugin::get_instance();
        $plugin->database->update_webhook_status( $insert_id, $status );
    }

    private function send_email( $insert_id, $data ) {
        $to = array( 'intake@saxtonfirm.com', 'gmb@caseengine.ai', 'developer@caseengine.ai' );
        $subject = 'New Intake Lead';

        $message = "New Intake Lead Received:\n\n";
        foreach ( $data as $key => $value ) {
            $message .= ucwords( str_replace( '_', ' ', $key ) ) . ": " . $value . "\n";
        }

        $headers = array('Content-Type: text/plain; charset=UTF-8');

        $sent = wp_mail( $to, $subject, $message, $headers );

        $status = $sent ? 'success' : 'failed';

        $plugin = BHG_Accident_Intake_Pro_Plugin::get_instance();
        $plugin->database->update_email_status( $insert_id, $status );
    }
}
