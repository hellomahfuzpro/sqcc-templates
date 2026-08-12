<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Region Table — Roadshows "where we've activated". A styled data table
 * rather than a literal interactive map: keyless by default (no Google
 * Maps API key to manage), and the docx already supplies this as a table.
 */
class SQCC_Widget_Region_Table extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_region_table'; }
	public function get_title() { return __( 'SQCC Region Table', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-table'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );

		$repeater = new Repeater();
		$repeater->add_control( 'region', array( 'label' => __( 'Region', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'cities', array( 'label' => __( 'Cities activated', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'character', array( 'label' => __( 'Investor character', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'rows',
			array(
				'label'       => __( 'Regions', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ region }}}',
				'default'     => array(
					array( 'region' => 'India', 'cities' => 'Mumbai (×3), Goa, Navi Mumbai, Kochi', 'character' => 'Business owners, industrialists and family enterprises with established overseas appetite' ),
					array( 'region' => 'UAE', 'cities' => 'Dubai (×3), Abu Dhabi', 'character' => "Resident HNWIs, CXOs, entrepreneurs and the region's largest expatriate investor base" ),
					array( 'region' => 'United Kingdom', 'cities' => 'London', 'character' => 'Diaspora capital, professional investors and second-home buyers' ),
					array( 'region' => 'United States', 'cities' => 'Miami, Palm Beach, Chicago', 'character' => 'US-based diaspora wealth and dollar investors seeking overseas diversification' ),
					array( 'region' => 'Africa', 'cities' => 'Johannesburg, Cape Town, Ethiopia', 'character' => 'Established business families and cross-border traders with strong Gulf ties' ),
				),
			)
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sqcc sqcc-region-table-section sqcc-bg-cream"><div class="sqcc-wrap">';
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-table-scroll"><table class="sqcc-region-table"><thead><tr><th>' . esc_html__( 'Region', 'sqcc-templates' ) . '</th><th>' . esc_html__( 'Cities activated', 'sqcc-templates' ) . '</th><th>' . esc_html__( 'Investor character', 'sqcc-templates' ) . '</th></tr></thead><tbody>';
		foreach ( $s['rows'] as $row ) {
			echo '<tr><td><b>' . esc_html( $row['region'] ) . '</b></td><td>' . esc_html( $row['cities'] ) . '</td><td>' . esc_html( $row['character'] ) . '</td></tr>';
		}
		echo '</tbody></table></div></div></section>';
	}
}
