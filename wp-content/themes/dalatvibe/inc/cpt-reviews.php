<?php
/**
 * Custom Post Type: Review (dalat_review)
 *
 * @package DalatVibe
 */

add_action( 'init', 'dalatvibe_register_review_cpt' );

function dalatvibe_register_review_cpt() {
	register_post_type( 'dalat_review', array(
		'labels' => array(
			'name'               => 'Reviews',
			'singular_name'      => 'Review',
			'add_new_item'       => 'Add New Review',
			'edit_item'          => 'Edit Review',
			'all_items'          => 'All Reviews',
		),
		'public'       => false,
		'show_ui'      => true,
		'has_archive'  => false,
		'menu_icon'    => 'dashicons-star-filled',
		'supports'     => array( 'title', 'editor', 'author' ),
		'show_in_rest' => true,
	) );

	$meta_fields = array(
		'_review_rating'   => 'integer',
		'_review_place_id' => 'integer',
		'_review_language' => 'string',
		'_review_helpful'  => 'integer',
		'_review_tags'     => 'string',
	);

	foreach ( $meta_fields as $key => $type ) {
		register_post_meta( 'dalat_review', $key, array(
			'show_in_rest'  => true,
			'single'        => true,
			'type'          => $type,
		) );
	}
}
