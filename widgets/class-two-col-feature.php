<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Two-Column Feature — image or video + text, image side switchable,
 * optional checklist (two visually distinct styles — see checklist_style),
 * optional gold badge overlay on the media. The cross-page workhorse.
 */
class SQCC_Widget_Two_Col_Feature extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_two_col_feature'; }
	public function get_title() { return __( 'SQCC Two-Column Feature', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-image-box'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control( 'image_side', array( 'label' => __( 'Media side', 'sqcc-templates' ), 'type' => Controls_Manager::SELECT, 'default' => 'right', 'options' => array( 'left' => __( 'Left', 'sqcc-templates' ), 'right' => __( 'Right', 'sqcc-templates' ) ) ) );
		$this->add_control(
			'media_type',
			array(
				'label'   => __( 'Media type', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'image',
				'options' => array( 'image' => __( 'Image', 'sqcc-templates' ), 'video' => __( 'Video (self-hosted)', 'sqcc-templates' ) ),
			)
		);
		$this->add_control( 'image', array( 'label' => __( 'Image', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA, 'condition' => array( 'media_type' => 'image' ) ) );
		$this->add_control( 'video_url', array( 'label' => __( 'Video URL (self-hosted .mp4)', 'sqcc-templates' ), 'type' => Controls_Manager::URL, 'condition' => array( 'media_type' => 'video' ) ) );
		$this->add_control( 'video_poster', array( 'label' => __( 'Video poster image (optional)', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA, 'condition' => array( 'media_type' => 'video' ) ) );
		$this->add_control( 'video_autoplay', array( 'label' => __( 'Autoplay (muted, per browser policy)', 'sqcc-templates' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => array( 'media_type' => 'video' ) ) );
		$this->add_control(
			'badge_text',
			array(
				'label'       => __( 'Badge overlay text (optional — e.g. "UAE Licensed Brokerage")', 'sqcc-templates' ),
				'type'        => Controls_Manager::TEXT,
				'condition'   => array( 'media_type' => 'image' ),
			)
		);

		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'navy',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream', 'tan' => 'Tan (khaki)', 'white' => 'White', 'paper' => 'Paper' ),
			)
		);
		$this->add_heading_controls( 'head' );
		$this->add_control( 'body', array( 'label' => __( 'Body text', 'sqcc-templates' ), 'type' => Controls_Manager::WYSIWYG ) );

		$repeater = new Repeater();
		$repeater->add_control( 'title', array( 'label' => __( 'Title', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'body', array( 'label' => __( 'Body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'checklist_style',
			array(
				'label'   => __( 'Checklist style', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'bordered',
				'options' => array(
					'grid'     => __( 'Plain 2-col grid, no icon (e.g. "Done Right")', 'sqcc-templates' ),
					'bordered' => __( 'Bordered rows with gold check (e.g. "SQCC Advantage")', 'sqcc-templates' ),
				),
			)
		);
		$this->add_control(
			'checklist',
			array(
				'label'       => __( 'Checklist items (optional — leave empty to hide)', 'sqcc-templates' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => array(),
			)
		);

		$this->add_control( 'button_text', array( 'label' => __( 'Button text (optional)', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( 'button_link', array( 'label' => __( 'Button link', 'sqcc-templates' ), 'type' => Controls_Manager::URL ) );

		$this->end_controls_section();
	}

	private function render_video( $s ) {
		$url = ! empty( $s['video_url']['url'] ) ? $s['video_url']['url'] : '';
		if ( ! $url ) {
			echo '<div class="sqcc-media sqcc-media-placeholder"><span>' . esc_html__( 'Video URL not set', 'sqcc-templates' ) . '</span></div>';
			return;
		}
		$poster   = ! empty( $s['video_poster']['url'] ) ? ' poster="' . esc_url( $s['video_poster']['url'] ) . '"' : '';
		$autoplay = 'yes' === $s['video_autoplay'] ? ' autoplay muted loop playsinline' : '';
		echo '<div class="sqcc-media sqcc-media-video"><video controls' . $autoplay . $poster . '><source src="' . esc_url( $url ) . '" type="video/mp4"></video></div>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$order_class = 'left' === $s['image_side'] ? 'sqcc-media-first' : '';
		printf( '<section class="sqcc sqcc-two-col sqcc-bg-%s"><div class="sqcc-wrap sqcc-two-col-grid %s">', esc_attr( $s['bg'] ), esc_attr( $order_class ) );

		echo '<div class="sqcc-two-col-media">';
		if ( 'video' === $s['media_type'] ) {
			$this->render_video( $s );
		} else {
			$this->render_media( $s['image'], __( 'Feature image', 'sqcc-templates' ) );
			if ( ! empty( $s['badge_text'] ) ) {
				echo '<div class="sqcc-media-badge">' . esc_html( $s['badge_text'] ) . '</div>';
			}
		}
		echo '</div>';

		echo '<div class="sqcc-two-col-copy">';
		$this->render_heading( $s, 'head' );
		if ( ! empty( $s['body'] ) ) {
			echo '<div class="sqcc-two-col-body">' . wp_kses_post( $s['body'] ) . '</div>';
		}
		if ( ! empty( $s['checklist'] ) ) {
			echo '<ul class="sqcc-checklist sqcc-checklist-' . esc_attr( $s['checklist_style'] ) . '">';
			foreach ( $s['checklist'] as $item ) {
				echo '<li>';
				if ( 'bordered' === $s['checklist_style'] ) {
					echo '<span class="sqcc-check" aria-hidden="true">&#10003;</span>';
				}
				echo '<div><strong>' . esc_html( $item['title'] ) . '</strong>';
				if ( ! empty( $item['body'] ) ) {
					echo '<span>' . esc_html( $item['body'] ) . '</span>';
				}
				echo '</div></li>';
			}
			echo '</ul>';
		}
		$this->render_button( $s['button_text'], $s['button_link'] );
		echo '</div>';

		echo '</div></section>';
	}
}
