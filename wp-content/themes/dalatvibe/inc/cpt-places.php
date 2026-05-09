<?php
/**
 * Custom Post Type: Place (dalat_place)
 *
 * @package DalatVibe
 */

add_action( 'init', 'dalatvibe_register_place_cpt' );

function dalatvibe_register_place_cpt() {
	register_post_type( 'dalat_place', array(
		'labels' => array(
			'name'               => 'Places',
			'singular_name'      => 'Place',
			'add_new_item'       => 'Add New Place',
			'edit_item'          => 'Edit Place',
			'all_items'          => 'All Places',
			'search_items'       => 'Search Places',
			'not_found'          => 'No places found',
		),
		'public'       => true,
		'has_archive'  => false,
		'rewrite'      => array( 'slug' => 'place' ),
		'menu_icon'    => 'dashicons-location-alt',
		'supports'     => array( 'title', 'editor', 'thumbnail' ),
		'show_in_rest' => true,
	) );

	// Taxonomy: Place Category.
	register_taxonomy( 'place_category', 'dalat_place', array(
		'labels' => array(
			'name'          => 'Place Categories',
			'singular_name' => 'Place Category',
			'search_items'  => 'Search Categories',
			'all_items'     => 'All Categories',
			'edit_item'     => 'Edit Category',
			'add_new_item'  => 'Add New Category',
		),
		'hierarchical' => true,
		'public'       => true,
		'rewrite'      => array( 'slug' => 'place-category' ),
		'show_in_rest' => true,
	) );

	// Register meta fields for Place.
	$meta_fields = array(
		'_place_title_vi'          => 'string',
		'_place_location'          => 'string',
		'_place_location_vi'       => 'string',
		'_place_description_vi'    => 'string',
		'_place_image_url'         => 'string',
		'_place_google_maps_link'  => 'string',
		'_place_opening_hours'     => 'string',
		'_place_phone'             => 'string',
		'_place_latitude'          => 'number',
		'_place_longitude'         => 'number',
		'_place_indoor_suitable'   => 'boolean',
		'_place_designer_tip'      => 'string',
		'_place_rating'            => 'number',
		'_place_review_count'      => 'integer',
	);

	foreach ( $meta_fields as $key => $type ) {
		register_post_meta( 'dalat_place', $key, array(
			'show_in_rest'  => true,
			'single'        => true,
			'type'          => $type,
			'auth_callback' => function() {
				return current_user_can( 'edit_posts' );
			},
		) );
	}
}

// =============================================================================
// Admin Meta Box for Place custom fields
// =============================================================================

add_action( 'add_meta_boxes', 'dalatvibe_place_meta_boxes' );

function dalatvibe_place_meta_boxes() {
	add_meta_box(
		'dalatvibe_place_details',
		'Place Details',
		'dalatvibe_place_meta_box_html',
		'dalat_place',
		'normal',
		'high'
	);
}

function dalatvibe_place_meta_box_html( $post ) {
	wp_nonce_field( 'dalatvibe_place_meta', 'dalatvibe_place_nonce' );

	$fields = array(
		'_place_title_vi'         => array( 'label' => 'Title (Vietnamese)',      'type' => 'text' ),
		'_place_location'         => array( 'label' => 'Location',               'type' => 'text' ),
		'_place_location_vi'      => array( 'label' => 'Location (Vietnamese)',   'type' => 'text' ),
		'_place_description_vi'   => array( 'label' => 'Description (Vietnamese)','type' => 'textarea' ),
		'_place_image_url'        => array( 'label' => 'Image URL',              'type' => 'url' ),
		'_place_google_maps_link' => array( 'label' => 'Google Maps Link',       'type' => 'url' ),
		'_place_opening_hours'    => array( 'label' => 'Opening Hours',          'type' => 'text' ),
		'_place_phone'            => array( 'label' => 'Phone',                  'type' => 'text' ),
		'_place_latitude'         => array( 'label' => 'Latitude',               'type' => 'number' ),
		'_place_longitude'        => array( 'label' => 'Longitude',              'type' => 'number' ),
		'_place_indoor_suitable'  => array( 'label' => 'Indoor Suitable',        'type' => 'checkbox' ),
		'_place_designer_tip'     => array( 'label' => "Designer's Tip",         'type' => 'textarea' ),
	);

	echo '<table class="form-table"><tbody>';
	foreach ( $fields as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		echo '<tr><th><label for="' . esc_attr( $key ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';

		if ( 'textarea' === $field['type'] ) {
			echo '<textarea id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" rows="3" class="large-text">' . esc_textarea( $value ) . '</textarea>';
		} elseif ( 'checkbox' === $field['type'] ) {
			echo '<input type="checkbox" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="1" ' . checked( $value, '1', false ) . ' />';
		} elseif ( 'number' === $field['type'] ) {
			echo '<input type="number" step="any" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="regular-text" />';
		} else {
			echo '<input type="' . esc_attr( $field['type'] ) . '" id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '" value="' . esc_attr( $value ) . '" class="large-text" />';
		}

		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

add_action( 'save_post_dalat_place', 'dalatvibe_save_place_meta' );

function dalatvibe_save_place_meta( $post_id ) {
	if ( ! isset( $_POST['dalatvibe_place_nonce'] ) || ! wp_verify_nonce( $_POST['dalatvibe_place_nonce'], 'dalatvibe_place_meta' ) ) {
		return;
	}

	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}

	$text_fields = array(
		'_place_title_vi', '_place_location', '_place_location_vi',
		'_place_description_vi', '_place_image_url', '_place_google_maps_link',
		'_place_opening_hours', '_place_phone', '_place_designer_tip',
	);

	foreach ( $text_fields as $key ) {
		if ( isset( $_POST[ $key ] ) ) {
			update_post_meta( $post_id, $key, sanitize_text_field( $_POST[ $key ] ) );
		}
	}

	$number_fields = array( '_place_latitude', '_place_longitude' );
	foreach ( $number_fields as $key ) {
		if ( isset( $_POST[ $key ] ) && '' !== $_POST[ $key ] ) {
			update_post_meta( $post_id, $key, (float) $_POST[ $key ] );
		}
	}

	$indoor = isset( $_POST['_place_indoor_suitable'] ) ? '1' : '0';
	update_post_meta( $post_id, '_place_indoor_suitable', $indoor );
}
