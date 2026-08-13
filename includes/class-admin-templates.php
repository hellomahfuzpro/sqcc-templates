<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "SQCC Templates" admin screen — the client-facing "select a template and
 * publish" workflow: one row per page design, a Generate button that
 * builds a real draft page from it (see class-templates.php), and a link
 * to the draft once it exists so the client reviews and hits Publish.
 */
class SQCC_Templates_Admin {

	const CAP = 'manage_options';

	public static function init() {
		add_action( 'admin_menu', array( __CLASS__, 'menu' ) );
		add_action( 'admin_post_sqcc_generate_page', array( __CLASS__, 'handle_generate' ) );
		add_action( 'admin_post_sqcc_resync_templates', array( __CLASS__, 'handle_resync' ) );
		add_action( 'admin_post_sqcc_export_json', array( __CLASS__, 'handle_export_json' ) );
	}

	/**
	 * Streams a generated page as a downloadable .json file, in
	 * Elementor's actual **template-export** format — not a raw
	 * `_elementor_data` postmeta dump, which is just the bare elements
	 * array and gets rejected by Templates → Import Template with
	 * "Invalid File" (that importer expects the wrapper object below;
	 * see Elementor\TemplateLibrary\Source_Local::export_template()).
	 * Built from this site's own real post/attachment IDs (a hand-typed
	 * version would have wrong IDs and silently break pricing tables/
	 * images). Useful while the site's editor-loading bug (see
	 * CONTENT-CHECKLIST.md) makes the visual editor unusable — this is a
	 * plain PHP read of postmeta, no call into the broken Editor V2 JS.
	 */
	public static function handle_export_json() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'Not allowed.', 'sqcc-templates' ) );
		}
		check_admin_referer( 'sqcc_export_json' );
		$page_id = isset( $_GET['page_id'] ) ? absint( $_GET['page_id'] ) : 0;
		// get_post_meta() returns this already clean — update_post_meta()
		// always wp_unslash()es its input before storing (WordPress's
		// "expected_slashed" convention), which is exactly why
		// class-templates.php wp_slash()es before every call that writes
		// this key. No further unslashing belongs here; doing so strips
		// real `\"` sequences out of embedded HTML and corrupts the JSON
		// (that was a mistake in a previous version of this method — see
		// the fix in class-templates.php::generate_page() for the actual
		// bug this was masking).
		$data    = $page_id ? get_post_meta( $page_id, '_elementor_data', true ) : '';
		$content = $data ? json_decode( $data, true ) : null;
		if ( ! $page_id || ! is_array( $content ) ) {
			wp_die( esc_html__( 'No valid _elementor_data found for that page — generate it first (or Regenerate, if it was generated before v0.1.6 — see CONTENT-CHECKLIST.md).', 'sqcc-templates' ) );
		}
		$page_settings = get_post_meta( $page_id, '_elementor_page_settings', true );
		$export        = array(
			'content'       => $content,
			'page_settings' => is_array( $page_settings ) ? $page_settings : array(),
			'version'       => '0.4',
			'title'         => get_the_title( $page_id ),
			'type'          => 'page',
		);
		$pretty = wp_json_encode( $export, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		nocache_headers();
		header( 'Content-Type: application/json; charset=utf-8' );
		header( 'Content-Disposition: attachment; filename="' . sanitize_file_name( get_post_field( 'post_name', $page_id ) ) . '.json"' );
		echo $pretty; // phpcs:ignore WordPress.Security.EscapeOutput -- raw JSON download, not HTML output
		exit;
	}

	/** Re-syncs every Elementor Library entry from templates-source/*.php without touching any already-generated page. */
	public static function handle_resync() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'Not allowed.', 'sqcc-templates' ) );
		}
		check_admin_referer( 'sqcc_resync_templates' );
		if ( class_exists( 'SQCC_Templates_Templates' ) ) {
			SQCC_Templates_Templates::register_all();
		}
		wp_safe_redirect( add_query_arg( 'sqcc_resynced', '1', admin_url( 'admin.php?page=sqcc-templates' ) ) );
		exit;
	}

	public static function menu() {
		add_menu_page(
			__( 'SQCC Templates', 'sqcc-templates' ),
			__( 'SQCC Templates', 'sqcc-templates' ),
			self::CAP,
			'sqcc-templates',
			array( __CLASS__, 'render' ),
			'dashicons-layout',
			58
		);
	}

	public static function handle_generate() {
		if ( ! current_user_can( self::CAP ) ) {
			wp_die( esc_html__( 'Not allowed.', 'sqcc-templates' ) );
		}
		check_admin_referer( 'sqcc_generate_page' );
		$slug = isset( $_POST['slug'] ) ? sanitize_key( wp_unslash( $_POST['slug'] ) ) : '';

		$result = class_exists( 'SQCC_Templates_Templates' ) ? SQCC_Templates_Templates::generate_page( $slug ) : new WP_Error( 'sqcc_no_class', 'Not loaded' );

		$redirect = admin_url( 'admin.php?page=sqcc-templates' );
		if ( is_wp_error( $result ) ) {
			$redirect = add_query_arg( 'sqcc_error', rawurlencode( $result->get_error_message() ), $redirect );
		} else {
			$redirect = add_query_arg( 'sqcc_generated', $slug, $redirect );
		}
		wp_safe_redirect( $redirect );
		exit;
	}

	private static function find_generated_page( $page_slug ) {
		$page = get_page_by_path( $page_slug );
		return $page ? $page->ID : 0;
	}

	public static function render() {
		if ( ! current_user_can( self::CAP ) ) {
			return;
		}
		$registry = class_exists( 'SQCC_Templates_Templates' ) ? SQCC_Templates_Templates::registry() : array();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'SQCC Page Templates', 'sqcc-templates' ); ?></h1>
			<p><?php esc_html_e( 'Pick a page below and hit Generate — it builds a draft page from the current template design, wrapped in your theme\'s normal header and footer. Review it in the editor, then hit Publish when you\'re happy.', 'sqcc-templates' ); ?></p>
			<p><?php esc_html_e( 'Every generated page lands at a /draft-... URL on purpose, so it can never collide with (or replace) a real page already at the final address. Once a page looks right, rename its slug from Pages → Quick Edit to the real URL you want — Regenerate afterwards only touches pages still at the /draft-... slug shown below, so a renamed page is safe from being overwritten.', 'sqcc-templates' ); ?></p>
			<p><?php esc_html_e( 'If the Elementor editor shows a blank canvas for you right now, use Preview instead — it renders on the front end, which does not go through the same code path. "Download JSON" gives you the exact _elementor_data this page was generated with, straight from this site\'s database, if you need to inspect or hand it to someone.', 'sqcc-templates' ); ?></p>

			<?php if ( ! empty( $_GET['sqcc_error'] ) ) : ?>
				<div class="notice notice-error"><p><?php echo esc_html( wp_unslash( $_GET['sqcc_error'] ) ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! empty( $_GET['sqcc_generated'] ) ) : ?>
				<div class="notice notice-success"><p><?php esc_html_e( 'Draft page generated below — open it and review.', 'sqcc-templates' ); ?></p></div>
			<?php endif; ?>
			<?php if ( ! empty( $_GET['sqcc_resynced'] ) ) : ?>
				<div class="notice notice-success"><p><?php esc_html_e( 'Template library resynced from source. Already-generated pages were not touched — use Regenerate draft on a row to pull the update into that page.', 'sqcc-templates' ); ?></p></div>
			<?php endif; ?>

			<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
				<?php wp_nonce_field( 'sqcc_resync_templates' ); ?>
				<input type="hidden" name="action" value="sqcc_resync_templates">
				<button type="submit" class="button"><?php esc_html_e( 'Resync template library from source', 'sqcc-templates' ); ?></button>
			</form>

			<table class="widefat striped" style="max-width:900px;margin-top:20px">
				<thead><tr>
					<th><?php esc_html_e( 'Template', 'sqcc-templates' ); ?></th>
					<th><?php esc_html_e( 'Target page', 'sqcc-templates' ); ?></th>
					<th><?php esc_html_e( 'Status', 'sqcc-templates' ); ?></th>
					<th></th>
				</tr></thead>
				<tbody>
				<?php foreach ( $registry as $slug => $entry ) :
					$existing_id = self::find_generated_page( $entry['page_slug'] );
					?>
					<tr>
						<td><strong><?php echo esc_html( $entry['title'] ); ?></strong></td>
						<td><?php echo esc_html( $entry['page_title'] ); ?> <code>/<?php echo esc_html( $entry['page_slug'] ); ?></code></td>
						<td>
							<?php if ( $existing_id ) : ?>
								<span style="color:#1F7A4D"><?php echo esc_html( get_post_status( $existing_id ) ); ?></span>
							<?php else : ?>
								<span style="color:#888"><?php esc_html_e( 'Not generated yet', 'sqcc-templates' ); ?></span>
							<?php endif; ?>
						</td>
						<td>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" style="display:inline">
								<?php wp_nonce_field( 'sqcc_generate_page' ); ?>
								<input type="hidden" name="action" value="sqcc_generate_page">
								<input type="hidden" name="slug" value="<?php echo esc_attr( $slug ); ?>">
								<button type="submit" class="button button-primary"><?php echo $existing_id ? esc_html__( 'Regenerate draft', 'sqcc-templates' ) : esc_html__( 'Generate', 'sqcc-templates' ); ?></button>
							</form>
							<?php if ( $existing_id ) : ?>
								<a class="button" href="<?php echo esc_url( admin_url( 'post.php?post=' . $existing_id . '&action=elementor' ) ); ?>"><?php esc_html_e( 'Edit', 'sqcc-templates' ); ?></a>
								<a class="button" href="<?php echo esc_url( get_permalink( $existing_id ) ); ?>" target="_blank"><?php esc_html_e( 'Preview', 'sqcc-templates' ); ?></a>
								<a class="button" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=sqcc_export_json&page_id=' . $existing_id ), 'sqcc_export_json' ) ); ?>"><?php esc_html_e( 'Download JSON', 'sqcc-templates' ); ?></a>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>

			<p style="margin-top:24px;color:#666;max-width:700px"><?php esc_html_e( 'Regenerating overwrites that page\'s layout with the current template, but never touches its post_status — an already-published page stays published. Content fixes (pricing, copy) belong in the Phuket 9 Projects / Insights posts, not by regenerating.', 'sqcc-templates' ); ?></p>
		</div>
		<?php
	}
}
SQCC_Templates_Admin::init();
