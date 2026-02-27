<?php
namespace WRSP\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slots_Grid_Block {

	public static function register(): void {

		// Editor script (no build step).
		wp_register_script(
			'wrsp-slots-grid-editor',
			WRSP_URL . 'assets/js/slots-grid-editor.js',
			[ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n' ],
			WRSP_VERSION,
			true
		);

		$style_handle = Blocks::get_style_handle();

		$args = [
			'api_version'     => 2,
			'editor_script'   => 'wrsp-slots-grid-editor',
			'render_callback' => [ __CLASS__, 'render' ],
			'attributes'      => [
				'limit' => [
					'type'    => 'number',
					'default' => 6,
				],
				'sortMode' => [
					'type'    => 'string',
					'default' => 'recent', // recent | random
				],
			],
		];

		if ( $style_handle ) {
			$args['style'] = $style_handle;
		}

		register_block_type( 'wrsp/slots-grid', $args );
	}

	public static function render( array $attributes ): string {

		$limit    = isset( $attributes['limit'] ) ? (int) $attributes['limit'] : 6;
		$sortMode = isset( $attributes['sortMode'] ) ? (string) $attributes['sortMode'] : 'recent';

		// Safety bounds.
		if ( $limit < 1 ) {
			$limit = 1;
		}
		if ( $limit > 50 ) {
			$limit = 50;
		}

		$args = [
			'post_type'      => 'slot',
			'posts_per_page' => $limit,
			'post_status'    => 'publish',
		];

		if ( $sortMode === 'random' ) {
			$args['orderby'] = 'rand';
		} else {
			$args['orderby'] = 'modified';
			$args['order']   = 'DESC';
		}

		$q = new \WP_Query( $args );

		if ( ! $q->have_posts() ) {
			return '<div class="wrsp-slots-grid wrsp-slots-grid--empty">No slots found.</div>';
		}

		ob_start();
		?>
		<div class="wrsp-slots-grid">
			<div class="wrsp-slots-grid__items">
				<?php while ( $q->have_posts() ) : $q->the_post(); ?>
					<?php
					$slot_id = get_the_ID();
					$rating  = get_post_meta( $slot_id, 'wrsp_star_rating', true );
					$rating  = $rating !== '' ? (int) $rating : 0;

					// Build card HTML so it can be overridden per site.
					ob_start();
					?>
					<article class="wrsp-slot-card">
						<a class="wrsp-slot-card__thumb" href="<?php echo esc_url( get_permalink( $slot_id ) ); ?>">
							<?php if ( has_post_thumbnail( $slot_id ) ) : ?>
								<?php echo get_the_post_thumbnail( $slot_id, 'medium' ); ?>
							<?php else : ?>
								<div class="wrsp-slot-card__thumb--placeholder"></div>
							<?php endif; ?>
						</a>

						<h3 class="wrsp-slot-card__title">
							<a href="<?php echo esc_url( get_permalink( $slot_id ) ); ?>">
								<?php echo esc_html( get_the_title( $slot_id ) ); ?>
							</a>
						</h3>

						<div class="wrsp-slot-card__rating">
							<?php echo esc_html( str_repeat( '★', max( 0, min( 5, $rating ) ) ) ); ?>
						</div>

						<a class="wrsp-slot-card__more" href="<?php echo esc_url( get_permalink( $slot_id ) ); ?>">
							<?php echo esc_html__( 'More Info', 'slots-pages' ); ?>
						</a>
					</article>
					<?php
					$card_html = (string) ob_get_clean();

					// ✅ Override hook (markup per card)
					echo apply_filters( 'wrsp_slot_card_markup', $card_html, $slot_id );
					?>
				<?php endwhile; ?>
			</div>
		</div>
		<?php

		wp_reset_postdata();

		$html = (string) ob_get_clean();

		// ✅ Bonus hook (override entire wrapper)
		return (string) apply_filters( 'wrsp_slots_grid_wrapper_markup', $html, $attributes );
	}
}
