<?php
/**
 * DalatVibe Theme Functions
 */

// Suppress Errors from displaying on screen (Clean UI for user)
error_reporting(0);
ini_set('display_errors', 0);

// =============================================================================
// Constants
// =============================================================================

if ( ! defined( 'DALATVIBE_VERSION' ) ) {
	define( 'DALATVIBE_VERSION', '1.1.1' );
}
if ( ! defined( 'DALATVIBE_DIR' ) ) {
	define( 'DALATVIBE_DIR', __DIR__ );
}
if ( ! defined( 'DALATVIBE_URI' ) ) {
	define( 'DALATVIBE_URI', get_template_directory_uri() );
}


// =============================================================================
// Includes (Safe loading)
// =============================================================================
$includes = array(
	'/inc/helpers.php',
	'/inc/i18n.php',
	'/inc/jwt-auth.php',
	'/inc/cpt-places.php',
	'/inc/cpt-reviews.php',
	'/inc/favorites.php',
	'/inc/api/auth.php',
	'/inc/api/places.php',
	'/inc/api/reviews.php',
	'/inc/api/favorites.php',
	'/inc/api/weather.php',
	'/inc/api/chat.php',
	'/inc/api/migrate.php',
);

foreach ( $includes as $file ) {
	$path = DALATVIBE_DIR . $file;
	if ( file_exists( $path ) ) {
		require_once $path;
	}
}

// =============================================================================
// Theme Setup
// =============================================================================

add_action( 'after_setup_theme', 'dalatvibe_setup' );

function dalatvibe_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'gallery', 'caption', 'style', 'script' ) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'dalatvibe' ),
	) );
}

// =============================================================================
// Enqueue Styles & Scripts
// =============================================================================

add_action( 'wp_enqueue_scripts', 'dalatvibe_enqueue_assets' );

function dalatvibe_enqueue_assets() {
	// Google Fonts — Manrope + Tenor Sans.
	wp_enqueue_style(
		'dalatvibe-google-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&family=Tenor+Sans&display=swap',
		array(),
		null
	);

	// Lucide Icons (CDN).
	wp_enqueue_script(
		'lucide-icons',
		'https://unpkg.com/lucide@latest/dist/umd/lucide.min.js',
		array(),
		null,
		true
	);

	// Main CSS.
	wp_enqueue_style(
		'dalatvibe-main',
		DALATVIBE_URI . '/assets/css/main.css',
		array( 'dalatvibe-google-fonts' ),
		DALATVIBE_VERSION
	);

	// Per-page CSS.
	if ( is_front_page() ) {
		wp_enqueue_style( 'dalatvibe-home', DALATVIBE_URI . '/assets/css/pages/home.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}
	if ( is_page_template( 'page-weather.php' ) || is_page( 'weather' ) ) {
		wp_enqueue_style( 'dalatvibe-weather-page', DALATVIBE_URI . '/assets/css/pages/weather.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}
	if ( is_page_template( 'page-intro.php' ) || is_page( 'intro' ) ) {
		wp_enqueue_style( 'dalatvibe-intro', DALATVIBE_URI . '/assets/css/pages/intro.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}
	if ( is_page_template( 'page-community.php' ) || is_page( 'community' ) ) {
		wp_enqueue_style( 'dalatvibe-community', DALATVIBE_URI . '/assets/css/pages/community.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}
	if ( is_page_template( 'page-profile.php' ) || is_page( 'profile' ) ) {
		wp_enqueue_style( 'dalatvibe-profile', DALATVIBE_URI . '/assets/css/pages/profile.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}
	if ( is_singular( 'dalat_place' ) ) {
		wp_enqueue_style( 'dalatvibe-detail', DALATVIBE_URI . '/assets/css/pages/detail.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );
	}

	// Component CSS.
	wp_enqueue_style( 'dalatvibe-weather-component', DALATVIBE_URI . '/assets/css/components/weather.css', array( 'dalatvibe-main' ), DALATVIBE_VERSION );

	// Main JS.
	wp_enqueue_script(
		'dalatvibe-main',
		DALATVIBE_URI . '/assets/js/main.js',
		array( 'lucide-icons' ),
		DALATVIBE_VERSION,
		true
	);

	// Pass data to JS.
	wp_localize_script( 'dalatvibe-main', 'DalatVibe', array(
		'ajaxUrl'      => admin_url( 'admin-ajax.php' ),
		'restUrl'      => esc_url_raw( rest_url( 'dalatvibe/v1/' ) ),
		'restNonce'    => wp_create_nonce( 'wp_rest' ),
		'homeUrl'      => home_url( '/' ),
		'themeUrl'     => DALATVIBE_URI,
		'isLoggedIn'   => is_user_logged_in(),
		'currentUser'  => dalatvibe_get_current_user_data(),
		'translations' => dalatvibe_get_translations( 'en' ),
		'allTranslations' => dalatvibe_get_all_translations(),
	) );

	// Module scripts.
	wp_enqueue_script( 'dalatvibe-auth-modals', DALATVIBE_URI . '/assets/js/modules/auth-modals.js', array( 'dalatvibe-main' ), DALATVIBE_VERSION, true );
	wp_enqueue_script( 'dalatvibe-search-bar', DALATVIBE_URI . '/assets/js/modules/search-bar.js', array( 'dalatvibe-main' ), DALATVIBE_VERSION, true );
	wp_enqueue_script( 'dalatvibe-chat-widget', DALATVIBE_URI . '/assets/js/modules/chat-widget.js', array( 'dalatvibe-main' ), DALATVIBE_VERSION, true );
	wp_enqueue_script( 'dalatvibe-place-card', DALATVIBE_URI . '/assets/js/modules/place-card.js', array( 'dalatvibe-main' ), DALATVIBE_VERSION, true );

	if ( is_page( 'weather' ) || is_front_page() ) {
		wp_enqueue_script( 'dalatvibe-weather', DALATVIBE_URI . '/assets/js/modules/weather.js', array( 'dalatvibe-main' ), DALATVIBE_VERSION, true );
	}
}

// =============================================================================
// Helper: Get current user data for JS
// =============================================================================

function dalatvibe_get_current_user_data() {
	if ( ! is_user_logged_in() ) {
		return null;
	}

	$user = wp_get_current_user();
	return array(
		'id'       => $user->ID,
		'email'    => $user->user_email,
		'username' => $user->user_login,
		'name'     => $user->display_name,
		'avatar'   => get_avatar_url( $user->ID, array( 'size' => 150 ) ),
		'role'     => in_array( 'administrator', $user->roles, true ) ? 'ADMIN' : 'VISITOR',
	);
}

// =============================================================================
// Disable admin bar for non-admins
// =============================================================================

add_action( 'after_setup_theme', function() {
	if ( ! current_user_can( 'manage_options' ) ) {
		show_admin_bar( false );
	}
});

// =============================================================================
// Allow CORS for REST API (development)
// =============================================================================

add_action( 'rest_api_init', function() {
	remove_filter( 'rest_pre_serve_request', 'rest_send_cors_headers' );
	add_filter( 'rest_pre_serve_request', function( $value ) {
		header( 'Access-Control-Allow-Origin: *' );
		header( 'Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS' );
		header( 'Access-Control-Allow-Headers: Authorization, Content-Type, X-WP-Nonce' );
		return $value;
	});
}, 15 );

// =============================================================================
// Custom rewrite rules for pages
// =============================================================================

add_action( 'init', 'dalatvibe_rewrite_rules' );

function dalatvibe_rewrite_rules() {
	// Place detail: /place/{id} → single-dalat_place.php
	add_rewrite_rule(
		'^place/([0-9]+)/?$',
		'index.php?post_type=dalat_place&p=$matches[1]',
		'top'
	);
}

// =============================================================================
// Create required pages on theme activation
// =============================================================================

add_action( 'after_switch_theme', 'dalatvibe_create_pages' );

function dalatvibe_create_pages() {
	$pages = array(
		'weather'   => 'Weather',
		'intro'     => 'Dalat Intro',
		'ai-recs'   => 'AI Recommendations',
		'local-eats' => 'Local Eats',
		'community' => 'Community',
		'profile'   => 'Profile',
		'admin'     => 'Admin',
	);

	foreach ( $pages as $slug => $title ) {
		$existing = get_page_by_path( $slug );
		if ( ! $existing ) {
			wp_insert_post( array(
				'post_title'  => $title,
				'post_name'   => $slug,
				'post_status' => 'publish',
				'post_type'   => 'page',
			) );
		}
	}

	// Set front page to display latest posts (we use front-page.php).
	update_option( 'show_on_front', 'page' );
	$front = get_page_by_path( 'home' );
	if ( ! $front ) {
		$front_id = wp_insert_post( array(
			'post_title'  => 'Home',
			'post_name'   => 'home',
			'post_status' => 'publish',
			'post_type'   => 'page',
		) );
		update_option( 'page_on_front', $front_id );
	} else {
		update_option( 'page_on_front', $front->ID );
	}
}
