<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Project Tabs — the phuket9.png design for "Five projects": a pill-style
 * tab bar (Rawayana · Phenomenon · Wekata 3 · Wekaron · Hightone) with only
 * the selected project's pricing panel visible at a time, instead of
 * stacking all 5 as separate full-page sections. Reuses
 * SQCC_Widget_Pricing_Table::render_project_content() for each panel so
 * the actual project markup/data path is identical either way — this
 * widget only adds the tab chrome.
 */
class SQCC_Widget_Project_Tabs extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_project_tabs'; }
	public function get_title() { return __( 'SQCC Project Tabs', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-tabs'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );
		$this->add_control( 'show_terms', array( 'label' => __( 'Show payment terms + fees + rental programme in each panel', 'sqcc-templates' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );

		$repeater = new Repeater();
		$repeater->add_control(
			'project_id',
			array(
				'label'   => __( 'Project', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'options' => SQCC_Widget_Pricing_Table::project_options(),
			)
		);
		$this->add_control(
			'tabs',
			array(
				'label'       => __( 'Tabs, in order', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => array(),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s    = $this->get_settings_for_display();
		$tabs = array_values( array_filter( $s['tabs'], function ( $row ) { return ! empty( $row['project_id'] ); } ) );
		if ( ! $tabs ) {
			echo '<div class="sqcc sqcc-pricing-table-placeholder">' . esc_html__( 'Add at least one project tab.', 'sqcc-templates' ) . '</div>';
			return;
		}

		echo '<section class="sqcc sqcc-project-tabs-section sqcc-bg-white"><div class="sqcc-wrap">';
		$this->render_heading( $s, 'head' );

		echo '<div class="sqcc-tabs-nav" role="tablist">';
		foreach ( $tabs as $i => $row ) {
			$project_id = (int) $row['project_id'];
			$active     = 0 === $i ? ' is-active' : '';
			printf(
				'<button type="button" class="sqcc-tab-btn%s" role="tab" aria-selected="%s" data-sqcc-tab="%d">%s</button>',
				esc_attr( $active ),
				0 === $i ? 'true' : 'false',
				(int) $i,
				esc_html( get_the_title( $project_id ) )
			);
		}
		echo '</div>';

		foreach ( $tabs as $i => $row ) {
			$project_id = (int) $row['project_id'];
			$slug       = get_post_field( 'post_name', $project_id );
			$active     = 0 === $i ? ' is-active' : '';
			printf( '<div class="sqcc-tabs-panel%s" role="tabpanel" data-sqcc-panel="%d" id="%s">', esc_attr( $active ), (int) $i, esc_attr( $slug ) );
			SQCC_Widget_Pricing_Table::render_project_content( $project_id, 'yes' === $s['show_terms'] );
			echo '</div>';
		}

		echo '</div></section>';
	}
}
