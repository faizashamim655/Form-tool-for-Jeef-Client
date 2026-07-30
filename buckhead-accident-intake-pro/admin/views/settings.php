<div class="wrap">
    <h1><?php echo esc_html( get_admin_page_title() ); ?></h1>
    <form action="options.php" method="post">
        <?php
        settings_fields( 'bhg_accident_intake_settings' );
        do_settings_sections( 'bhg_accident_intake_settings' );
        ?>
        <table class="form-table" role="presentation">
            <tr>
                <th scope="row"><label for="bhg_zapier_webhook_url"><?php _e( 'Zapier Webhook URL', 'buckhead-accident-intake-pro' ); ?></label></th>
                <td>
                    <input type="url" id="bhg_zapier_webhook_url" name="bhg_zapier_webhook_url" value="<?php echo esc_attr( get_option( 'bhg_zapier_webhook_url', 'https://hooks.zapier.com/hooks/catch/10706828/463iagk/' ) ); ?>" class="regular-text" />
                    <p class="description"><?php _e( 'Enter the Zapier webhook URL to receive lead data.', 'buckhead-accident-intake-pro' ); ?></p>
                </td>
            </tr>
        </table>
        <?php submit_button(); ?>
    </form>

    <hr />

    <h2><?php _e( 'Shortcode Usage', 'buckhead-accident-intake-pro' ); ?></h2>
    <p><?php _e( 'Use the following shortcode to display the form:', 'buckhead-accident-intake-pro' ); ?></p>
    <code>[bhg_accident_intake]</code>
</div>
