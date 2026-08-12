<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Elementor integration: panel category, widget autoloader, template
 * library category. Bails with an admin notice if Elementor / Elementor
 * Pro are missing rather than fataling.
 */
class SQCC_Templates_Elementor {

	private static $instance = null;

	public static function instance() {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor' ) );
			return;
		}
		if ( ! defined( 'ELEMENTOR_PRO_VERSION' ) ) {
			add_action( 'admin_notices', array( $this, 'notice_missing_elementor_pro' ) );
			// Widgets and category still register — only the Form widget
			// usage inside class-contact-split.php and class-newsletter-bar.php
			// degrade to a "connect Elementor Pro" placeholder.
		}

		add_action( 'elementor/elements/categories_registered', array( $this, 'register_category' ) );
		add_action( 'elementor/widgets/register', array( $this, 'register_widgets' ) );
		add_action( 'elementor/preview/enqueue_styles', array( $this, 'noop' ) ); // reserved
	}

	public function noop() {}

	public function register_category( $elements_manager ) {
		$elements_manager->add_category(
			'sqcc',
			array(
				'title' => __( 'SQCC', 'sqcc-templates' ),
				'icon'  => 'fa fa-plug',
			)
		);
	}

	public function register_widgets( $widgets_manager ) {
		require_once SQCC_TEMPLATES_PATH . 'widgets/class-base-widget.php';

		$files = glob( SQCC_TEMPLATES_PATH . 'widgets/class-*.php' );
		if ( ! $files ) {
			return;
		}
		foreach ( $files as $file ) {
			$slug = basename( $file, '.php' );
			if ( 'class-base-widget' === $slug ) {
				continue;
			}
			require_once $file;

			$studly = str_replace( ' ', '_', ucwords( str_replace( array( 'class-', '-' ), array( '', ' ' ), $slug ) ) );
			$class  = 'SQCC_Widget_' . $studly;

			if ( class_exists( $class ) ) {
				$widgets_manager->register( new $class() );
			}
		}
	}

	public function notice_missing_elementor() {
		echo '<div class="notice notice-warning"><p>';
		esc_html_e( 'SQCC Page Templates requires Elementor (Pro recommended) to be installed and active.', 'sqcc-templates' );
		echo '</p></div>';
	}

	public function notice_missing_elementor_pro() {
		echo '<div class="notice notice-warning"><p>';
		esc_html_e( 'SQCC Page Templates: Elementor Pro is not active. Widgets still work, but the Enquiry and Newsletter forms need Elementor Pro\'s Form widget.', 'sqcc-templates' );
		echo '</p></div>';
	}
}
