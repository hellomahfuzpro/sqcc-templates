<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the 5 page designs as Elementor saved templates (so they show
 * up under Templates → Saved Templates / "Add Template" inside the editor,
 * per the client's "select a template and publish" ask) and provides the
 * one-click "generate a real page from this template" action the admin
 * screen (class-admin-templates.php) uses.
 *
 * A saved Elementor template and a seeded page are the same underlying
 * data shape (`_elementor_data` JSON on a post) — skill gotcha #2 (build
 * Containers, set `_wp_page_template = elementor_header_footer` so the
 * theme's real header/footer keep rendering around the full-width
 * Elementor content). This class is the one place that shape is produced,
 * reused for both the library entry and the generated page.
 */
class SQCC_Templates_Templates {

	const SEED_META = '_sqcc_template_seed_key';

	/**
	 * Every page_slug below is prefixed "draft-" on purpose: generating a
	 * page must never silently collide with (and overwrite) a real page
	 * that already lives at the final URL — e.g. an existing /services or
	 * /phuket-9 on the live site. Rename the slug to its real, final form
	 * from Pages → Quick Edit once a draft has been reviewed and is ready
	 * to go live; regenerating afterwards will not touch that renamed
	 * page, since generate_page() only matches on the slug listed here.
	 */
	public static function registry() {
		return array(
			'investment' => array(
				'title'      => __( 'SQCC — Investment (UAE)', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_investment',
				'file'       => 'investment.php',
				'page_title' => 'Investment',
				'page_slug'  => 'draft-uae-properties',
			),
			'phuket9' => array(
				'title'      => __( 'SQCC — Phuket 9 · Thailand', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_phuket9',
				'file'       => 'phuket9.php',
				'page_title' => 'Phuket 9 – Thailand',
				'page_slug'  => 'draft-phuket-9',
			),
			'services' => array(
				'title'      => __( 'SQCC — Services (Roadshows)', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_services',
				'file'       => 'services-roadshows.php',
				'page_title' => 'Services',
				'page_slug'  => 'draft-services',
			),
			'insights' => array(
				'title'      => __( 'SQCC — Insights', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_insights',
				'file'       => 'insights.php',
				'page_title' => 'Insights',
				'page_slug'  => 'draft-insights',
			),
			'home' => array(
				'title'      => __( 'SQCC — Home (revised)', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_home',
				'file'       => 'home.php',
				'page_title' => 'Home (revised)',
				'page_slug'  => 'draft-home',
			),
			'contact' => array(
				'title'      => __( 'SQCC — Contact', 'sqcc-templates' ),
				'builder'    => 'sqcc_templates_tree_contact',
				'file'       => 'contact.php',
				'page_title' => 'Contact',
				'page_slug'  => 'draft-contact-us',
			),
		);
	}

	private static function build_tree( $entry ) {
		$file = SQCC_TEMPLATES_PATH . 'templates-source/' . $entry['file'];
		if ( ! file_exists( $file ) ) {
			return array();
		}
		require_once $file;
		if ( ! function_exists( $entry['builder'] ) ) {
			return array();
		}
		return call_user_func( $entry['builder'] );
	}

	/** Creates (or updates, if it already exists) the Elementor Library entry for every registered page design. */
	public static function register_all() {
		if ( ! did_action( 'elementor/loaded' ) ) {
			return;
		}
		foreach ( self::registry() as $slug => $entry ) {
			self::register_one( $slug, $entry );
		}
	}

	private static function find_library_post( $slug ) {
		$q = get_posts(
			array(
				'post_type'      => 'elementor_library',
				'post_status'    => 'any',
				'meta_key'       => self::SEED_META,
				'meta_value'     => $slug,
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);
		return ! empty( $q ) ? $q[0] : 0;
	}

	private static function register_one( $slug, $entry ) {
		$tree = self::build_tree( $entry );
		if ( ! $tree ) {
			return 0;
		}
		$encoded = wp_json_encode( $tree, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
		if ( false === $encoded ) {
			// json_encode fails (returns false) on malformed UTF-8 in any string
			// in the tree — surface it instead of writing an empty/garbage
			// value that would produce a page that "generated" but is blank.
			error_log( sprintf( 'SQCC Templates: wp_json_encode failed for "%s" — %s', $slug, json_last_error_msg() ) ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			return 0;
		}
		$data = wp_slash( $encoded );

		$post_id = self::find_library_post( $slug );
		if ( $post_id ) {
			wp_update_post( array( 'ID' => $post_id, 'post_title' => $entry['title'] ) );
		} else {
			$post_id = wp_insert_post(
				array(
					'post_type'   => 'elementor_library',
					'post_title'  => $entry['title'],
					'post_status' => 'publish',
				)
			);
		}
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			return 0;
		}

		update_post_meta( $post_id, self::SEED_META, $slug );
		update_post_meta( $post_id, '_elementor_data', $data );
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'page' );
		update_post_meta( $post_id, '_elementor_version', '3.26.0' );
		wp_set_object_terms( $post_id, 'page', 'elementor_library_type' );

		return $post_id;
	}

	/** Finds an existing WP page with this exact slug, any status, regardless of how it was created. */
	private static function find_page_by_slug( $page_slug ) {
		$q = get_posts( array(
			'post_type'      => 'page',
			'name'           => $page_slug,
			'post_status'    => 'any',
			'posts_per_page' => 1,
			'fields'         => 'ids',
		) );
		return ! empty( $q ) ? (int) $q[0] : 0;
	}

	/**
	 * Creates (or, if a page with this slug already exists, UPDATES IN
	 * PLACE) a real, publishable WP page from a registered template —
	 * the admin screen's "Generate" action. Returns the page's edit URL,
	 * or a WP_Error.
	 *
	 * Updating in place (rather than always inserting a new post) matters:
	 * an earlier version of this method always created a fresh page, so a
	 * bad first generation (e.g. clicked before dependent data had
	 * finished seeding) left a permanently-broken page at the clean slug
	 * while every later "Regenerate" silently created an orphaned
	 * *-2, *-3… duplicate under a different slug that the admin screen
	 * never linked to. Same slug now always means same post.
	 */
	public static function generate_page( $slug ) {
		$registry = self::registry();
		if ( ! isset( $registry[ $slug ] ) ) {
			return new WP_Error( 'sqcc_unknown_template', __( 'Unknown template.', 'sqcc-templates' ) );
		}
		$entry      = $registry[ $slug ];
		$library_id = self::register_one( $slug, $entry ); // always re-sync from source before generating
		if ( ! $library_id ) {
			return new WP_Error( 'sqcc_build_failed', __( 'Could not build this template — check the PHP error log.', 'sqcc-templates' ) );
		}
		$data = get_post_meta( $library_id, '_elementor_data', true );

		// Guard against ever silently shipping a blank page again: if the
		// JSON is missing, empty, or decodes to nothing, fail loudly here
		// instead of writing empty postmeta onto a page that "generated"
		// successfully as far as the admin screen can tell.
		if ( empty( $data ) || '[]' === $data || null === json_decode( $data, true ) ) {
			return new WP_Error( 'sqcc_empty_data', __( 'The template built to empty content — this is a bug, not a content problem. Check the PHP error log for the template file involved.', 'sqcc-templates' ) );
		}

		$existing_id = self::find_page_by_slug( $entry['page_slug'] );

		if ( $existing_id ) {
			$page_id = $existing_id; // update in place — post_status is left untouched
			wp_update_post( array( 'ID' => $page_id, 'post_title' => $entry['page_title'] ) );
		} else {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_title'   => $entry['page_title'],
					'post_name'    => $entry['page_slug'],
					'post_status'  => 'draft', // client reviews, then publishes — matches "select template and publish" workflow
					'post_content' => '',
				)
			);
		}
		if ( is_wp_error( $page_id ) || ! $page_id ) {
			return new WP_Error( 'sqcc_page_failed', __( 'Could not create the page.', 'sqcc-templates' ) );
		}

		// $data came back from get_post_meta() already clean (WordPress's
		// update_post_meta() always wp_unslash()es its input before storing
		// — the "expected_slashed" convention — so register_one()'s own
		// wp_slash() call already cancelled out by the time it landed in
		// the DB). Passing that clean value straight into update_post_meta()
		// again here would run it through ANOTHER unwanted wp_unslash(),
		// which strips real `\"` sequences out of any HTML embedded in the
		// JSON (e.g. widget bodies with href="#anchor" or class="num")
		// and corrupts the copy — this was the actual cause of "Invalid
		// Content In File" / a null-decoding export, and could just as
		// easily have corrupted what Elementor itself reads. Must re-slash
		// before every update_post_meta() call, the same as register_one().
		update_post_meta( $page_id, '_elementor_data', wp_slash( $data ) );
		update_post_meta( $page_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $page_id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $page_id, '_elementor_version', '3.26.0' );
		update_post_meta( $page_id, '_wp_page_template', 'elementor_header_footer' ); // keeps the theme's real header/footer

		return admin_url( 'post.php?post=' . $page_id . '&action=elementor' );
	}
}

/**
 * Deliberately NOT hooked to 'elementor/loaded' — that fires on almost
 * every front-end request once Elementor is active, and register_all()
 * writes 6 posts' worth of postmeta each time it runs. Templates are
 * synced explicitly instead: once on plugin activation
 * (sqcc_templates_activate(), in sqcc-templates.php), and individually
 * whenever "Generate" is used on the SQCC Templates admin screen (see
 * class-admin-templates.php, which also exposes a manual "Resync all"
 * action for after a developer edits a templates-source/*.php file).
 */
