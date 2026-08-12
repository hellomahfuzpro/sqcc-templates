<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * GitHub-based updates via Plugin Update Checker v5.7 (YahnisElsts, MIT),
 * vendored at lib/plugin-update-checker/. Public repo, so no access token
 * is needed. Updates show under Plugins → Update like any normal plugin.
 *
 * Note: this only helps installs running a version of the plugin that
 * ALREADY has this file — the very first install after a fresh checkout
 * must be done manually via Plugins → Add New → Upload; auto-update only
 * works from a version that already shipped the updater (see
 * CONTENT-CHECKLIST.md).
 */
class SQCC_Templates_Updater {

	const REPO_URL = 'https://github.com/hellomahfuzpro/sqcc-templates/';

	public static function init() {
		$loader = SQCC_TEMPLATES_PATH . 'lib/plugin-update-checker/plugin-update-checker.php';
		if ( ! file_exists( $loader ) ) {
			return;
		}
		require_once $loader;

		if ( ! class_exists( '\YahnisElsts\PluginUpdateChecker\v5\PucFactory' ) ) {
			return;
		}

		$update_checker = \YahnisElsts\PluginUpdateChecker\v5\PucFactory::buildUpdateChecker(
			self::REPO_URL,
			SQCC_TEMPLATES_FILE,
			SQCC_TEMPLATES_SLUG
		);

		$update_checker->setBranch( 'main' );
		if ( method_exists( $update_checker, 'getVcsApi' ) ) {
			$api = $update_checker->getVcsApi();
			if ( $api && method_exists( $api, 'enableReleaseAssets' ) ) {
				$api->enableReleaseAssets();
			}
		}
	}
}
add_action( 'plugins_loaded', array( 'SQCC_Templates_Updater', 'init' ), 20 );
