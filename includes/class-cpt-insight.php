<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * "Insight" post type + "Insight Category" taxonomy — the Insights tab's
 * real content store. Replaces the SQCC Insights Page.html mockup's
 * hardcoded ARTICLES/PRESS JS arrays with ordinary WP posts, so the
 * client's own "working newsroom, not a blog nobody updates" cadence
 * (docx Part 4 §10) gets native dateModified/RSS/taxonomy filtering
 * instead of a static array nobody but a developer can touch.
 *
 * Categories match docx Part 4 §03 exactly.
 *
 * Meta keys (plain values / small arrays via update_post_meta):
 *   _sqcc_standfirst    string   25–40 word summary
 *   _sqcc_byline_name    string
 *   _sqcc_byline_role    string
 *   _sqcc_reading_time   string   e.g. "6 min"
 *   _sqcc_market         string   'UAE' | 'Thailand' | 'Both'
 *   _sqcc_featured       bool     manually pinned featured-slot flag
 *   _sqcc_keynums        array    [ [ 'value' => '34,850', 'label' => '...' ], ... ]
 *   _sqcc_sources        array    list of source strings
 *   _sqcc_disclosure     string   optional developer-relationship disclosure line
 *   _sqcc_is_press       bool     true = renders in the Press & Announcements list
 *                                 instead of the Analysis & News grid
 */
class SQCC_Templates_CPT_Insight {

	const POST_TYPE = 'sqcc_insight';
	const TAXONOMY  = 'insight_category';

	public static function register() {
		register_post_type(
			self::POST_TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Insights', 'sqcc-templates' ),
					'singular_name' => __( 'Insight', 'sqcc-templates' ),
					'add_new_item'  => __( 'Add Insight', 'sqcc-templates' ),
					'edit_item'     => __( 'Edit Insight', 'sqcc-templates' ),
				),
				'public'       => true,
				'show_in_menu' => true,
				'menu_icon'    => 'dashicons-analytics',
				'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt', 'author', 'revisions' ),
				'has_archive'  => 'insights',
				'rewrite'      => array( 'slug' => 'insights' ),
				'show_in_rest' => true,
			)
		);

		register_taxonomy(
			self::TAXONOMY,
			self::POST_TYPE,
			array(
				'labels'       => array(
					'name'          => __( 'Insight Categories', 'sqcc-templates' ),
					'singular_name' => __( 'Insight Category', 'sqcc-templates' ),
				),
				'public'       => true,
				'hierarchical' => false,
				'show_in_rest' => true,
				'rewrite'      => array( 'slug' => 'insights/category' ),
			)
		);
	}

	/** The six categories from docx Part 4 §03, with slugs used by seed data + the filter chips. */
	public static function default_categories() {
		return array(
			'market-reports'     => __( 'Market Reports', 'sqcc-templates' ),
			'regulation-visas'   => __( 'Regulation & Visas', 'sqcc-templates' ),
			'developer-news'     => __( 'Developer News', 'sqcc-templates' ),
			'investor-guides'    => __( 'Investor Guides', 'sqcc-templates' ),
			'press-releases'     => __( 'Press Releases', 'sqcc-templates' ),
			'roadshows-events'   => __( 'Roadshows & Events', 'sqcc-templates' ),
		);
	}
}
add_action( 'init', array( 'SQCC_Templates_CPT_Insight', 'register' ) );
