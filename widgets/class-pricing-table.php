<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Controls_Manager;

/**
 * Pricing Table — renders one Phuket 9 project's structured data
 * (unit pricing by building, payment terms, fees, rental programme)
 * straight off the sqcc_phuket9_project CPT, so a future price update is
 * a post edit, not a template edit. See class-cpt-phuket9-project.php.
 *
 * `render_project_content()` is a public static helper (not just this
 * widget's own render()) so class-project-tabs.php can reuse the exact
 * same project markup inside a tab panel without duplicating it.
 */
class SQCC_Widget_Pricing_Table extends SQCC_Widget_Base {

	public function get_name() { return 'sqcc_pricing_table'; }
	public function get_title() { return __( 'SQCC Project Pricing', 'sqcc-templates' ); }
	public function get_icon() { return 'eicon-price-table'; }

	protected function register_controls() {
		$this->start_controls_section( 'content', array( 'label' => __( 'Content', 'sqcc-templates' ) ) );

		$this->add_control(
			'project_id',
			array(
				'label'   => __( 'Project', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'options' => self::project_options(),
			)
		);
		$this->add_control( 'show_terms', array( 'label' => __( 'Show payment terms + fees + rental programme', 'sqcc-templates' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ) );
		$this->add_control(
			'contained',
			array(
				'label'        => __( 'Fit inside container (turn ON when this widget is placed inside a Tab, Accordion or column — turns OFF the full-bleed background)', 'sqcc-templates' ),
				'type'         => Controls_Manager::SWITCHER,
				'default'      => '',
				'return_value' => 'yes',
			)
		);
		$this->add_control(
			'image_layout',
			array(
				'label'   => __( 'Image layout', 'sqcc-templates' ),
				'type'    => Controls_Manager::SELECT,
				'default' => 'stack',
				'options' => array(
					'stack'      => __( 'Stack — images in a grid below the text (best for several photos)', 'sqcc-templates' ),
					'text_left'  => __( 'Text left, image right', 'sqcc-templates' ),
					'text_right' => __( 'Image left, text right', 'sqcc-templates' ),
				),
			)
		);

		$this->end_controls_section();
	}

	/** Shared by this widget and class-project-tabs.php's own project-picker repeater. */
	public static function project_options() {
		$options = array( '' => __( '— Select —', 'sqcc-templates' ) );
		if ( ! post_type_exists( SQCC_Templates_CPT_Phuket9_Project::POST_TYPE ) ) {
			return $options;
		}
		$posts = get_posts(
			array(
				'post_type'      => SQCC_Templates_CPT_Phuket9_Project::POST_TYPE,
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
		foreach ( $posts as $p ) {
			$options[ $p->ID ] = $p->post_title;
		}
		return $options;
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$project_id = ! empty( $s['project_id'] ) ? (int) $s['project_id'] : 0;
		if ( ! $project_id ) {
			echo '<div class="sqcc sqcc-pricing-table-placeholder">' . esc_html__( 'Select a Phuket 9 project.', 'sqcc-templates' ) . '</div>';
			return;
		}
		$slug  = get_post_field( 'post_name', $project_id );
		$class = 'sqcc sqcc-project-profile sqcc-bg-white';
		if ( ! empty( $s['contained'] ) && 'yes' === $s['contained'] ) {
			$class .= ' sqcc-contained';
		}
		echo '<section class="' . esc_attr( $class ) . '" id="' . esc_attr( $slug ) . '"><div class="sqcc-wrap">';
		self::render_project_content( $project_id, 'yes' === $s['show_terms'], ! empty( $s['image_layout'] ) ? $s['image_layout'] : 'stack' );
		echo '</div></section>';
	}

	/**
	 * Outputs one project's heading/body/building-tables/terms — the
	 * INNER content only, no outer <section>/<div class="sqcc-wrap">
	 * wrapper, so callers (this widget's own render(), and
	 * class-project-tabs.php's tab panels) can wrap it however fits.
	 *
	 * $image_layout: 'stack' (images in a grid below the text — the only
	 * sane choice when there are several photos), 'text_left' (text /
	 * image side by side, image on the right), or 'text_right' (image on
	 * the left). Side-by-side layouts still fall back to 'stack' when
	 * there's no gallery image to show.
	 */
	public static function render_project_content( $project_id, $show_terms = true, $image_layout = 'stack' ) {
		$area          = get_post_meta( $project_id, '_sqcc_area', true );
		$card_label    = get_post_meta( $project_id, '_sqcc_card_label', true );
		$headline      = get_post_meta( $project_id, '_sqcc_headline', true );
		$body          = get_post_meta( $project_id, '_sqcc_body', true );
		$features      = get_post_meta( $project_id, '_sqcc_features', true );
		$buildings     = get_post_meta( $project_id, '_sqcc_buildings', true );
		$payment_terms = get_post_meta( $project_id, '_sqcc_payment_terms', true );
		$fees          = get_post_meta( $project_id, '_sqcc_fees', true );
		$rental        = get_post_meta( $project_id, '_sqcc_rental_program', true );
		$gallery_ids   = get_post_meta( $project_id, '_sqcc_gallery_ids', true );
		$title         = get_the_title( $project_id );

		$has_gallery = is_array( $gallery_ids ) && $gallery_ids;
		$layout      = ( $has_gallery && in_array( $image_layout, array( 'text_left', 'text_right' ), true ) ) ? $image_layout : 'stack';

		$images = array();
		if ( $has_gallery ) {
			foreach ( $gallery_ids as $attachment_id ) {
				$img = wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => 'lazy' ) );
				if ( $img ) {
					$images[] = $img;
				}
			}
		}

		ob_start();
		if ( $card_label ) {
			echo '<p class="sqcc-eyebrow">' . esc_html( $card_label ) . '</p>';
		}
		echo '<h3 class="sqcc-heading">' . esc_html( $headline ? $headline : $title ) . '</h3>';
		if ( $area ) {
			echo '<p class="sqcc-profile-area">' . esc_html( $area ) . '</p>';
		}
		if ( $body ) {
			echo '<p class="sqcc-project-body">' . wp_kses_post( $body ) . '</p>';
		}
		if ( $features ) {
			echo '<p class="sqcc-project-features">' . esc_html( $features ) . '</p>';
		}
		$text_html = ob_get_clean();

		if ( 'stack' === $layout ) {
			echo $text_html; // phpcs:ignore -- already-escaped markup assembled above.
			if ( $images ) {
				echo '<div class="sqcc-project-gallery">';
				foreach ( $images as $img ) {
					echo '<figure class="sqcc-project-gallery-item">' . $img . '</figure>';
				}
				echo '</div>';
			}
		} else {
			$split_class = 'sqcc-project-intro-split' . ( 'text_right' === $layout ? ' sqcc-split-reverse' : '' );
			$media_class = 'sqcc-project-intro-media' . ( count( $images ) > 1 ? ' sqcc-media-multi' : '' );
			echo '<div class="' . esc_attr( $split_class ) . '">';
			echo '<div class="sqcc-project-intro-text">' . $text_html . '</div>'; // phpcs:ignore -- already-escaped markup assembled above.
			echo '<div class="' . esc_attr( $media_class ) . '">' . implode( '', $images ) . '</div>';
			echo '</div>';
		}

		if ( is_array( $buildings ) ) {
			foreach ( $buildings as $building ) {
				echo '<div class="sqcc-building">';
				if ( ! empty( $building['name'] ) ) {
					echo '<h4>' . esc_html( $building['name'] ) . '</h4>';
				}
				if ( ! empty( $building['features'] ) ) {
					echo '<p class="sqcc-building-features">' . esc_html( $building['features'] ) . '</p>';
				}
				if ( ! empty( $building['units'] ) && is_array( $building['units'] ) ) {
					echo '<div class="sqcc-table-scroll"><table class="sqcc-unit-table"><thead><tr><th>' . esc_html__( 'Unit type', 'sqcc-templates' ) . '</th><th>' . esc_html__( 'Area', 'sqcc-templates' ) . '</th><th>THB</th><th>USD</th><th>AED</th><th>INR</th></tr></thead><tbody>';
					foreach ( $building['units'] as $unit ) {
						echo '<tr><td>' . esc_html( $unit['type'] ) . '</td><td>' . esc_html( $unit['area'] ) . '</td><td>' . esc_html( $unit['thb'] ) . '</td><td>' . esc_html( $unit['usd'] ) . '</td><td>' . esc_html( $unit['aed'] ) . '</td><td>' . esc_html( $unit['inr'] ) . '</td></tr>';
					}
					echo '</tbody></table></div>';
				}
				echo '</div>';
			}
		}

		if ( $show_terms ) {
			echo '<div class="sqcc-terms-grid">';

			if ( is_array( $payment_terms ) && $payment_terms ) {
				echo '<div class="sqcc-terms-col"><h4>' . esc_html__( 'Payment terms', 'sqcc-templates' ) . '</h4><ol class="sqcc-payment-terms">';
				foreach ( $payment_terms as $step ) {
					echo '<li><span>' . esc_html( $step['label'] ) . '</span><b>' . esc_html( $step['amount'] ) . '</b></li>';
				}
				echo '</ol></div>';
			}

			if ( is_array( $fees ) && $fees ) {
				echo '<div class="sqcc-terms-col"><h4>' . esc_html__( 'Fees', 'sqcc-templates' ) . '</h4><ul class="sqcc-fees-list">';
				$fee_labels = array(
					'registration'      => __( 'Registration fee', 'sqcc-templates' ),
					'sinking_fund'      => __( 'Sinking fund', 'sqcc-templates' ),
					'electricity_meter' => __( 'Electricity meter', 'sqcc-templates' ),
					'water_meter'       => __( 'Water meter', 'sqcc-templates' ),
					'common_area_fee'   => __( 'Common area fee', 'sqcc-templates' ),
					'freehold_premium'  => __( 'Freehold premium', 'sqcc-templates' ),
				);
				foreach ( $fee_labels as $key => $label ) {
					if ( empty( $fees[ $key ] ) ) {
						continue;
					}
					echo '<li><span>' . esc_html( $label ) . '</span><b>' . esc_html( $fees[ $key ] ) . '</b></li>';
				}
				echo '</ul></div>';
			}

			if ( is_array( $rental ) && ! empty( $rental['type'] ) ) {
				echo '<div class="sqcc-terms-col"><h4>' . esc_html__( 'Rental / investment programme', 'sqcc-templates' ) . '</h4>';
				echo '<p class="sqcc-rental-type"><b>' . esc_html( $rental['type'] ) . '</b></p>';
				if ( ! empty( $rental['split'] ) ) {
					echo '<p>' . esc_html( $rental['split'] ) . '</p>';
				}
				if ( ! empty( $rental['notes'] ) ) {
					echo '<p class="sqcc-rental-notes">' . esc_html( $rental['notes'] ) . '</p>';
				}
				echo '</div>';
			}

			echo '</div>';
		}
	}
}
