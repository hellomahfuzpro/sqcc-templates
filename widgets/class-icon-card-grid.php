<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Icon Card Grid — repeatable N-card grid (2/3/4/6 columns): "market case"
 * cards on UAE/Phuket9, engagement-model cards on Roadshows, the homepage
 * services grid.
 */
class SQCC_Widget_Icon_Card_Grid extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_icon_card_grid'; }
	public function get_title() { return __( 'SQCC Card Grid', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-posts-grid'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );
		$this->add_control(
			'columns',
			array(
				'label'   => __( 'Columns', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => '3',
				'options' => array( '2' => '2', '3' => '3', '4' => '4', '6' => '6' ),
			)
		);
		$this->add_control(
			'bg',
			array(
				'label'   => __( 'Background', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'cream',
				'options' => array( 'navy' => 'Navy', 'cream' => 'Cream', 'tan' => 'Tan (khaki)', 'white' => 'White', 'paper' => 'Paper' ),
			)
		);

		$repeater = new Repeater();
		$repeater->add_control( 'icon_image', array( 'label' => __( 'Icon image (wins over the dashicon below if both are set)', 'sqcc-templates' ), 'type' => Controls_Manager::MEDIA ) );
		$repeater->add_control( 'icon', array( 'label' => __( 'Icon (fallback dashicon class, e.g. dashicons-shield)', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'title', array( 'label' => __( 'Card title', 'sqcc-templates' ), 'type' => Controls_Manager::TEXT ) );
		$repeater->add_control( 'body', array( 'label' => __( 'Card body', 'sqcc-templates' ), 'type' => Controls_Manager::TEXTAREA ) );
		$this->add_control(
			'cards',
			array(
				'label'       => __( 'Cards', 'sqcc-templates' ),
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
		printf( '<section class="sqcc sqcc-card-grid-section sqcc-bg-%s"><div class="sqcc-wrap">', esc_attr( $s['bg'] ) );
		$this->render_heading( $s, 'head' );
		printf( '<div class="sqcc-card-grid sqcc-cols-%s">', esc_attr( $s['columns'] ) );
		foreach ( $s['cards'] as $card ) {
			echo '<div class="sqcc-card">';
			if ( ! empty( $card['icon_image']['url'] ) ) {
				echo '<img class="sqcc-card-icon-image" src="' . esc_url( $card['icon_image']['url'] ) . '" alt="" loading="lazy">';
			} elseif ( ! empty( $card['icon'] ) ) {
				echo '<span class="sqcc-card-icon dashicons ' . esc_attr( $card['icon'] ) . '" aria-hidden="true"></span>';
			}
			if ( ! empty( $card['title'] ) ) {
				echo '<h3>' . esc_html( $card['title'] ) . '</h3>';
			}
			if ( ! empty( $card['body'] ) ) {
				echo '<p>' . wp_kses_post( $card['body'] ) . '</p>';
			}
			echo '</div>';
		}
		echo '</div></div></section>';
	}
}
