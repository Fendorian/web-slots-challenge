<?php
namespace WRSP\PostTypes;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slot_CPT {

	public static function register(): void {
		$labels = [
			'name'               => __( 'Slots', 'slots-pages' ),
			'singular_name'      => __( 'Slot', 'slots-pages' ),
			'add_new'            => __( 'Add New', 'slots-pages' ),
			'add_new_item'       => __( 'Add New Slot', 'slots-pages' ),
			'edit_item'          => __( 'Edit Slot', 'slots-pages' ),
			'new_item'           => __( 'New Slot', 'slots-pages' ),
			'view_item'          => __( 'View Slot', 'slots-pages' ),
			'search_items'       => __( 'Search Slots', 'slots-pages' ),
			'not_found'          => __( 'No slots found.', 'slots-pages' ),
			'not_found_in_trash' => __( 'No slots found in Trash.', 'slots-pages' ),
			'menu_name'          => __( 'Slots', 'slots-pages' ),
		];

		$args = [
			'labels'             => $labels,
			'public'             => true,
			'show_in_rest'       => true,
			'has_archive'        => true,
			'rewrite'            => [ 'slug' => 'slots' ],
			'menu_position'      => 20,
			'menu_icon'          => 'dashicons-tickets-alt',
			'supports'           => [ 'title', 'editor', 'thumbnail' ],
		];

		register_post_type( 'slot', $args );
	}
}