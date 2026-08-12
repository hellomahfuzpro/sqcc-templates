<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Contact page — no brief was supplied for a dedicated Contact page
 * (docx covers UAE/Phuket9/Roadshows/Insights only). Assembled from the
 * contact-strip content that recurs identically across every other page
 * (office address, two phone numbers, email, licence) plus the same
 * Enquiry form pattern used on Insights. Flagged in CONTENT-CHECKLIST.md
 * for the client to review/approve since it wasn't explicitly briefed.
 */
function sqcc_templates_tree_contact() {
	$b = 'SQCC_Templates_Builder';

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'centered',
			'head_eyebrow' => 'Contact',
			'head_title'   => 'Speak to a licensed adviser, not a call centre.',
			'head_lede'    => 'Whichever market you\'re weighing — UAE or Phuket — tell us your budget and timeline and we\'ll come back with the real numbers, not a brochure.',
		) ) ),

		array(
			'id' => $b::id(), 'elType' => 'container',
			'settings' => array( 'content_width' => 'full', '_element_id' => 'talk', 'padding' => array( 'unit' => 'px', 'top' => 64, 'right' => 0, 'bottom' => 64, 'left' => 0, 'isLinked' => false ) ),
			'isInner' => false,
			'elements' => array(
				array(
					'id' => $b::id(), 'elType' => 'container', 'isInner' => true,
					'settings' => array( '_column_size' => 50, 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => 0, 'right' => 28, 'bottom' => 0, 'left' => 28, 'isLinked' => false ) ),
					'elements' => array(
						$b::widget( 'sqcc_contact_split', array(
							'head_eyebrow' => '', 'head_title' => 'Get in touch',
						) ),
						$b::widget( 'html', array(
							'html' => '<iframe src="https://maps.google.com/maps?q=' . rawurlencode( 'Smart Heights by DAMAC, Barsha Heights, Dubai, UAE' ) . '&z=15&output=embed" width="100%" height="280" style="border:0;margin-top:24px;border-radius:4px" loading="lazy" title="SQCC Properties office location"></iframe>',
						) ),
					),
				),
				array(
					'id' => $b::id(), 'elType' => 'container', 'isInner' => true,
					'settings' => array( '_column_size' => 50, 'content_width' => 'full', 'padding' => array( 'unit' => 'px', 'top' => 0, 'right' => 28, 'bottom' => 0, 'left' => 28, 'isLinked' => false ) ),
					'elements' => array(
						// [verify against the live Elementor Pro version before publishing; see CONTENT-CHECKLIST.md]
						$b::widget( 'form', array(
							'form_name' => 'Contact',
							'form_fields' => array(
								$b::row( array( 'field_type' => 'text', 'field_label' => 'Name', 'field_required' => 'true', 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'email', 'field_label' => 'Email', 'field_required' => 'true', 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'tel', 'field_label' => 'Phone', 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'select', 'field_label' => 'Which market', 'field_options' => "UAE\nPhuket, Thailand\nBoth\nNot sure yet", 'width' => 100 ) ),
								$b::row( array( 'field_type' => 'textarea', 'field_label' => 'Message', 'width' => 100 ) ),
							),
							'submit_actions' => array( 'email' ),
							'email_to' => 'sunil@sqccproperties.com', // [verify] confirm inbox/CRM before launch
							'button_text' => 'Send message',
						) ),
					),
				),
			),
		),

	);
}
