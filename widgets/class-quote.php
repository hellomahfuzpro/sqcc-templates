<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/** Pull-quote / testimonial band. */
class SQCC_Widget_Quote extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_quote'; }
	public function get_title() { return __( 'SQCC Quote', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-blockquote'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_control( 'quote', array( 'label' => __( 'Quote', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control( 'attribution', array( 'label' => __( 'Attribution', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'navy',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream' ),
			)
		);
		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		printf( '<section class="sqcc sqcc-quote-section sqcc-bg-%s"><div class="sqcc-wrap">', esc_attr( $s['bg'] ) );
		echo '<blockquote class="sqcc-quote">"' . esc_html( $s['quote'] ) . '"</blockquote>';
		if ( ! empty( $s['attribution'] ) ) {
			echo '<p class="sqcc-quote-attr">— ' . esc_html( $s['attribution'] ) . '</p>';
		}
		echo '</div></section>';
	}
}
