<?php
/**
 * Admin menu and functionality.
 *
 * @package BHG_SO
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class BHG_SO_Admin {

	/**
	 * Initialize admin hooks.
	 */
	public function init() {
		add_action( 'admin_menu', array( $this, 'add_admin_menu' ) );
		add_action( 'admin_init', array( $this, 'handle_actions' ) );
	}

	/**
	 * Add admin menu.
	 */
	public function add_admin_menu() {
		add_menu_page(
			'Special Offer Leads',
			'Special Offer Leads',
			'manage_options',
			'bhg_special_offer_leads',
			array( $this, 'render_admin_page' ),
			'dashicons-list-view',
			25
		);
	}

	/**
	 * Handle admin actions (Delete, Export CSV).
	 */
	public function handle_actions() {
		// Handle Delete.
		if ( isset( $_GET['page'] ) && $_GET['page'] === 'bhg_special_offer_leads' && isset( $_GET['action'] ) && $_GET['action'] === 'delete' && isset( $_GET['id'] ) ) {
			if ( ! isset( $_GET['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'bhg_so_delete_lead' ) ) {
				wp_die( 'Security check failed.' );
			}

			global $wpdb;
			$table_name = BHG_SO_Database::get_table_name();
			$id         = intval( $_GET['id'] );

			$wpdb->delete( $table_name, array( 'id' => $id ) );

			wp_redirect( admin_url( 'admin.php?page=bhg_special_offer_leads&deleted=1' ) );
			exit;
		}

		// Handle CSV Export.
		if ( isset( $_POST['bhg_so_export_csv'] ) ) {
			if ( ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'bhg_so_export_csv_nonce' ) ) {
				wp_die( 'Security check failed.' );
			}

			$this->export_csv();
		}
	}

	/**
	 * Render the admin page.
	 */
	public function render_admin_page() {
		global $wpdb;
		$table_name = BHG_SO_Database::get_table_name();

		// Handle Search.
		$search_query = isset( $_REQUEST['s'] ) ? sanitize_text_field( wp_unslash( $_REQUEST['s'] ) ) : '';

		$where = '1=1';
		$search_args = array();
		if ( ! empty( $search_query ) ) {
			$where = "(first_name LIKE %s OR last_name LIKE %s OR email LIKE %s OR phone LIKE %s)";
			$like = '%' . $wpdb->esc_like( $search_query ) . '%';
			$search_args = array( $like, $like, $like, $like );
		}

		// Pagination.
		$per_page = 20;
		$paged    = isset( $_GET['paged'] ) ? max( 1, intval( $_GET['paged'] ) ) : 1;
		$offset   = ( $paged - 1 ) * $per_page;

		if ( ! empty( $search_args ) ) {
			$total_items = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(id) FROM $table_name WHERE $where", ...$search_args ) );
			$query_args = array_merge( $search_args, array( $per_page, $offset ) );
			$leads = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE $where ORDER BY created_at DESC LIMIT %d OFFSET %d", ...$query_args ) );
		} else {
			$total_items = $wpdb->get_var( "SELECT COUNT(id) FROM $table_name WHERE 1=1" );
			$leads = $wpdb->get_results( $wpdb->prepare( "SELECT * FROM $table_name WHERE 1=1 ORDER BY created_at DESC LIMIT %d OFFSET %d", $per_page, $offset ) );
		}

		$total_pages = ceil( $total_items / $per_page );
		?>
		<div class="wrap">
			<h1 class="wp-heading-inline">Special Offer Leads</h1>

			<?php if ( isset( $_GET['deleted'] ) && $_GET['deleted'] == 1 ) : ?>
				<div class="notice notice-success is-dismissible"><p>Lead deleted successfully.</p></div>
			<?php endif; ?>

			<form method="post" class="search-form" style="display:inline-block; margin-bottom: 10px;">
				<p class="search-box">
					<label class="screen-reader-text" for="post-search-input">Search Leads:</label>
					<input type="search" id="post-search-input" name="s" value="<?php echo esc_attr( $search_query ); ?>">
					<input type="submit" id="search-submit" class="button" value="Search Leads">
				</p>
			</form>

			<form method="post" style="display:inline-block; margin-bottom: 10px; float:right;">
				<?php wp_nonce_field( 'bhg_so_export_csv_nonce' ); ?>
				<input type="submit" name="bhg_so_export_csv" class="button button-primary" value="Export CSV">
			</form>

			<table class="wp-list-table widefat fixed striped">
				<thead>
					<tr>
						<th>ID</th>
						<th>Date</th>
						<th>Name</th>
						<th>Email</th>
						<th>Phone</th>
						<th>Source</th>
						<th>Zapier Status</th>
						<th>CRM Status</th>
						<th>Actions</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( ! empty( $leads ) ) : ?>
						<?php foreach ( $leads as $lead ) : ?>
							<tr>
								<td><?php echo esc_html( $lead->id ); ?></td>
								<td><?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), strtotime( $lead->created_at ) ) ); ?></td>
								<td><?php echo esc_html( $lead->first_name . ' ' . $lead->last_name ); ?></td>
								<td><a href="mailto:<?php echo esc_attr( $lead->email ); ?>"><?php echo esc_html( $lead->email ); ?></a></td>
								<td><?php echo esc_html( $lead->phone ); ?></td>
								<td><?php echo esc_html( $lead->source ); ?></td>
								<td><?php echo esc_html( ucfirst( $lead->zapier_status ) ); ?></td>
								<td><?php echo esc_html( ucfirst( $lead->crm_status ) ); ?></td>
								<td>
									<?php
									$delete_url = wp_nonce_url( admin_url( 'admin.php?page=bhg_special_offer_leads&action=delete&id=' . $lead->id ), 'bhg_so_delete_lead' );
									?>
									<a href="<?php echo esc_url( $delete_url ); ?>" class="button button-small" onclick="return confirm('Are you sure you want to delete this lead?');">Delete</a>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php else : ?>
						<tr>
							<td colspan="9">No leads found.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>

			<?php
			if ( $total_pages > 1 ) {
				$base_url = add_query_arg( 'paged', '%#%' );
				if ( ! empty( $search_query ) ) {
					$base_url = add_query_arg( 's', urlencode( $search_query ), $base_url );
				}

				$page_links = paginate_links( array(
					'base'      => $base_url,
					'format'    => '',
					'prev_text' => '&laquo;',
					'next_text' => '&raquo;',
					'total'     => $total_pages,
					'current'   => $paged,
				) );

				if ( $page_links ) {
					echo '<div class="tablenav"><div class="tablenav-pages" style="margin: 1em 0">' . $page_links . '</div></div>';
				}
			}
			?>
		</div>
		<?php
	}

	/**
	 * Export leads to CSV.
	 */
	private function export_csv() {
		global $wpdb;
		$table_name = BHG_SO_Database::get_table_name();

		$leads = $wpdb->get_results( "SELECT * FROM $table_name ORDER BY created_at DESC", ARRAY_A );

		if ( empty( $leads ) ) {
			wp_die( 'No data to export.' );
		}

		header( 'Content-Type: text/csv; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename=special-offer-leads-' . date( 'Y-m-d' ) . '.csv' );

		$output = fopen( 'php://output', 'w' );

		// Header row
		fputcsv( $output, array_keys( $leads[0] ) );

		// Data rows
		foreach ( $leads as $lead ) {
			fputcsv( $output, $lead );
		}

		fclose( $output );
		exit;
	}
}
