<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Front-end + Elementor preview-iframe asset loading.
 *
 * Gotcha: never enqueue tokens.css into the Elementor EDITOR PANEL
 * (elementor/editor/after_enqueue_styles) — it carries a body{}/*{} reset
 * that clobbers the panel's own (dark-mode) UI styling. Only the preview
 * iframe (elementor/preview/enqueue_styles) and the normal front end
 * (wp_enqueue_scripts) should load it.
 */
class SQCC_Templates_Assets {

	public static function init() {
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'enqueue_front' ) );
		add_action( 'elementor/preview/enqueue_styles', array( __CLASS__, 'enqueue_front' ) );
	}

	public static function enqueue_front() {
		// Matches the live site's own Elementor Global Kit fonts exactly
		// (fetched from sqccproperties.com's kit CSS) — Cormorant Garamond
		// for headings, DM Sans for body/UI text, Roboto Slab as the
		// secondary. Elementor already loads these site-wide; this enqueue
		// is a belt-and-suspenders fallback (e.g. the editor preview iframe).
		wp_enqueue_style(
			'sqcc-fonts',
			'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=DM+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Roboto+Slab:wght@400;500;600;700&display=swap',
			array(),
			null
		);
		wp_enqueue_style(
			'sqcc-tokens',
			SQCC_TEMPLATES_URL . 'assets/css/tokens.css',
			array( 'sqcc-fonts' ),
			SQCC_TEMPLATES_VERSION
		);
		wp_enqueue_style(
			'sqcc-widgets',
			SQCC_TEMPLATES_URL . 'assets/css/widgets.css',
			array( 'sqcc-tokens' ),
			SQCC_TEMPLATES_VERSION
		);
		wp_enqueue_script(
			'sqcc-frontend',
			SQCC_TEMPLATES_URL . 'assets/js/frontend.js',
			array(),
			SQCC_TEMPLATES_VERSION,
			true
		);
	}
}
SQCC_Templates_Assets::init();
