<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * One-time content seeding on plugin activation.
 *
 * Phuket 9 projects: reconciled against the client's Google Drive PDFs
 * (sale-conditions sheets for all 5 projects + Wekata3's live per-unit
 * price list dated 01/08/2026) rather than the generic figures in
 * SQCC Website Content.docx / phuket9.png — see the plan's reconciliation
 * table and CONTENT-CHECKLIST.md for what changed and why.
 *
 * Insights: ported from SQCC Insights Page.html's ARTICLES/PRESS arrays
 * into real posts, so the "working newsroom" the docx asks for runs on
 * ordinary WP Posts (dateModified, RSS, taxonomy filtering) instead of a
 * hardcoded JS array. Category labels are reconciled to the docx's
 * canonical six (§03): the mockup's "Investor Analysis" tag maps to
 * "Investor Guides", the closest canonical category — a label fix only,
 * article copy is untouched.
 *
 * Idempotent: every insert is guarded by a "_sqcc_seed_key" meta lookup,
 * so re-running seed_*() (e.g. re-activating the plugin) never duplicates.
 */
class SQCC_Templates_Seed_Data {

	/* =====================================================================
	 * PHUKET 9 PROJECTS
	 * ===================================================================== */

	public static function seed_phuket9_projects() {
		foreach ( self::phuket9_projects() as $slug => $p ) {
			if ( self::find_by_seed_key( SQCC_Templates_CPT_Phuket9_Project::POST_TYPE, $slug ) ) {
				continue;
			}
			$post_id = wp_insert_post(
				array(
					'post_type'   => SQCC_Templates_CPT_Phuket9_Project::POST_TYPE,
					'post_title'  => $p['title'],
					'post_name'   => $slug,
					'post_status' => 'publish',
				)
			);
			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}
			update_post_meta( $post_id, '_sqcc_seed_key', $slug );
			update_post_meta( $post_id, '_sqcc_card_label', $p['card_label'] );
			update_post_meta( $post_id, '_sqcc_area', $p['area'] );
			update_post_meta( $post_id, '_sqcc_headline', $p['headline'] );
			update_post_meta( $post_id, '_sqcc_body', $p['body'] );
			update_post_meta( $post_id, '_sqcc_features', $p['features'] );
			update_post_meta( $post_id, '_sqcc_buildings', $p['buildings'] );
			update_post_meta( $post_id, '_sqcc_payment_terms', $p['payment_terms'] );
			update_post_meta( $post_id, '_sqcc_fees', $p['fees'] );
			update_post_meta( $post_id, '_sqcc_rental_program', $p['rental_program'] );
			update_post_meta( $post_id, '_sqcc_data_note', $p['data_note'] );
			update_post_meta( $post_id, '_sqcc_gallery_source', $p['gallery_source'] );

			if ( class_exists( 'SQCC_Templates_Images' ) ) {
				$gallery_ids = SQCC_Templates_Images::resolve_gallery( $p['gallery_source'] );
				if ( $gallery_ids ) {
					update_post_meta( $post_id, '_sqcc_gallery_ids', $gallery_ids );
					set_post_thumbnail( $post_id, $gallery_ids[0] );
				}
			}
		}
	}

	/**
	 * Reconciled per-project data. THB figures are the docx's representative
	 * "from" unit-type prices (docx §06–§10); USD/AED/INR are the docx's own
	 * converted figures, carried as-is (they're clearly labelled "indicative
	 * conversions" in the docx's own disclaimer, so this build doesn't
	 * recompute them). Fees, payment terms and rental programme are read
	 * directly off each project's "Sale conditions" PDF, replacing the
	 * docx §14 table's single generic figure set.
	 */
	private static function phuket9_projects() {
		$condo_fees_65 = array(
			'registration'       => '1.25% (leasehold) / 2.25% (freehold)',
			'sinking_fund'       => '500 THB per sq.m., one time',
			'electricity_meter'  => '10,000 THB, one time',
			'water_meter'        => '5,000 THB, one time',
			'common_area_fee'    => '60 THB per sq.m. per month',
			'freehold_premium'   => '+350,000 THB',
		);
		$villa_fees = array(
			'registration'       => '2% flat',
			'sinking_fund'       => '',
			'electricity_meter'  => '30,000 THB, one time',
			'water_meter'        => '5,000 THB, one time',
			'common_area_fee'    => '5,000 THB per month, flat (not per sq.m.)',
			'freehold_premium'   => '',
		);

		return array(

			/* -------------------------------------------------------- */
			'rawayana-beachfront-village' => array(
				'title'      => 'Rawayana Beachfront Village',
				'card_label' => 'The flagship',
				'area'       => 'Rawai Beach',
				'headline'   => 'A village that happens to be an investment.',
				'body'       => "Phuket 9's largest development and the one that best explains the model: 258 apartments across two building clusters plus 35 private pool villas, wrapped around an ecosystem most resorts cannot match — an international school, kindergarten, kids park, shopping mall, supermarket, trampoline club, medical clinic and restaurants, all inside the community. Guests stay longer because there is a reason to. Owners rent better because guests stay longer.",
				'features'   => '258 apartments · 35 private pool villas · international school · kindergarten · kids park · shopping mall · supermarket · trampoline club · medical clinic · restaurants',
				'buildings'  => array(
					array(
						'name'     => 'South buildings',
						'features' => '108 premium apartments · 4 common pools · studios, 1, 2 and 3 bedrooms · underground parking · apartments with private pools · 24/7 reception · restaurant · beachfront location · units from 30 sq m',
						'units'    => array(
							array( 'type' => 'Studio', 'area' => '36.5 sq m', 'thb' => '฿6,000,000', 'usd' => '$185,000', 'aed' => 'AED 679,000', 'inr' => 'INR 17,100,000' ),
							array( 'type' => '1-bedroom', 'area' => '72.6 sq m', 'thb' => '฿12,837,000', 'usd' => '$396,000', 'aed' => 'AED 1,453,000', 'inr' => 'INR 36,600,000' ),
							array( 'type' => '2-bedroom', 'area' => '62.7 sq m', 'thb' => '฿10,252,000', 'usd' => '$316,000', 'aed' => 'AED 1,160,000', 'inr' => 'INR 29,200,000' ),
							array( 'type' => '2-bed pool access', 'area' => '62.4 sq m', 'thb' => '฿12,200,000', 'usd' => '$376,000', 'aed' => 'AED 1,381,000', 'inr' => 'INR 34,800,000' ),
							array( 'type' => '2-bed private pool', 'area' => '70.8 sq m', 'thb' => '฿14,278,000', 'usd' => '$440,000', 'aed' => 'AED 1,616,000', 'inr' => 'INR 40,700,000' ),
							array( 'type' => '3-bedroom', 'area' => '115.9 sq m', 'thb' => '฿19,000,000', 'usd' => '$586,000', 'aed' => 'AED 2,150,000', 'inr' => 'INR 54,200,000' ),
							array( 'type' => '3-bed pool access', 'area' => '97.2 sq m', 'thb' => '฿18,953,000', 'usd' => '$584,000', 'aed' => 'AED 2,145,000', 'inr' => 'INR 54,000,000' ),
						),
					),
					array(
						'name'     => 'North buildings',
						'features' => '150 premium apartments · 3 common pools · 2 and 3 bedrooms · seaview options · underground parking · apartments with private pools · 24/7 reception · restaurant · units from 60 sq m',
						'units'    => array(
							array( 'type' => '2-bedroom', 'area' => '52.6 sq m', 'thb' => '฿7,000,000', 'usd' => '$216,000', 'aed' => 'AED 792,000', 'inr' => 'INR 20,000,000' ),
							array( 'type' => '2-bed pool access', 'area' => '91.4 sq m', 'thb' => '฿16,225,000', 'usd' => '$500,000', 'aed' => 'AED 1,836,000', 'inr' => 'INR 46,200,000' ),
							array( 'type' => '2-bed private pool', 'area' => '101.9 sq m', 'thb' => '฿16,786,000', 'usd' => '$517,000', 'aed' => 'AED 1,899,000', 'inr' => 'INR 47,800,000' ),
							array( 'type' => '3-bedroom', 'area' => '104.3 sq m', 'thb' => '฿18,304,000', 'usd' => '$564,000', 'aed' => 'AED 2,071,000', 'inr' => 'INR 52,200,000' ),
						),
					),
					array(
						'name'     => 'East villas',
						'features' => '35 private pool villas · spacious living rooms · 3 and 4 bedrooms · BBQ zone · private parking · smart home system · 24/7 security · 100 metres from the sea',
						'units'    => array(
							array( 'type' => '3-bed, 3-bath', 'area' => '295 sq m built / 200 sq m land', 'thb' => '฿17,925,600', 'usd' => '$553,000', 'aed' => 'AED 2,028,000', 'inr' => 'INR 51,100,000' ),
							array( 'type' => '4-bed, 4-bath', 'area' => '406 sq m built / 293 sq m land', 'thb' => '฿32,230,000', 'usd' => '$993,000', 'aed' => 'AED 3,646,000', 'inr' => 'INR 91,900,000' ),
						),
					),
				),
				'payment_terms' => array(
					array( 'label' => 'Reservation', 'amount' => '100,000 THB' ),
					array( 'label' => 'Within 30 days', 'amount' => '30%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Ownership registration within 2028', 'amount' => '10%' ),
				),
				'fees'            => $condo_fees_65,
				'rental_program'  => array(
					'type'  => 'Rental Pool',
					'split' => '60/40 gross revenue split — 40% distributed to the owner, 60% retained by the management company to cover operating costs',
					'notes' => '',
				),
				'data_note'       => 'Pricing note: this is the "Rawayana Villas Terms of payment.docx" schedule found in Drive is for the separate resale-only "Rawayana Villas" listing (different payment schedule: 200,000 THB reservation, flat 2% registration, no freehold premium — that is a different product to this beachfront village). This project\'s fee schedule instead uses "Rawayana North & South Terms of payment.docx", the matching condo project in Drive.',
				'gallery_source'  => 'stock:phuket-beachfront-village',
			),

			/* -------------------------------------------------------- */
			'phenomenon' => array(
				'title'      => 'Phenomenon',
				'card_label' => 'The scale play',
				'area'       => 'Kata Beach',
				'headline'   => 'Four hundred apartments, nine pools, two hundred metres of sand.',
				'body'       => "Phuket 9's largest condominium project, built in two parts: a nine-building condominium cluster and a set of urban villas, on an urban-village layout rather than a single tower. It runs as a working hotel with its own reception, restaurant and supermarket, 200 metres from Kata Beach — one of the island's most consistently occupied stretches.",
				'features'   => '400 premium apartments · 9 common pools · studios and 2 bedrooms · seaview options · underground parking · urban villas design · on-site hotel · 24/7 reception · restaurant · supermarket · 200 metres from the beach · units from 37 sq m',
				'buildings'  => array(
					array(
						'name'     => '',
						'features' => '',
						'units'    => array(
							array( 'type' => 'Studio', 'area' => '31 sq m', 'thb' => '฿4,940,000', 'usd' => '$153,000', 'aed' => 'AED 559,000', 'inr' => 'INR 14,100,000' ),
							array( 'type' => '1-bedroom', 'area' => '51 sq m', 'thb' => '฿9,050,000', 'usd' => '$279,000', 'aed' => 'AED 1,024,000', 'inr' => 'INR 25,800,000' ),
						),
					),
				),
				'payment_terms' => array(
					array( 'label' => 'Reservation', 'amount' => '100,000 THB' ),
					array( 'label' => 'Within 30 days', 'amount' => '30%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Ownership registration within 2028', 'amount' => '10%' ),
				),
				'fees'           => $condo_fees_65,
				'rental_program' => array(
					'type'  => 'Rental Pool',
					'split' => '60/40 gross revenue split — 40% distributed to the owner, 60% retained by the management company to cover operating costs',
					'notes' => '',
				),
				'data_note'      => 'Only studio and 1-bedroom pricing appears in the Projects Overview / docx. The full 400-unit stock list (remaining unit types and current availability) was not in the supplied Drive folder — flagged in CONTENT-CHECKLIST.md as still needed from the client before this page states anything beyond "from USD 153,000".',
				'gallery_source' => 'stock:phuket-condo-pool',
			),

			/* -------------------------------------------------------- */
			'wekata-3' => array(
				'title'      => 'Wekata 3',
				'card_label' => 'The boutique play',
				'area'       => 'Boutique Condo, Kata',
				'headline'   => '130 apartments. Two restaurants. One rooftop bar.',
				'body'       => 'Smaller, denser and more design-led than the big communities — a boutique condominium 350 metres from Kata Beach, built to luxury standards with a kids club, two restaurants and a rooftop bar. The building sits in a vibrant tourist district where walk-up demand does the marketing for you.',
				'features'   => '130 apartments · luxury specification · studios, 1 and 2 bedrooms · 2 restaurants · kids club · underground parking · rooftop bar · 24/7 security · 350 metres from the beach · units from 30 sq m',
				'buildings'  => array(
					array(
						'name'     => '',
						'features' => '',
						'units'    => array(
							array( 'type' => 'Studio', 'area' => '31 sq m', 'thb' => '฿5,000,000', 'usd' => '$154,000', 'aed' => 'AED 566,000', 'inr' => 'INR 14,300,000' ),
							array( 'type' => '1-bedroom', 'area' => '42.7 sq m', 'thb' => '฿5,200,000', 'usd' => '$161,000', 'aed' => 'AED 589,000', 'inr' => 'INR 14,800,000' ),
							array( 'type' => '2-bedroom', 'area' => '52.9 sq m', 'thb' => '฿8,426,000', 'usd' => '$260,000', 'aed' => 'AED 954,000', 'inr' => 'INR 24,000,000' ),
							array( 'type' => '2-bed pool access', 'area' => '52.61 sq m', 'thb' => '฿12,067,000', 'usd' => '$372,000', 'aed' => 'AED 1,366,000', 'inr' => 'INR 34,400,000' ),
							array( 'type' => '2-bed private pool', 'area' => '87.1 sq m', 'thb' => '฿16,654,000', 'usd' => '$513,000', 'aed' => 'AED 1,884,000', 'inr' => 'INR 47,500,000' ),
						),
					),
				),
				'payment_terms' => array(
					array( 'label' => 'Reservation', 'amount' => '100,000 THB' ),
					array( 'label' => 'Within 30 days', 'amount' => '30%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Ownership registration within 2028', 'amount' => '10%' ),
				),
				'fees'           => $condo_fees_65,
				'rental_program' => array(
					'type'  => 'Rental Pool',
					'split' => '60/40 gross income',
					'notes' => '',
				),
				'data_note'      => "Verified against Wekata3's live per-unit price list (\"Wekata3 Pricelist.xlsx\", updated 01/08/2026): the docx's representative prices for 2-bed private pool (฿16,654,000, 87.1 sq m) and 2-bed pool access (฿12,067,000, 52.61 sq m) match exact current units. Many other units in that price list are already marked SOLD or priced higher than the docx figure — this page shows the representative \"from\" price per type; the client should confirm current lowest-available price per type before launch since the price list updates periodically (last seen 01/08/2026).",
				'gallery_source' => 'drive', // real Drive photography — see class-seed-data::wekata3_drive_images()
			),

			/* -------------------------------------------------------- */
			'wekaron' => array(
				'title'      => 'Wekaron',
				'card_label' => 'The seaview play',
				'area'       => 'Seaview Hotel & Residence, Karon',
				'headline'   => 'Panoramic sea views at the portfolio\'s most accessible entry.',
				'body'       => "A seaview condominium and hotel above Karon, 650 metres from the beach, with two restaurants, two common pools and a rooftop bar. Karon is one of Phuket's three highest-traffic beaches and holds occupancy well outside peak season — which is what separates a rental asset from a holiday home.",
				'features'   => '166 apartments · panoramic seaview · studios and 2 bedrooms · 2 restaurants · 2 common pools · underground parking · rooftop bar · 24/7 security · 650 metres from the beach · units from 27 sq m',
				'buildings'  => array(
					array(
						'name'     => 'Building C',
						'features' => 'Only Building C pricing is currently published; the presentation describes 166 apartments in total including studios from USD 117,000.',
						'units'    => array(
							array( 'type' => '2-bedroom', 'area' => '61.77 sq m', 'thb' => '฿8,600,000', 'usd' => '$265,000', 'aed' => 'AED 973,000', 'inr' => 'INR 24,500,000' ),
							array( 'type' => '2-bed pool access', 'area' => '94.75 sq m', 'thb' => '฿13,024,000', 'usd' => '$402,000', 'aed' => 'AED 1,474,000', 'inr' => 'INR 37,100,000' ),
						),
					),
				),
				'payment_terms' => array(
					array( 'label' => 'Reservation', 'amount' => '100,000 THB' ),
					array( 'label' => 'Within 30 days', 'amount' => '30%' ),
					array( 'label' => 'Next 4 months', 'amount' => '20%' ),
					array( 'label' => 'Next 4 months', 'amount' => '20%' ),
					array( 'label' => 'Next 4 months', 'amount' => '20%' ),
					array( 'label' => 'Ownership registration within 2027', 'amount' => '10%' ),
				),
				'fees'           => $condo_fees_65,
				'rental_program' => array(
					'type'  => 'Rental Pool',
					'split' => '40/60 gross income — management retains 40%, owner receives 60% (the best owner split of the five projects)',
					'notes' => '',
				),
				'data_note'      => 'Payment schedule is 4-month intervals with registration due within 2027 (not the 6-month/2028 schedule used by the other four projects) — Wekaron is further along in construction. Only Building C stock is priced in the supplied documents; studio pricing from USD 117,000 is mentioned in the presentation but not itemised — flagged in CONTENT-CHECKLIST.md pending the full stock list, per the docx\'s own note that the page should say "Building C availability shown — contact us for the full stock list" until then.',
				'gallery_source' => 'stock:phuket-seaview-condo',
			),

			/* -------------------------------------------------------- */
			'hightone' => array(
				'title'      => 'Hightone',
				'card_label' => 'The trophy asset',
				'area'       => 'Karon Seaview Villas & Garden',
				'headline'   => 'Eleven villas on a hillside. That is the entire supply.',
				'body'       => 'The top of the portfolio: eleven large pool villas terraced into the hillside above Karon, with panoramic sea views, rooftop salas, BBQ zones, smart home systems and private parking. Scarcity is the investment case — eleven units is not a phase, it is the whole project, and villas of this size and view rarely return to the market at the launch price.',
				'features'   => '11 pool villas · spacious living rooms · 3, 4 and 5 bedrooms · BBQ zone and rooftop sala · panoramic seaview · private parking · smart home system · 24/7 security · 1,000 metres from the beach · villas up to 600 sq m',
				'buildings'  => array(
					array(
						'name'     => '',
						'features' => '',
						'units'    => array(
							array( 'type' => '2-bed, 2-bath', 'area' => '325 sq m built / 225 sq m land', 'thb' => '฿18,590,000', 'usd' => '$573,000', 'aed' => 'AED 2,103,000', 'inr' => 'INR 53,000,000' ),
							array( 'type' => '4-bed, 4-bath', 'area' => '530 sq m built / 446 sq m land', 'thb' => '฿34,001,000', 'usd' => '$1,048,000', 'aed' => 'AED 3,847,000', 'inr' => 'INR 96,900,000' ),
							array( 'type' => '5-bed, 5-bath', 'area' => '580 sq m built / 467 sq m land', 'thb' => '฿36,289,000', 'usd' => '$1,118,000', 'aed' => 'AED 4,106,000', 'inr' => 'INR 103,400,000' ),
						),
					),
				),
				'payment_terms' => array(
					array( 'label' => 'Reservation', 'amount' => '200,000 THB' ),
					array( 'label' => 'Within 30 days', 'amount' => '30%' ),
					array( 'label' => 'Next 6 months', 'amount' => '15%' ),
					array( 'label' => 'Next 6 months', 'amount' => '15%' ),
					array( 'label' => 'Next 6 months', 'amount' => '20%' ),
					array( 'label' => 'Ownership registration within 2028', 'amount' => '20%' ),
				),
				'fees'           => $villa_fees,
				'rental_program' => array(
					'type'  => 'After-Sales Property Management Services',
					'split' => '',
					'notes' => 'Not a rental-pool split — a separate managed-service programme to the four condominium projects. Confirm current terms with Phuket 9 before quoting a return figure.',
				),
				'data_note'      => 'Villa project: flat 2% registration fee and a flat 5,000 THB/month common-area fee (not per sq.m., unlike the four condo projects), no freehold premium line (villas sit on leasehold land per docx §14), and a different owner-services programme rather than a rental pool. This project should NOT reuse the generic "Rental pool +10% annually" figure from docx §12 — it runs no rental pool at all.',
				'gallery_source' => 'stock:phuket-hillside-villa',
			),
		);
	}

	/* =====================================================================
	 * INSIGHTS — categories, articles, press releases
	 * ===================================================================== */

	public static function seed_insights() {
		$term_ids = self::seed_categories();
		self::seed_articles( $term_ids );
		self::seed_press( $term_ids );
	}

	private static function seed_categories() {
		$ids = array();
		foreach ( SQCC_Templates_CPT_Insight::default_categories() as $slug => $label ) {
			$term = term_exists( $slug, SQCC_Templates_CPT_Insight::TAXONOMY );
			if ( ! $term ) {
				$term = wp_insert_term( $label, SQCC_Templates_CPT_Insight::TAXONOMY, array( 'slug' => $slug ) );
			}
			if ( ! is_wp_error( $term ) ) {
				$ids[ $slug ] = is_array( $term ) ? $term['term_id'] : $term;
			}
		}
		return $ids;
	}

	/** Mockup "cat" label → canonical docx §03 taxonomy slug. */
	private static function cat_slug( $mockup_cat ) {
		$map = array(
			'Market Reports'     => 'market-reports',
			'Regulation & Visas' => 'regulation-visas',
			'Developer News'     => 'developer-news',
			'Investor Analysis'  => 'investor-guides', // reconciled — see class docblock
		);
		return isset( $map[ $mockup_cat ] ) ? $map[ $mockup_cat ] : 'market-reports';
	}

	private static function seed_articles( $term_ids ) {
		foreach ( self::articles() as $a ) {
			if ( self::find_by_seed_key( SQCC_Templates_CPT_Insight::POST_TYPE, $a['id'] ) ) {
				continue;
			}
			$post_id = wp_insert_post(
				array(
					'post_type'    => SQCC_Templates_CPT_Insight::POST_TYPE,
					'post_title'   => $a['title'],
					'post_name'    => $a['id'],
					'post_excerpt' => $a['stand'],
					'post_content' => $a['body'],
					'post_date'    => $a['date'] . ' 09:00:00',
					'post_status'  => 'publish',
				)
			);
			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}
			$slug = self::cat_slug( $a['cat'] );
			if ( isset( $term_ids[ $slug ] ) ) {
				wp_set_object_terms( $post_id, array( (int) $term_ids[ $slug ] ), SQCC_Templates_CPT_Insight::TAXONOMY );
			}
			update_post_meta( $post_id, '_sqcc_seed_key', $a['id'] );
			update_post_meta( $post_id, '_sqcc_standfirst', $a['stand'] );
			update_post_meta( $post_id, '_sqcc_byline_name', 'SQCC Research Desk' ); // [verify] see CONTENT-CHECKLIST.md — named author before launch
			update_post_meta( $post_id, '_sqcc_reading_time', $a['read'] );
			update_post_meta( $post_id, '_sqcc_market', $a['mkt'] );
			update_post_meta( $post_id, '_sqcc_featured', ! empty( $a['featured'] ) );
			update_post_meta( $post_id, '_sqcc_keynums', isset( $a['keynums'] ) ? $a['keynums'] : array() );
			update_post_meta( $post_id, '_sqcc_sources', isset( $a['sources'] ) ? $a['sources'] : array() );
			update_post_meta( $post_id, '_sqcc_disclosure', isset( $a['disclosure'] ) ? $a['disclosure'] : '' );
			update_post_meta( $post_id, '_sqcc_is_press', false );
		}
	}

	private static function seed_press( $term_ids ) {
		$boiler = "\n\n" . '<p><strong>About SQCC Properties</strong><br>SQCC Properties L.L.C is a real estate brokerage licensed by the Department of Economy &amp; Tourism in Dubai, operating across two markets: direct developer access in the UAE, and exclusive UAE and GCC representation for Phuket 9 Real Estate Development in Thailand. The company also delivers international investor roadshows for developers seeking entry into new markets, with events held across India, the UAE, the United Kingdom, the United States and Africa.</p>'
			. '<p><strong>Media contact</strong><br>[NAME REQUIRED — see CONTENT-CHECKLIST.md] · media@sqccproperties.com · +971 50 534 3653<br>Smart Heights by DAMAC, Office 1408, Barsha Heights, Dubai, UAE</p>';

		foreach ( self::press_releases() as $p ) {
			if ( self::find_by_seed_key( SQCC_Templates_CPT_Insight::POST_TYPE, $p['id'] ) ) {
				continue;
			}
			$post_id = wp_insert_post(
				array(
					'post_type'    => SQCC_Templates_CPT_Insight::POST_TYPE,
					'post_title'   => $p['title'],
					'post_name'    => $p['id'],
					'post_excerpt' => $p['summary'],
					'post_content' => $p['body'] . $boiler,
					'post_date'    => $p['date'] . ' 09:00:00',
					'post_status'  => 'draft', // press releases need sign-off before publish — see CONTENT-CHECKLIST.md
				)
			);
			if ( is_wp_error( $post_id ) || ! $post_id ) {
				continue;
			}
			if ( isset( $term_ids['press-releases'] ) ) {
				wp_set_object_terms( $post_id, array( (int) $term_ids['press-releases'] ), SQCC_Templates_CPT_Insight::TAXONOMY );
			}
			update_post_meta( $post_id, '_sqcc_seed_key', $p['id'] );
			update_post_meta( $post_id, '_sqcc_standfirst', $p['summary'] );
			update_post_meta( $post_id, '_sqcc_is_press', true );
		}
	}

	private static function find_by_seed_key( $post_type, $seed_key ) {
		$q = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'meta_key'       => '_sqcc_seed_key',
				'meta_value'     => $seed_key,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ! empty( $q ) ? $q[0] : 0;
	}

	/**
	 * The 13 articles, ported verbatim from SQCC Insights Page.html's
	 * ARTICLES array (body HTML unchanged — it already carries the
	 * .art h2/p/ul/table.data/.pull markup the Insights widgets render).
	 */
	private static function articles() {
		return array(
			array(
				'id' => 'q2-2026-dubai', 'featured' => true,
				'cat' => 'Market Reports', 'mkt' => 'UAE',
				'title' => "Dubai's second quarter fell 31%. The market did not.",
				'stand' => "Residential transactions dropped sharply against a record comparison — but the quarter still ranked third-best on record, and the way Dubai counts deals means the number is already out of date.",
				'date' => '2026-08-04', 'read' => '6 min',
				'keynums' => array(
					array( '34,850', 'Residential transactions in Q2 2026, down 31% year-on-year' ),
					array( 'AED 84.9bn', 'Transaction value, down 45% on a record Q2 2025' ),
					array( '3rd', 'Highest second quarter on record, behind only 2024 and 2025' ),
				),
				'body' => <<<'HTML'
<p>The headline is ugly and the headline is misleading. Dubai recorded 34,850 residential transactions in the second quarter of 2026, down 31% on the same quarter last year and 22% on the first quarter. Transaction value fell harder — AED 84.9 billion, a 45% drop year-on-year.</p>
<p>Read alone, that is the sound of a market rolling over. Read against what it is being compared to, it is something else entirely. Q2 2025 was part of the most extraordinary run in the emirate's history. Even after a 31% fall, this was still the third-strongest second quarter Dubai has ever recorded, behind only 2024 and 2025.</p>
<h2>The number you are reading is old</h2>
<p>There is a mechanical point here that almost nobody accounts for. The Dubai Land Department registers a transaction when it is registered, not when it is agreed. A deal struck in April may not appear until June; a deal struck in June may not appear until the third quarter.</p>
<p>That means Q2's figures largely capture sentiment from the most cautious weeks of the period — the stretch when regional tension was at its sharpest and buyers were sitting on their hands. It does not capture what happened after. Anyone treating the Q2 print as a real-time signal is reading a photograph and calling it a live feed.</p>
<div class="sqcc-pull">A 31% fall against a record is not the same event as a 31% fall against a normal year. The comparison is doing most of the work.</div>
<h2>What the first quarter established</h2>
<p>The context matters. Dubai opened 2026 with AED 252 billion in total real estate transactions in Q1 — a 31% year-on-year rise in value and a 6% rise in volume across 60,303 transactions and 718,160 procedures. Foreign investment reached AED 148.35 billion, up 26%. GCC investment reached AED 12.23 billion, up 14%. The investor base grew to 48,448, including 29,312 first-time investors.</p>
<p>That is not a market losing participants. It is a market that had an exceptional January to March and a cautious April to June, which is a description of most markets in most years.</p>
<h2>Where the activity actually sat</h2>
<p>Break the quarter apart and the composition is more interesting than the total. Off-plan generated AED 59.17 billion across 26,440 transactions — the clear majority of residential activity. Commercial property added AED 24.24 billion across 2,836 transactions, with land and offices contributing close to 70% of that value.</p>
<p>And prices held. The average residential sale price came in at AED 1,841 per square foot, essentially flat. Volume moved; pricing did not. That is the distinction between a market pausing and a market repricing, and it is the single most useful thing in the quarter's data.</p>
<h2>What we would watch instead</h2>
<ul>
<li><strong>Registration lag.</strong> Compare Q3's print against agreements signed in Q2 before drawing any conclusion about direction.</li>
<li><strong>Price per square foot by community, not city-wide.</strong> The city-wide average is stable; specific handover-heavy districts are not.</li>
<li><strong>Off-plan share.</strong> It reached 71% of home sales in the first half. A market that far forward-weighted is exposed to completion risk in a way a resale-led market is not.</li>
<li><strong>Ultra-prime as a separate market.</strong> Homes above AED 50 million recorded 160 transactions in H1, up 12.7%, with off-plan ultra-luxury up 25.6%. That segment is not correlated to the mid-market and should not be read as if it were.</li>
</ul>
<h2>The practical read</h2>
<p>If you were buying in Dubai in July 2025, you were competing. If you are buying in August 2026, you have time to negotiate, time to read the service charge schedule, and time to walk away. Nothing in the Q2 data suggests values are falling. It suggests the queue has shortened — which, for a buyer with a five-year horizon rather than a five-month one, is the more useful condition.</p>
HTML
				,
				'sources' => array(
					'Dubai Land Department, Q1 2026 transaction release (AED 252bn, 60,303 transactions, foreign and GCC investment breakdown).',
					'Betterhomes, Dubai real estate market update Q2 2026 (34,850 residential transactions, AED 84.9bn, registration-lag analysis).',
					'Springfield Properties, Dubai Real Estate Report Q2 2026 (off-plan AED 59.17bn / 26,440 transactions; commercial AED 24.24bn; AED 1,841 per sq ft).',
					'Cavendish Maxwell, Dubai Residential Market Performance H1 2026 (ultra-luxury and luxury transaction counts).',
				),
			),

			array(
				'id' => 'supply-wave-2026',
				'cat' => 'Market Reports', 'mkt' => 'UAE',
				'title' => "24,800 homes in six months. Dubai's supply wave has landed.",
				'stand' => "The largest half-year of completions on record has arrived — but only 41% of what was scheduled actually finished, and that gap is the whole story.",
				'date' => '2026-07-30', 'read' => '6 min',
				'body' => <<<'HTML'
<p>Dubai added 24,800 homes to its housing stock in the first half of 2026 — up 37.6% on the same period last year and 12.1% on the second half of 2025. Apartments led with roughly 18,900 units, a 43% year-on-year increase. Villas and townhouses added 5,900, up 22.6%.</p>
<p>This is the wave everyone has been forecasting since 2023, and it is genuinely here. But the more revealing number sits underneath: only 41.3% of the units scheduled for delivery in the first half actually completed.</p>
<h2>The gap between the forecast and the crane</h2>
<p>Dubai has a long-standing habit of announcing more than it builds, and the record is consistent. Between 2022 and 2024, roughly 97,000 units completed out of about 174,000 forecast — a completion rate near 56%. Analysis of the 2026 pipeline points the same way: of roughly 71,600 units forecast, something closer to 34,700 is the realistic figure.</p>
<p>This is why oversupply predictions have repeatedly failed to arrive on schedule. The forecast is not wrong about what is being built; it is wrong about when. Delays compress and then release, which means the risk does not disappear — it moves.</p>
<div class="sqcc-pull">The supply question is not "how much is coming". It is "when does it actually land, and in which four postcodes".</div>
<h2>Where it lands matters more than how much</h2>
<p>Total inventory stood near 935,000 units at the end of 2025, with about 46,700 delivered that year. Around 55,000 are expected across 2026 and roughly 75,000 in 2027 — the largest single-year supply in over a decade if it materialises.</p>
<p>But delivery is heavily concentrated. JVC and JVT, Dubai South, MBR City, Business Bay and Dubailand are absorbing a disproportionate share. In those districts you can see ten to fifteen buildings hand over on one block inside an eighteen-month window. That produces localised pressure on rents and yields that has nothing to do with city-wide conditions.</p>
<p>Villas are the mirror image. Supply remains structurally tight, which is why villa prices and rents have continued to outperform apartments and are expected to keep doing so.</p>
<h2>What this means if you own</h2>
<ul>
<li><strong>If you own in a high-delivery district,</strong> expect tenants to have more negotiating power on renewal through 2026 and 2027. Price for retention rather than optimism.</li>
<li><strong>If you own a villa or townhouse,</strong> the supply picture is working for you, not against you.</li>
<li><strong>If you are buying,</strong> ask what else is completing within a kilometre and when. Two identical units in different districts have materially different rental outlooks over the next 24 months.</li>
</ul>
<h2>Is this a correction?</h2>
<p>City-wide values rose 13% year-on-year in 2025, extending the growth run to 22 consecutive quarters — a deceleration from 22% in 2023 and 18% in 2024, but still growth. Most analysts describe the current phase as normalisation rather than a peak. Some rating agencies have flagged the possibility of a 10–15% moderation into 2026 and 2027, which in the context of roughly 60% growth since 2022 is a different event from a crash.</p>
<p>The honest position is that nobody knows, and anyone telling you otherwise is selling something. What is knowable is where the buildings are, when they are due, and what that does to the specific unit you are considering. That is a question with an answer.</p>
HTML
				,
				'sources' => array(
					'Cavendish Maxwell, Dubai Residential Market Performance report, H1 2026 (24,800 completions; 41.3% of scheduled delivery).',
					'Cushman & Wakefield via Khaleej Times, February 2026 (inventory ~935,000 units; 46,700 delivered 2025; ~55,000 expected 2026; ~75,000 in 2027; values +13% in 2025).',
					'Cushman & Wakefield Core, MARKETBEAT Residential Q1 2026 Dubai (delivery concentration by district).',
					"Morgan's Realty / Totality Real Estate supply studies (completion-rate analysis, 2025–2027).",
				),
			),

			array(
				'id' => 'offplan-71-percent',
				'cat' => 'Market Reports', 'mkt' => 'UAE',
				'title' => 'Off-plan is now 71% of the Dubai market. That is both the opportunity and the risk.',
				'stand' => 'Seven in ten Dubai home sales in the first half were for properties that do not yet exist. What that structure rewards, and what it exposes.',
				'date' => '2026-07-24', 'read' => '5 min',
				'body' => <<<'HTML'
<p>Off-plan accounted for 71% of Dubai home sales in the first half of 2026. In Q2 alone it generated AED 59.17 billion across 26,440 transactions. Dubai South recorded 7,306 off-plan apartment transactions; DAMAC Islands 2 topped off-plan villa demand with 3,192.</p>
<p>A market that forward-weighted is unusual globally. Understanding why it happens, and what it costs, is more useful than deciding whether it is good or bad.</p>
<h2>Why buyers choose it</h2>
<p>Three reasons, in roughly this order of importance:</p>
<ul>
<li><strong>The payment plan is the product.</strong> A 60/40 or 20/60/20 structure means you commit a fraction of the price to control the whole asset. Some developers stretch to roughly 1% a month. For a buyer with income but not capital, this is the only route in.</li>
<li><strong>Entry price.</strong> Off-plan typically prices below equivalent completed stock, on the reasoning that you are accepting time and delivery risk in exchange.</li>
<li><strong>Escrow.</strong> Payments go into a project-specific account supervised by the Land Department and released against verified construction progress. It is not a guarantee of delivery, but it is a genuine structural protection that many markets lack.</li>
</ul>
<h2>What it actually costs</h2>
<p>The trade-offs are real and rarely spelled out in a brochure.</p>
<p><strong>You earn nothing while you wait.</strong> Two to three years of capital committed with no rental income. On a five-year hold, that is most of the holding period producing zero yield.</p>
<p><strong>Handover risk is not theoretical.</strong> Only 41.3% of units scheduled for H1 2026 delivery actually completed. Delay is the norm, not the exception, and your financial model should assume it.</p>
<p><strong>Resale before handover is conditional.</strong> Most developers permit it only once a defined percentage of the price is paid, and the threshold varies by developer and project. Confirm it in writing before you sign, not after.</p>
<p><strong>You are buying into a specific delivery window.</strong> If your building completes in the same quarter as ten neighbouring towers, you meet the rental market at its weakest moment.</p>
<div class="sqcc-pull">Off-plan is not cheaper. It is deferred — and whether the deferral pays depends entirely on what else completes beside you.</div>
<h2>The comparison nobody runs</h2>
<p>Set an off-plan unit at AED 1.5 million completing in 2028 against a ready unit at AED 1.7 million producing rent from next month. Over five years, the ready unit generates roughly three additional years of income. At a 7% gross yield and after service charges, that gap frequently exceeds the AED 200,000 price difference.</p>
<p>Off-plan wins when the area appreciates meaningfully during construction, or when the payment plan is the only way you could participate at all. It loses when the area is flat and you had the cash anyway.</p>
<p>That is an arithmetic question with a specific answer for a specific unit. It is not a matter of preference, and it should not be settled by whichever option the person selling it to you happens to represent.</p>
HTML
				,
				'sources' => array(
					'Zawya, July 2026 — off-plan accounted for 71% of Dubai home sales in the first half.',
					'Springfield Properties, Dubai Real Estate Report Q2 2026 (AED 59.17bn across 26,440 off-plan transactions).',
					'Cavendish Maxwell, H1 2026 (Dubai South 7,306 off-plan apartment transactions; DAMAC Islands 2 with 3,192 villa transactions; 41.3% scheduled-delivery completion rate).',
					'Dubai Land Department, escrow and Oqood registration framework.',
				),
				'disclosure' => 'SQCC Properties transacts with DAMAC Properties, referenced in this article.',
			),

			array(
				'id' => 'golden-visa-2026',
				'cat' => 'Regulation & Visas', 'mkt' => 'UAE',
				'title' => 'The Golden Visa rules changed twice this year. Most of what you have read is wrong.',
				'stand' => 'There is a two-year property visa with no minimum value, and a ten-year Golden Visa that still requires AED 2 million. Conflating them has already cost buyers real money.',
				'date' => '2026-07-17', 'read' => '7 min',
				'body' => <<<'HTML'
<p>Two separate reforms landed inside six months, they apply to two different visas, and the coverage has merged them into one. The result is that people are buying property on the basis of a rule that does not apply to the visa they want.</p>
<h2>The single most damaging piece of misinformation</h2>
<p>Headlines announcing that the UAE property visa now has "no minimum value" are describing the <strong>two-year property investor visa</strong>, not the Golden Visa.</p>
<p>Since April 2026, a sole owner of any completed, DLD-registered residential unit can obtain that renewable two-year permit regardless of the property's price. Joint owners, excluding spouses, each need at least AED 400,000 in registered share value.</p>
<p>The <strong>ten-year Golden Visa</strong> floor remains AED 2 million. It has not moved. Buyers have committed at AED 1.4 million believing it now qualifies. It does not.</p>
<div class="sqcc-pull">Two visas, two thresholds, one set of headlines. The AED 2 million floor for the ten-year permit did not change.</div>
<h2>What did change: the payment structure</h2>
<p>A federal policy circular dated 20 February 2026 retired the older interpretations that required AED 1 million paid upfront in cash, and 50% equity on a mortgaged property.</p>
<p>The stated new posture is that the DLD valuation must reach AED 2 million on the day of application, and how you got there — cash, mortgage, off-plan instalments — is no longer the determining factor. In practice that opened the route to a large group of buyers who previously fell just outside it.</p>
<p><strong>One caveat we would not gloss over.</strong> Reporting on off-plan eligibility is inconsistent. Some accounts state that off-plan units still require at least 50% paid plus a qualifying developer escrow arrangement; others state the down-payment condition was removed entirely. Both positions are being published by credible outlets as of August 2026.</p>
<p>If your route to the threshold runs through an off-plan unit, do not rely on any article — including this one. Confirm your specific case with the Dubai Land Department or the ICP before you commit capital.</p>
<h2>How the process runs now</h2>
<p>Since April 2026 the workflow is largely unified rather than sequential across separate portals:</p>
<ul>
<li><strong>DLD nominates.</strong> The Land Department confirms the property meets the freehold and valuation criteria and generates the nomination.</li>
<li><strong>ICP processes federally.</strong> The Federal Authority for Identity, Citizenship, Customs and Port Security validates the file — passport, security clearance, biometrics.</li>
<li><strong>GDRFA issues.</strong> For Dubai files, the General Directorate of Residency and Foreigners Affairs issues the residence permit and Emirates ID instruction.</li>
</ul>
<h2>The details that quietly decide files</h2>
<ul>
<li><strong>Portfolios count.</strong> Multiple properties can combine to reach AED 2 million, provided the total certified value clears the threshold. You do not need one expensive asset.</li>
<li><strong>Joint ownership is assessed on your equity, not the property's price.</strong> A AED 4 million apartment owned 50/50 gives each owner AED 2 million in qualifying value — which works. A AED 3 million apartment owned 50/50 does not.</li>
<li><strong>Valuation is on the application date,</strong> not the purchase date. A property bought at AED 1.9 million that has since appreciated may now qualify.</li>
<li><strong>It is not citizenship, and it is not permanent.</strong> Both claims circulated widely and were denied by the ICP. It is a ten-year renewable residence permit.</li>
<li><strong>Nominations cannot be bought.</strong> They are merit-based and issued only by UAE authorities. Any consultancy quoting a fixed price for one is selling something it cannot deliver.</li>
</ul>
<h2>The practical position</h2>
<p>If a ten-year Golden Visa is part of why you are buying, structure the purchase around AED 2 million of certified value from the outset. Do not buy at AED 1.6 million expecting appreciation to carry you over the line — that is a bet on the market, layered on top of a bet on the rules staying still, and the rules have moved twice this year already.</p>
<p>Dubai issued more than 100,000 real estate investor family visas between 2021 and early 2026. The route works. It simply rewards people who read the actual criteria rather than the headline.</p>
HTML
				,
				'sources' => array(
					'UAE federal policy circular dated 20 February 2026, as reported across UAE immigration practitioners (removal of the AED 1 million cash and 50% mortgage-equity conditions).',
					'Arabian Business, UAE visa update, August 2026 (AED 2 million threshold; reported off-plan payment condition).',
					'Reporting on the April 2026 two-year property investor visa (no minimum value for sole owners; AED 400,000 share threshold for joint owners).',
					'Federal Authority for Identity, Citizenship, Customs and Port Security (ICP) and Dubai Land Department published guidance — the only authoritative source for an individual file.',
				),
			),

			array(
				'id' => 'service-charges',
				'cat' => 'Investor Analysis', 'mkt' => 'UAE',
				'title' => 'Service charges: the line item that quietly eats your yield.',
				'stand' => 'The same apartment can carry AED 6 or AED 68 per square foot. Nobody advertises this number, and it routinely removes a fifth of gross rental income.',
				'date' => '2026-07-10', 'read' => '6 min',
				'body' => <<<'HTML'
<p>Every yield calculation you have been shown is a gross yield. Annual rent divided by purchase price. It is the number on the brochure, the number in the WhatsApp message, and the number that makes Dubai look extraordinary next to London.</p>
<p>It is also the number before the single largest recurring cost of owning property here.</p>
<h2>The range is enormous</h2>
<p>Dubai service charges run from roughly AED 3 to AED 30 per square foot per year across most of the market, with real outliers at both ends:</p>
<table class="sqcc-data-table">
<tr><th>Segment</th><th>Typical annual rate</th></tr>
<tr><td>Villas and townhouses</td><td class="num">AED 2–6 per sq ft</td></tr>
<tr><td>Mid-market apartments (International City)</td><td class="num">AED 6–10 per sq ft</td></tr>
<tr><td>Mid-market apartments (Arjan)</td><td class="num">AED 12–16 per sq ft</td></tr>
<tr><td>Apartments, general range</td><td class="num">AED 10–30 per sq ft</td></tr>
<tr><td>Downtown Dubai average</td><td class="num">~AED 21 per sq ft</td></tr>
<tr><td>Branded and ultra-prime residences</td><td class="num">AED 40–68 per sq ft</td></tr>
</table>
<p>Burj Khalifa sits near AED 67.88 per square foot. Address-branded residences run AED 55–65. That is not a rounding error on a yield model — it is the model.</p>
<h2>What it does to a real number</h2>
<p>Take a 1,000 sq ft one-bedroom in Business Bay at AED 1,100,000, renting at AED 78,000 a year. Gross yield: 7.1%.</p>
<p>Apply a service charge of AED 15 per square foot and you deduct AED 15,000 annually. Yield falls to 5.7% before you have paid for management, insurance, maintenance or a single vacant week.</p>
<p>Across the market, service charges typically consume 15–25% of gross rental income. And they rise — commonly 3–6% a year. A buyer underwriting at year-one service charges usually overstates net yield by 60 to 80 basis points within five years.</p>
<div class="sqcc-pull">Two buildings, one street apart, identical rent. A AED 9 service charge and a AED 27 service charge are a 1.8-point difference in your return, every year, forever.</div>
<h2>Where the money goes</h2>
<p>The charge is calculated per square foot of built-up area and covers building maintenance, security, cleaning, common-area utilities, insurance, management fees and a sinking fund for major future works. Four things drive it:</p>
<ul>
<li><strong>Amenity count.</strong> Pools, gyms, spas, concierge, valet and water features all carry running costs.</li>
<li><strong>Building age.</strong> Older towers need more remediation and higher reserve contributions.</li>
<li><strong>Management model.</strong> A self-managed owners' association and an appointed facilities management company produce different cost structures.</li>
<li><strong>Developer standards.</strong> Premium developers maintain to a higher specification, and that appears on your invoice.</li>
</ul>
<h2>How to check before you buy</h2>
<p>The Dubai Land Department publishes an annual Service Charge Index with an approved rate for every registered building. It is public, free and accessible through the DLD website and the Dubai REST app. Actual charges against approved budgets are tracked through the Mollak platform.</p>
<p>Three things worth doing before you commit:</p>
<ul>
<li><strong>Look up the specific building,</strong> not the community average. Variation within a single community is routinely wide.</li>
<li><strong>Ask for the last three years of actual charges.</strong> The trajectory tells you more than any single year.</li>
<li><strong>Query increases above 10%.</strong> They must be justified and approved. Persistent above-inflation rises justify asking for an independent audit or filing with RERA.</li>
</ul>
<h2>The point</h2>
<p>Service charges are not a reason to avoid Dubai property. Even at AED 25 per square foot, a well-bought apartment here nets more than almost anything comparable in London or Singapore, and there is no income tax on the other side.</p>
<p>They are a reason to insist on the building-specific number before you sign — because it is knowable, it is public, and it is the difference between the yield you were shown and the yield you will actually receive.</p>
HTML
				,
				'sources' => array(
					'Dubai Land Department Service Charge Index and Mollak platform (approved per-building rates; RERA oversight).',
					'Luxhabitat, Dubai Service Charges Guide, updated April 2026 (Downtown average ~AED 21; Burj Khalifa ~AED 67.88; Address-branded AED 55–65).',
					'Pearlshire, Dubai Service Charges 2026 area breakdown (International City AED 6–10; Arjan AED 12–16).',
					'Polaris Corporate Services, Dubai rental market analysis 2026 (3–6% annual escalation; 60–80bps five-year underwriting error).',
					'Real Estate Club Dubai, June 2026 (service charges consuming 15–25% of gross rental income; Business Bay worked example).',
				),
			),

			array(
				'id' => 'gross-vs-net',
				'cat' => 'Investor Analysis', 'mkt' => 'UAE',
				'title' => 'A 9% yield and a 6% yield are often the same deal.',
				'stand' => "Dubai's highest headline yields sit in its highest-supply districts. Once you deduct honestly, the gap between a JVC studio and a Downtown apartment narrows to almost nothing.",
				'date' => '2026-07-03', 'read' => '5 min',
				'body' => <<<'HTML'
<p>Dubai's average rental yield sat at 6.68% in April 2026 — 7.15% for apartments, 4.98% for villas and townhouses. Against London at 3–4%, Singapore at 2–3% and New York at 4–5%, that is a genuinely exceptional spread, and it is why the money keeps arriving.</p>
<p>But the city-wide average conceals a range wide enough to make it useless for any actual decision.</p>
<h2>The headline spread</h2>
<table class="sqcc-data-table">
<tr><th>Community</th><th>Gross yield band</th></tr>
<tr><td>Jumeirah Village Circle</td><td class="num">8.5 – 9.5%</td></tr>
<tr><td>Arjan, Dubai Silicon Oasis</td><td class="num">8 – 9%</td></tr>
<tr><td>Business Bay</td><td class="num">5.5 – 7.6%</td></tr>
<tr><td>Dubai Marina</td><td class="num">5.5 – 7.2%</td></tr>
<tr><td>Downtown Dubai</td><td class="num">4 – 6%</td></tr>
</table>
<p>On those figures the decision looks obvious. It is not.</p>
<h2>What closes the gap</h2>
<p>A JVC studio advertised at 8.5% gross commonly settles at 5.5–6.5% net once you apply the building's actual service charge and a realistic vacancy allowance. A Downtown apartment advertised at 5–6% gross often nets 4.8–5.5%, because vacancy is lower, tenant quality is higher and service-charge volatility is smaller.</p>
<p>A 9% headline and a 6% headline are frequently about one percentage point apart once the arithmetic is honest.</p>
<div class="sqcc-pull">High-yield districts are high-yield because the entry price is low. The entry price is low for reasons that also affect your occupancy.</div>
<h2>The four deductions that do the damage</h2>
<ul>
<li><strong>Service charges.</strong> AED 10–32 per sq ft for apartments. The single most under-modelled cost in non-resident yield analysis.</li>
<li><strong>Vacancy.</strong> Two to four weeks a year for a well-located unit — considerably more in a district absorbing thousands of simultaneous handovers.</li>
<li><strong>Management.</strong> 8–10% of rental income if managed long-let. For short-let, 18–25% of gross plus platform fees, utilities and consumables.</li>
<li><strong>Maintenance.</strong> Roughly 1–2% of property value annually, and higher on furnished units with turnover.</li>
</ul>
<p>Net yields typically land 1.5 to 2.5 points below gross. Anyone quoting you a gross figure without volunteering that is either inexperienced or hoping you will not ask.</p>
<h2>Supply is the variable nobody prices</h2>
<p>The high-yield districts and the high-delivery districts are largely the same places. JVC, JVT, Arjan, Dubai South and parts of Dubailand are absorbing a disproportionate share of the 2026 and 2027 handover wave.</p>
<p>A 9% gross yield that assumes continuous occupancy is a modelling assumption, not an observation — and it is exactly the assumption that fails when fifteen buildings on the same block hand over inside eighteen months. Rental growth in those communities is already flat to softening, with tenants holding more negotiating power on renewal.</p>
<h2>A working benchmark</h2>
<p>For a long-let in 2026: 6–8% gross is a good deal, and 4–6% net is healthy. Judge any proposal against that, not against the highest number someone can find in a spreadsheet.</p>
<p>And ask the harder question — not "what is the highest yield in Dubai" but "what is the highest risk-adjusted yield I can get in a building I would actually be comfortable owning for ten years". Those two questions have different answers, and only one of them survives a downturn.</p>
HTML
				,
				'sources' => array(
					'Engel & Völkers, Dubai rental yield data, April 2026 (city average 6.68%; apartments 7.15%; villas 4.98%).',
					'House & Hedges, Dubai Rental Yields 2026 area analysis (community gross bands; JVC and Downtown net comparison), drawing on DLD, REIDIN, Bayut and Property Finder data.',
					'Polaris Corporate Services, Dubai rental market 2026 (service charge ranges; short-let management costs 18–25% of gross; net yields 1.5–2.5 points below gross).',
					'Property Finder rental forecast Q3–Q4 2026, using DLD data (softening rental growth in Business Bay, JVC, Dubai South, Arjan).',
				),
			),

			array(
				'id' => 'sobha-6819',
				'cat' => 'Developer News', 'mkt' => 'UAE',
				'title' => 'Sobha will hand over 6,819 units this year. Delivery has become the story.',
				'stand' => 'A record AED 21.6 billion handover programme, in a market that has spent three years rewarding launches. The emphasis is shifting to who actually finishes.',
				'date' => '2026-07-23', 'read' => '4 min',
				'body' => <<<'HTML'
<p>Sobha Realty announced in late July that it plans to hand over 6,819 units across Dubai during 2026 — a sales value of roughly AED 21.6 billion, and by its own account a figure exceeding the combined value of all its previous handovers.</p>
<p>The deliveries span Sobha Hartland, Sobha Hartland II, Sobha Reserve, Sobha One and Verde by Sobha. It follows a 2025 in which the developer recorded AED 30 billion in sales, up 30% year-on-year.</p>
<h2>Why the announcement is the point</h2>
<p>For three years Dubai's market has run on launches. Dubai recorded a record AED 275 billion of new project launches in the first half of 2026 alone. Off-plan reached 71% of home sales. In that environment the scarce commodity is not another masterplan — it is a completed building with keys in it.</p>
<p>Only 41.3% of units scheduled for delivery in the first half of 2026 actually completed. Against that backdrop, a developer publishing a specific handover number invites a specific comparison at year end. That is a reasonable thing for buyers to want and an uncomfortable thing for developers to offer.</p>
<div class="sqcc-pull">In a market that is 71% off-plan, a handover schedule is a more meaningful disclosure than a launch announcement.</div>
<h2>The model behind it</h2>
<p>Sobha attributes its delivery record to what it calls backward integration — keeping design, architecture, engineering, construction, interiors, façade work, glazing, joinery, furniture manufacturing and quality control in-house rather than tendering to third-party contractors.</p>
<p>The investor-relevant consequence is control over timelines. A developer that owns its own construction arm is not competing for contractor mobilisation in a market where everyone is building simultaneously. Whether that fully insulates a schedule is a question 2026 will answer.</p>
<h2>The wider pipeline</h2>
<p>Sobha is carrying 16 UAE masterplans, including Sobha Sanctuary — a roughly AED 50 billion Dubai development launched in early 2026 — and Sobha City in Abu Dhabi, at around AED 40 billion, marking its entry into that emirate. Sobha Group marks its 50th anniversary this year.</p>
<h2>How to read it as a buyer</h2>
<ul>
<li><strong>Ask every developer for the same number.</strong> Units scheduled, units delivered, for the last three years. Some will provide it. The reluctance itself is informative.</li>
<li><strong>Distinguish the announcement from the outcome.</strong> 6,819 is a plan. Check it in January against what actually completed.</li>
<li><strong>Weight delivery record above brochure quality</strong> when buying off-plan. You are buying a promise; the only useful evidence is whether previous promises were kept.</li>
</ul>
HTML
				,
				'sources' => array(
					'Sobha Realty press release, Dubai, 22 July 2026 (6,819 units; AED 21.6bn; five developments named).',
					'Zawya / Reuters, July 2026 (FY2025 sales of AED 30bn, up 30%; 16 UAE masterplans; Sobha Sanctuary AED 50bn; Sobha City Abu Dhabi AED 40bn).',
					'Cavendish Maxwell, H1 2026 (41.3% of scheduled deliveries completed).',
					'Dubai Land Department / market reporting on H1 2026 project launches (AED 275bn) and off-plan share (71%).',
				),
				'disclosure' => 'SQCC Properties transacts with Sobha Realty, the subject of this article.',
			),

			array(
				'id' => 'aed-2m-four-developers',
				'cat' => 'Investor Analysis', 'mkt' => 'UAE',
				'title' => 'What AED 2 million actually buys across four developers.',
				'stand' => 'It is the Golden Visa threshold, which makes it the most common budget in the market. Here is what the same money gets you from four very different builders.',
				'date' => '2026-06-26', 'read' => '6 min',
				'body' => <<<'HTML'
<p>AED 2 million is not an arbitrary number. It is the certified-value floor for the ten-year Golden Visa, which makes it the single most common target budget among international buyers in Dubai.</p>
<p>The interesting thing is how differently that money behaves depending on who built the property.</p>
<h2>The four positions</h2>
<table class="sqcc-data-table">
<tr><th>Developer</th><th>What AED 2m tends to reach</th><th>What you are actually buying</th></tr>
<tr><td>Samana</td><td>A larger unit, or two smaller ones, in a growth-corridor community — often with a private balcony pool</td><td>Yield and payment flexibility. Plans extend to roughly 1% monthly, so the cash commitment is spread rather than deployed</td></tr>
<tr><td>Sobha Realty</td><td>An entry to mid-tier apartment in an established masterplan such as Hartland II or Motor City</td><td>Build quality and resale resilience, via in-house design and construction. Less space, better finish</td></tr>
<tr><td>DAMAC</td><td>A branded apartment, or a townhouse in a master community such as Lagoons or Riverside</td><td>Brand recognition and tenant liquidity — an address international tenants already know</td></tr>
<tr><td>BNW</td><td>A branded residence in Dubai, or significantly more space in Ras Al Khaimah</td><td>Early-mover pricing from a developer still establishing its resale premium</td></tr>
</table>
<h2>The trade you are actually making</h2>
<p>At this budget you cannot have everything, and the honest framing is that you are choosing which single attribute matters most.</p>
<p><strong>Maximum space</strong> pushes you toward growth corridors and the northern emirates — more square footage, longer to mature, thinner rental depth today.</p>
<p><strong>Maximum finish</strong> pushes you toward the developers who control their own construction. You will get a smaller unit for the money and it will still be recognisably well-built in eight years.</p>
<p><strong>Maximum liquidity</strong> pushes you toward established communities and recognised brands, where a buyer exists at short notice and the resale market is deep.</p>
<p><strong>Maximum upside</strong> pushes you toward the newest names and the least mature locations, where the entry price and the finished product have not yet met.</p>
<div class="sqcc-pull">There is no best developer at AED 2 million. There is only the one whose trade-off matches what you need the money to do.</div>
<h2>What AED 2 million does not buy</h2>
<p>It is worth being explicit. At this level you are not buying beachfront Palm Jumeirah, prime Downtown with a Burj view, or a standalone villa in an established community. Those markets begin considerably higher.</p>
<p>What you are buying is a well-located apartment or a townhouse in a maturing community — which, for a rental asset and a visa, is the correct product anyway.</p>
<h2>Three things to settle before you shortlist</h2>
<ul>
<li><strong>Service charge per square foot for the specific building.</strong> A AED 9 building and a AED 27 building at the same price are not the same investment. The DLD index is public.</li>
<li><strong>What else completes within a kilometre, and when.</strong> Your rental outlook for the first two years is set largely by your neighbours' handover dates.</li>
<li><strong>Certified value on the day you apply,</strong> if the Golden Visa is part of the plan. Buy at AED 2 million of certified value, not AED 1.7 million and a hope.</li>
</ul>
<p>Prices, availability and payment plans change constantly. Treat the table above as a map of positioning, not a price list — and get the current numbers for the specific units you are considering before deciding anything.</p>
HTML
				,
				'sources' => array(
					'Dubai Land Department and ICP guidance on the AED 2 million Golden Visa certified-value threshold.',
					'Developer published positioning and current launch information: Samana Developers, Sobha Realty, DAMAC Properties, BNW Developments (August 2026).',
					'Dubai Land Department Service Charge Index.',
					'Cavendish Maxwell and Cushman & Wakefield Core, 2026 delivery-concentration analysis by district.',
				),
				'disclosure' => 'SQCC Properties transacts with all four developers named in this article.',
			),

			array(
				'id' => 'thailand-freehold',
				'cat' => 'Regulation & Visas', 'mkt' => 'Thailand',
				'title' => "What 'freehold' actually means when you buy in Thailand.",
				'stand' => 'The 49% quota has not moved in 47 years, the 99-year lease is still a proposal, and a Supreme Court ruling in 2025 changed what a renewal clause is worth. The rules are workable — but only if you know them.',
				'date' => '2026-06-19', 'read' => '8 min',
				'body' => <<<'HTML'
<p>Thailand is one of the few resort markets in Asia where a foreigner can hold genuine freehold title in their own name. That is a real structural advantage over Indonesia or Vietnam, and it is the foundation of the whole investment case.</p>
<p>It also comes with conditions that are widely misdescribed in marketing material, and a couple of recent developments that materially changed the risk picture.</p>
<h2>The 49% quota, and why it can run out</h2>
<p>Under the Condominium Act, foreign buyers may collectively own up to 49% of the total registered floor area in any single condominium building. Above that ceiling, remaining units can only be sold freehold to Thai nationals, or to foreigners on leasehold.</p>
<p>The quota has been in place since 1979 and has not changed in 47 years. Proposals to raise it to 75% have been floated repeatedly and have not cleared the legislative process. As of mid-2026 the 49% limit remains in force. There has also been discussion in the other direction — a possible reduction to 30–39% — which is equally unlegislated.</p>
<p><strong>The practical consequence.</strong> A unit advertised as "freehold" is only freehold to you if quota space is still available in that specific building on the day you register. In high-demand projects in Phuket and Pattaya the foreign quota is frequently already allocated. Foreign buyers accounted for over 40% of Phuket condominium purchases in 2025.</p>
<p>Ask the developer or the juristic person for the current foreign-quota figure <strong>in writing</strong> before you reserve. This is the single most important question in a Thai condominium purchase and it takes one email.</p>
<div class="sqcc-pull">"Freehold" describes the title, not your entitlement to it. Whether you can actually take freehold depends on how much quota is left in that building.</div>
<h2>The money has to arrive from outside Thailand</h2>
<p>Freehold registration requires that purchase funds be remitted into Thailand in foreign currency from an account abroad. The receiving Thai bank issues a Foreign Exchange Transaction Form — the FET, still widely called a Thor Tor 3 — and without it you cannot register freehold title.</p>
<p>This is a legal prerequisite, not paperwork. The payment reference should state that it is for the purchase of the specific condominium unit. Get the FET from the bank before you go to the Land Office.</p>
<p>Once registered, your name appears on the Chanote — Thailand's strongest title document, broadly equivalent to a Torrens title.</p>
<h2>The leasehold question, honestly</h2>
<p>This is where marketing and law diverge most sharply.</p>
<p>Thai law recognises a registered lease of up to <strong>30 years</strong>. Structures marketed as "90-year" or "99-year leasehold" are typically a 30-year registered term plus contractual renewal options — 30+30, or 30+30+30.</p>
<p>Those renewal options are a contractual obligation between the signing parties. They are not a real property right. If the land changes hands, the new owner is not automatically bound by them. And in March 2025 the Supreme Court invalidated 30+30+30 renewal structures, which removed a good deal of the comfort buyers had previously taken from them.</p>
<p>A separate 99-year leasehold bill has been debated but remains unenacted as of 2026, having met consistent political opposition.</p>
<p><strong>None of this makes leasehold unusable.</strong> A registered 30-year lease is a genuine, enforceable right for its term, recorded on the reverse of the Chanote. It is simply not the same instrument as a 90-year entitlement, and it should not be priced as though it were.</p>
<h2>The nominee crackdown is real and active</h2>
<p>The historical workaround — a Thai limited company with majority Thai shareholders holding land on a foreigner's behalf — is precisely what Thai authorities are now targeting.</p>
<p>Under DBD Order No. 2/2568, effective 1 January 2026, and DBD Order No. 1/2569, effective 1 April 2026, the Department of Business Development requires proof of genuine source of funds and signed investment confirmation letters for company incorporations and amendments. More than 46,000 companies have been examined. The Department of Lands is cross-checking corporate ownership data against land titles.</p>
<p>Consequences for a structure found to be a nominee arrangement include annulment of the transaction and criminal exposure. If someone is proposing a Thai company structure to you in 2026 as a routine solution, treat that as a reason to seek independent legal advice — not from the developer's lawyer.</p>
<h2>The checklist</h2>
<ul>
<li>Get the current foreign-quota percentage for the building in writing before reserving.</li>
<li>Remit funds from overseas in foreign currency and obtain the FET form before registration.</li>
<li>Verify the Chanote for encumbrances at the Land Office before completion.</li>
<li>Have an independent Thai lawyer — not the developer's — review the contract and any renewal clauses.</li>
<li>Register any lease at the Land Department. An unregistered lease is worth considerably less than you think.</li>
<li>Price a leasehold on its enforceable 30-year term, and treat renewal as upside rather than as an entitlement.</li>
</ul>
<p>Buyers who do these six things generally have a straightforward experience in Thailand. Buyers who skip them are relying on a brochure to describe a legal system, which is not what brochures are for.</p>
HTML
				,
				'sources' => array(
					'Condominium Act B.E. 2522, foreign ownership quota (49% of total registered floor area).',
					'Thai Supreme Court ruling, March 2025, invalidating 30+30+30 lease renewal structures.',
					'Department of Business Development, Order No. 2/2568 (effective 1 January 2026) and Order No. 1/2569 (effective 1 April 2026) — nominee company measures; 46,000+ companies reviewed.',
					'Terms.law Thailand property guides, 2025–2026 developments summary (99-year proposal unenacted; 75% quota proposal not passed).',
					'Real Estate Information Center (REIC), 2025 foreign buyer share data for Bangkok and Phuket.',
					'Land Department procedure for FET / Thor Tor 3 and Chanote registration.',
				),
			),

			array(
				'id' => 'phuket-tourism-vs-property',
				'cat' => 'Market Reports', 'mkt' => 'Thailand',
				'title' => "Thailand lost tourists. Phuket's property supply tightened anyway.",
				'stand' => 'Arrivals fell for the first time in a decade outside the pandemic, and Chinese visitors dropped by a third. Meanwhile new condominium supply is forecast to fall by two-thirds. Both things are true.',
				'date' => '2026-06-12', 'read' => '7 min',
				'body' => <<<'HTML'
<p>Thailand recorded 32.9 million international arrivals in 2025 — a 7.23% fall from 35.55 million in 2024, and the first annual decline outside the pandemic years in a decade. Revenue from foreign visitors fell 4.7% to roughly THB 1.53 trillion.</p>
<p>Phuket specifically saw international arrivals decline 5.38% to 10.47 million, with tourism revenue down 4.49% to THB 545.87 billion.</p>
<p>Anyone selling you Phuket property on a story of relentless tourism growth is working from a 2023 script. The honest version is more interesting.</p>
<h2>What happened</h2>
<p>The China market collapsed. Chinese arrivals fell from roughly 6.73 million in 2024 to about 4.47 million in 2025 — down around 34% — driven by safety concerns linked to scam-network reporting, a stronger baht, and increased competition from alternative destinations.</p>
<p>Malaysia overtook China as Thailand's largest source market for the first time in years. India became the fastest-growing, rising from 2.13 million to 2.49 million and taking third place.</p>
<p>2026 has not yet reversed it. Between 1 January and 4 July, Thailand welcomed 16.21 million visitors — down 3.11% year-on-year. The Tourism Authority has revised its full-year forecast to 30–34 million, from an earlier estimate of 35.5 million. Industry operators cut their Chinese forecast from 9 million to 7 million, and some estimates now sit closer to 5 million.</p>
<div class="sqcc-pull">The demand base did not shrink so much as change nationality. That matters more for which units let than for whether they let at all.</div>
<h2>Why the property market is not mirroring it</h2>
<p>Two structural things are pulling the other way.</p>
<p><strong>Supply is contracting sharply.</strong> After roughly 25,000 new condominium units across two years, Colliers forecasts new supply moderating to 6,000–8,000 units in 2026. A market that adds a third of what it recently added is a materially different market, regardless of arrivals.</p>
<p><strong>Demand is measurably rental-led.</strong> Analysis of 54,628 property enquiries over six months, presented at the Phuket Property Exchange in June 2026, found that 71% of all Phuket property demand is to rent — 39,042 rental enquiries against 15,586 for purchase, a ratio of about 2.5 to 1. Median monthly rental budget was THB 35,000.</p>
<p>For an owner, that is the number that matters. A market where seven in ten enquiries are tenants is a market with a functioning rental base underneath the tourism headline.</p>
<h2>The infrastructure argument is real</h2>
<p>Phuket International Airport handled roughly 17.4 million passengers in 2025 and is operating around 39% above its designed capacity. Phase II expansion is underway, and a separate Andaman International Airport has been proposed.</p>
<p>Forty-one new hotel projects and over 8,000 keys are in the pipeline, concentrated in integrated destinations such as Bangtao and Cherngtalay. Zoning reform is reshaping those areas into more structured urban clusters. Enforcement against unlicensed accommodation is tightening, which redistributes demand toward licensed, professionally operated stock.</p>
<p>That last point is easy to miss and commercially significant: a crackdown on unlicensed rentals is bad news for informal operators and good news for owners in properly licensed, hotel-managed buildings.</p>
<h2>How we would read it</h2>
<ul>
<li><strong>Do not underwrite on tourism growth.</strong> Underwrite on occupancy in your specific building, with a documented history.</li>
<li><strong>Diversification is the defence.</strong> Phuket's visitor mix now spans Europe, India, Russia, Malaysia and China. A property dependent on any single nationality is carrying concentration risk the island as a whole is not.</li>
<li><strong>Supply contraction is the strongest near-term signal.</strong> Falling new supply into a rental-led demand base supports existing stock more reliably than an arrivals forecast does.</li>
<li><strong>Licensing is now a value factor.</strong> Ask whether the building operates under a hotel licence. Enforcement is moving in one direction.</li>
</ul>
<p>Phuket in 2026 is not a boom. It is a market with softer top-line tourism, materially tighter supply, and a rental base that is broader than it was. That is a more durable setup than the one it replaced — just less exciting to put on a flyer.</p>
HTML
				,
				'sources' => array(
					'Thailand Ministry of Tourism & Sports (2025 arrivals 32.9m, −7.23%; revenue ~THB 1.53 trillion, −4.7%; 1 Jan–4 Jul 2026 arrivals 16.21m, −3.11%).',
					'Tourism Authority of Thailand, revised 2026 forecast of 30–34 million arrivals.',
					'Association of Thai Travel Agents, June 2026 (Chinese arrivals forecast cut from 9m to 7m).',
					'Asia Property Awards / Colliers Thailand, April 2026 (Phuket arrivals 10.47m, −5.38%; revenue THB 545.87bn, −4.49%; new condo supply forecast 6,000–8,000 units in 2026).',
					'C9 Hotelworks Phuket Hotel & Tourism Market Update 2026 (airport 17.4m passengers, 39% above capacity; 41 hotel projects, 8,000+ keys; unlicensed accommodation enforcement).',
					'Phuket Property Exchange, 11 June 2026 (54,628 enquiries; 71% rental demand; median THB 35,000 monthly rental budget).',
				),
			),

			array(
				'id' => 'phuket-branded',
				'cat' => 'Market Reports', 'mkt' => 'Thailand',
				'title' => 'Phuket is now the largest branded residence market in Asia.',
				'stand' => '3,465 units, and a measurable price premium of around 28% for condominiums. What the brand is actually buying you, and when it is worth paying for.',
				'date' => '2026-06-05', 'read' => '5 min',
				'body' => <<<'HTML'
<p>According to C9 Hotelworks' Asia Branded Residences Market Review 2026, Phuket holds 3,465 branded residence units — making it the largest resort branded-residence market in Asia by unit count. Not among the largest. The largest.</p>
<p>Asia's branded residences sector reached a total market value of USD 40 billion in 2026, up 30.3% from USD 30.7 billion in 2025.</p>
<h2>What the premium actually is</h2>
<p>C9's Thailand Hotel Investment Guide 2026 puts branded condominiums in Phuket at roughly 28% above comparable non-branded units. Branded villas can reach approximately twice the price of non-branded equivalents.</p>
<p>That is a substantial figure to justify, so it is worth being precise about what it buys.</p>
<h2>What you are paying for</h2>
<ul>
<li><strong>An operator, not just a logo.</strong> In a genuine branded residence the brand operates the building — housekeeping, front desk, distribution, standards. For an absentee owner in a rental market, that operational layer is most of the value.</li>
<li><strong>Distribution.</strong> A recognised brand brings booking channels, loyalty members and corporate accounts. In a market with 40,600 units for sale across 343 active developments, being findable is not a small advantage.</li>
<li><strong>Resale legibility.</strong> A future buyer, likely also overseas, can price a known brand faster than an unknown developer.</li>
<li><strong>Consistency of standard.</strong> The brand has more to lose than the developer does if the building is poorly maintained in year seven.</li>
</ul>
<div class="sqcc-pull">The brand is worth paying for when it operates the building. It is worth considerably less when it only licenses its name to the signage.</div>
<h2>When it is not worth it</h2>
<p>The report notes growth in standalone branded residences — projects carrying a brand name but built independently of a hotel. Structurally, these are a different product, and the distinction is easy to miss when you are looking at a render.</p>
<p>Three questions separate the two:</p>
<ul>
<li><strong>Does the brand operate the property, or license the name?</strong> Ask for the management agreement, not the marketing deck.</li>
<li><strong>What does the brand cost you annually?</strong> Licensing and management fees are deducted from your rental income. A 28% price premium plus a management fee needs to produce more than a 28% revenue premium to justify itself.</li>
<li><strong>What happens if the agreement ends?</strong> Brand agreements have terms. A building that loses its brand loses part of what you paid for.</li>
</ul>
<h2>The market context</h2>
<p>Phuket's residential supply is roughly 83% condominiums and 17% landed homes — a direct consequence of condominiums being the only property type foreigners can own outright under the Condominium Act.</p>
<p>Median condominium pricing sits near THB 144,000 per square metre. Non-branded primary stock averages around THB 139,000 per square metre against roughly THB 100,000 in the secondary market, reflecting newer layouts, standards and amenities.</p>
<p>The sale-to-asking ratio runs at approximately 93–97%, meaning most transactions close 3–7% below the initial asking price. That is a selective market with meaningful supply, not a seller's market — and it is worth remembering before accepting any headline price as fixed.</p>
<h2>The practical read</h2>
<p>Branded works in Phuket because the island's demand base is international and rental-led, and because the operator does work that an overseas owner cannot do remotely. It is not a decoration; it is an operating decision.</p>
<p>Pay the premium where the brand runs the building and can show you occupancy history. Be considerably more sceptical where it appears only on the entrance.</p>
HTML
				,
				'sources' => array(
					'C9 Hotelworks, Asia Branded Residences Market Review 2026 (Phuket 3,465 branded units, largest in Asia by count; sector value USD 40bn, +30.3% year-on-year; growth in standalone branded residences).',
					'C9 Hotelworks, Thailand Hotel Investment Guide 2026 (branded condominium premium ~28%; branded villas up to double non-branded pricing).',
					'C9 Hotelworks market data via Bamboo Routes and Varsovia Estate analysis (median THB 144,000 per sq m; primary ~THB 139,000 vs secondary ~THB 100,000; ~40,600 units across 343 developments; 83% condominium share; 93–97% sale-to-asking ratio).',
				),
			),

			array(
				'id' => 'escrow-dubai',
				'cat' => 'Regulation & Visas', 'mkt' => 'UAE',
				'title' => "Dubai's escrow system: what it protects, and what it does not.",
				'stand' => 'Your off-plan deposit sits in a supervised account and is released against verified construction. That is a genuine protection — and it is not the same as a guarantee that your building finishes on time.',
				'date' => '2026-05-29', 'read' => '5 min',
				'body' => <<<'HTML'
<p>Escrow is the reason Dubai's off-plan market is credible, and it is the single strongest answer to the obvious objection: why would you pay for something that does not exist yet?</p>
<p>It is also routinely oversold. Understanding the boundary is worth doing before you transfer money rather than after.</p>
<h2>How it works</h2>
<p>When a developer registers an off-plan project, it must open a project-specific escrow account supervised by the Dubai Land Department. Buyer payments go into that account rather than to the developer directly. Funds are released in tranches against verified construction progress, confirmed by appointed engineers.</p>
<p>Your purchase is separately recorded through Oqood, the interim registration system, which places your interest on the record before the title deed exists.</p>
<p>The structural intent is straightforward: money paid for Building A cannot be used to fund Building B, and a developer cannot draw the full purchase price before pouring a foundation.</p>
<h2>What it genuinely protects against</h2>
<ul>
<li><strong>Diversion of funds between projects</strong> — the failure mode that damaged Dubai in 2008 and 2009.</li>
<li><strong>Payment far ahead of construction.</strong> Releases are tied to verified progress, so your money moves at roughly the pace the building does.</li>
<li><strong>Unrecorded ownership.</strong> Oqood registration means your interest exists on the record from early in the process.</li>
<li><strong>Developer insolvency, partially.</strong> Funds remaining in escrow are ring-fenced for that project rather than falling into a general creditor pool.</li>
</ul>
<div class="sqcc-pull">Escrow governs where your money sits. It does not govern when your building finishes.</div>
<h2>What it does not protect against</h2>
<p><strong>Delay.</strong> This is the important one. Escrow says nothing about the completion date. Only 41.3% of units scheduled for delivery in the first half of 2026 actually completed. Escrow performed exactly as designed throughout — it is simply not a schedule guarantee.</p>
<p><strong>Market movement.</strong> If values in your community fall between purchase and handover, escrow does not address that. You bought at a price.</p>
<p><strong>Specification changes.</strong> Contracts commonly permit variation within defined tolerances. Read the tolerance, particularly on unit area.</p>
<p><strong>Your yield assumptions.</strong> Escrow protects the capital while it is being built. It has no view on what the unit rents for afterwards.</p>
<h2>What to actually verify</h2>
<ul>
<li><strong>Confirm the project has a registered escrow account,</strong> and that your payments are going into it — not into a developer's general account. Verify through the DLD.</li>
<li><strong>Check the project's RERA registration and Trakheesi permit</strong> before paying anything.</li>
<li><strong>Get the Oqood registration</strong> after your purchase agreement is signed, and keep it.</li>
<li><strong>Read the delay provisions</strong> in the sale and purchase agreement — what compensation, if any, applies, and at what point you can withdraw.</li>
<li><strong>Understand the resale threshold</strong> — the percentage of the price you must pay before you can sell on. It varies by developer and project.</li>
</ul>
<h2>The balanced view</h2>
<p>Dubai's escrow framework is among the better off-plan protections in any emerging property market, and it is a legitimate reason to be comfortable buying here rather than in jurisdictions without it.</p>
<p>It protects the money. It does not protect the timeline, the price, or the assumption that your building will complete into a strong rental market. Those risks remain yours, and they are the ones worth spending time on — because escrow has already handled the one it was designed for.</p>
HTML
				,
				'sources' => array(
					'Dubai Land Department, project escrow account framework and Oqood interim registration system.',
					'Real Estate Regulatory Agency (RERA) project registration and Trakheesi permit requirements.',
					'Cavendish Maxwell, H1 2026 (41.3% of scheduled deliveries completed).',
					'Developer sale and purchase agreement terms, which vary by project — the resale threshold and delay provisions must be confirmed per contract.',
				),
			),

			array(
				'id' => 'phuket-vs-dubai',
				'cat' => 'Investor Analysis', 'mkt' => 'Both',
				'title' => 'Phuket or Dubai: two markets doing two different jobs.',
				'stand' => 'They are not competitors and they are not substitutes. One is an operating hospitality asset, the other is a residential investment with a residency attached. Choosing between them starts with which job you need done.',
				'date' => '2026-05-22', 'read' => '7 min',
				'body' => <<<'HTML'
<p>Investors weighing both markets usually frame it as a yield comparison. That is the least useful lens available, because the two assets are structurally different things that happen to both be called property.</p>
<h2>Side by side</h2>
<table class="sqcc-data-table">
<tr><th></th><th>Dubai / UAE</th><th>Phuket, Thailand</th></tr>
<tr><td>Ownership</td><td>Freehold in designated zones, all nationalities, no quota</td><td>Freehold condominiums within a 49% per-building quota; villas on 30-year registered leasehold</td></tr>
<tr><td>Typical entry</td><td class="num">AED 600k+ (~USD 165k)</td><td class="num">USD 150k+</td></tr>
<tr><td>Income model</td><td>Long-let to a resident tenant, or self-managed short-let</td><td>Hotel-managed rental pool or fixed-return programme</td></tr>
<tr><td>Gross yield</td><td class="num">~7.15% apartments</td><td class="num">6–9% net, hotel-managed*</td></tr>
<tr><td>Currency</td><td>AED, pegged to USD since 1997</td><td>THB, floating; strengthened materially in 2025</td></tr>
<tr><td>Residency route</td><td>10-year Golden Visa from AED 2m certified value</td><td>LTR, Privilege and retirement visas; not tied to property value</td></tr>
<tr><td>Occupancy driver</td><td>Population growth and inbound migration</td><td>Tourism arrivals and rental demand</td></tr>
<tr><td>Main risk</td><td>Localised oversupply in high-delivery districts</td><td>Tourism concentration and quota / lease structure</td></tr>
</table>
<p style="font-size:14px;opacity:.75">*Hotel-managed net yield figures are developer-reported and vary by programme and building. Treat them as projections requiring verification, not as market averages.</p>
<h2>What Dubai is genuinely better at</h2>
<p><strong>Legal simplicity.</strong> Freehold, in your name, no quota, no lease term, no structure. For a first international purchase that is worth a great deal.</p>
<p><strong>Residency.</strong> The property directly produces a ten-year renewable visa for you and your family at AED 2 million of certified value. Thailand's long-stay routes exist but are not a function of property value.</p>
<p><strong>Currency stability.</strong> The dirham has been pegged to the dollar since 1997. A dollar-based investor carries effectively no local currency risk. The baht floats, and its strength through 2025 was one of the factors that suppressed Thai tourism.</p>
<p><strong>Liquidity.</strong> A deeper, more institutional resale market with more buyers at any given moment.</p>
<h2>What Phuket is genuinely better at</h2>
<p><strong>Operational passivity.</strong> A hotel-managed unit requires nothing from you. Bookings, housekeeping, maintenance and distribution are handled, and you receive net distributions. A Dubai long-let still needs a manager, a tenant and a renewal conversation.</p>
<p><strong>Entry price for a lifestyle asset.</strong> USD 150,000 buys a furnished, income-producing unit in an established resort destination. The equivalent lifestyle exposure in Dubai costs considerably more.</p>
<p><strong>Personal use built in.</strong> Owner-stay allowances are structured into most managed programmes. Dubai's model gives you a tenant, which is the opposite of a holiday home.</p>
<p><strong>Supply direction.</strong> New Phuket condominium supply is forecast to fall to 6,000–8,000 units in 2026 from roughly 25,000 across the prior two years. Dubai is moving the other way, with 24,800 completions in the first half of 2026 alone.</p>
<div class="sqcc-pull">Dubai gives you a tenant and a visa. Phuket gives you an operator and a holiday. They are answers to different questions.</div>
<h2>Where the honest risks sit</h2>
<p><strong>Dubai:</strong> localised oversupply. City-wide values are stable, but delivery is concentrated in JVC, JVT, Dubai South, MBR City, Business Bay and Dubailand. Buy in one of those districts without checking the surrounding pipeline and your first two years of rental performance is not in your control.</p>
<p><strong>Phuket:</strong> two things. Tourism concentration — arrivals fell 5.38% in 2025 and China has not returned to prior levels. And structure — the 49% quota can be exhausted in a specific building, and villa leasehold is enforceable for 30 years regardless of what the marketing describes.</p>
<h2>The framing that actually helps</h2>
<p>Ask what you want the money to do:</p>
<ul>
<li><strong>Residency for the family</strong> → Dubai, structured at AED 2 million of certified value.</li>
<li><strong>Passive income with no management burden</strong> → Phuket, in a licensed hotel-managed building with documented occupancy.</li>
<li><strong>Capital growth over ten years</strong> → Dubai, in a supply-constrained segment, most likely a villa or townhouse.</li>
<li><strong>Somewhere to spend February that pays for itself</strong> → Phuket, with owner-stay nights written into the agreement.</li>
<li><strong>All of the above</strong> → both, in that order, and not in the same year.</li>
</ul>
<p>The one framing to avoid is treating a Phuket net yield and a Dubai gross yield as comparable numbers. They are calculated differently, they carry different costs, and lining them up in a spreadsheet produces a conclusion that is arithmetically confident and practically wrong.</p>
HTML
				,
				'sources' => array(
					'Engel & Völkers, Dubai rental yield data, April 2026 (apartments 7.15%).',
					'Condominium Act B.E. 2522 (49% quota) and Thai Land Code provisions on registered leasehold (30-year enforceable term).',
					'Colliers Thailand via Asia Property Awards, April 2026 (Phuket new condo supply forecast 6,000–8,000 units in 2026).',
					'Cavendish Maxwell, H1 2026 (24,800 Dubai completions); Cushman & Wakefield Core Q1 2026 (delivery concentration by district).',
					'Dubai Land Department and ICP, Golden Visa AED 2 million certified-value threshold.',
					'Thailand Ministry of Tourism & Sports, 2025 and 2026 year-to-date arrivals.',
				),
				'disclosure' => 'SQCC Properties transacts in both markets discussed and is the exclusive UAE and GCC representative for Phuket 9 Real Estate Development.',
			),
		);
	}

	/** The 3 draft press releases from SQCC Insights Page.html's PRESS array — seeded as drafts pending sign-off, per CONTENT-CHECKLIST.md. */
	private static function press_releases() {
		return array(
			array(
				'id' => 'pr-roadshow-15',
				'date' => '2026-07-28',
				'title' => 'SQCC Properties completes fifteenth international investor roadshow',
				'summary' => "The Dubai brokerage's market activation programme has now reached fifteen cities across five regions, generating more than 1,500 qualified investor interactions.",
				'body' => <<<'HTML'
<p><strong>DUBAI, UAE — 28 July 2026</strong> — SQCC Properties L.L.C has completed the fifteenth event in its international investor roadshow programme, extending a market activation platform that has now reached fifteen cities across India, the United Arab Emirates, the United Kingdom, the United States and Africa.</p>
<p>The programme delivers invitation-only investor events on behalf of real estate developers seeking entry into markets where they hold no existing relationships. Each event is designed for approximately one hundred curated guests, with the programme generating more than 1,500 qualified investor interactions to date and contributing to over USD 150 million in investment deals.</p>
<p>Cities activated include Mumbai, Goa, Navi Mumbai and Kochi in India; Dubai and Abu Dhabi in the UAE; London; Miami, Palm Beach and Chicago in the United States; and Johannesburg, Cape Town and Ethiopia in Africa. Venues have included Shang Palace in Dubai, the Hilton Royal Rose in Abu Dhabi and the India Club.</p>
<p>"Advertising buys attention from strangers," said Dr. Sunil V. Manjarekar, Chairman of SQCC Properties. "A curated room borrows trust from someone the guest already knows. That distinction is the entire model, and it is why developers come to us for markets they cannot open alone."</p>
<p>The programme operates a four-stage methodology covering market intelligence, high-net-worth investor access, event delivery and structured pipeline handover to the developer's sales team.</p>
HTML
				,
			),
			array(
				'id' => 'pr-phuket9',
				'date' => '2026-06-30',
				'title' => 'SQCC Properties confirms exclusive UAE and GCC representation for Phuket 9',
				'summary' => "The brokerage will represent the Thai developer's five active Phuket projects across the Gulf, spanning apartments from USD 153,000 to seaview villas above USD 1.1 million.",
				'body' => <<<'HTML'
<p><strong>DUBAI, UAE — 30 June 2026</strong> — SQCC Properties L.L.C has confirmed its role as exclusive representative for Phuket 9 Real Estate Development across the United Arab Emirates and the wider GCC.</p>
<p>Phuket 9 has operated on the island of Phuket since 2004, growing from a small developer into one of its largest construction and property management groups, with sixteen completed projects and more than 1,500 employees. The company operates a full-cycle model, selecting land, developing and constructing projects, and then managing the completed buildings through its own hotel management group. Hotels under its management averaged 92% annual occupancy across 2023 and 2024.</p>
<p>Five projects are currently available to GCC investors: Rawayana Beachfront Village at Rawai, Phenomenon at Kata Beach, Wekata 3 and Wekaron in the Kata and Karon districts, and Hightone, an eleven-villa seaview development above Karon. Unit pricing ranges from approximately USD 153,000 for a studio to above USD 1.1 million for a five-bedroom villa.</p>
<p>"Investors in this region understand hospitality assets," said Dr. Sunil V. Manjarekar, Chairman of SQCC Properties and Global Sales and Marketing Director of Phuket 9. "What they have not always had is a route into Thailand with someone accountable to them in their own time zone. That is what this arrangement provides."</p>
<p>Phuket 9 holds Best Developer (Phuket) at the PropertyGuru Thailand Property Awards 2023 and three category wins at the Asia Property Awards 2023.</p>
HTML
				,
			),
			array(
				'id' => 'pr-uae-access',
				'date' => '2026-05-14',
				'title' => 'SQCC Properties expands UAE portfolio access across four developers',
				'summary' => 'The brokerage now transacts across Samana, Sobha Realty, DAMAC Properties and BNW Developments, covering entry-level apartments through to branded residences.',
				'body' => <<<'HTML'
<p><strong>DUBAI, UAE — 14 May 2026</strong> — SQCC Properties L.L.C has expanded its UAE transaction capability to span four developers: Samana Developers, Sobha Realty, DAMAC Properties and BNW Developments.</p>
<p>The four portfolios were selected to cover distinct investor objectives rather than to maximise inventory volume. Samana provides low monthly-entry payment structures and yield-focused stock; Sobha Realty offers in-house construction and long-hold quality; DAMAC brings branded residences and established master communities; and BNW Developments offers early-stage branded residence pricing across Dubai and Ras Al Khaimah.</p>
<p>"Most brokers sell whatever pays best that quarter," said Dr. Sunil V. Manjarekar, Chairman of SQCC Properties. "We start from the opposite end — what is the money actually meant to do. Four portfolios with genuinely different characteristics let us answer that honestly, including when the answer is none of them."</p>
<p>SQCC Properties is licensed by the Department of Economy &amp; Tourism in Dubai and operates from Barsha Heights.</p>
HTML
				,
			),
		);
	}
}
