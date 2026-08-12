<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Newsletter bar. Renders its own simple email field when Elementor Pro's
 * Form widget isn't available; otherwise pair this widget's heading/body
 * with a compact Pro Form widget in the same container (same pattern as
 * class-contact-split.php).
 */
class SQCC_Widget_Newsletter_Bar extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_newsletter_bar'; }
	public function get_title() { return __( 'SQCC Newsletter Bar', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-mail'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_control( 'heading', array( 'label' => __( 'Heading', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'One email a month. No listings.' ) );
		$this->add_control( 'body', array( 'label' => __( 'Body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Market movement, rule changes, and the occasional thing we think the consensus has wrong. First Tuesday. Unsubscribe in one click.' ) );
		$this->add_control( 'form_action', array( 'label' => __( 'Form submit URL (until CRM is wired up)', 'sqcc-templates' ), 'type' => Controls_Manager::URL ) );
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$action = ! empty( $s['form_action']['url'] ) ? $s['form_action']['url'] : '';
		echo '<section class="sqcc sqcc-newsletter-bar sqcc-bg-white"><div class="sqcc-wrap sqcc-newsletter-grid">';
		echo '<div><h3>' . esc_html( $s['heading'] ) . '</h3><p>' . esc_html( $s['body'] ) . '</p></div>';
		echo '<form class="sqcc-newsletter-form" ' . ( $action ? 'action="' . esc_url( $action ) . '" method="post"' : '' ) . '>';
		echo '<label class="sqcc-visually-hidden" for="sqcc-nl-email">' . esc_html__( 'Email address', 'sqcc-templates' ) . '</label>';
		echo '<input type="email" id="sqcc-nl-email" name="email" placeholder="you@company.com" required>';
		echo '<button type="submit" class="sqcc-btn sqcc-btn-primary">' . esc_html__( 'Subscribe', 'sqcc-templates' ) . '</button>';
		echo '</form></div></section>';
	}
}
