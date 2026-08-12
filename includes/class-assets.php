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
		wp_enqueue_style(
			'sqcc-fonts',
			'https://fonts.googleapis.com/css2?family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@400;500;600&display=swap',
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
