<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Home page, revised — built last, once Investment/Phuket9/Services/
 * Insights exist, so it can actually summarise and link into live
 * content rather than describe pages that don't exist yet (the client's
 * explicit instruction). Mirrors current-home.png's section rhythm
 * (hero → intro → proof → done-right → services → advantage → market
 * teasers → quote → CTA) rather than compressing it, and splits Phuket 9
 * and Roadshows into their own teaser sections instead of one shared one.
 *
 * NOT ported: the "Elevate your experience" / Aldar smart-living promo
 * block from current-home.png. No content for it was supplied anywhere
 * in the docx/PDF/Drive material for this project, so inventing new copy
 * for it here would be fabrication rather than a revision — flagged in
 * CONTENT-CHECKLIST.md. The "Three markets, one broker" grid below fills
 * that section's visual slot with content this build actually has.
 */
function sqcc_templates_tree_home() {
	$b = 'SQCC_Templates_Builder';

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'centered',
			'bg_image'    => $b::image( 0 ), // [load-bearing] reuse the current homepage's hero pool/villa photo when merging this into the live front page — not in the supplied asset set
			'head_title'   => "Your Gateway to Dubai's Finest Properties",
			'head_accent'  => "Dubai's Finest",
			'head_lede'    => 'SQCC Properties L.L.C is a licensed Dubai-based real estate brokerage — direct developer access across the UAE, exclusive representation for Phuket 9 in Thailand, and investor roadshows worldwide.',
			'search_bar'   => 'yes',
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'cream', 'image_side' => 'left', 'image' => $b::image( 0 ),
			'head_title' => "Navigating Dubai's Real Estate Market, With Confidence",
			'head_accent' => 'With Confidence',
			'body' => "<p>At SQCC Properties, we understand that buying or selling property is one of life's most significant decisions. That's why we've built our brokerage on three fundamental pillars: transparency, expertise, and unwavering client focus.</p><p>Every transaction we handle is underpinned by deep market knowledge, regulatory compliance, and a genuine commitment to protecting your interests. We don't just facilitate deals — we build lasting relationships based on trust and results.</p>",
			'button_text' => 'Start your journey', 'button_link' => $b::link( '/uae-properties' ),
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg' => 'navy',
			'stats' => array(
				$b::row( array( 'value' => '4', 'label' => 'Tier-one UAE developer relationships' ) ),
				$b::row( array( 'value' => '5', 'label' => 'Phuket 9 projects, exclusive to SQCC in the GCC' ) ),
				$b::row( array( 'value' => '15+', 'label' => 'Investor roadshows delivered across 5 regions' ) ),
				$b::row( array( 'value' => '10 years', 'label' => 'Golden Visa eligibility from AED 2 million' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'navy', 'image_side' => 'right', 'image' => $b::image( 0 ),
			'head_title' => 'Dubai Real Estate, Done Right',
			'body' => "SQCC Properties L.L.C is a Dubai-based real estate brokerage company specializing in property buying and selling advisory. Established with a commitment to transparency, professionalism, and a client-centric service, we support individuals and investors in making informed real estate decisions across Dubai's dynamic property market.",
			'checklist' => array(
				$b::row( array( 'title' => 'Transparency', 'body' => 'No hidden agendas — clear, honest advice every step.' ) ),
				$b::row( array( 'title' => 'Compliance', 'body' => 'Fully licensed under DET regulations, Dubai.' ) ),
				$b::row( array( 'title' => 'Expertise', 'body' => 'Deep knowledge of Dubai market trends and processes.' ) ),
				$b::row( array( 'title' => 'Client-First', 'body' => 'Personalized advisory without conflict of interest.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg' => 'cream', 'columns' => '3',
			'head_eyebrow' => 'Our services',
			'head_title'   => 'Comprehensive Real Estate Brokerage Services',
			'cards' => array(
				$b::row( array( 'title' => 'Buying & Selling Brokerage', 'body' => 'Professional brokerage services for residential and commercial properties, from initial consultation to successful closure.' ) ),
				$b::row( array( 'title' => 'Property Transaction Advisory', 'body' => 'Market-driven insights on sales and purchases — evaluate opportunities, pricing dynamics, and negotiate a structured, UAE-compliant transaction.' ) ),
				$b::row( array( 'title' => 'Buyer & Seller Representation', 'body' => 'We represent your interests in negotiations, coordinating with all parties for a structured, UAE-compliant transaction.' ) ),
				$b::row( array( 'title' => 'Market Research & Price Guidance', 'body' => 'Comparative market analysis and pricing insights to help determine realistic property values for informed decisions.' ) ),
				$b::row( array( 'title' => 'Global Investor Roadshows', 'body' => 'Invitation-only investor events for developers entering new markets — 15+ cities across India, the UAE, the UK, the US and Africa.' ) ),
				$b::row( array( 'title' => 'Phuket 9 Representation', 'body' => 'Exclusive UAE and GCC access to five hotel-managed Phuket resort projects, from studios to seaview villas.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'white', 'image_side' => 'left', 'image' => $b::image( 0 ),
			'head_eyebrow' => 'Why choose us',
			'head_title'   => 'The SQCC Advantage',
			'body'         => 'Every transaction is handled with discretion, accuracy, and a clear focus on protecting your interests — whichever market you\'re buying in.',
			'checklist'    => array(
				$b::row( array( 'title' => 'Licensed & Compliant', 'body' => 'Fully licensed real estate brokerage in Dubai, operating in accordance with DET regulations.' ) ),
				$b::row( array( 'title' => 'Professional & Transparent', 'body' => 'A client-focused approach with complete transparency throughout every transaction.' ) ),
				$b::row( array( 'title' => 'Market Knowledge', 'body' => 'Deep understanding of Dubai and Phuket real estate regulations and market dynamics.' ) ),
				$b::row( array( 'title' => 'No Conflict of Interest', 'body' => 'Personalised advisory with your interests, and only your interests, in mind.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'cream', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::bundled( 'wekata3-exterior' ) ),
			'head_eyebrow' => 'Now also in Thailand',
			'head_title'   => 'Buy the apartment. Inherit the hotel.',
			'body'         => 'SQCC Properties is the exclusive UAE and GCC partner for Phuket 9 — sixteen completed projects since 2004, 92% average occupancy across managed hotels, and five active projects from studios to five-bedroom seaview villas.',
			'button_text'  => 'Explore Phuket 9', 'button_link' => $b::link( '/phuket-9' ),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'navy', 'image_side' => 'left', 'image' => $b::image( 0 ),
			'head_eyebrow' => 'For developers',
			'head_title'   => 'We also fill the room for developers entering new markets.',
			'body'         => 'Invitation-only investor roadshows across India, the UAE, the UK, the US and Africa — 15+ events, ~100 curated guests each, and more than USD 150 million in resulting investment deals.',
			'button_text'  => 'See how roadshows work', 'button_link' => $b::link( '/services' ),
		) ) ),

		$b::section( $b::widget( 'sqcc_quote', array(
			'bg' => 'navy',
			'quote' => 'Building long-term relationships based on trust, integrity, and results.',
			'attribution' => 'SQCC Properties L.L.C',
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'white', 'image_side' => 'left', 'image' => $b::image( 0 ),
			'head_eyebrow' => 'Insights',
			'head_title'   => 'The market, read properly.',
			'body'         => 'Transaction data, regulatory change and our own analysis across the UAE and Phuket — including the parts that are inconvenient. Every figure carries its source.',
			'button_text'  => 'Read the latest', 'button_link' => $b::link( '/insights-hub' ),
		) ) ),

		$b::section( $b::widget( 'sqcc_closing_cta', array(
			'bg' => 'gold',
			'head_title' => 'Ready to Find Your Perfect Property?',
			'head_lede'  => 'Speak with our expert team at SQCC Properties. We are here to guide you through every step of your Dubai or Phuket real estate journey.',
			'primary_text' => 'Send us a message', 'primary_link' => $b::link( '#talk' ),
			'secondary_text' => 'WhatsApp us', 'secondary_link' => $b::link( 'https://wa.me/971524771023', true ),
			'show_contact' => 'yes',
		) ) ),

	);
}
