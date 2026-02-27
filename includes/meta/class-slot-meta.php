<?php
namespace WRSP\Meta;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slot_Meta {

	public const POST_TYPE = 'slot';

	public static function register(): void {
		// Register meta so it's typed and REST-friendly.
		register_post_meta( self::POST_TYPE, 'wrsp_star_rating', [
			'type'              => 'integer',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => [ __CLASS__, 'sanitize_star_rating' ],
			'auth_callback'     => [ __CLASS__, 'auth_callback' ],
		] );

		register_post_meta( self::POST_TYPE, 'wrsp_provider_name', [
			'type'              => 'string',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => 'sanitize_text_field',
			'auth_callback'     => [ __CLASS__, 'auth_callback' ],
		] );

		register_post_meta( self::POST_TYPE, 'wrsp_rtp', [
			'type'              => 'number',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => [ __CLASS__, 'sanitize_float' ],
			'auth_callback'     => [ __CLASS__, 'auth_callback' ],
		] );

		register_post_meta( self::POST_TYPE, 'wrsp_min_wager', [
			'type'              => 'number',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => [ __CLASS__, 'sanitize_float' ],
			'auth_callback'     => [ __CLASS__, 'auth_callback' ],
		] );

		register_post_meta( self::POST_TYPE, 'wrsp_max_wager', [
			'type'              => 'number',
			'single'            => true,
			'show_in_rest'      => true,
			'sanitize_callback' => [ __CLASS__, 'sanitize_float' ],
			'auth_callback'     => [ __CLASS__, 'auth_callback' ],
		] );

		// Extra safety: enforce constraints on save (covers ACF and manual meta updates).
		add_action( 'save_post_' . self::POST_TYPE, [ __CLASS__, 'on_save' ], 10, 2 );
	}

	public static function auth_callback(): bool {
		return current_user_can( 'edit_posts' );
	}

	public static function sanitize_star_rating( $value ) {
		$rating = absint( $value );
		if ( $rating < 1 ) { $rating = 1; }
		if ( $rating > 5 ) { $rating = 5; }
		return $rating;
	}

	public static function sanitize_float( $value ) {
		if ( $value === '' || $value === null ) {
			return null;
		}
		return (float) $value;
	}

	public static function on_save( int $post_id, \WP_Post $post ): void {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) { return; }
		if ( wp_is_post_revision( $post_id ) ) { return; }
		if ( ! current_user_can( 'edit_post', $post_id ) ) { return; }

		// Clamp rating again.
		$rating = get_post_meta( $post_id, 'wrsp_star_rating', true );
		if ( $rating !== '' ) {
			update_post_meta( $post_id, 'wrsp_star_rating', self::sanitize_star_rating( $rating ) );
		}

		// Ensure min <= max if both set.
		$min = get_post_meta( $post_id, 'wrsp_min_wager', true );
		$max = get_post_meta( $post_id, 'wrsp_max_wager', true );

		if ( $min !== '' && $max !== '' ) {
			$min_f = (float) $min;
			$max_f = (float) $max;
			if ( $min_f > $max_f ) {
				// Swap to keep data consistent.
				update_post_meta( $post_id, 'wrsp_min_wager', $max_f );
				update_post_meta( $post_id, 'wrsp_max_wager', $min_f );
			}
		}
	}
}