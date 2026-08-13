<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Info Table — 2 or 3 column key/value table: "Ownership, costs and
 * residency" question/answer, "Exactly what you pay" item/amount/detail.
 */
class SQCC_Widget_Info_Table extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_info_table'; }
	public function get_title() { return __( 'SQCC Info Table', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-table'; }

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
		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '2',
				'options' => array( '2' => __( 'Question / Answer', 'sqcc-templates' ), '3' => __( 'Item / Amount / Detail', 'sqcc-templates' ) ),
			)
		);

		$this->add_control(
			'contained',
			array(
				'label'        => __( 'Fit inside container (turn ON when this widget is placed inside a Tab, Accordion or column — turns OFF the full-bleed background)', 'sqcc-templates' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);

		$repeater = new Repeater();
		$repeater->add_control( 'col1', array( 'label' => __( 'Column 1', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'col2', array( 'label' => __( 'Column 2', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$repeater->add_control( 'col3', array( 'label' => __( 'Column 3 (if 3-column)', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'rows',
			array(
				'label'       => __( 'Rows', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ col1 }}}',
				'default'     => array(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s     = $this->get_settings_for_display();
		$class = 'sqcc sqcc-info-table-section sqcc-bg-' . $s['bg'];
		if ( ! empty( $s['contained'] ) && 'yes' === $s['contained'] ) {
			$class .= ' sqcc-contained';
		}
		printf( '<section class="%s"><div class="sqcc-wrap">', esc_attr( $class ) );
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-info-table sqcc-cols-' . esc_attr( $s['columns'] ) . '">';
		foreach ( $s['rows'] as $row ) {
			echo '<div class="sqcc-info-row">';
			echo '<div class="sqcc-info-col1">' . wp_kses_post( $row['col1'] ) . '</div>';
			echo '<div class="sqcc-info-col2">' . wp_kses_post( $row['col2'] ) . '</div>';
			if ( '3' === $s['columns'] && ! empty( $row['col3'] ) ) {
				echo '<div class="sqcc-info-col3">' . wp_kses_post( $row['col3'] ) . '</div>';
			}
			echo '</div>';
		}
		echo '</div></div></section>';
	}
}
