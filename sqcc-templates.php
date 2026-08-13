<?php
/**
 * Plugin Name: SQCC Page Templates
 * Plugin URI: https://github.com/hellomahfuzpro/sqcc-templates
 * Description: Elementor widgets, structured Phuket 9 / Insights content, and ready-to-publish page templates for SQCC Properties. Header/footer stay on the active theme.
 * Version: 0.2.1
 * Requires PHP: 7.4
 * Author: SQCC Properties
 * Text Domain: sqcc-templates
 * Elementor tested up to: 3.26
 * Elementor Pro tested up to: 3.26
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SQCC_TEMPLATES_VERSION', '0.2.1' );
define( 'SQCC_TEMPLATES_FILE', __FILE__ );
define( 'SQCC_TEMPLATES_PATH', plugin_dir_path( __FILE__ ) );
define( 'SQCC_TEMPLATES_URL', plugin_dir_url( __FILE__ ) );
define( 'SQCC_TEMPLATES_SLUG', 'sqcc-templates' );

/**
 * Every class file this plugin needs, loaded in dependency order.
 * Widgets are NOT listed here — they're globbed by class-elementor.php
 * once Elementor confirms it's active, so a new section is just a new file.
 */
function sqcc_templates_includes() {
	require_once SQCC_TEMPLATES_PATH . 'includes/class-assets.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-whatsapp-button.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-images.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-cpt-phuket9-project.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-seed-data.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-builder.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-templates.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-admin-templates.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-updater.php';
}
add_action( 'plugins_loaded', 'sqcc_templates_includes', 5 );

/**
 * Elementor integration boots on its own hook and bails out cleanly
 * (with an admin notice) if Elementor/Elementor Pro aren't active —
 * see class-elementor.php.
 */
function sqcc_templates_init_elementor() {
	require_once SQCC_TEMPLATES_PATH . 'includes/class-elementor.php';
	SQCC_Templates_Elementor::instance();
}
add_action( 'plugins_loaded', 'sqcc_templates_init_elementor', 10 );

/**
 * On activation: register the Phuket 9 Project CPT immediately (so rewrite
 * rules flush correctly) and seed its 5 projects if they don't exist yet.
 */
function sqcc_templates_activate() {
	require_once SQCC_TEMPLATES_PATH . 'includes/class-images.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-cpt-phuket9-project.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-seed-data.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-builder.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-templates.php';

	SQCC_Templates_CPT_Phuket9_Project::register();

	SQCC_Templates_Seed_Data::seed_phuket9_projects();

	// Elementor must already be active for this to do anything (see
	// CONTENT-CHECKLIST.md step 1) — it's a same-request no-op otherwise,
	// not a fatal error, since register_all() itself checks did_action().
	SQCC_Templates_Templates::register_all();

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'sqcc_templates_activate' );

/**
 * One-time cleanup for sites that had v0.1.x–v0.2.x active: removes the
 * "sqcc_insight" CPT posts + "insight_category" terms that used to be
 * auto-seeded on activation. Insights are now the ordinary WP blog
 * (native Posts/Categories), not a separate content type — see
 * class-seed-data.php's docblock. Runs on admin_init (not the activation
 * hook) because updates delivered through the GitHub auto-updater replace
 * plugin files without re-firing activation, so this is the only hook
 * guaranteed to run for an existing install after it updates. Gated by an
 * option so it only ever does real work once.
 */
function sqcc_templates_cleanup_legacy_insight_cpt() {
	if ( get_option( 'sqcc_templates_insight_cpt_removed' ) ) {
		return;
	}

	$post_ids = get_posts(
		array(
			'post_type'      => 'sqcc_insight',
			'post_status'    => 'any',
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);
	foreach ( $post_ids as $post_id ) {
		wp_delete_post( $post_id, true );
	}

	// get_terms()/wp_delete_term() require the taxonomy to be registered;
	// it no longer is, so register it here just long enough to clean up
	// any leftover terms, then let it go — this function never runs again
	// after the option below is set.
	register_taxonomy( 'insight_category', 'sqcc_insight', array( 'public' => false ) );
	$term_ids = get_terms( array( 'taxonomy' => 'insight_category', 'hide_empty' => false, 'fields' => 'ids' ) );
	if ( ! is_wp_error( $term_ids ) ) {
		foreach ( $term_ids as $term_id ) {
			wp_delete_term( $term_id, 'insight_category' );
		}
	}

	update_option( 'sqcc_templates_insight_cpt_removed', 1 );
}
add_action( 'admin_init', 'sqcc_templates_cleanup_legacy_insight_cpt' );

function sqcc_templates_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'sqcc_templates_deactivate' );
