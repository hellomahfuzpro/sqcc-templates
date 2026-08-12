<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tiny helper for composing Elementor container/widget trees as nested PHP
 * arrays instead of hand-typed JSON — every element gets a guaranteed-unique
 * ID, and typos in array structure surface as PHP errors instead of a
 * silently-broken editor import.
 *
 * Containers, not Section/Column (skill gotcha #2) — Elementor renders
 * these as flexbox containers directly.
 */
class SQCC_Templates_Builder {

	public static function id() {
		return substr( md5( uniqid( '', true ) ), 0, 7 );
	}

	/**
	 * @param array $settings Container settings (e.g. content_width, background).
	 * @param array $children Child container/widget arrays.
	 */
	public static function container( $settings = array(), $children = array() ) {
		return array(
			'id'       => self::id(),
			'elType'   => 'container',
			'settings' => array_merge(
				array(
					'content_width'  => 'full',
					'flex_direction' => 'column',
					'flex_gap'       => array( 'unit' => 'px', 'row' => 0, 'column' => 0, 'isLinked' => true ),
					'padding'        => array( 'unit' => 'px', 'top' => 0, 'right' => 0, 'bottom' => 0, 'left' => 0, 'isLinked' => false ),
				),
				$settings
			),
			'elements' => $children,
			'isInner'  => false,
		);
	}

	/** A plain full-width row container that just holds one SQCC widget — the common case. */
	public static function section( $widget ) {
		return self::container( array(), array( $widget ) );
	}

	public static function widget( $widget_type, $settings = array() ) {
		return array(
			'id'         => self::id(),
			'elType'     => 'widget',
			'settings'   => $settings,
			'elements'   => array(),
			'widgetType' => $widget_type,
		);
	}

	/** Repeater row helper — Elementor repeaters expect an `_id` on every row. */
	public static function row( $fields ) {
		return array_merge( array( '_id' => self::id() ), $fields );
	}

	/** Elementor URL control shape. */
	public static function link( $url, $external = false ) {
		return array( 'url' => $url, 'is_external' => $external ? 'on' : '', 'nofollow' => '' );
	}

	/** Elementor MEDIA control shape, pointed at an attachment ID (0 = empty/placeholder). */
	public static function image( $attachment_id ) {
		if ( ! $attachment_id ) {
			return array( 'id' => '', 'url' => '' );
		}
		return array( 'id' => $attachment_id, 'url' => wp_get_attachment_url( $attachment_id ) );
	}
}
