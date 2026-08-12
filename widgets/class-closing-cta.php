<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Closing CTA — heading + body + up to 2 buttons + optional contact strip.
 * Used at the bottom of every content page.
 */
class SQCC_Widget_Closing_Cta extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_closing_cta'; }
	public function get_title() { return __( 'SQCC Closing CTA', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-call-to-action'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'gold',
				'options' => array( 'gold' => 'Gold', 'navy' => 'Navy', 'cream' => 'Cream' ),
			)
		);
		$this->add_heading_controls( 'head' );
		$this->add_control( 'primary_text', array( 'label' => __( 'Primary button text', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'primary_link', array( 'label' => __( 'Primary button link', 'sqcc-templates' ), 'type' => Controls_Manager::URL ) );
		$this->add_control( 'secondary_text', array( 'label' => __( 'Secondary button text', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'secondary_link', array( 'label' => __( 'Secondary button link', 'sqcc-templates' ), 'type' => Controls_Manager::URL ) );
		$this->add_control( 'show_contact', array( 'label' => __( 'Show office contact strip', 'sqcc-templates' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$bg_class = 'gold' === $s['bg'] ? 'sqcc-bg-gold' : ( 'navy' === $s['bg'] ? 'sqcc-bg-navy' : 'sqcc-bg-cream' );
		printf( '<section class="sqcc sqcc-closing-cta %s"><div class="sqcc-wrap sqcc-closing-cta-grid">', esc_attr( $bg_class ) );

		echo '<div>';
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-cta-btns">';
		$this->render_button( $s['primary_text'], $s['primary_link'], 'sqcc-btn sqcc-btn-primary' );
		$this->render_button( $s['secondary_text'], $s['secondary_link'], 'sqcc-btn sqcc-btn-secondary' );
		echo '</div></div>';

		if ( 'yes' === $s['show_contact'] ) {
			echo '<div class="sqcc-cta-contact">';
			echo '<div><em>' . esc_html__( 'Office', 'sqcc-templates' ) . '</em> <a href="tel:+97145136075">+971 4 513 6075</a></div>';
			echo '<div><em>' . esc_html__( 'Direct', 'sqcc-templates' ) . '</em> <a href="tel:+971505343653">+971 50 534 3653</a></div>';
			echo '<div><em>' . esc_html__( 'Email', 'sqcc-templates' ) . '</em> <a href="mailto:sunil@sqccproperties.com">sunil@sqccproperties.com</a></div>';
			echo '</div>';
		}

		echo '</div></section>';
	}
}
