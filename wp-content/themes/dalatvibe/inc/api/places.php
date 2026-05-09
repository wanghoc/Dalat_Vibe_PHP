<?php
/**
 * REST API: Places Endpoints
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_places_routes' );

function dalatvibe_register_places_routes() {
	$ns = 'dalatvibe/v1';

	register_rest_route( $ns, '/places', array(
		array( 'methods' => 'GET',  'callback' => 'dalatvibe_api_get_places',  'permission_callback' => '__return_true' ),
		array( 'methods' => 'POST', 'callback' => 'dalatvibe_api_create_place','permission_callback' => '__return_true' ),
	) );

	register_rest_route( $ns, '/places/(?P<id>\d+)', array(
		array( 'methods' => 'GET',    'callback' => 'dalatvibe_api_get_place',    'permission_callback' => '__return_true' ),
		array( 'methods' => 'PUT',    'callback' => 'dalatvibe_api_update_place', 'permission_callback' => '__return_true' ),
		array( 'methods' => 'DELETE', 'callback' => 'dalatvibe_api_delete_place', 'permission_callback' => '__return_true' ),
	) );

	register_rest_route( $ns, '/places/weather-recs', array(
		'methods' => 'GET', 'callback' => 'dalatvibe_api_weather_recs', 'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/places/category', array(
		'methods' => 'GET', 'callback' => 'dalatvibe_api_get_categories', 'permission_callback' => '__return_true',
	) );
}

function dalatvibe_api_get_places( $request ) {
	$category = $request->get_param( 'category' );
	$search   = $request->get_param( 'search' );
	$limit    = (int) ( $request->get_param( 'limit' ) ?: 50 );

	$args = array(
		'post_type'      => 'dalat_place',
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'meta_key'       => '_place_rating',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	);

	if ( $category ) {
		$args['tax_query'] = array( array(
			'taxonomy' => 'place_category',
			'field'    => 'name',
			'terms'    => $category,
		) );
	}

	if ( $search ) {
		$args['s'] = $search;
	}

	$query  = new WP_Query( $args );
	$places = array();

	foreach ( $query->posts as $post ) {
		$places[] = dalatvibe_get_place_data( $post );
	}

	return rest_ensure_response( $places );
}

function dalatvibe_api_get_place( $request ) {
	$id   = (int) $request['id'];
	$data = dalatvibe_get_place_data( $id );

	if ( ! $data ) {
		return new WP_Error( 'not_found', 'Place not found', array( 'status' => 404 ) );
	}

	return rest_ensure_response( $data );
}

function dalatvibe_api_create_place( $request ) {
	$user_id = dalatvibe_require_admin( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$body  = $request->get_json_params();
	$title = sanitize_text_field( $body['title'] ?? '' );

	if ( ! $title ) {
		return new WP_Error( 'missing_title', 'Title is required', array( 'status' => 400 ) );
	}

	$post_id = wp_insert_post( array(
		'post_type'    => 'dalat_place',
		'post_title'   => $title,
		'post_content' => sanitize_textarea_field( $body['description'] ?? '' ),
		'post_status'  => 'publish',
	) );

	if ( is_wp_error( $post_id ) ) {
		return $post_id;
	}

	// Set category.
	$cat_name = sanitize_text_field( $body['categoryName'] ?? '' );
	if ( $cat_name ) {
		wp_set_object_terms( $post_id, $cat_name, 'place_category' );
	}

	// Set meta fields.
	$meta_map = array(
		'titleVi'        => '_place_title_vi',
		'location'       => '_place_location',
		'locationVi'     => '_place_location_vi',
		'descriptionVi'  => '_place_description_vi',
		'imagePath'      => '_place_image_url',
		'googleMapsLink' => '_place_google_maps_link',
		'openingHours'   => '_place_opening_hours',
		'phone'          => '_place_phone',
		'designerTip'    => '_place_designer_tip',
	);

	foreach ( $meta_map as $body_key => $meta_key ) {
		if ( isset( $body[ $body_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( $body[ $body_key ] ) );
		}
	}

	if ( isset( $body['latitude'] ) ) {
		update_post_meta( $post_id, '_place_latitude', (float) $body['latitude'] );
	}
	if ( isset( $body['longitude'] ) ) {
		update_post_meta( $post_id, '_place_longitude', (float) $body['longitude'] );
	}
	if ( isset( $body['indoorSuitable'] ) ) {
		update_post_meta( $post_id, '_place_indoor_suitable', $body['indoorSuitable'] ? '1' : '0' );
	}

	update_post_meta( $post_id, '_place_rating', 0 );
	update_post_meta( $post_id, '_place_review_count', 0 );

	return new WP_REST_Response( dalatvibe_get_place_data( $post_id ), 201 );
}

function dalatvibe_api_update_place( $request ) {
	$user_id = dalatvibe_require_admin( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$id   = (int) $request['id'];
	$post = get_post( $id );
	if ( ! $post || 'dalat_place' !== $post->post_type ) {
		return new WP_Error( 'not_found', 'Place not found', array( 'status' => 404 ) );
	}

	$body = $request->get_json_params();

	if ( isset( $body['title'] ) ) {
		wp_update_post( array( 'ID' => $id, 'post_title' => sanitize_text_field( $body['title'] ) ) );
	}
	if ( isset( $body['description'] ) ) {
		wp_update_post( array( 'ID' => $id, 'post_content' => sanitize_textarea_field( $body['description'] ) ) );
	}

	$meta_map = array(
		'titleVi' => '_place_title_vi', 'location' => '_place_location',
		'locationVi' => '_place_location_vi', 'descriptionVi' => '_place_description_vi',
		'imagePath' => '_place_image_url', 'googleMapsLink' => '_place_google_maps_link',
		'openingHours' => '_place_opening_hours', 'phone' => '_place_phone', 'designerTip' => '_place_designer_tip',
	);

	foreach ( $meta_map as $body_key => $meta_key ) {
		if ( isset( $body[ $body_key ] ) ) {
			update_post_meta( $id, $meta_key, sanitize_text_field( $body[ $body_key ] ) );
		}
	}

	if ( isset( $body['categoryName'] ) ) {
		wp_set_object_terms( $id, sanitize_text_field( $body['categoryName'] ), 'place_category' );
	}

	return rest_ensure_response( dalatvibe_get_place_data( $id ) );
}

function dalatvibe_api_delete_place( $request ) {
	$user_id = dalatvibe_require_admin( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$id = (int) $request['id'];
	$result = wp_delete_post( $id, true );

	if ( ! $result ) {
		return new WP_Error( 'delete_failed', 'Failed to delete place', array( 'status' => 500 ) );
	}

	return rest_ensure_response( array( 'success' => true ) );
}

function dalatvibe_api_weather_recs( $request ) {
	$weather_id = (int) $request->get_param( 'weatherId' );
	$limit      = (int) ( $request->get_param( 'limit' ) ?: 6 );

	// Determine if weather calls for indoor activities.
	$is_indoor = ( $weather_id >= 200 && $weather_id < 700 );

	$args = array(
		'post_type'      => 'dalat_place',
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'meta_key'       => '_place_rating',
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
	);

	if ( $weather_id ) {
		$args['meta_query'] = array( array(
			'key'     => '_place_indoor_suitable',
			'value'   => $is_indoor ? '1' : '0',
			'compare' => '=',
		) );
	}

	$query  = new WP_Query( $args );
	$places = array();

	foreach ( $query->posts as $post ) {
		$places[] = dalatvibe_get_place_data( $post );
	}

	// Fallback if not enough results.
	if ( count( $places ) < $limit ) {
		$fallback = new WP_Query( array(
			'post_type'      => 'dalat_place',
			'posts_per_page' => $limit - count( $places ),
			'post_status'    => 'publish',
			'post__not_in'   => wp_list_pluck( $query->posts, 'ID' ),
			'meta_key'       => '_place_rating',
			'orderby'        => 'meta_value_num',
			'order'          => 'DESC',
		) );
		foreach ( $fallback->posts as $post ) {
			$places[] = dalatvibe_get_place_data( $post );
		}
	}

	return rest_ensure_response( array( 'places' => $places, 'isIndoor' => $is_indoor ) );
}

function dalatvibe_api_get_categories() {
	$terms = get_terms( array( 'taxonomy' => 'place_category', 'hide_empty' => false ) );
	$cats  = array();

	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term ) {
			$cats[] = array( 'id' => $term->term_id, 'name' => $term->name, 'slug' => $term->slug );
		}
	}

	return rest_ensure_response( $cats );
}
