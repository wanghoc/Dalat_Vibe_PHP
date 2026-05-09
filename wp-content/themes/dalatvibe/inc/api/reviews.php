<?php
/**
 * REST API: Reviews Endpoints
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_reviews_routes' );

function dalatvibe_register_reviews_routes() {
	$ns = 'dalatvibe/v1';

	register_rest_route( $ns, '/reviews', array(
		array( 'methods' => 'GET',  'callback' => 'dalatvibe_api_get_reviews',  'permission_callback' => '__return_true' ),
		array( 'methods' => 'POST', 'callback' => 'dalatvibe_api_create_review','permission_callback' => '__return_true' ),
	) );

	register_rest_route( $ns, '/reviews/(?P<id>\d+)/helpful', array(
		'methods' => 'POST', 'callback' => 'dalatvibe_api_helpful_review', 'permission_callback' => '__return_true',
	) );
}

function dalatvibe_api_get_reviews( $request ) {
	$limit    = (int) ( $request->get_param( 'limit' ) ?: 50 );
	$offset   = (int) ( $request->get_param( 'offset' ) ?: 0 );
	$place_id = $request->get_param( 'placeId' );
	$user_id  = $request->get_param( 'userId' );

	$args = array(
		'post_type'      => 'dalat_review',
		'posts_per_page' => $limit,
		'offset'         => $offset,
		'post_status'    => 'publish',
		'orderby'        => 'date',
		'order'          => 'DESC',
		'meta_query'     => array(),
	);

	if ( $place_id ) {
		$args['meta_query'][] = array( 'key' => '_review_place_id', 'value' => (int) $place_id, 'type' => 'NUMERIC' );
	}

	if ( $user_id ) {
		$args['author'] = (int) $user_id;
	}

	$query   = new WP_Query( $args );
	$reviews = array();

	foreach ( $query->posts as $post ) {
		$reviews[] = dalatvibe_get_review_data( $post );
	}

	return rest_ensure_response( array( 'reviews' => $reviews, 'total' => $query->found_posts ) );
}

function dalatvibe_api_create_review( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$body     = $request->get_json_params();
	$content  = sanitize_textarea_field( $body['content'] ?? '' );
	$rating   = (int) ( $body['rating'] ?? 0 );
	$place_id = (int) ( $body['placeId'] ?? 0 );
	$language = sanitize_text_field( $body['language'] ?? 'en' );
	$tags     = isset( $body['tags'] ) && is_array( $body['tags'] ) ? $body['tags'] : array();

	if ( ! $content || ! $rating || ! $place_id ) {
		return new WP_Error( 'missing_fields', 'Content, rating, and placeId are required', array( 'status' => 400 ) );
	}

	if ( $rating < 1 || $rating > 5 ) {
		return new WP_Error( 'invalid_rating', 'Rating must be between 1 and 5', array( 'status' => 400 ) );
	}

	$place = get_post( $place_id );
	if ( ! $place || 'dalat_place' !== $place->post_type ) {
		return new WP_Error( 'place_not_found', 'Place not found', array( 'status' => 404 ) );
	}

	$review_id = wp_insert_post( array(
		'post_type'    => 'dalat_review',
		'post_title'   => sanitize_text_field( $body['title'] ?? '' ),
		'post_content' => $content,
		'post_status'  => 'publish',
		'post_author'  => $user_id,
	) );

	if ( is_wp_error( $review_id ) ) {
		return $review_id;
	}

	update_post_meta( $review_id, '_review_rating', $rating );
	update_post_meta( $review_id, '_review_place_id', $place_id );
	update_post_meta( $review_id, '_review_language', $language );
	update_post_meta( $review_id, '_review_helpful', 0 );
	update_post_meta( $review_id, '_review_tags', wp_json_encode( $tags ) );

	// Recalculate place rating.
	dalatvibe_recalculate_place_rating( $place_id );

	return new WP_REST_Response( dalatvibe_get_review_data( $review_id ), 201 );
}

function dalatvibe_api_helpful_review( $request ) {
	$id      = (int) $request['id'];
	$post    = get_post( $id );

	if ( ! $post || 'dalat_review' !== $post->post_type ) {
		return new WP_Error( 'not_found', 'Review not found', array( 'status' => 404 ) );
	}

	$current = (int) get_post_meta( $id, '_review_helpful', true );
	update_post_meta( $id, '_review_helpful', $current + 1 );

	return rest_ensure_response( array( 'helpful' => $current + 1 ) );
}
