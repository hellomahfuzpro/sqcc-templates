<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Two-Column Feature — image + text, image side switchable, optional
 * checklist ("The SQCC Advantage"). The cross-page workhorse.
 */
class SQCC_Widget_Two_Col_Feature extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_two_col_feature'; }
	public function get_title() { return __( 'SQCC Two-Column Feature', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-image-box'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control( 'image_side', array( 'label' => __( 'Image side', 'sqcc-templates' ), 'type' => Controls_Manager::SELECT, 'default' => 'right', 'options' => array( 'left' => __( 'Left', 'sqcc-templates' ), 'right' => __( 'Right', 'sqcc-templates' ) ) ) );
		$this->add_control( 'image', array( 'label' => __( 'Image', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'navy',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream', 'white' => 'White', 'paper' => 'Paper' ),
			)
		);
		$this->add_heading_controls( 'head' );
		$this->add_control( 'body', array( 'label' => __( 'Body text', 'sqcc-templates' ), 'type' => Controls_Manager::WYSIWYG ) );

		$repeater = new Repeater();
		$repeater->add_control( 'title', array( 'label' => __( 'Title', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'body', array( 'label' => __( 'Body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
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

	protected function render() {
		$s = $this->get_settings_for_display();
		$order_class = 'left' === $s['image_side'] ? 'sqcc-media-first' : '';
		printf( '<section class="sqcc sqcc-two-col sqcc-bg-%s"><div class="sqcc-wrap sqcc-two-col-grid %s">', esc_attr( $s['bg'] ), esc_attr( $order_class ) );

		echo '<div class="sqcc-two-col-media">';
		$this->render_media( $s['image'], __( 'Feature image', 'sqcc-templates' ) );
		echo '</div>';

		echo '<div class="sqcc-two-col-copy">';
		$this->render_heading( $s, 'head' );
		if ( ! empty( $s['body'] ) ) {
			echo '<div class="sqcc-two-col-body">' . wp_kses_post( $s['body'] ) . '</div>';
		}
		if ( ! empty( $s['checklist'] ) ) {
			echo '<ul class="sqcc-checklist">';
			foreach ( $s['checklist'] as $item ) {
				echo '<li><span class="sqcc-check" aria-hidden="true">✓</span><div><strong>' . esc_html( $item['title'] ) . '</strong>';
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
