<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Insights page — ported from SQCC Insights Page.html's design (market
 * pulse, featured slot, filter-chip grid, press list) wrapped in the
 * theme's real header/footer instead of the mockup's own navy masthead.
 * Articles/press render live from the sqcc_insight CPT (see
 * class-seed-data.php) rather than the mockup's hardcoded JS array.
 */
function sqcc_templates_tree_insights() {
	$b = 'SQCC_Templates_Builder';

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'centered',
			'bg_image'    => $b::image( 0 ),
			'head_eyebrow' => 'Insights',
			'head_title'   => 'The market, read properly.',
			'head_lede'    => 'Transaction data, regulatory change and analysis across the UAE and Phuket — including the parts that are inconvenient. Every figure carries its source. Nothing here is a listing.',
		) ) ),

		$b::section( $b::widget( 'sqcc_market_pulse', array() ) ), // defaults = mockup's "as at 4 August 2026" figures

		$b::section( $b::widget( 'sqcc_insights_grid', array( 'mode' => 'featured' ) ) ),

		$b::section( $b::widget( 'sqcc_insights_grid', array( 'mode' => 'articles', 'posts_per_page' => 9 ) ) ),

		$b::section( $b::widget( 'sqcc_insights_grid', array( 'mode' => 'press' ) ) ),

		array(
			'id'       => $b::id(),
			'elType'   => 'container',
			'settings' => array(
				'content_width'   => 'full',
				'background_background' => 'classic',
				'_element_id'     => 'talk',
				'flex_direction'  => 'row',
				'padding'         => array( 'unit' => 'px', 'top' => 64, 'right' => 0, 'bottom' => 64, 'left' => 0, 'isLinked' => false ),
			),
			'isInner'  => false,
			'elements' => array(
				array(
					'id' => $b::id(), 'elType' => 'container', 'isInner' => true,
					'settings' => array( '_column_size' => 50, 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => 0, 'right' => 28, 'bottom' => 0, 'left' => 28, 'isLinked' => false ) ),
					'elements' => array(
						$b::widget( 'sqcc_contact_split', array(
							'head_eyebrow' => 'Go deeper',
							'head_title'   => 'These pieces cover the market. Not your position in it.',
							'head_lede'    => 'The analysis above is written for everyone, which means it is calibrated for nobody. Tell us the budget, the timeline and which market you are weighing, and we will come back with the same arithmetic applied to your actual numbers.',
						) ),
					),
				),
				array(
					'id' => $b::id(), 'elType' => 'container', 'isInner' => true,
					'settings' => array( '_column_size' => 50, 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => 0, 'right' => 28, 'bottom' => 0, 'left' => 28, 'isLinked' => false ) ),
					'elements' => array(
						// Elementor Pro native Form widget — field schema per the client's confirmed Pro choice.
						// [verify against the live Elementor Pro version before publishing; see CONTENT-CHECKLIST.md]
						$b::widget( 'form', array(
							'form_name' => 'Insights Enquiry',
							'form_fields' => array(
								$b::row( array( 'field_type' => 'text', 'field_label' => 'Name', 'field_required' => 'true', 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'email', 'field_label' => 'Email', 'field_required' => 'true', 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'select', 'field_label' => 'Which market', 'field_options' => "UAE\nPhuket, Thailand\nBoth\nNot sure yet", 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'textarea', 'field_label' => 'What are you weighing up?', 'width' => 100 ) ),
							),
							'submit_actions' => array( 'email' ),
							'email_to' => 'sunil@sqccproperties.com', // [verify] confirm inbox/CRM before launch — see CONTENT-CHECKLIST.md
							'button_text' => 'Send it over',
						) ),
					),
				),
			),
		),

		$b::section( $b::widget( 'sqcc_newsletter_bar', array() ) ), // defaults = mockup copy

		$b::section( $b::widget( 'sqcc_closing_cta', array(
			'bg' => 'cream',
			'head_title' => 'Reading is the easy part.',
			'head_lede'  => 'When you want the numbers applied to your own budget rather than the market\'s average, that is a twenty-minute conversation.',
			'primary_text' => 'Book a strategy call', 'primary_link' => $b::link( '#talk' ),
			'secondary_text' => 'Subscribe to the monthly read', 'secondary_link' => $b::link( '#' ),
			'show_contact' => 'no',
		) ) ),

	);
}
