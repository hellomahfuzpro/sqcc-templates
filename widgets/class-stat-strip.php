<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Stat Strip — repeatable N-across big number + label. Reused for the UAE
 * trust bar, Phuket 9 / Roadshows proof bands, and the Roadshows case-study
 * outcome strip.
 */
class SQCC_Widget_Stat_Strip extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_stat_strip'; }
	public function get_title() { return __( 'SQCC Stat Strip', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-counter'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'navy',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream', 'white' => 'White' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control( 'value', array( 'label' => __( 'Value', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'label', array( 'label' => __( 'Label', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'stats',
			array(
				'label'       => __( 'Stats', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => array(
					array( 'value' => '4', 'label' => 'Tier-one developer relationships' ),
					array( 'value' => '100+', 'label' => 'Live projects across our partner portfolios' ),
					array( 'value' => '5', 'label' => 'Emirates covered, from Dubai to Ras Al Khaimah' ),
					array( 'value' => '10 years', 'label' => 'Golden Visa eligibility from AED 2 million' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		printf( '<section class="sqcc sqcc-stat-strip sqcc-bg-%s"><div class="sqcc-wrap sqcc-stat-grid">', esc_attr( $s['bg'] ) );
		foreach ( $s['stats'] as $stat ) {
			echo '<div class="sqcc-stat-item"><b>' . esc_html( $stat['value'] ) . '</b><span>' . esc_html( $stat['label'] ) . '</span></div>';
		}
		echo '</div></section>';
	}
}
