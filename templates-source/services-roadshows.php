<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Services page — docx Part 3 "Roadshows", per the client's confirmed
 * choice that the SERVICES nav item lands directly on the Roadshows
 * content (docx placed it "under Services" with no separate services-hub
 * brief; the homepage keeps its own short brokerage-services recap).
 */
function sqcc_templates_tree_services() {
	$b = 'SQCC_Templates_Builder';

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'centered',
			'bg_image'    => $b::image( SQCC_Templates_Images::stock( 'roadshow-venue' ) ),
			'head_eyebrow' => 'Global market activation for developers',
			'head_title'   => 'Your project is excellent. It is simply in the wrong room.',
			'head_lede'    => 'SQCC Properties puts developers in front of investors who can actually sign — across India, the UAE, the United Kingdom, the United States and Africa. Invitation-only rooms, curated guest lists, and a follow-up pipeline that outlasts the evening.',
			'buttons'      => array(
				$b::row( array( 'text' => 'Plan your market activation', 'link' => $b::link( '#talk' ), 'style' => 'primary' ) ),
				$b::row( array( 'text' => 'Request the capability deck', 'link' => $b::link( '#talk' ), 'style' => 'secondary' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg' => 'navy',
			'stats' => array(
				$b::row( array( 'value' => '15+', 'label' => 'Roadshows and exclusive investor events delivered' ) ),
				$b::row( array( 'value' => '~100', 'label' => 'Curated guests at each event, by invitation only' ) ),
				$b::row( array( 'value' => '1,500+', 'label' => 'Qualified investor interactions generated' ) ),
				$b::row( array( 'value' => 'USD 150M+', 'label' => 'In investment deals generated across the programme' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'cream', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::stock( 'roadshow-venue' ) ),
			'head_title' => 'Advertising buys attention. We borrow trust.',
			'body' => '<p>There is a difference between a campaign and a room. A campaign buys impressions from strangers and hopes a fraction of them convert. A room borrows credibility from someone the guest already trusts — the business council chairman who invited them, the family friend at the next table, the host whose reputation is on the line if the project disappoints.</p><p>That is the entire model. SQCC does not sell developers media. We open markets they have no relationships in, and we do it through people who already have them. The result is a premium investor room rather than a cold-audience campaign — designed to create trust, urgency and direct developer access in a single evening.</p>',
		) ) ),

		$b::section( $b::widget( 'sqcc_quote', array(
			'bg' => 'navy',
			'quote' => 'Premium investor rooms, not cold-audience campaigns.',
		) ) ),

		$b::section( $b::widget( 'sqcc_region_table', array(
			'head_eyebrow' => '', 'head_title' => 'Fifteen cities and counting',
			'head_lede'    => 'Each market entered through invitation-only investor rooms, premium venues and trusted local introductions — never a rented mailing list.',
		) ) ),

		$b::section( $b::widget( 'sqcc_steps', array(
			'bg' => 'white',
			'head_title' => 'From relationships to a qualified room',
			'head_lede'  => 'SQCC converts regional influence into structured lead generation, project positioning and a clean handover to your sales team.',
			'steps' => array(
				$b::row( array( 'title' => 'Market intelligence', 'body' => 'We identify the cities, communities and investor clusters with genuine appetite for overseas real estate — then test it before anyone books a venue.' ) ),
				$b::row( array( 'title' => 'HNWI access', 'body' => 'Business owners, family offices, CXOs, senior professionals and strategic introducers are invited personally. Every guest arrives through a relationship, not a broadcast.' ) ),
				$b::row( array( 'title' => 'Roadshow delivery', 'body' => 'Venue, RSVP management, project presentation, speaker flow and guest experience — built so the evening feels like an invitation, not a pitch.' ) ),
				$b::row( array( 'title' => 'Conversion pipeline', 'body' => 'Structured follow-up, site-visit coordination, partner introductions and a documented handover to your sales team. The value is in what happens the following week.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg' => 'cream', 'columns' => '4',
			'head_title' => 'Everything between the decision and the follow-up call',
			'cards' => array(
				$b::row( array( 'title' => 'Market planning', 'body' => 'City selection, appetite testing and timing against local calendars.' ) ),
				$b::row( array( 'title' => 'Guest curation', 'body' => 'Personal invitation, RSVP management and vetting against your target investor profile.' ) ),
				$b::row( array( 'title' => 'Venue and hospitality', 'body' => 'Premium hotel, club and private-dining venues — previously including Shang Palace in Dubai, Hilton Royal Rose in Abu Dhabi and the India Club.' ) ),
				$b::row( array( 'title' => 'Creative production', 'body' => 'Branded invitations, flyers, presentation decks, film and social assets, adapted per market.' ) ),
				$b::row( array( 'title' => 'On-stage delivery', 'body' => 'Presenter briefing, translated or localised scripts where required, and moderated Q&A.' ) ),
				$b::row( array( 'title' => 'Local partnerships', 'body' => 'Business councils, chambers of commerce, diaspora associations and trade circles.' ) ),
				$b::row( array( 'title' => 'Pipeline handover', 'body' => 'Structured lead capture, categorisation by intent and a documented handover to your sales team.' ) ),
				$b::row( array( 'title' => 'Post-event reporting', 'body' => 'Attendance, engagement, qualified-lead count and follow-up status.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'navy', 'image_side' => 'left', 'image' => $b::image( SQCC_Templates_Images::bundled( 'wekata3-exterior' ) ),
			'head_eyebrow' => 'Proven in market',
			'head_title'   => 'How a Thai developer became an international one',
			'body'         => '<p>Phuket 9 builds and operates branded residences in Phuket. Outside Thailand, the brand was effectively unknown. SQCC took the project into five regions through invitation-only investor roadshows — building visibility, credibility and a live pipeline in markets where the developer had no prior presence.</p><p>SQCC turns a developer\'s project into a roadshow-ready investment story — and then takes it somewhere new.</p>',
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg' => 'cream',
			'stats' => array(
				$b::row( array( 'value' => '14+', 'label' => 'Units reserved' ) ),
				$b::row( array( 'value' => 'USD 15M', 'label' => 'Pipeline value generated' ) ),
				$b::row( array( 'value' => '100+', 'label' => 'Site visits generated' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_info_table', array(
			'head_title' => 'The guest list is the product',
			'head_lede'  => 'Roughly one hundred people, every one of them invited for a reason.',
			'columns'    => '2',
			'rows'       => array(
				$b::row( array( 'col1' => 'High-net-worth individuals', 'col2' => 'Decision-makers who can commit within the quarter, not the year.' ) ),
				$b::row( array( 'col1' => 'Business owners and CXOs', 'col2' => 'Liquidity, overseas appetite and the confidence to move first.' ) ),
				$b::row( array( 'col1' => 'Family offices', 'col2' => 'Structured allocation, longer horizons and appetite for multiple units.' ) ),
				$b::row( array( 'col1' => 'Diaspora investors', 'col2' => 'Emotional and financial reasons to hold property in a second country.' ) ),
				$b::row( array( 'col1' => 'Senior professionals', 'col2' => 'Consistent income, mortgage capacity and referral networks.' ) ),
				$b::row( array( 'col1' => 'Business councils and trade circles', 'col2' => 'Institutional credibility and access to the next hundred guests.' ) ),
				$b::row( array( 'col1' => 'Strategic introducers', 'col2' => 'Brokers, advisers and community figures who extend reach beyond the room.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_bio', array(
			'photo' => $b::image( SQCC_Templates_Images::stock( 'leadership-portrait' ) ),
			'head_eyebrow' => '', 'head_title' => 'Access does not come from a database. It comes from twenty years.',
			'name' => 'Dr. Sunil V. Manjarekar',
			'role' => 'Chairman, SQCC Properties L.L.C · Global Sales & Marketing Director, Phuket 9',
			'body' => 'Two decades inside the UAE business ecosystem, and the relationships that come with it. Dr. Manjarekar hosts the rooms SQCC builds — which is why guests arrive expecting a conversation rather than a sales pitch.',
			'credentials' => array(
				$b::row( array( 'text' => 'Chairman, SQCC Properties L.L.C' ) ),
				$b::row( array( 'text' => 'Global Sales & Marketing Director, Phuket 9 Real Estate Development' ) ),
				$b::row( array( 'text' => 'Managing Director, Sanbook Quality Consultancy' ) ),
				$b::row( array( 'text' => 'President, GMBF Global' ) ),
				$b::row( array( 'text' => '20+ years in the UAE business ecosystem' ) ),
				$b::row( array( 'text' => 'QHSE, ESG, ISO and cross-border advisory background' ) ),
			),
			'network_line' => 'Network access spans HNWIs, CEOs, family offices, business councils, diaspora investor communities and government and trade circles.',
		) ) ),

		$b::section( $b::widget( 'sqcc_info_table', array(
			'head_title' => 'Three ways to work with us',
			'columns'    => '3',
			'rows'       => array(
				$b::row( array( 'col1' => 'Single-city activation', 'col2' => 'One market, one curated investor event, full delivery and pipeline handover', 'col3' => 'Testing a new market before committing budget' ) ),
				$b::row( array( 'col1' => 'Multi-city campaign', 'col2' => 'A sequenced series across a region, with shared creative and a consolidated pipeline', 'col3' => 'A launch that needs volume and momentum' ) ),
				$b::row( array( 'col1' => 'Market entry retainer', 'col2' => 'Ongoing representation — events, introductions, partnerships and local positioning', 'col3' => 'Developers establishing a permanent presence in a region' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_faq', array(
			'head_title' => 'Frequently asked questions',
			'items' => array(
				$b::row( array( 'q' => 'How is this different from hiring an event agency?', 'a' => 'An event agency delivers a venue and a guest count. We deliver a guest list, a positioning strategy for your project in an unfamiliar market, and a qualified pipeline handed to your sales team afterwards. The evening is the visible part; it is not the deliverable.' ) ),
				$b::row( array( 'q' => 'How do you fill the room?', 'a' => 'Through relationships, not advertising. Guests are invited personally through business councils, chambers, diaspora associations and long-standing individual introductions.' ) ),
				$b::row( array( 'q' => 'What does the developer need to provide?', 'a' => 'Project material, pricing and payment structures, a presenter or senior representative where possible, and a sales team ready to act on the pipeline within days rather than weeks.' ) ),
				$b::row( array( 'q' => 'Can you activate a market you have not entered before?', 'a' => 'Yes. The model is deliberately repeatable — market intelligence first, local partnerships second, room third. Fifteen cities have been opened this way and the playbook does not change.' ) ),
				$b::row( array( 'q' => 'How do you measure success?', 'a' => 'Qualified investor interactions, not attendance. We report on engagement, categorised intent, site-visit interest and pipeline handed to your team, with follow-up status tracked after the event.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_closing_cta', array(
			'bg' => 'gold',
			'head_title' => 'Where should your next hundred investors be sitting?',
			'head_lede'  => 'Send us the project and the region you want to open. We will come back with a market read, an indicative guest profile and a delivery plan.',
			'primary_text' => 'Plan your market activation', 'primary_link' => $b::link( '#talk' ),
			'secondary_text' => 'Download the capability deck', 'secondary_link' => $b::link( '#talk' ),
			'show_contact' => 'yes',
		) ) ),

	);
}
