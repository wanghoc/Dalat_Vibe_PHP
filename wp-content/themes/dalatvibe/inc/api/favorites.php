<?php
/**
 * REST API: Favorites Endpoints
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_favorites_routes' );

function dalatvibe_register_favorites_routes() {
	$ns = 'dalatvibe/v1';

	register_rest_route( $ns, '/favorites', array(
		array( 'methods' => 'GET',    'callback' => 'dalatvibe_api_get_favorites',    'permission_callback' => '__return_true' ),
		array( 'methods' => 'POST',   'callback' => 'dalatvibe_api_add_favorite',     'permission_callback' => '__return_true' ),
		array( 'methods' => 'DELETE', 'callback' => 'dalatvibe_api_remove_favorite',  'permission_callback' => '__return_true' ),
	) );
}

function dalatvibe_api_get_favorites( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$favorites = dalatvibe_get_user_favorites( $user_id );
	return rest_ensure_response( array( 'favorites' => $favorites ) );
}

function dalatvibe_api_add_favorite( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$body     = $request->get_json_params();
	$place_id = (int) ( $body['placeId'] ?? 0 );

	if ( ! $place_id ) {
		return new WP_Error( 'missing_place', 'placeId is required', array( 'status' => 400 ) );
	}

	$place = get_post( $place_id );
	if ( ! $place || 'dalat_place' !== $place->post_type ) {
		return new WP_Error( 'place_not_found', 'Place not found', array( 'status' => 404 ) );
	}

	dalatvibe_add_favorite( $user_id, $place_id );

	$place_data = dalatvibe_get_place_data( $place_id );
	return new WP_REST_Response( array( 'placeId' => $place_id, 'place' => $place_data ), 201 );
}

function dalatvibe_api_remove_favorite( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$place_id = (int) $request->get_param( 'placeId' );
	if ( ! $place_id ) {
		$body     = $request->get_json_params();
		$place_id = (int) ( $body['placeId'] ?? 0 );
	}

	if ( ! $place_id ) {
		return new WP_Error( 'missing_place', 'placeId is required', array( 'status' => 400 ) );
	}

	$removed = dalatvibe_remove_favorite( $user_id, $place_id );

	if ( ! $removed ) {
		return new WP_Error( 'not_found', 'Favorite not found', array( 'status' => 404 ) );
	}

	return rest_ensure_response( array( 'success' => true ) );
}
