<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Promo Collage — "Elevate your experience with SQCC Properties." in
 * current-home.png: one large tile (left, full height) + two small tiles
 * (top right) + one wide tile (bottom right), each with a dark overlay,
 * eyebrow, heading and button. A fixed 4-tile layout (not a repeater) —
 * the asymmetric grid is the point of this widget, not a variable list.
 *
 * Seeded on the homepage with SQCC's own already-documented services as
 * placeholder copy, NOT the live site's "Aldar smart living" partnership
 * claim — that partnership isn't grounded in any content supplied for
 * this build, so inventing it would be fabrication. See CONTENT-CHECKLIST.md.
 */
class SQCC_Widget_Promo_Collage extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_promo_collage'; }
	public function get_title() { return __( 'SQCC Promo Collage', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-gallery-grid'; }

	private function tile_controls( $prefix, $label ) {
		$this->add_control( "{$prefix}_image", array( 'label' => sprintf( __( '%s — image', 'sqcc-templates' ), $label ), 'type' => Controls_Manager::MEDIA ) );
		$this->add_control( "{$prefix}_eyebrow", array( 'label' => sprintf( __( '%s — eyebrow', 'sqcc-templates' ), $label ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( "{$prefix}_heading", array( 'label' => sprintf( __( '%s — heading', 'sqcc-templates' ), $label ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( "{$prefix}_button_text", array( 'label' => sprintf( __( '%s — button text', 'sqcc-templates' ), $label ), 'type' => Controls_Manager::TEXT ) );
		$this->add_control( "{$prefix}_button_link", array( 'label' => sprintf( __( '%s — button link', 'sqcc-templates' ), $label ), 'type' => Controls_Manager::URL ) );
	}

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );
		$this->add_heading_controls( 'head' );
		$this->end_controls_section();

		$this->start_controls_section( 'large', array( 'label' => __( 'Large tile (left)', 'sqcc-templates' ) ) );
		$this->tile_controls( 'large', __( 'Large tile', 'sqcc-templates' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'tile2', array( 'label' => __( 'Small tile (top right)', 'sqcc-templates' ) ) );
		$this->tile_controls( 'tile2', __( 'Tile 2', 'sqcc-templates' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'tile3', array( 'label' => __( 'Small tile (top right, 2nd)', 'sqcc-templates' ) ) );
		$this->tile_controls( 'tile3', __( 'Tile 3', 'sqcc-templates' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'wide', array( 'label' => __( 'Wide tile (bottom right)', 'sqcc-templates' ) ) );
		$this->tile_controls( 'wide', __( 'Wide tile', 'sqcc-templates' ) );
		$this->end_controls_section();
	}

	private function render_tile( $s, $prefix, $extra_class = '' ) {
		$image   = isset( $s["{$prefix}_image"] ) ? $s["{$prefix}_image"] : array();
		$eyebrow = isset( $s["{$prefix}_eyebrow"] ) ? $s["{$prefix}_eyebrow"] : '';
		$heading = isset( $s["{$prefix}_heading"] ) ? $s["{$prefix}_heading"] : '';
		$btn_txt = isset( $s["{$prefix}_button_text"] ) ? $s["{$prefix}_button_text"] : '';
		$btn_lnk = isset( $s["{$prefix}_button_link"] ) ? $s["{$prefix}_button_link"] : array();

		echo '<div class="sqcc-collage-tile ' . esc_attr( $extra_class ) . '">';
		$this->render_media( $image, __( 'Promo image', 'sqcc-templates' ), 'sqcc-collage-media' );
		echo '<div class="sqcc-collage-overlay">';
		if ( $eyebrow ) {
			echo '<span class="sqcc-collage-eyebrow">' . esc_html( $eyebrow ) . '</span>';
		}
		if ( $heading ) {
			echo '<strong class="sqcc-collage-heading">' . esc_html( $heading ) . '</strong>';
		}
		$this->render_button( $btn_txt, $btn_lnk, 'sqcc-btn sqcc-btn-primary sqcc-collage-btn' );
		echo '</div></div>';
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		echo '<section class="sqcc sqcc-promo-collage-section sqcc-bg-cream"><div class="sqcc-wrap">';
		$this->render_heading( $s, 'head' );
		echo '<div class="sqcc-collage-grid">';
		$this->render_tile( $s, 'large', 'sqcc-collage-large' );
		$this->render_tile( $s, 'tile2', 'sqcc-collage-small' );
		$this->render_tile( $s, 'tile3', 'sqcc-collage-small' );
		$this->render_tile( $s, 'wide', 'sqcc-collage-wide' );
		echo '</div></div></section>';
	}
}
