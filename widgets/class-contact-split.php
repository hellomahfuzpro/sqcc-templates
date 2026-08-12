<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Contact info column — eyebrow/heading/lede + a direct-contact list
 * (office/direct/email/address/licence). Designed to sit as one column of
 * a two-column container next to Elementor Pro's native Form widget (the
 * client's confirmed choice), rather than reimplementing form rendering
 * here — see templates-source/ for how the two are paired.
 */
class SQCC_Widget_Contact_Split extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_contact_split'; }
	public function get_title() { return __( 'SQCC Contact Info', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-contact-icon'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );

		$this->add_control( 'office_phone', array( 'label' => __( 'Office phone', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => '+971 4 513 6075' ) );
		$this->add_control( 'direct_phone', array( 'label' => __( 'Direct phone', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => '+971 50 534 3653' ) );
		$this->add_control( 'email', array( 'label' => __( 'Email', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'sunil@sqccproperties.com' ) );
		$this->add_control( 'address', array( 'label' => __( 'Address', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'Smart Heights by DAMAC, Office 1408, Barsha Heights, Dubai, UAE' ) );
		$this->add_control( 'licence', array( 'label' => __( 'Licence line', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT, 'default' => 'Department of Economy & Tourism, Dubai' ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<div class="sqcc sqcc-contact-info">';
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-direct">';
		if ( $s['office_phone'] ) {
			echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $s['office_phone'] ) ) . '"><em>' . esc_html__( 'Office', 'sqcc-templates' ) . '</em>' . esc_html( $s['office_phone'] ) . '</a>';
		}
		if ( $s['direct_phone'] ) {
			echo '<a href="tel:' . esc_attr( preg_replace( '/[^0-9+]/', '', $s['direct_phone'] ) ) . '"><em>' . esc_html__( 'Direct', 'sqcc-templates' ) . '</em>' . esc_html( $s['direct_phone'] ) . '</a>';
		}
		if ( $s['email'] ) {
			echo '<a href="mailto:' . esc_attr( $s['email'] ) . '"><em>' . esc_html__( 'Email', 'sqcc-templates' ) . '</em>' . esc_html( $s['email'] ) . '</a>';
		}
		if ( $s['address'] ) {
			echo '<span><em>' . esc_html__( 'Address', 'sqcc-templates' ) . '</em>' . esc_html( $s['address'] ) . '</span>';
		}
		if ( $s['licence'] ) {
			echo '<span><em>' . esc_html__( 'Licence', 'sqcc-templates' ) . '</em>' . esc_html( $s['licence'] ) . '</span>';
		}
		echo '</div></div>';
	}
}
