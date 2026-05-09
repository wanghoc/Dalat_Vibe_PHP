<?php
/**
 * Helper functions for DalatVibe theme.
 *
 * @package DalatVibe
 */

/**
 * Get a Place's data as an associative array for API/template use.
 *
 * @param int|WP_Post $post Place post ID or object.
 * @return array|null
 */
function dalatvibe_get_place_data( $post ) {
	$post = get_post( $post );
	if ( ! $post || 'dalat_place' !== $post->post_type ) {
		return null;
	}

	$categories = wp_get_post_terms( $post->ID, 'place_category', array( 'fields' => 'all' ) );
	$category   = ! empty( $categories ) && ! is_wp_error( $categories ) ? $categories[0] : null;

	return array(
		'id'             => $post->ID,
		'title'          => $post->post_title,
		'titleVi'        => get_post_meta( $post->ID, '_place_title_vi', true ),
		'description'    => $post->post_content,
		'descriptionVi'  => get_post_meta( $post->ID, '_place_description_vi', true ),
		'location'       => get_post_meta( $post->ID, '_place_location', true ),
		'locationVi'     => get_post_meta( $post->ID, '_place_location_vi', true ),
		'imagePath'      => get_post_meta( $post->ID, '_place_image_url', true ),
		'googleMapsLink' => get_post_meta( $post->ID, '_place_google_maps_link', true ),
		'openingHours'   => get_post_meta( $post->ID, '_place_opening_hours', true ),
		'phone'          => get_post_meta( $post->ID, '_place_phone', true ),
		'latitude'       => (float) get_post_meta( $post->ID, '_place_latitude', true ),
		'longitude'      => (float) get_post_meta( $post->ID, '_place_longitude', true ),
		'indoorSuitable' => (bool) get_post_meta( $post->ID, '_place_indoor_suitable', true ),
		'designerTip'    => get_post_meta( $post->ID, '_place_designer_tip', true ),
		'rating'         => (float) get_post_meta( $post->ID, '_place_rating', true ),
		'reviewCount'    => (int) get_post_meta( $post->ID, '_place_review_count', true ),
		'category'       => $category ? array(
			'id'   => $category->term_id,
			'name' => $category->name,
			'slug' => $category->slug,
		) : null,
		'createdAt'      => $post->post_date,
	);
}

/**
 * Get a Review's data as an associative array.
 *
 * @param int|WP_Post $post Review post ID or object.
 * @return array|null
 */
function dalatvibe_get_review_data( $post ) {
	$post = get_post( $post );
	if ( ! $post || 'dalat_review' !== $post->post_type ) {
		return null;
	}

	$user     = get_user_by( 'id', $post->post_author );
	$place_id = (int) get_post_meta( $post->ID, '_review_place_id', true );

	return array(
		'id'        => $post->ID,
		'title'     => $post->post_title,
		'content'   => $post->post_content,
		'rating'    => (int) get_post_meta( $post->ID, '_review_rating', true ),
		'language'  => get_post_meta( $post->ID, '_review_language', true ) ?: 'en',
		'helpful'   => (int) get_post_meta( $post->ID, '_review_helpful', true ),
		'tags'      => json_decode( get_post_meta( $post->ID, '_review_tags', true ) ?: '[]', true ),
		'placeId'   => $place_id,
		'userId'    => $post->post_author,
		'user'      => $user ? array(
			'id'       => $user->ID,
			'username' => $user->user_login,
			'avatar'   => get_avatar_url( $user->ID, array( 'size' => 80 ) ),
		) : null,
		'place'     => $place_id ? array(
			'id'    => $place_id,
			'title' => get_the_title( $place_id ),
		) : null,
		'createdAt' => $post->post_date,
	);
}

/**
 * Recalculate a place's rating from all its reviews.
 *
 * @param int $place_id Place post ID.
 */
function dalatvibe_recalculate_place_rating( $place_id ) {
	$reviews = get_posts( array(
		'post_type'      => 'dalat_review',
		'posts_per_page' => -1,
		'meta_query'     => array(
			array(
				'key'   => '_review_place_id',
				'value' => $place_id,
				'type'  => 'NUMERIC',
			),
		),
		'fields'         => 'ids',
	) );

	$count = count( $reviews );
	$total = 0;

	foreach ( $reviews as $review_id ) {
		$total += (int) get_post_meta( $review_id, '_review_rating', true );
	}

	$avg = $count > 0 ? round( $total / $count, 1 ) : 0;

	update_post_meta( $place_id, '_place_rating', $avg );
	update_post_meta( $place_id, '_place_review_count', $count );
}
