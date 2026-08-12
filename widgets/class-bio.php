<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/** Leadership bio — Dr. Sunil V. Manjarekar, on the Roadshows page. */
class SQCC_Widget_Bio extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_bio'; }
	public function get_title() { return __( 'SQCC Bio', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-person'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );
		$this->add_control( 'photo', array( 'label' => __( 'Photo', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control( 'name', array( 'label' => __( 'Name', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'role', array( 'label' => __( 'Role line', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'body', array( 'label' => __( 'Body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );

		$repeater = new Repeater();
		$repeater->add_control( 'text', array( 'label' => __( 'Credential', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control(
			'credentials',
			array(
				'label'       => __( 'Credentials', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(),
			)
		);
		$this->add_control( 'network_line', array( 'label' => __( 'Network line', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sqcc sqcc-bio-section sqcc-bg-white"><div class="sqcc-wrap sqcc-two-col-grid">';

		echo '<div class="sqcc-two-col-media sqcc-bio-photo">';
		$this->render_media( $s['photo'], __( 'Leadership photo', 'sqcc-templates' ) );
		echo '</div>';

		echo '<div class="sqcc-two-col-copy">';
		$this->render_heading( $s, 'head' );
		if ( ! empty( $s['name'] ) ) {
			echo '<h3 class="sqcc-bio-name">' . esc_html( $s['name'] ) . '</h3>';
		}
		if ( ! empty( $s['role'] ) ) {
			echo '<p class="sqcc-bio-role">' . esc_html( $s['role'] ) . '</p>';
		}
		if ( ! empty( $s['body'] ) ) {
			echo '<p>' . wp_kses_post( $s['body'] ) . '</p>';
		}
		if ( ! empty( $s['credentials'] ) ) {
			echo '<ul class="sqcc-credentials">';
			foreach ( $s['credentials'] as $c ) {
				echo '<li>' . esc_html( $c['text'] ) . '</li>';
			}
			echo '</ul>';
		}
		if ( ! empty( $s['network_line'] ) ) {
			echo '<p class="sqcc-network-line">' . esc_html( $s['network_line'] ) . '</p>';
		}
		echo '</div>';

		echo '</div></section>';
	}
}
