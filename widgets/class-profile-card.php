<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Profile Card — developer profile (Samana/Sobha/DAMAC/BNW on Investment)
 * or project profile (the 5 Phuket 9 projects, when not pulling live from
 * the Phuket9 Project CPT): label, headline, up to 2 body paragraphs, a
 * signature list, and a "best suited to" line.
 */
class SQCC_Widget_Profile_Card extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_profile_card'; }
	public function get_title() { return __( 'SQCC Profile Card', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-post-info'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control( 'anchor_id', array( 'label' => __( 'Anchor ID (for nav links, no #)', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'image_side', array( 'label' => __( 'Image side', 'sqcc-templates' ), 'type' => Controls_Manager::SELECT, 'default' => 'right', 'options' => array( 'left' => 'Left', 'right' => 'Right' ) ) );
		$this->add_control( 'image', array( 'label' => __( 'Image', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control( 'label', array( 'label' => __( 'Card label (e.g. "The yield play")', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'area', array( 'label' => __( 'Sub-label / area (e.g. "Rawai Beach")', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'headline', array( 'label' => __( 'Headline', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'body', array( 'label' => __( 'Body', 'sqcc-templates' ), 'type' => Controls_Manager::WYSIWYG ) );

		$repeater = new Repeater();
		$repeater->add_control( 'text', array( 'label' => __( 'Line', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control(
			'signature',
			array(
				'label'       => __( 'Signature list', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ text }}}',
				'default'     => array(),
			)
		);

		$this->add_control( 'best_suited', array( 'label' => __( 'Best suited to', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$order_class = 'left' === $s['image_side'] ? 'sqcc-media-first' : '';
		$anchor = ! empty( $s['anchor_id'] ) ? ' id="' . esc_attr( $s['anchor_id'] ) . '"' : '';
		printf( '<section class="sqcc sqcc-profile-card sqcc-bg-white"%s><div class="sqcc-wrap sqcc-two-col-grid %s">', $anchor, esc_attr( $order_class ) );

		echo '<div class="sqcc-two-col-media">';
		$this->render_media( $s['image'], __( 'Profile image', 'sqcc-templates' ) );
		echo '</div>';

		echo '<div class="sqcc-two-col-copy">';
		if ( ! empty( $s['label'] ) ) {
			echo '<p class="sqcc-eyebrow">' . esc_html( $s['label'] ) . '</p>';
		}
		if ( ! empty( $s['headline'] ) ) {
			echo '<h3 class="sqcc-heading">' . esc_html( $s['headline'] ) . '</h3>';
		}
		if ( ! empty( $s['area'] ) ) {
			echo '<p class="sqcc-profile-area">' . esc_html( $s['area'] ) . '</p>';
		}
		if ( ! empty( $s['body'] ) ) {
			echo '<div class="sqcc-two-col-body">' . wp_kses_post( $s['body'] ) . '</div>';
		}
		if ( ! empty( $s['signature'] ) ) {
			echo '<ul class="sqcc-signature-list">';
			foreach ( $s['signature'] as $row ) {
				echo '<li>' . wp_kses_post( $row['text'] ) . '</li>';
			}
			echo '</ul>';
		}
		if ( ! empty( $s['best_suited'] ) ) {
			echo '<p class="sqcc-best-suited"><strong>' . esc_html__( 'Best suited to', 'sqcc-templates' ) . '</strong> ' . esc_html( $s['best_suited'] ) . '</p>';
		}
		echo '</div>';

		echo '</div></section>';
	}
}
