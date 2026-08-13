<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Phuket 9 · Thailand page — REFERENCE COPY ONLY as of this version.
 *
 * The client decided to keep phuket9.png's own design as the actual live
 * page and update its content in place, rather than publish this SQCC
 * widget rebuild — see PHUKET9-PAGE-UPDATES.md in the plugin root for the
 * exact image/data changes that page needs. This template is kept
 * because it's still the most convenient reference for the *correct*
 * data: every figure below was reconciled against the client's Drive
 * PDFs (class-seed-data.php / sqcc_phuket9_project CPT), not the generic
 * docx/phuket9.png figures, and pricing/fees/rental-programme render
 * live off each project's CPT post via sqcc_pricing_table, so a future
 * price update is a post edit here too, if this ever does get generated.
 */
function sqcc_templates_tree_phuket9() {
	$b = 'SQCC_Templates_Builder';

	$project_id = function ( $slug ) {
		$posts = get_posts( array(
			'post_type'      => 'sqcc_phuket9_project',
			'name'           => $slug,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		) );
		return $posts ? (int) $posts[0] : 0;
	};

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'left', // matches phuket9.png's left-aligned-over-photo hero exactly
			'bg_image'    => $b::image( SQCC_Templates_Images::bundled( 'wekata3-exterior' ) ),
			'head_eyebrow' => 'Thailand · Exclusive UAE & GCC partner for Phuket 9',
			'head_title'   => 'Buy the apartment. Inherit the hotel.',
			'head_lede'    => 'Phuket 9 has been building on the island since 2004 — sixteen completed projects, 1,500 staff, and its own hotel management group running the buildings after handover. You buy a furnished unit. They fill it, service it, and pay you. SQCC Properties is the exclusive route from the UAE and GCC.',
			'buttons'      => array(
				$b::row( array( 'text' => 'See the projects and prices', 'link' => $b::link( '#projects' ), 'style' => 'primary' ) ),
				$b::row( array( 'text' => 'Request the investment guide', 'link' => $b::link( '#talk' ), 'style' => 'secondary' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg' => 'navy',
			'stats' => array(
				$b::row( array( 'value' => '2004', 'label' => 'Building on Phuket since — twenty years from small developer to the island\'s largest construction and management group' ) ),
				$b::row( array( 'value' => '16', 'label' => 'Completed projects across apartments, pool villas, hotels and infrastructure' ) ),
				$b::row( array( 'value' => '92%', 'label' => 'Average annual occupancy across hotels under Phuket 9 management (2023–2024)' ) ),
				$b::row( array( 'value' => '1,500+', 'label' => 'Employees across construction, hospitality, F&B and property management' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg' => 'cream', 'columns' => '3',
			'head_title' => 'Why Phuket, and why now',
			'head_lede'  => 'Phuket has quietly stopped being a holiday destination that happens to have property, and become a property market that happens to have a beach.',
			'cards' => array(
				$b::row( array( 'title' => 'The visitors are already there.', 'body' => 'Thailand welcomed 35.3 million international visitors in 2024, and Phuket alone generated over USD 14 billion in tourism revenue. Guests stay an average of 11.2 days — the longest in Southeast Asia.' ) ),
				$b::row( array( 'title' => 'Occupancy holds all year.', 'body' => 'Mature resort infrastructure keeps island-wide occupancy between 70% and 85%*, while hotels under Phuket 9 management averaged 92% across 2023–2024.' ) ),
				$b::row( array( 'title' => 'Foreigners can own freehold.', 'body' => 'Foreign buyers may hold up to 49% of a condominium building in freehold title, registered individually at the Thai Land Office. Few resort markets in Asia offer that legal certainty.' ) ),
				$b::row( array( 'title' => 'The demand is not one country.', 'body' => 'Visitor mix runs roughly Europe 32%, China 28%, rest of Asia 28%, Russia 12% — which protects returns from a single-market shock.' ) ),
				$b::row( array( 'title' => 'The airport is doubling.', 'body' => "Phuket International Airport's Phase 2 expansion runs 2025–2027 and is set to double international capacity, with tourism projected to grow around 6% a year through 2030." ) ),
				$b::row( array( 'title' => 'The tax position is simple.', 'body' => 'No annual property tax on privately held apartments, no capital gains tax for individual re-sellers, and rental income repatriable in USD or EUR through licensed banks.*' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'navy', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::bundled( 'wekata3-interior-1' ) ),
			'head_title' => 'Most developers hand you the keys and disappear.',
			'body' => "<p>Phuket 9 does the opposite. It selects the land, designs the project, builds it with its own construction arm, and then takes full responsibility for operating the finished building — technical maintenance, staffing, bookings, marketing, guest relations and owner payouts. Full-cycle production, in their words. For an overseas investor, that means one accountable counterparty instead of four.</p><p>That vertical model is why occupancy across their managed hotels averaged 92% in 2023–2024, with individual properties running at 86%, 93% and 95%. It is also why every unit is delivered furnished and ready to let from day one — furniture, appliances, bedding, tableware, climate control and decorative fit-out are all in the price.</p>",
			'checklist' => array(
				$b::row( array( 'title' => 'Technical management', 'body' => 'Building condition, minor and major repairs, common areas, electrical, water and sewerage, pools, gardens, security, cleaning and room service, accounting, purchasing, HR and guest transfers.' ) ),
				$b::row( array( 'title' => 'Marketing management', 'body' => 'Online and offline marketing, reservations across all channels, OTA and B2B distribution, front and back office, guest relations, quality control, F&B and catering, entertainment and events, member loyalty programme, market analysis and financial planning, owner support.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'white', 'image_side' => 'left', 'image' => $b::image( SQCC_Templates_Images::bundled( 'wekata3-general-plan' ) ),
			'head_eyebrow' => '',
			'head_title'   => 'Five projects. Studios to five-bedroom seaview villas.',
			'head_lede'    => "All five sit in Phuket's highest-occupancy tourist zones — Rawai, Kata and Karon — because location is what fills a room in September. Prices below are current developer figures, reconciled against each project's own sale-conditions documents and quoted in Thai baht with USD, AED and INR conversions for reference.",
			'body'         => '<p id="projects">Jump to: <a href="#rawayana-beachfront-village">Rawayana</a> · <a href="#phenomenon">Phenomenon</a> · <a href="#wekata-3">Wekata 3</a> · <a href="#wekaron">Wekaron</a> · <a href="#hightone">Hightone</a></p>',
		) ) ),

		// Reverted from the v0.1.7 tabbed pill-nav back to 5 stacked
		// full-page sections per client feedback ("not liking the tab
		// system"). This template is being kept as a reference copy of the
		// reconciled data/structure only — the live Phuket 9 page is now
		// going to be phuket9.png's own design with content updated in
		// place, not this rebuild. See PHUKET9-PAGE-UPDATES.md.
		$b::section( $b::widget( 'sqcc_pricing_table', array( 'project_id' => $project_id( 'rawayana-beachfront-village' ), 'show_terms' => 'yes' ) ) ),
		$b::section( $b::widget( 'sqcc_pricing_table', array( 'project_id' => $project_id( 'phenomenon' ), 'show_terms' => 'yes' ) ) ),
		$b::section( $b::widget( 'sqcc_pricing_table', array( 'project_id' => $project_id( 'wekata-3' ), 'show_terms' => 'yes' ) ) ),
		$b::section( $b::widget( 'sqcc_pricing_table', array( 'project_id' => $project_id( 'wekaron' ), 'show_terms' => 'yes' ) ) ),
		$b::section( $b::widget( 'sqcc_pricing_table', array( 'project_id' => $project_id( 'hightone' ), 'show_terms' => 'yes' ) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg' => 'navy', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::bundled( 'wekata3-interior-3' ) ),
			'head_title' => 'Turn the key. Take the booking.',
			'head_lede'  => 'Every unit is delivered complete and ready to let or occupy from the day it hands over. Nothing to specify, source, ship or install.',
			'body'       => '<p>Full furniture package · household appliances · decorative elements · bedding · tableware · climate control systems.</p><p><em>The apartments and villas are fully prepared for immediate renting or owner occupancy.</em></p>',
		) ) ),

		$b::section( $b::widget( 'sqcc_info_table', array(
			'bg' => 'tan',
			'head_title' => 'Pick your return, not just your unit',
			'head_lede'  => 'Phuket 9 structures up to three routes depending on the project — capital growth, a fixed-return programme, or a hotel rental pool. The exact split and programme type varies by project (condominium projects run a rental pool; the two villa projects instead run an after-sales management service) — see each project\'s pricing panel above for its specific terms rather than the indicative figures below.',
			'columns'    => '3',
			'rows'       => array(
				$b::row( array( 'col1' => 'Capital growth', 'col2' => '+35% over two years*', 'col3' => 'Buy at launch, hold through construction and early operation, exit into the resale market. Suits investors with no immediate income need.' ) ),
				$b::row( array( 'col1' => 'Fixed-return programme', 'col2' => '+7% or +6% annually*', 'col3' => 'A contracted annual return paid on the purchase price during the programme term, independent of the unit\'s own occupancy — confirm term and conditions per project.' ) ),
				$b::row( array( 'col1' => 'Rental pool (condo projects)', 'col2' => 'Split varies 40/60 to 60/40*', 'col3' => 'Your unit joins the hotel\'s inventory. Revenue is collected, expenses reconciled, and net profit distributed monthly or quarterly — exact split shown per project above.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_steps', array(
			'bg' => 'white',
			'head_title' => 'You own a home. They run a hotel.',
			'steps' => array(
				$b::row( array( 'title' => "Your unit joins the hotel's inventory once construction completes." ) ),
				$b::row( array( 'title' => "Phuket 9's management group handles bookings, guest services, housekeeping and maintenance." ) ),
				$b::row( array( 'title' => 'Revenue is collected, expenses reconciled, and net profit distributed to you monthly or quarterly, with standardised owner reporting.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_info_table', array(
			'bg' => 'tan',
			'head_title' => 'Exactly what you pay, and when',
			'head_lede'  => 'Typical ranges across the portfolio — see each project\'s pricing panel above for its exact, reconciled fee schedule (registration fee, meters and common-area fee all vary meaningfully between the condominium projects and the two villa projects).',
			'columns'    => '3',
			'rows'       => array(
				$b::row( array( 'col1' => 'Ownership structure', 'col2' => 'Freehold or 90-year leasehold', 'col3' => 'Both are registered with the Thai Land Department and the owner receives a certificate of ownership registration. Foreign buyers may hold up to 49% of a condominium in freehold.' ) ),
				$b::row( array( 'col1' => 'Government registration fee', 'col2' => '1.25% – 4%', 'col3' => 'One-time, payable at registration. Exact rate per project shown above.' ) ),
				$b::row( array( 'col1' => 'Sinking fund', 'col2' => 'Condo projects only', 'col3' => 'One-time contribution to the building\'s capital reserve — see project panel.' ) ),
				$b::row( array( 'col1' => 'Common area fee (HOA)', 'col2' => 'Per sq m (condos) or flat (villas)', 'col3' => 'Annual — structure differs by project type, see above.' ) ),
				$b::row( array( 'col1' => 'Property tax', 'col2' => '0.02% of registered value', 'col3' => 'Annual. No annual property tax applies on privately held apartments in the standard case.' ) ),
				$b::row( array( 'col1' => 'Withholding tax on rental income', 'col2' => '5% residents / 15% non-residents', 'col3' => 'Deducted at source.' ) ),
				$b::row( array( 'col1' => 'Capital gains', 'col2' => 'None for individual re-sellers', 'col3' => 'Rental income is repatriable in USD or EUR through licensed Thai banks.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg' => 'cream', 'columns' => '3',
			'head_title' => 'The part that is not on the spreadsheet',
			'cards' => array(
				$b::row( array( 'title' => 'Use your own home', 'body' => '30 nights of owner stay per year in low season, May to October.*' ) ),
				$b::row( array( 'title' => 'Practical help', 'body' => 'Visa assistance · airport transfers · 24/7 support line · legal support.' ) ),
				$b::row( array( 'title' => 'Banking', 'body' => 'Assistance opening an account with Bangkok Bank of Thailand, with Visa and UnionPay access.' ) ),
				$b::row( array( 'title' => 'Loyalty programme', 'body' => 'Member benefits across every hotel, bar and restaurant in the Phuket 9 chain.' ) ),
				$b::row( array( 'title' => 'Exit', 'body' => 'Property resale services handled in-house when you are ready to exit.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_steps', array(
			'bg' => 'white',
			'head_title' => 'You never have to board a plane',
			'head_lede'  => 'Every stage can be completed remotely. Signed documents are delivered by express courier.',
			'steps' => array(
				$b::row( array( 'title' => 'Select', 'body' => 'We select the property together — shortlisting against your budget, target return and intended use.' ) ),
				$b::row( array( 'title' => 'Reserve', 'body' => 'A reservation agreement is signed for 30 days, against a USD 3,000 deposit.' ) ),
				$b::row( array( 'title' => 'Sign', 'body' => 'The purchase agreement is prepared and signed.' ) ),
				$b::row( array( 'title' => 'Pay', 'body' => 'Full payment or the initial deposit is made. International bank transfer, cash and cryptocurrency are all accepted.' ) ),
				$b::row( array( 'title' => 'Register', 'body' => 'Once payments are complete and construction is finished, ownership is officially registered with the Thai Land Department.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg' => 'cream', 'columns' => '3',
			'head_title' => 'A complete lifestyle and investment hub',
			'head_lede'  => 'Phuket 9 did not just build apartments in Rawai. It built the reasons people stay in them.',
			'cards' => array(
				$b::row( array( 'title' => 'Lord Shrimant Ganpati Bappa Devalai', 'body' => 'A Hindu temple dedicated to Lord Ganesha, and a cultural anchor for the Indian community and visitors across the island.' ) ),
				$b::row( array( 'title' => 'Rawayana MixxMall', 'body' => "Rawai's newest waterfront shopping destination — fashion boutiques, TOP's supermarket and a Starbucks café." ) ),
				$b::row( array( 'title' => 'Rawai Park', 'body' => "One of Phuket's most popular family destinations, with a mini water park, trampoline centre and attractions for all ages." ) ),
				$b::row( array( 'title' => 'Rawai Park International Language School', 'body' => 'The only school in Phuket located inside a villa community, with native English and Russian teachers.' ) ),
				$b::row( array( 'title' => 'Lyfe Medical Wellness', 'body' => 'Advanced diagnostics and anti-aging programmes with personalised treatment plans.' ) ),
				$b::row( array( 'title' => 'Also nearby', 'body' => 'Big Buddha · Wat Chalong · Promthep Cape · Rawai, Kata, Kata Noi and Karon beaches · Chalong Pier · Phuket Old Town and Lard Yai Walking Street · Tiger Park · Dolphin Bay · Kinnaree Elephant Camp · Carnival Magic' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg' => 'navy',
			'stats' => array(
				$b::row( array( 'value' => '2023', 'label' => 'PropertyGuru Thailand Property Awards — Best Developer, Phuket' ) ),
				$b::row( array( 'value' => '3×', 'label' => 'Asia Property Awards 2023 category wins (Best Condo, Best Boutique Mixed-Use Development & Design)' ) ),
				$b::row( array( 'value' => '2024', 'label' => 'ESQR Europe — European Quality Award' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_faq', array(
			'head_title' => 'Frequently asked questions',
			'items' => array(
				$b::row( array( 'q' => 'Can a foreigner really own property in Thailand?', 'a' => 'Yes, within a defined structure. Foreign buyers may own up to 49% of the total condominium space in a building under freehold title, registered individually at the Thai Land Office. Villas are structured as 90-year leasehold. Both are registered with the Land Department and both produce a certificate of ownership registration.' ) ),
				$b::row( array( 'q' => 'What happens to my unit when I am not there?', 'a' => "It works. Your unit joins the hotel's inventory and Phuket 9's management group handles everything from OTA listings to housekeeping. You receive net profit distributions and standardised owner reporting, and you keep owner-stay nights for your own use." ) ),
				$b::row( array( 'q' => 'How do I get my money out of Thailand?', 'a' => 'Rental income is repatriable in USD or EUR through licensed Thai banks. Withholding tax is deducted at source — 5% for residents, 15% for non-residents. Phuket 9 assists owners in opening a Bangkok Bank of Thailand account.' ) ),
				$b::row( array( 'q' => 'How liquid is the resale market?', 'a' => 'Typical resale periods average 60 to 120 days, and properties with a verified yield history often command a 5–10% premium.* Phuket 9 handles resale in-house for its owners.' ) ),
				$b::row( array( 'q' => 'Why buy through SQCC rather than direct?', 'a' => 'SQCC Properties is the exclusive UAE and GCC partner for Phuket 9. You transact at the developer\'s list price, with a DET-licensed brokerage in Dubai handling documentation, remittance and follow-up in your time zone.' ) ),
			),
		) ) ),
		// No closing CTA here — the theme's site-wide footer already shows
		// the gold CTA band on every page; this would have duplicated it.

	);
}
