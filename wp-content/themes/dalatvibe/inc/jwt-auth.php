<?php
/**
 * JWT Authentication Helper
 *
 * @package DalatVibe
 */

function dalatvibe_jwt_sign( $user_id, $role = 'VISITOR' ) {
	$secret  = defined( 'DALATVIBE_JWT_SECRET' ) ? DALATVIBE_JWT_SECRET : 'default_secret';
	$issued  = time();
	$expires = $issued + ( 7 * DAY_IN_SECONDS );

	$header  = dalatvibe_base64url_encode( wp_json_encode( array( 'alg' => 'HS256', 'typ' => 'JWT' ) ) );
	$payload = dalatvibe_base64url_encode( wp_json_encode( array(
		'userId' => $user_id,
		'role'   => $role,
		'iat'    => $issued,
		'exp'    => $expires,
	) ) );

	$signature = dalatvibe_base64url_encode(
		hash_hmac( 'sha256', "{$header}.{$payload}", $secret, true )
	);

	return "{$header}.{$payload}.{$signature}";
}

function dalatvibe_jwt_verify( $token ) {
	$secret = defined( 'DALATVIBE_JWT_SECRET' ) ? DALATVIBE_JWT_SECRET : 'default_secret';
	$parts  = explode( '.', $token );

	if ( count( $parts ) !== 3 ) {
		return new WP_Error( 'jwt_invalid', 'Invalid token format', array( 'status' => 401 ) );
	}

	list( $header, $payload, $signature ) = $parts;

	$expected = dalatvibe_base64url_encode(
		hash_hmac( 'sha256', "{$header}.{$payload}", $secret, true )
	);

	if ( ! hash_equals( $expected, $signature ) ) {
		return new WP_Error( 'jwt_invalid', 'Invalid token signature', array( 'status' => 401 ) );
	}

	$decoded = json_decode( dalatvibe_base64url_decode( $payload ), true );

	if ( ! $decoded || empty( $decoded['userId'] ) ) {
		return new WP_Error( 'jwt_invalid', 'Invalid token payload', array( 'status' => 401 ) );
	}

	if ( isset( $decoded['exp'] ) && $decoded['exp'] < time() ) {
		return new WP_Error( 'jwt_expired', 'Token expired', array( 'status' => 401 ) );
	}

	return $decoded;
}

function dalatvibe_get_bearer_token( $request ) {
	$auth = $request->get_header( 'Authorization' );
	if ( ! $auth || strpos( $auth, 'Bearer ' ) !== 0 ) {
		return null;
	}
	return substr( $auth, 7 );
}

function dalatvibe_require_auth( $request ) {
	$token = dalatvibe_get_bearer_token( $request );
	if ( ! $token ) {
		return new WP_Error( 'auth_required', 'Authentication required', array( 'status' => 401 ) );
	}
	$decoded = dalatvibe_jwt_verify( $token );
	if ( is_wp_error( $decoded ) ) {
		return $decoded;
	}
	return (int) $decoded['userId'];
}

function dalatvibe_require_admin( $request ) {
	$token = dalatvibe_get_bearer_token( $request );
	if ( ! $token ) {
		return new WP_Error( 'auth_required', 'Authentication required', array( 'status' => 401 ) );
	}
	$decoded = dalatvibe_jwt_verify( $token );
	if ( is_wp_error( $decoded ) ) {
		return $decoded;
	}
	$user = get_user_by( 'id', $decoded['userId'] );
	if ( ! $user || ! in_array( 'administrator', $user->roles, true ) ) {
		return new WP_Error( 'forbidden', 'Admin access required', array( 'status' => 403 ) );
	}
	return (int) $decoded['userId'];
}

function dalatvibe_base64url_encode( $data ) {
	return rtrim( strtr( base64_encode( $data ), '+/', '-_' ), '=' );
}

function dalatvibe_base64url_decode( $data ) {
	return base64_decode( strtr( $data, '-_', '+/' ) . str_repeat( '=', 3 - ( 3 + strlen( $data ) ) % 4 ) );
}
