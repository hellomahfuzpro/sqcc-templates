<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Image sideloading into the Media Library.
 *
 * Two sources:
 *  - "bundled": real Wekata3 photography, downloaded from the client's
 *    Google Drive during this build and shipped inside the plugin at
 *    assets/images/phuket9/wekata3/ — no network call needed on the
 *    client's server, so this always works offline.
 *  - "stock": free-licensed Unsplash photography for every project/page
 *    that has no client-supplied imagery yet (Rawayana, Phenomenon,
 *    Wekaron, Hightone, and the UAE/Roadshows/Home pages). Downloaded at
 *    seed time (skill gotcha #8); falls back to a labelled gradient
 *    placeholder (see SQCC_Widget_Base::render_media) if the download
 *    fails, so a blocked outbound connection never breaks the page —
 *    it just leaves an obviously-labelled slot for the client to fill.
 *    Every stock slot is listed in CONTENT-CHECKLIST.md for replacement
 *    with real photography.
 */
class SQCC_Templates_Images {

	const CACHE_OPTION = 'sqcc_templates_image_cache';

	/** slug => relative path under assets/images/ */
	private static function bundled_map() {
		return array(
			'wekata3-general-plan' => 'phuket9/wekata3/general-plan.jpeg',
			'wekata3-interior-1'   => 'phuket9/wekata3/interior-2.jpeg',
			'wekata3-interior-2'   => 'phuket9/wekata3/interior-3.jpeg',
			'wekata3-interior-3'   => 'phuket9/wekata3/interior-4.jpeg',
			'wekata3-interior-4'   => 'phuket9/wekata3/interior-5.jpeg',
			'wekata3-interior-5'   => 'phuket9/wekata3/interior-6.jpeg',
			'wekata3-exterior'     => 'phuket9/wekata3/exterior-13.jpg',
		);
	}

	/**
	 * Free-licensed Unsplash photography, verified at build time to
	 * return 200. Curated per project/theme; swap any slug out here to
	 * change what a placeholder slot shows.
	 */
	private static function stock_map() {
		return array(
			'phuket-beachfront-village' => 'https://images.unsplash.com/photo-1571003123894-1f0594d2b5d9?w=1400&q=80', // beachfront resort villas
			'phuket-condo-pool'         => 'https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=1400&q=80', // condo pool deck
			'phuket-seaview-condo'      => 'https://images.unsplash.com/photo-1540541338287-41700207dee6?w=1400&q=80', // seaview balcony
			'phuket-hillside-villa'     => 'https://images.unsplash.com/photo-1544984243-ec57ea16fe25?w=1400&q=80', // hillside pool villa
			'dubai-skyline'             => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c?w=1600&q=80',
			'dubai-interior'            => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1400&q=80',
			'dubai-tower'               => 'https://images.unsplash.com/photo-1546412414-e1885259563a?w=1400&q=80',
			'roadshow-venue'            => 'https://images.unsplash.com/photo-1511578314322-379afb476865?w=1400&q=80', // event / audience
			'leadership-portrait'       => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?w=800&q=80', // [verify] placeholder — replace with Dr. Manjarekar's real headshot
		);
	}

	/** Get (or sideload + cache) an attachment ID for a bundled image slug. Returns 0 on failure. */
	public static function bundled( $slug ) {
		$map = self::bundled_map();
		if ( ! isset( $map[ $slug ] ) ) {
			return 0;
		}
		return self::cached( 'bundled:' . $slug, function () use ( $map, $slug ) {
			$path = SQCC_TEMPLATES_PATH . 'assets/images/' . $map[ $slug ];
			if ( ! file_exists( $path ) ) {
				return 0;
			}
			return self::insert_local_file( $path, $slug );
		} );
	}

	/** Get (or sideload + cache) an attachment ID for a stock image slug. Returns 0 on failure. */
	public static function stock( $slug ) {
		$map = self::stock_map();
		if ( ! isset( $map[ $slug ] ) ) {
			return 0;
		}
		return self::cached( 'stock:' . $slug, function () use ( $map, $slug ) {
			return self::sideload_url( $map[ $slug ], $slug );
		} );
	}

	/**
	 * Resolves a "_sqcc_gallery_source" meta value ("drive", "stock:<slug>")
	 * into an array of attachment IDs. Used by the seeder after project
	 * posts are created (images are attached in a second pass so the
	 * uploads directory / DB is fully ready).
	 */
	public static function resolve_gallery( $source ) {
		if ( 'drive' === $source ) {
			$ids = array();
			foreach ( array_keys( self::bundled_map() ) as $slug ) {
				$id = self::bundled( $slug );
				if ( $id ) {
					$ids[] = $id;
				}
			}
			return $ids;
		}
		if ( 0 === strpos( $source, 'stock:' ) ) {
			$id = self::stock( substr( $source, 6 ) );
			return $id ? array( $id ) : array();
		}
		return array();
	}

	private static function cached( $key, $callback ) {
		$cache = get_option( self::CACHE_OPTION, array() );
		if ( ! empty( $cache[ $key ] ) && get_post( $cache[ $key ] ) ) {
			return (int) $cache[ $key ];
		}
		$id = call_user_func( $callback );
		if ( $id ) {
			$cache[ $key ] = $id;
			update_option( self::CACHE_OPTION, $cache, false );
		}
		return (int) $id;
	}

	private static function require_media_includes() {
		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';
	}

	/** Copy a plugin-bundled local file into the uploads directory as a real attachment. */
	private static function insert_local_file( $path, $title ) {
		self::require_media_includes();
		$filename = wp_unique_filename( wp_upload_dir()['path'], basename( $path ) );
		$bits     = wp_upload_bits( $filename, null, file_get_contents( $path ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
		if ( ! empty( $bits['error'] ) ) {
			return 0;
		}
		return self::insert_attachment_from_bits( $bits, $title );
	}

	/** Download a remote URL and sideload it. Returns 0 (not a fatal error) on any failure. */
	private static function sideload_url( $url, $title ) {
		self::require_media_includes();
		$tmp = download_url( $url );
		if ( is_wp_error( $tmp ) ) {
			return 0;
		}
		$file_array = array(
			'name'     => sanitize_title( $title ) . '.jpg',
			'tmp_name' => $tmp,
		);
		$id = media_handle_sideload( $file_array, 0, $title );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp ); // phpcs:ignore WordPress.PHP.NoSilencedErrors, WordPress.WP.AlternativeFunctions
			return 0;
		}
		return (int) $id;
	}

	private static function insert_attachment_from_bits( $bits, $title ) {
		$filetype   = wp_check_filetype( $bits['file'], null );
		$attachment = array(
			'post_mime_type' => $filetype['type'],
			'post_title'     => $title,
			'post_content'   => '',
			'post_status'    => 'inherit',
		);
		$attach_id = wp_insert_attachment( $attachment, $bits['file'] );
		if ( is_wp_error( $attach_id ) || ! $attach_id ) {
			return 0;
		}
		$attach_data = wp_generate_attachment_metadata( $attach_id, $bits['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		return (int) $attach_id;
	}
}
