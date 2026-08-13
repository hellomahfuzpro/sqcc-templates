<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Steps — numbered step list: "How we work", "Buying from the UAE",
 * "How your income flows", "The four-step model".
 */
class SQCC_Widget_Steps extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_steps'; }
	public function get_title() { return __( 'SQCC Steps', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-numbered-list'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );
		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'white',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream', 'tan' => 'Tan (khaki)', 'white' => 'White', 'paper' => 'Paper' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control( 'title', array( 'label' => __( 'Step title', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'body', array( 'label' => __( 'Step body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'steps',
			array(
				'label'       => __( 'Steps', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		printf( '<section class="sqcc sqcc-steps-section sqcc-bg-%s"><div class="sqcc-wrap">', esc_attr( $s['bg'] ) );
		$this->render_heading( $s, 'head' );
		echo '<ol class="sqcc-steps">';
		$i = 1;
		foreach ( $s['steps'] as $step ) {
			printf( '<li><span class="sqcc-step-num">%02d</span><div><strong>%s</strong>', (int) $i, esc_html( $step['title'] ) );
			if ( ! empty( $step['body'] ) ) {
				echo '<p>' . wp_kses_post( $step['body'] ) . '</p>';
			}
			echo '</div></li>';
			$i++;
		}
		echo '</ol></div></section>';
	}
}
