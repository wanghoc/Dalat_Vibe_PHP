<?php
/**
 * Favorites — Custom Table
 *
 * @package DalatVibe
 */

// =============================================================================
// Create favorites table on theme activation
// =============================================================================

add_action( 'after_switch_theme', 'dalatvibe_create_favorites_table' );

function dalatvibe_create_favorites_table() {
	global $wpdb;
	$table = $wpdb->prefix . 'dalatvibe_favorites';
	$charset_collate = $wpdb->get_charset_collate();

	$sql = "CREATE TABLE IF NOT EXISTS {$table} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		user_id BIGINT(20) UNSIGNED NOT NULL,
		place_id BIGINT(20) UNSIGNED NOT NULL,
		created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		UNIQUE KEY user_place (user_id, place_id),
		KEY idx_user (user_id),
		KEY idx_place (place_id)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql );
}

// =============================================================================
// CRUD functions
// =============================================================================

function dalatvibe_add_favorite( $user_id, $place_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'dalatvibe_favorites';

	// Check if already exists.
	$exists = $wpdb->get_var( $wpdb->prepare(
		"SELECT id FROM {$table} WHERE user_id = %d AND place_id = %d",
		$user_id,
		$place_id
	) );

	if ( $exists ) {
		return (int) $exists;
	}

	$wpdb->insert( $table, array(
		'user_id'  => $user_id,
		'place_id' => $place_id,
	), array( '%d', '%d' ) );

	return $wpdb->insert_id;
}

function dalatvibe_remove_favorite( $user_id, $place_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'dalatvibe_favorites';

	return $wpdb->delete( $table, array(
		'user_id'  => $user_id,
		'place_id' => $place_id,
	), array( '%d', '%d' ) );
}

function dalatvibe_get_user_favorites( $user_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'dalatvibe_favorites';

	$results = $wpdb->get_results( $wpdb->prepare(
		"SELECT place_id, created_at FROM {$table} WHERE user_id = %d ORDER BY created_at DESC",
		$user_id
	) );

	$favorites = array();
	foreach ( $results as $row ) {
		$place_data = dalatvibe_get_place_data( (int) $row->place_id );
		if ( $place_data ) {
			$favorites[] = array(
				'placeId'   => (int) $row->place_id,
				'place'     => $place_data,
				'createdAt' => $row->created_at,
			);
		}
	}

	return $favorites;
}

function dalatvibe_is_favorite( $user_id, $place_id ) {
	global $wpdb;
	$table = $wpdb->prefix . 'dalatvibe_favorites';

	return (bool) $wpdb->get_var( $wpdb->prepare(
		"SELECT id FROM {$table} WHERE user_id = %d AND place_id = %d",
		$user_id,
		$place_id
	) );
}
