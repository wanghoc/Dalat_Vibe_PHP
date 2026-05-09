<?php
/**
 * REST API: Auth Endpoints
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_auth_routes' );

function dalatvibe_register_auth_routes() {
	$ns = 'dalatvibe/v1';

	register_rest_route( $ns, '/auth/login', array(
		'methods'             => 'POST',
		'callback'            => 'dalatvibe_api_login',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/register', array(
		'methods'             => 'POST',
		'callback'            => 'dalatvibe_api_register',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/me', array(
		'methods'             => 'GET',
		'callback'            => 'dalatvibe_api_me',
		'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/auth/change-password', array(
		'methods'             => 'POST',
		'callback'            => 'dalatvibe_api_change_password',
		'permission_callback' => '__return_true',
	) );
}

function dalatvibe_api_login( $request ) {
	$body     = $request->get_json_params();
	$email    = sanitize_email( $body['email'] ?? '' );
	$password = $body['password'] ?? '';

	if ( ! $email || ! $password ) {
		return new WP_Error( 'missing_fields', 'Email and password are required', array( 'status' => 400 ) );
	}

	$user = get_user_by( 'email', $email );
	if ( ! $user || ! wp_check_password( $password, $user->user_pass, $user->ID ) ) {
		return new WP_Error( 'invalid_credentials', 'Invalid credentials', array( 'status' => 401 ) );
	}

	$role  = in_array( 'administrator', $user->roles, true ) ? 'ADMIN' : 'VISITOR';
	$token = dalatvibe_jwt_sign( $user->ID, $role );

	return rest_ensure_response( array(
		'user'  => array(
			'id'       => $user->ID,
			'email'    => $user->user_email,
			'username' => $user->user_login,
			'name'     => $user->display_name,
			'avatar'   => get_avatar_url( $user->ID, array( 'size' => 150 ) ),
			'role'     => $role,
		),
		'token' => $token,
	) );
}

function dalatvibe_api_register( $request ) {
	$body     = $request->get_json_params();
	$email    = sanitize_email( $body['email'] ?? '' );
	$username = sanitize_user( $body['username'] ?? '' );
	$password = $body['password'] ?? '';

	if ( ! $email || ! $username || ! $password ) {
		return new WP_Error( 'missing_fields', 'All fields are required', array( 'status' => 400 ) );
	}

	if ( strlen( $password ) < 6 ) {
		return new WP_Error( 'weak_password', 'Password must be at least 6 characters', array( 'status' => 400 ) );
	}

	if ( email_exists( $email ) ) {
		return new WP_Error( 'email_exists', 'Email already registered', array( 'status' => 400 ) );
	}

	if ( username_exists( $username ) ) {
		return new WP_Error( 'username_exists', 'Username already taken', array( 'status' => 400 ) );
	}

	$user_id = wp_insert_user( array(
		'user_login'   => $username,
		'user_email'   => $email,
		'user_pass'    => $password,
		'display_name' => $username,
		'role'         => 'subscriber',
	) );

	if ( is_wp_error( $user_id ) ) {
		return new WP_Error( 'registration_failed', $user_id->get_error_message(), array( 'status' => 500 ) );
	}

	$avatar = 'https://i.pravatar.cc/150?u=' . urlencode( $username );
	update_user_meta( $user_id, 'dalatvibe_avatar', $avatar );

	$token = dalatvibe_jwt_sign( $user_id, 'VISITOR' );

	return new WP_REST_Response( array(
		'user'  => array(
			'id'       => $user_id,
			'email'    => $email,
			'username' => $username,
			'name'     => $username,
			'avatar'   => $avatar,
			'role'     => 'VISITOR',
		),
		'token' => $token,
	), 201 );
}

function dalatvibe_api_me( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$user = get_user_by( 'id', $user_id );
	if ( ! $user ) {
		return new WP_Error( 'user_not_found', 'User not found', array( 'status' => 404 ) );
	}

	$avatar = get_user_meta( $user_id, 'dalatvibe_avatar', true );
	if ( ! $avatar ) {
		$avatar = get_avatar_url( $user_id, array( 'size' => 150 ) );
	}

	return rest_ensure_response( array(
		'id'       => $user->ID,
		'email'    => $user->user_email,
		'username' => $user->user_login,
		'name'     => $user->display_name,
		'avatar'   => $avatar,
		'role'     => in_array( 'administrator', $user->roles, true ) ? 'ADMIN' : 'VISITOR',
	) );
}

function dalatvibe_api_change_password( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$body         = $request->get_json_params();
	$current_pass = $body['currentPassword'] ?? '';
	$new_pass     = $body['newPassword'] ?? '';

	$user = get_user_by( 'id', $user_id );
	if ( ! wp_check_password( $current_pass, $user->user_pass, $user->ID ) ) {
		return new WP_Error( 'wrong_password', 'Current password is incorrect', array( 'status' => 400 ) );
	}

	if ( strlen( $new_pass ) < 6 ) {
		return new WP_Error( 'weak_password', 'New password must be at least 6 characters', array( 'status' => 400 ) );
	}

	wp_set_password( $new_pass, $user_id );

	return rest_ensure_response( array( 'success' => true ) );
}
