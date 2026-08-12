<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/** FAQ accordion — reused across UAE / Phuket 9 / Roadshows. */
class SQCC_Widget_Faq extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_faq'; }
	public function get_title() { return __( 'SQCC FAQ', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-accordion'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );

		$repeater = new Repeater();
		$repeater->add_control( 'q', array( 'label' => __( 'Question', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'a', array( 'label' => __( 'Answer', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'items',
			array(
				'label'       => __( 'Questions', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ q }}}',
				'default'     => array(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sqcc sqcc-faq-section sqcc-bg-white"><div class="sqcc-wrap">';
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-faq-list">';
		foreach ( $s['items'] as $item ) {
			echo '<div class="sqcc-faq-item">';
			echo '<button type="button" class="sqcc-faq-q">' . esc_html( $item['q'] ) . '<span class="sqcc-faq-toggle" aria-hidden="true"></span></button>';
			echo '<div class="sqcc-faq-a"><p>' . wp_kses_post( $item['a'] ) . '</p></div>';
			echo '</div>';
		}
		echo '</div></div></section>';
	}
}
