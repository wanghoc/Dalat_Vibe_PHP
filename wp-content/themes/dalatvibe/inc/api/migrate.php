<?php
/**
 * REST API: Migration Endpoint
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_migrate_route' );

function dalatvibe_register_migrate_route() {
	register_rest_route( 'dalatvibe/v1', '/migrate', array(
		'methods'             => 'POST',
		'callback'            => 'dalatvibe_api_migrate_data',
		'permission_callback' => '__return_true', // For local dev migration only
	) );
}

function dalatvibe_api_migrate_data( $request ) {
	$body = $request->get_json_params();

	$categories = $body['categories'] ?? array();
	$places     = $body['places'] ?? array();
	$users      = $body['users'] ?? array();
	$reviews    = $body['reviews'] ?? array();
	$favorites  = $body['favorites'] ?? array();

	// 1. Categories
	$cat_map = array(); // old_id => term_id
	foreach ( $categories as $cat ) {
		$term = term_exists( $cat['name'], 'place_category' );
		if ( ! $term ) {
			$term = wp_insert_term( $cat['name'], 'place_category' );
		}
		if ( ! is_wp_error( $term ) ) {
			$cat_map[ $cat['id'] ] = $term['term_id'];
		}
	}

	// 2. Places
	$place_map = array(); // old_id => new_post_id
	foreach ( $places as $p ) {
		// Check if exists
		$existing = get_page_by_title( $p['title'], OBJECT, 'dalat_place' );
		if ( $existing ) {
			$post_id = $existing->ID;
		} else {
			$post_id = wp_insert_post( array(
				'post_type'    => 'dalat_place',
				'post_title'   => $p['title'],
				'post_content' => $p['description'],
				'post_status'  => 'publish',
				'post_date'    => $p['createdAt'],
			) );
		}

		if ( is_wp_error( $post_id ) ) continue;

		$place_map[ $p['id'] ] = $post_id;

		// Meta
		update_post_meta( $post_id, '_place_title_vi', $p['titleVi'] );
		update_post_meta( $post_id, '_place_location', $p['location'] );
		update_post_meta( $post_id, '_place_location_vi', $p['locationVi'] );
		update_post_meta( $post_id, '_place_description_vi', $p['descriptionVi'] );
		update_post_meta( $post_id, '_place_image_url', $p['imagePath'] );
		update_post_meta( $post_id, '_place_google_maps_link', $p['googleMapsLink'] );
		update_post_meta( $post_id, '_place_opening_hours', $p['openingHours'] );
		update_post_meta( $post_id, '_place_phone', $p['phone'] );
		update_post_meta( $post_id, '_place_latitude', (float) $p['latitude'] );
		update_post_meta( $post_id, '_place_longitude', (float) $p['longitude'] );
		update_post_meta( $post_id, '_place_indoor_suitable', $p['indoorSuitable'] ? '1' : '0' );
		update_post_meta( $post_id, '_place_designer_tip', $p['designerTip'] );
		update_post_meta( $post_id, '_place_rating', (float) $p['rating'] );
		update_post_meta( $post_id, '_place_review_count', (int) $p['reviewCount'] );

		// Category
		if ( isset( $cat_map[ $p['categoryId'] ] ) ) {
			wp_set_object_terms( $post_id, (int) $cat_map[ $p['categoryId'] ], 'place_category' );
		}
	}

	// 3. Users
	$user_map = array(); // old_id => new_user_id
	foreach ( $users as $u ) {
		$existing = get_user_by( 'email', $u['email'] );
		if ( $existing ) {
			$user_id = $existing->ID;
		} else {
			$user_id = wp_insert_user( array(
				'user_login'   => $u['username'],
				'user_email'   => $u['email'],
				'user_pass'    => wp_generate_password(), // New random password
				'display_name' => $u['username'],
				'role'         => 'ADMIN' === $u['role'] ? 'administrator' : 'subscriber',
				'user_registered' => $u['createdAt'],
			) );
		}

		if ( ! is_wp_error( $user_id ) ) {
			$user_map[ $u['id'] ] = $user_id;
			if ( ! empty( $u['avatar'] ) ) {
				update_user_meta( $user_id, 'dalatvibe_avatar', $u['avatar'] );
			}
		}
	}

	// 4. Reviews
	foreach ( $reviews as $r ) {
		if ( ! isset( $user_map[ $r['userId'] ] ) || ! isset( $place_map[ $r['placeId'] ] ) ) continue;

		// Avoid duplicates based on user + place
		$existing = get_posts( array(
			'post_type'  => 'dalat_review',
			'author'     => $user_map[ $r['userId'] ],
			'meta_query' => array( array( 'key' => '_review_place_id', 'value' => $place_map[ $r['placeId'] ] ) )
		) );

		if ( empty( $existing ) ) {
			$review_id = wp_insert_post( array(
				'post_type'    => 'dalat_review',
				'post_title'   => $r['title'] ?: 'Review',
				'post_content' => $r['content'],
				'post_status'  => 'publish',
				'post_author'  => $user_map[ $r['userId'] ],
				'post_date'    => $r['createdAt'],
			) );

			if ( ! is_wp_error( $review_id ) ) {
				update_post_meta( $review_id, '_review_rating', (int) $r['rating'] );
				update_post_meta( $review_id, '_review_place_id', $place_map[ $r['placeId'] ] );
				update_post_meta( $review_id, '_review_language', $r['language'] );
				update_post_meta( $review_id, '_review_helpful', (int) $r['helpful'] );
				update_post_meta( $review_id, '_review_tags', $r['tags'] );
			}
		}
	}

	// 5. Favorites
	foreach ( $favorites as $f ) {
		if ( ! isset( $user_map[ $f['userId'] ] ) || ! isset( $place_map[ $f['placeId'] ] ) ) continue;
		dalatvibe_add_favorite( $user_map[ $f['userId'] ], $place_map[ $f['placeId'] ] );
	}

	// Recalculate all place ratings just in case
	foreach ( $place_map as $post_id ) {
		dalatvibe_recalculate_place_rating( $post_id );
	}

	return rest_ensure_response( array(
		'success'    => true,
		'places'     => count( $place_map ),
		'users'      => count( $user_map ),
		'categories' => count( $cat_map ),
	) );
}
