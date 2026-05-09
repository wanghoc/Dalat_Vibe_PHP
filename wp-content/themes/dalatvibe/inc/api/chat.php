<?php
/**
 * REST API: Chat Endpoint (Gemini AI proxy)
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_chat_routes' );

function dalatvibe_register_chat_routes() {
	register_rest_route( 'dalatvibe/v1', '/chat', array(
		'methods'             => 'POST',
		'callback'            => 'dalatvibe_api_chat',
		'permission_callback' => '__return_true',
	) );
}

function dalatvibe_api_chat( $request ) {
	$user_id = dalatvibe_require_auth( $request );
	if ( is_wp_error( $user_id ) ) {
		return $user_id;
	}

	$body     = $request->get_json_params();
	$message  = sanitize_text_field( $body['message'] ?? '' );
	$language = sanitize_text_field( $body['language'] ?? 'vi' );
	$history  = isset( $body['history'] ) && is_array( $body['history'] ) ? $body['history'] : array();

	if ( ! $message ) {
		return new WP_Error( 'missing_message', 'Message is required', array( 'status' => 400 ) );
	}

	$api_key = defined( 'DALATVIBE_GEMINI_API_KEY' ) ? DALATVIBE_GEMINI_API_KEY : '';
	if ( ! $api_key ) {
		return new WP_Error( 'no_api_key', 'Gemini API not configured', array( 'status' => 500 ) );
	}

	$model = defined( 'DALATVIBE_GEMINI_MODEL' ) ? DALATVIBE_GEMINI_MODEL : 'gemini-2.0-flash';

	// Get weather context.
	$weather_context = 'Weather data unavailable.';
	$weather_key     = defined( 'DALATVIBE_OPENWEATHER_API_KEY' ) ? DALATVIBE_OPENWEATHER_API_KEY : '';
	if ( $weather_key ) {
		$weather_data = get_transient( 'dalatvibe_weather_current' );
		if ( $weather_data ) {
			$weather_context = wp_json_encode( $weather_data );
		}
	}

	// Load places data for context.
	$places_query = new WP_Query( array(
		'post_type' => 'dalat_place', 'posts_per_page' => 30, 'post_status' => 'publish',
	) );
	$places_data = array();
	foreach ( $places_query->posts as $p ) {
		$places_data[] = array(
			'title'       => $p->post_title,
			'description' => wp_trim_words( $p->post_content, 30 ),
			'location'    => get_post_meta( $p->ID, '_place_location', true ),
		);
	}

	// Build history context.
	$history_text = '';
	$recent       = array_slice( $history, -6 );
	foreach ( $recent as $item ) {
		$role         = ( $item['type'] ?? '' ) === 'user' ? 'User' : 'Assistant';
		$text         = sanitize_text_field( $item['text'] ?? '' );
		$history_text .= "{$role}: {$text}\n";
	}

	$lang_instructions = 'vi' === $language
		? 'Tra loi ngan gon bang tieng Viet, dung Markdown, xuong dong giua cac y, in dam cac dia diem quan trong:'
		: 'Answer briefly in English using Markdown, break ideas into lines, bold key place names:';

	$role_desc = 'vi' === $language
		? 'Ban la huong dan vien du lich Da Lat than thien va nhiet tinh.'
		: 'You are a friendly and enthusiastic Dalat travel guide.';

	$prompt = "{$role_desc}\nDu lieu dia diem:\n" . wp_json_encode( $places_data )
		. "\n\nThoi tiet:\n{$weather_context}"
		. "\n\nHoi thoai gan day:\n" . ( $history_text ?: '(khong co)' )
		. "\n\nCau hoi: {$message}\n{$lang_instructions}";

	// Call Gemini API.
	$url = sprintf(
		'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
		$model,
		$api_key
	);

	$response = wp_remote_post( $url, array(
		'timeout' => 30,
		'headers' => array( 'Content-Type' => 'application/json' ),
		'body'    => wp_json_encode( array(
			'contents' => array( array(
				'parts' => array( array( 'text' => $prompt ) ),
			) ),
		) ),
	) );

	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'ai_error', 'Failed to connect to AI service', array( 'status' => 500 ) );
	}

	$body_response = json_decode( wp_remote_retrieve_body( $response ), true );
	$text          = $body_response['candidates'][0]['content']['parts'][0]['text'] ?? '';

	if ( ! $text ) {
		return new WP_Error( 'ai_empty', 'AI returned empty response', array( 'status' => 500 ) );
	}

	return rest_ensure_response( array( 'response' => $text, 'success' => true ) );
}
