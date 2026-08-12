<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Investment (UAE) page — docx Part 1 "UAE". No data-reconciliation
 * needed here (unlike Phuket 9); content is ported straight from the
 * docx brief. Alt A headlines/labels used throughout per docx convention
 * of offering alternates — Alt A chosen as the primary, punchier option.
 */
function sqcc_templates_tree_investment() {
	$b = 'SQCC_Templates_Builder';

	return array(

		$b::section( $b::widget( 'sqcc_hero', array(
			'layout'      => 'centered',
			'head_eyebrow' => 'United Arab Emirates · Direct developer access',
			'head_title'   => "The world is buying the UAE. We get you in before the queue.",
			'head_lede'    => 'SQCC Properties works directly with the developers shaping the modern UAE — Samana, Sobha Realty, DAMAC and BNW. You get their launch prices and their payment plans. What you also get is a broker with no incentive to sell you the wrong one.',
			'buttons'      => array(
				$b::row( array( 'text' => "See what's launching now", 'link' => $b::link( '#developers' ), 'style' => 'primary' ) ),
				$b::row( array( 'text' => 'Book a 20-minute strategy call', 'link' => $b::link( '#talk' ), 'style' => 'secondary' ) ),
			),
			'micro_line'   => 'Licensed by the Department of Economy & Tourism, Dubai · RERA-registered · Office in Barsha Heights',
		) ) ),

		$b::section( $b::widget( 'sqcc_stat_strip', array(
			'bg'    => 'navy',
			'stats' => array(
				$b::row( array( 'value' => '4', 'label' => 'Tier-one developer relationships' ) ),
				$b::row( array( 'value' => '100+', 'label' => 'Live projects across our partner portfolios*' ) ),
				$b::row( array( 'value' => '5', 'label' => 'Emirates covered, from Dubai to Ras Al Khaimah' ) ),
				$b::row( array( 'value' => '10 years', 'label' => 'Golden Visa eligibility from AED 2 million' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_icon_card_grid', array(
			'bg'          => 'cream',
			'head_eyebrow' => '',
			'head_title'   => 'Why the money keeps landing here',
			'head_lede'    => 'The UAE did not become the world\'s most-watched property market by accident. It removed the three things that usually eat an investor\'s return — tax, friction and doubt — and then kept building.',
			'columns'     => '3',
			'cards'       => array(
				$b::row( array( 'title' => 'No income tax. No capital gains tax.', 'body' => 'What the asset earns is what you keep. There is no personal income tax and no capital gains tax on residential property in the UAE. [Buyers should confirm their own home-country tax position.]' ) ),
				$b::row( array( 'title' => 'You own it outright.', 'body' => 'Freehold title in designated zones, open to every nationality, registered in your name with the Land Department. Not a lease. Not a nominee structure.' ) ),
				$b::row( array( 'title' => 'Your deposit sits in escrow.', 'body' => 'Off-plan payments go into a project-specific escrow account supervised by the Land Department and released against verified construction progress.' ) ),
				$b::row( array( 'title' => "A currency that doesn't surprise you.", 'body' => 'The dirham has been pegged to the US dollar since 1997, so a dollar-based investor carries effectively no local currency risk.' ) ),
				$b::row( array( 'title' => 'Residency comes with the asset.', 'body' => 'A property investment of AED 2 million or more opens the route to a renewable 10-year Golden Visa for you and your family.' ) ),
				$b::row( array( 'title' => 'The plan runs to 2040.', 'body' => 'The Dubai 2040 Urban Master Plan sets out where population, transport and density are going. We buy in front of it, not behind it.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_two_col_feature', array(
			'bg'        => 'white',
			'image_side' => 'right',
			'image'      => $b::image( 0 ),
			'head_eyebrow' => 'Developer partners',
			'head_title'   => 'Four developers. Four completely different bets.',
			'head_lede'    => 'Most brokers show you whatever pays them best this quarter. We start at the other end of the conversation: what is this money actually meant to do? Produce yield, compound quietly, house your family, earn a visa, or become the thing you leave behind. Each of our four developer relationships answers a different one of those questions — and knowing which is which is most of the job.',
			'body'       => '<p>Jump to: <a href="#samana">Samana</a> · <a href="#sobha">Sobha Realty</a> · <a href="#damac">DAMAC</a> · <a href="#bnw">BNW</a></p>',
		) ) ),

		$b::section( $b::widget( 'sqcc_profile_card', array(
			'anchor_id' => 'samana', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::stock( 'dubai-tower' ) ),
			'label' => 'The yield play', 'headline' => 'Private pools. Public returns.', 'area' => 'Samana Developers',
			'body' => '<p>Samana built its name on one detail that stops people mid-viewing — a private pool on your own balcony — and a second that stops them mid-spreadsheet: payment plans that can stretch to roughly 1% a month, on some launches with no down payment at all. It is a formula built for the investor who wants the asset working before the cash is fully committed.</p><p>The delivery record backs the marketing. Samana has become one of Dubai\'s most prolific off-plan sellers, with six project handovers confirmed for 2026 and eleven more scheduled for 2027 — the sort of cadence that separates a developer from a brochure. Entry pricing across the portfolio starts in the mid-AED 600,000s*, which in most of the world buys a parking space.</p>',
			'signature' => array(
				$b::row( array( 'text' => 'Dubai Islands · Ocean Pearl 1 & 2, Ocean Bay — one to four-bedroom apartments on the water' ) ),
				$b::row( array( 'text' => 'MBR City · Rome, Rome 2, Rome 3 — District 11, minutes from Downtown' ) ),
				$b::row( array( 'text' => 'Dubai Industrial City · South Haven, Hills South — the southern growth corridor' ) ),
				$b::row( array( 'text' => 'Dubai Land Residence Complex · Ibiza, Avenue, Park Meadows — resort-styling at entry pricing' ) ),
				$b::row( array( 'text' => 'Jumeirah Village Circle · Waves, Waves 2, Manhattan 2 · Arjan — Skyros · Studio City — Mykonos' ) ),
				$b::row( array( 'text' => 'Majan · Barari Views · Discovery Gardens — California · International City Phase 2 — Greenfield' ) ),
			),
			'best_suited' => 'First-time investors, yield-focused buyers, and anyone who would rather commit AED 6,000 a month than AED 600,000 today.',
		) ) ),

		$b::section( $b::widget( 'sqcc_profile_card', array(
			'anchor_id' => 'sobha', 'image_side' => 'left', 'image' => $b::image( SQCC_Templates_Images::stock( 'dubai-interior' ) ),
			'label' => 'The quality play', 'headline' => 'They pour their own concrete. That is the entire story.', 'area' => 'Sobha Realty',
			'body' => '<p>Sobha does something almost no other developer in the UAE does: it builds its own buildings. Design, engineering and construction all stay in-house under what the company calls backward integration, rather than being handed to third-party contractors on the lowest bid. Founded in 1976 and in Dubai since 2003, it is the reason Sobha addresses tend to hold their value on resale while the market debates everyone else\'s finishing quality.</p><p>The portfolio now runs to fifteen master plans across the UAE, anchored by Sobha Hartland — a community of more than 11,000 residents inside Mohammed Bin Rashid City — and extended in 2026 by Sobha Sanctuary, a 37.5 million sq ft master development. If your horizon is measured in years rather than quarters, this is the shortlist.</p>',
			'signature' => array(
				$b::row( array( 'text' => "MBR City · Sobha Hartland and Hartland II — eight million sq ft of waterfront and greenery, plus the Skyvue collection and Skyvue Stellar, and The S Tower's 105 signature residences" ) ),
				$b::row( array( 'text' => 'Ras Al Khor · Sobha One and The Element — golf-facing towers on the creek' ) ),
				$b::row( array( 'text' => 'Sheikh Zayed Road · Sobha Central — The Horizon, The Eden and The Tranquil' ) ),
				$b::row( array( 'text' => 'Motor City · Sobha Orbis and Sobha Solis — three interconnected G+34 towers, one to two-bedroom entry stock' ) ),
				$b::row( array( 'text' => 'Dubai Harbour · Sobha Seahaven · Dubailand — Sobha Elwood, ten million sq ft of villa living' ) ),
				$b::row( array( 'text' => 'Umm Al Quwain · Sobha Siniya Island — sixteen million sq ft reached by a 1.7 km bridge, with Delphine, Starline and Pierside beach residences and Bayfront and Yachtside marina residences' ) ),
			),
			'best_suited' => 'End-users, long-hold capital appreciation, Golden Visa buyers, and anyone who has been burned once by a handover that did not look like the render.',
		) ) ),

		$b::section( $b::widget( 'sqcc_profile_card', array(
			'anchor_id' => 'damac', 'image_side' => 'right', 'image' => $b::image( SQCC_Templates_Images::stock( 'dubai-skyline' ) ),
			'label' => 'The brand play', 'headline' => 'Versace on the walls. Cavalli in the lobby. Chelsea on the shirt.', 'area' => 'DAMAC Properties',
			'body' => '<p>DAMAC has handed over roughly 50,000 homes since 2002 and currently has more than 54,000 units in planning and construction, targeting around 6,000 deliveries in 2026 alone. Scale, though, is not the headline. Branding is. DAMAC effectively invented the Dubai branded residence, partnering with Versace, Roberto Cavalli, Fendi Casa, de GRISOGONO, Pagani and Chelsea Football Club.</p><p>That matters commercially, not just aesthetically. A branded address is easier to let to an international tenant, easier to price on resale, and easier to explain to a buyer who has never set foot in Dubai. And DAMAC\'s master communities — golf, lagoons, islands, riverside — give a family somewhere to live rather than simply somewhere to own.</p>',
			'signature' => array(
				$b::row( array( 'text' => 'DAMAC Hills · built around the Trump International Golf Club Dubai — villas, townhouses and apartments behind one gate' ) ),
				$b::row( array( 'text' => 'DAMAC Hills 2 · low-density family living along Emirates Road, including the ELO apartment collection' ) ),
				$b::row( array( 'text' => 'DAMAC Lagoons · crystal-lagoon living in Mediterranean clusters — Marbella, Ibiza, Portofino, Monte Carlo, Morocco and the Lagoon Views towers' ) ),
				$b::row( array( 'text' => 'DAMAC Islands and Islands 2 · island-themed villas and townhouses, with Bora Bora among the launch clusters; Islands 1 tracking to 2028' ) ),
				$b::row( array( 'text' => 'DAMAC Riverside · Riverside Views, Indigo and Olive townhouses in Dubai Investment Park 2' ) ),
				$b::row( array( 'text' => 'DAMAC Sun City · townhouse living in Dubailand · Towers — Safa One (Al Wasl), Safa Two and Canal Heights (Business Bay), plus Dubai Harbour and Dubai Maritime City addresses' ) ),
			),
			'best_suited' => 'Short-let and holiday-home operators, brand-led international buyers, families wanting a full community, and investors who care about resale liquidity.',
		) ) ),

		$b::section( $b::widget( 'sqcc_profile_card', array(
			'anchor_id' => 'bnw', 'image_side' => 'left', 'image' => $b::image( 0 ),
			'label' => 'The early-mover play', 'headline' => 'The name everyone will know in three years. Available now.', 'area' => 'BNW Developments',
			'body' => '<p>BNW Real Estate Development was founded in 2021 and already carries a gross development value of around AED 32 billion. It became Ras Al Khaimah\'s largest private developer before turning to Dubai, where it debuted with off-plan branded residences — Tonino Lamborghini, Ramada by Wyndham, Fashion TV, Taj. Chairman Dr. Ankur Aggarwal, co-founder Vivek Anand Oberoi, and a shelf of 2025 awards including Best Luxury Innovative Real Estate Developer, Dubai.</p><p>The investment logic is straightforward. A branded residence from an established name carries the brand premium in the price on day one. A branded residence from a developer still building its reputation carries it in the exit. BNW is at the point in that curve where the entry price and the finished product have not yet met — which is precisely where early buyers make their money.</p>',
			'signature' => array(
				$b::row( array( 'text' => 'Dubai · Orvessa Residences (Al Furjan) — one, two and three-bedroom apartments · Ramada Residences by Wyndham (Al Jaddaf) · Acacia by Fashion TV (JVC) · Taj Wellington Mews' ) ),
				$b::row( array( 'text' => 'Ras Al Khaimah · Pelagia, Aqua Arc and Aqua Maya on Al Marjan Island · Radisson Blu Hotel and Residences at RAK Central · La Perla, Aquino and Esplora' ) ),
				$b::row( array( 'text' => 'Under construction · Tonino Lamborghini Residences and La Perla are under construction following groundbreaking.' ) ),
			),
			'best_suited' => 'Investors chasing entry pricing ahead of the curve, branded-residence yield, and exposure to the Al Marjan Island resort story alongside a Dubai holding.',
		) ) ),

		$b::section( $b::widget( 'sqcc_steps', array(
			'bg' => 'cream',
			'head_eyebrow' => '', 'head_title' => 'What working with us actually looks like',
			'head_lede' => 'No listings dump. No forty-page brochure. Five steps and a straight answer.',
			'steps' => array(
				$b::row( array( 'title' => 'Brief', 'body' => 'Twenty minutes. Budget, horizon, whether this is income, growth, a home or a visa, and what you already own. We would rather talk you out of a bad fit now than manage your disappointment later.' ) ),
				$b::row( array( 'title' => 'Shortlist', 'body' => 'Three to five units, never thirty. Each one with a reason it is on the list and a reason it might not be for you.' ) ),
				$b::row( array( 'title' => 'The real numbers', 'body' => 'Floor plan, payment plan, service charge per sq ft, Land Department and registration costs, realistic gross and net yield, and the resale picture in that specific building. The arithmetic most brochures leave out.' ) ),
				$b::row( array( 'title' => 'Secure', 'body' => 'Reservation, EOI, sale and purchase agreement, Oqood registration and title transfer, handled end to end. Buy from anywhere in the world without boarding a plane.' ) ),
				$b::row( array( 'title' => 'After the ink', 'body' => 'Snagging, handover, furnishing, leasing, short-let set-up, refinancing or resale. The relationship is not a transaction.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_info_table', array(
			'head_eyebrow' => '', 'head_title' => 'The paperwork, in plain English',
			'columns' => '2',
			'rows' => array(
				$b::row( array( 'col1' => 'Who can buy?', 'col2' => "Any nationality can own freehold property in the UAE's designated freehold zones. No residency required to purchase." ) ),
				$b::row( array( 'col1' => 'What does it cost on top?', 'col2' => 'Budget roughly 6% above the purchase price: 4% Land Department registration plus around 2% brokerage, alongside Oqood and administration fees.*' ) ),
				$b::row( array( 'col1' => 'Is my money protected?', 'col2' => 'Off-plan payments go into a project-specific escrow account supervised by the Land Department and released against verified construction milestones.' ) ),
				$b::row( array( 'col1' => 'Can I get residency?', 'col2' => 'A property investment of AED 2 million or more opens the route to a renewable 10-year Golden Visa covering spouse and children, subject to current eligibility rules.' ) ),
				$b::row( array( 'col1' => 'Can I sell before handover?', 'col2' => 'Most developers permit resale once a defined percentage of the price is paid. The threshold varies by developer and project — we confirm it before you commit.' ) ),
				$b::row( array( 'col1' => 'Can I get a mortgage?', 'col2' => 'Non-resident mortgages are available from UAE banks, typically with a higher down payment than resident lending. We can make introductions.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_faq', array(
			'head_eyebrow' => '', 'head_title' => 'Frequently asked questions',
			'items' => array(
				$b::row( array( 'q' => 'Why buy through SQCC rather than direct from the developer?', 'a' => "Because a developer's sales team can only ever recommend a developer's own stock. We compare four portfolios against what you are actually trying to achieve, read the payment plan and the service charge schedule alongside you, and tell you when the answer is none of them. You still transact at the developer's published launch price." ) ),
				$b::row( array( 'q' => 'I have never been to the UAE. Can I still buy?', 'a' => 'Yes, and many of our clients do. Reservation, contract, payment and Land Department registration can all be completed remotely with a power of attorney where needed. We run virtual viewings and send construction updates as the build progresses.' ) ),
				$b::row( array( 'q' => 'Which developer gives the best return?', 'a' => 'That is the question every brochure answers and no honest broker will. Return depends on the specific building, floor, view, unit mix and what the neighbouring supply pipeline looks like in three years. Two units in the same tower can perform very differently. That comparison is the work we do.' ) ),
				$b::row( array( 'q' => 'Off-plan or ready?', 'a' => 'Off-plan buys you a lower entry price, a staged payment plan and time for the area to mature — at the cost of waiting and accepting handover risk. Ready buys you rental income from month one at a higher price. Which is right depends entirely on whether you need the cash flow now.' ) ),
				$b::row( array( 'q' => 'What are the ongoing costs once I own it?', 'a' => 'Annual service charges, calculated per square foot and varying significantly by building and amenity level; plus management fees if you let the property. We show you the actual service charge for the specific project before you commit, because it can quietly consume a point or more of your net yield.' ) ),
			),
		) ) ),

		$b::section( $b::widget( 'sqcc_closing_cta', array(
			'bg' => 'gold',
			'head_eyebrow' => '', 'head_title' => "Tell us what the money is for. We'll tell you where it goes.",
			'head_lede' => 'Twenty minutes with a licensed adviser who has no quota to fill and no single developer to push. Bring your budget and your timeline; we will bring the arithmetic.',
			'primary_text' => 'Book your strategy call', 'primary_link' => $b::link( '#talk' ),
			'secondary_text' => 'WhatsApp us', 'secondary_link' => $b::link( 'https://wa.me/971524771023', true ),
			'show_contact' => 'yes',
		) ) ),

	);
}
