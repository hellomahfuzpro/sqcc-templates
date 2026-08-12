<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Shared category + render helpers for every SQCC widget.
 * See references/widget-authoring.md in the elementor-wp-theme skill.
 */
abstract class SQCC_Widget_Base extends Widget_Base {

	public function get_categories() {
		return array( 'sqcc' );
	}

	public function get_icon() {
		return 'eicon-flex-container';
	}

	/**
	 * Repeatable "eyebrow / heading / lede" header used at the top of most sections.
	 */
	protected function add_heading_controls( $prefix = 'head' ) {
		$this->add_control(
			"{$prefix}_eyebrow",
			array(
				'label'       => __( 'Eyebrow', 'sqcc-templates' ),
				'type'        => Controls_Manager::TEXT,
				'default'     => '',
			)
		);
		$this->add_control(
			"{$prefix}_title",
			array(
				'label'       => __( 'Heading', 'sqcc-templates' ),
				'type'        => Controls_Manager::TEXTAREA,
				'default'     => '',
			)
		);
		$this->add_control(
			"{$prefix}_accent",
			array(
				'label'       => __( 'Accent words in heading (rendered in gold italic)', 'sqcc-templates' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Exact substring of the heading above to highlight, e.g. "With Confidence".', 'sqcc-templates' ),
				'default'     => '',
			)
		);
		$this->add_control(
			"{$prefix}_lede",
			array(
				'label'   => __( 'Standfirst / lede', 'sqcc-templates' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => '',
			)
		);
	}

	protected function render_heading( $settings, $prefix = 'head', $tag = 'h2' ) {
		$eyebrow = isset( $settings["{$prefix}_eyebrow"] ) ? $settings["{$prefix}_eyebrow"] : '';
		$title   = isset( $settings["{$prefix}_title"] ) ? $settings["{$prefix}_title"] : '';
		$accent  = isset( $settings["{$prefix}_accent"] ) ? $settings["{$prefix}_accent"] : '';
		$lede    = isset( $settings["{$prefix}_lede"] ) ? $settings["{$prefix}_lede"] : '';

		if ( $eyebrow ) {
			echo '<p class="sqcc-eyebrow">' . esc_html( $eyebrow ) . '</p>';
		}
		if ( $title ) {
			echo '<' . tag_escape( $tag ) . ' class="sqcc-heading">' . wp_kses_post( $this->highlight( $title, $accent ) ) . '</' . tag_escape( $tag ) . '>';
		}
		if ( $lede ) {
			echo '<p class="sqcc-lede">' . wp_kses_post( $lede ) . '</p>';
		}
	}

	/** Wrap $needle inside $haystack in a gold-italic span, if present. */
	protected function highlight( $haystack, $needle ) {
		if ( empty( $needle ) || false === strpos( $haystack, $needle ) ) {
			return esc_html( $haystack );
		}
		$parts = explode( $needle, $haystack, 2 );
		return esc_html( $parts[0] ) . '<span class="sqcc-accent">' . esc_html( $needle ) . '</span>' . esc_html( $parts[1] );
	}

	/**
	 * Outputs an <img> when a real image is set, otherwise a labelled
	 * gradient placeholder so unfinished/placeholder slots read clearly
	 * in the editor and to the client during review.
	 */
	protected function render_media( $image, $label = '', $class = 'sqcc-media' ) {
		$url = ! empty( $image['url'] ) ? $image['url'] : '';
		if ( $url ) {
			echo '<div class="' . esc_attr( $class ) . '"><img src="' . esc_url( $url ) . '" alt="' . esc_attr( $image['alt'] ?? '' ) . '" loading="lazy"></div>';
			return;
		}
		echo '<div class="' . esc_attr( $class ) . ' sqcc-media-placeholder"><span>' . esc_html( $label ? $label : __( 'Image placeholder', 'sqcc-templates' ) ) . '</span></div>';
	}

	protected function render_button( $text, $link, $class = 'sqcc-btn sqcc-btn-primary' ) {
		if ( empty( $text ) ) {
			return;
		}
		$url    = ! empty( $link['url'] ) ? $link['url'] : '#';
		$target = ! empty( $link['is_external'] ) ? ' target="_blank"' : '';
		$nofollow = ! empty( $link['nofollow'] ) ? ' rel="nofollow"' : '';
		echo '<a class="' . esc_attr( $class ) . '" href="' . esc_url( $url ) . '"' . $target . $nofollow . '>' . esc_html( $text ) . '</a>';
	}
}
