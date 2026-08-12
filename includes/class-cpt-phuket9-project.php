<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Phuket 9 Project" post type — one post per project (Rawayana Beachfront
 * Village, Phenomenon, Wekata 3, Wekaron, Hightone). Structured data, not
 * copy: unit pricing, payment terms, fees and rental-programme details
 * reconciled against the client's Drive PDFs (sale-conditions sheets +
 * Wekata3's live per-unit price list, dated 01/08/2026) rather than the
 * generic figures in SQCC Website Content.docx / phuket9.png.
 *
 * A future price update is a post edit, not a code change — see
 * class-pricing-table.php, which renders whichever project post it's
 * pointed at.
 *
 * Meta keys (plain PHP arrays via update_post_meta — internal rendering
 * only, no REST exposure needed):
 *   _sqcc_card_label      string   e.g. "The flagship"
 *   _sqcc_area            string   e.g. "Rawai Beach"
 *   _sqcc_headline        string
 *   _sqcc_body            string (may contain basic HTML)
 *   _sqcc_features         string  the bullet-dot feature line, e.g.
 *                           "258 apartments · 4 common pools · ..."
 *   _sqcc_buildings        array   [ [ 'name' => 'South buildings',
 *                                     'features' => '...',
 *                                     'units' => [ [ 'type','area','thb','usd','aed','inr','note' ], ... ] ], ... ]
 *   _sqcc_payment_terms    array   [ [ 'label' => 'Reservation', 'amount' => '100,000 THB' ], ... ]
 *   _sqcc_fees             array   [ 'registration' => '...', 'sinking_fund' => '...',
 *                                    'electricity_meter' => '...', 'water_meter' => '...',
 *                                    'common_area_fee' => '...', 'freehold_premium' => '...' ]
 *   _sqcc_rental_program   array   [ 'type' => 'Rental Pool' | 'After-Sales Property Management',
 *                                    'split' => '60/40 gross (owner receives 40%)' or '',
 *                                    'notes' => '...' ]
 *   _sqcc_gallery_ids      array   attachment IDs
 *   _sqcc_data_note        string  reconciliation note shown nowhere on the
 *                           front end — internal record of what changed
 *                           vs. the docx/phuket9.png draft and why.
 */
class SQCC_Templates_CPT_Phuket9_Project {

	const POST_TYPE = 'sqcc_phuket9_project';

	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Phuket 9 Projects', 'sqcc-templates' ),
					'singular_name' => __( 'Phuket 9 Project', 'sqcc-templates' ),
					'add_new_item'  => __( 'Add Project', 'sqcc-templates' ),
					'edit_item'     => __( 'Edit Project', 'sqcc-templates' ),
				),
				'public'       => false,
				'show_ui'      => true,
				'show_in_menu' => true,
				'menu_icon'    => 'dashicons-palmtree',
				'supports'     => array( 'title', 'thumbnail' ),
				'has_archive'  => false,
			)
		);
	}
}
add_action( 'init', array( 'SQCC_Templates_CPT_Phuket9_Project', 'register' ) );
