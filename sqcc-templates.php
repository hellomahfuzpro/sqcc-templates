<?php
/**
 * Plugin Name: SQCC Page Templates
 * Plugin URI: https://github.com/hellomahfuzpro/sqcc-templates
 * Description: Elementor widgets, structured Phuket 9 / Insights content, and ready-to-publish page templates for SQCC Properties. Header/footer stay on the active theme.
 * Version: 0.2.0
 * Requires PHP: 7.4
 * Author: SQCC Properties
 * Text Domain: sqcc-templates
 * Elementor tested up to: 3.26
 * Elementor Pro tested up to: 3.26
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SQCC_TEMPLATES_VERSION', '0.2.0' );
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
	require_once SQCC_TEMPLATES_PATH . 'includes/class-cpt-insight.php';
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
 * On activation: register CPTs immediately (so rewrite rules flush correctly)
 * and seed the Phuket 9 projects + Insights articles if they don't exist yet.
 */
function sqcc_templates_activate() {
	require_once SQCC_TEMPLATES_PATH . 'includes/class-images.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-cpt-phuket9-project.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-cpt-insight.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-seed-data.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-builder.php';
	require_once SQCC_TEMPLATES_PATH . 'includes/class-templates.php';

	SQCC_Templates_CPT_Phuket9_Project::register();
	SQCC_Templates_CPT_Insight::register();

	SQCC_Templates_Seed_Data::seed_phuket9_projects();
	SQCC_Templates_Seed_Data::seed_insights();

	// Elementor must already be active for this to do anything (see
	// CONTENT-CHECKLIST.md step 1) — it's a same-request no-op otherwise,
	// not a fatal error, since register_all() itself checks did_action().
	SQCC_Templates_Templates::register_all();

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'sqcc_templates_activate' );

function sqcc_templates_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'sqcc_templates_deactivate' );
