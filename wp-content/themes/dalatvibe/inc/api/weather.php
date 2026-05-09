<?php
/**
 * REST API: Weather Endpoints (proxy to OpenWeather)
 *
 * @package DalatVibe
 */

add_action( 'rest_api_init', 'dalatvibe_register_weather_routes' );

function dalatvibe_register_weather_routes() {
	$ns = 'dalatvibe/v1';

	register_rest_route( $ns, '/weather', array(
		'methods' => 'GET', 'callback' => 'dalatvibe_api_weather_current', 'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/weather/forecast', array(
		'methods' => 'GET', 'callback' => 'dalatvibe_api_weather_forecast', 'permission_callback' => '__return_true',
	) );

	register_rest_route( $ns, '/weather/forecast-detailed', array(
		'methods' => 'GET', 'callback' => 'dalatvibe_api_weather_forecast_detailed', 'permission_callback' => '__return_true',
	) );
}

function dalatvibe_get_weather_api_key() {
	return defined( 'DALATVIBE_OPENWEATHER_API_KEY' ) ? DALATVIBE_OPENWEATHER_API_KEY : '';
}

function dalatvibe_api_weather_current() {
	$api_key = dalatvibe_get_weather_api_key();
	if ( ! $api_key ) {
		return new WP_Error( 'no_api_key', 'Weather API not configured', array( 'status' => 500 ) );
	}

	$cached = get_transient( 'dalatvibe_weather_current' );
	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$url = sprintf(
		'https://api.openweathermap.org/data/2.5/weather?lat=11.94&lon=108.43&units=metric&lang=en&appid=%s',
		$api_key
	);

	$response = wp_remote_get( $url, array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'weather_error', 'Failed to fetch weather', array( 'status' => 500 ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );

	$result = array(
		'temp'        => round( $data['main']['temp'] ?? 0 ),
		'feelsLike'   => round( $data['main']['feels_like'] ?? 0 ),
		'humidity'    => $data['main']['humidity'] ?? 0,
		'windSpeed'   => $data['wind']['speed'] ?? 0,
		'description' => $data['weather'][0]['description'] ?? '',
		'weatherId'   => $data['weather'][0]['id'] ?? 0,
		'icon'        => $data['weather'][0]['icon'] ?? '',
		'city'        => $data['name'] ?? 'Da Lat',
	);

	set_transient( 'dalatvibe_weather_current', $result, 15 * MINUTE_IN_SECONDS );

	return rest_ensure_response( $result );
}

function dalatvibe_api_weather_forecast() {
	$api_key = dalatvibe_get_weather_api_key();
	if ( ! $api_key ) {
		return new WP_Error( 'no_api_key', 'Weather API not configured', array( 'status' => 500 ) );
	}

	$cached = get_transient( 'dalatvibe_weather_forecast' );
	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$url = sprintf(
		'https://api.openweathermap.org/data/2.5/forecast?lat=11.94&lon=108.43&units=metric&lang=en&appid=%s',
		$api_key
	);

	$response = wp_remote_get( $url, array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'weather_error', 'Failed to fetch forecast', array( 'status' => 500 ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	set_transient( 'dalatvibe_weather_forecast', $data, 30 * MINUTE_IN_SECONDS );

	return rest_ensure_response( $data );
}

function dalatvibe_api_weather_forecast_detailed() {
	$api_key = dalatvibe_get_weather_api_key();
	if ( ! $api_key ) {
		return new WP_Error( 'no_api_key', 'Weather API not configured', array( 'status' => 500 ) );
	}

	$cached = get_transient( 'dalatvibe_weather_forecast_detailed' );
	if ( false !== $cached ) {
		return rest_ensure_response( $cached );
	}

	$url = sprintf(
		'https://api.openweathermap.org/data/2.5/forecast?lat=11.94&lon=108.43&units=metric&lang=en&appid=%s',
		$api_key
	);

	$response = wp_remote_get( $url, array( 'timeout' => 10 ) );
	if ( is_wp_error( $response ) ) {
		return new WP_Error( 'weather_error', 'Failed to fetch detailed forecast', array( 'status' => 500 ) );
	}

	$data = json_decode( wp_remote_retrieve_body( $response ), true );
	set_transient( 'dalatvibe_weather_forecast_detailed', $data, 30 * MINUTE_IN_SECONDS );

	return rest_ensure_response( $data );
}
