<?php
namespace WRSP\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slot_Detail_Block {

	public static function register(): void {

		// Editor script (no build step).
		wp_register_script(
			'wrsp-slot-detail-editor',
			WRSP_URL . 'assets/js/slot-detail-editor.js',
			[ 'wp-blocks', 'wp-element', 'wp-editor', 'wp-components', 'wp-i18n' ],
			WRSP_VERSION,
			true
		);

		$style_handle = Blocks::get_style_handle();

		$args = [
			'api_version'     => 2,
			'editor_script'   => 'wrsp-slot-detail-editor',
			'render_callback' => [ __CLASS__, 'render' ],
		];

		if ( $style_handle ) {
			$args['style'] = $style_handle;
		}

		register_block_type( 'wrsp/slot-detail', $args );

		// Auto-append Slot Detail block on single slot pages (optional).
		add_filter( 'the_content', [ __CLASS__, 'maybe_auto_append' ], 15 );
	}

	public static function maybe_auto_append( string $content ): string {
		if ( is_admin() ) {
			return $content;
		}
		if ( ! is_singular( 'slot' ) ) {
			return $content;
		}
		if ( ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		if ( has_block( 'wrsp/slot-detail', $content ) ) {
			return $content;
		}

		$post_id = get_the_ID();
		$enabled = (bool) apply_filters( 'wrsp_auto_append_slot_detail', true, $post_id );
		if ( ! $enabled ) {
			return $content;
		}

		$detail = self::render();
		if ( $detail === '' ) {
			return $content;
		}

		return $content . "\n\n" . $detail;
	}

	public static function render(): string {

		if ( ! is_singular( 'slot' ) ) {
			return '';
		}

		$slot_id = get_the_ID();

		$rating_raw   = get_post_meta( $slot_id, 'wrsp_star_rating', true );
		$provider_raw = get_post_meta( $slot_id, 'wrsp_provider_name', true );
		$rtp_raw      = get_post_meta( $slot_id, 'wrsp_rtp', true );
		$min_raw      = get_post_meta( $slot_id, 'wrsp_min_wager', true );
		$max_raw      = get_post_meta( $slot_id, 'wrsp_max_wager', true );

		$rating_i = $rating_raw !== '' ? (int) $rating_raw : 0;
		if ( $rating_i < 0 ) { $rating_i = 0; }
		if ( $rating_i > 5 ) { $rating_i = 5; }

		$provider = is_string( $provider_raw ) ? trim( $provider_raw ) : '';
		$rtp      = ( $rtp_raw !== '' && $rtp_raw !== null ) ? (float) $rtp_raw : null;
		$min      = ( $min_raw !== '' && $min_raw !== null ) ? (float) $min_raw : null;
		$max      = ( $max_raw !== '' && $max_raw !== null ) ? (float) $max_raw : null;

		$data = [
			'slot_id'   => $slot_id,
			'rating'    => $rating_i,
			'provider'  => $provider,
			'rtp'       => $rtp,
			'min_wager' => $min,
			'max_wager' => $max,
		];

		// ✅ Hook: allow overriding/extending data (per site).
		$data = apply_filters( 'wrsp_slot_detail_data', $data, $slot_id );

		$stars = ( ! empty( $data['rating'] ) )
			? str_repeat( '★', max( 0, min( 5, (int) $data['rating'] ) ) )
			: '';

		$provider_out = isset( $data['provider'] ) ? (string) $data['provider'] : '';
		$rtp_out      = array_key_exists( 'rtp', $data ) ? $data['rtp'] : null;
		$min_out      = array_key_exists( 'min_wager', $data ) ? $data['min_wager'] : null;
		$max_out      = array_key_exists( 'max_wager', $data ) ? $data['max_wager'] : null;

		ob_start();
		?>
		<section class="wrsp-slot-detail" aria-label="<?php echo esc_attr__( 'Slot details', 'slots-pages' ); ?>">
			<h2 class="wrsp-slot-detail__heading"><?php echo esc_html__( 'Slot Details', 'slots-pages' ); ?></h2>

			<ul class="wrsp-slot-detail__list">
				<?php if ( $stars !== '' ) : ?>
					<li><strong><?php echo esc_html__( 'Rating:', 'slots-pages' ); ?></strong> <?php echo esc_html( $stars ); ?></li>
				<?php endif; ?>

				<?php if ( $provider_out !== '' ) : ?>
					<li><strong><?php echo esc_html__( 'Provider:', 'slots-pages' ); ?></strong> <?php echo esc_html( $provider_out ); ?></li>
				<?php endif; ?>

				<?php if ( $rtp_out !== '' && $rtp_out !== null ) : ?>
					<li><strong><?php echo esc_html__( 'RTP:', 'slots-pages' ); ?></strong> <?php echo esc_html( (float) $rtp_out ); ?>%</li>
				<?php endif; ?>

				<?php if ( $min_out !== '' && $min_out !== null ) : ?>
					<li><strong><?php echo esc_html__( 'Min Wager:', 'slots-pages' ); ?></strong> <?php echo esc_html( (float) $min_out ); ?></li>
				<?php endif; ?>

				<?php if ( $max_out !== '' && $max_out !== null ) : ?>
					<li><strong><?php echo esc_html__( 'Max Wager:', 'slots-pages' ); ?></strong> <?php echo esc_html( (float) $max_out ); ?></li>
				<?php endif; ?>
			</ul>
		</section>
		<?php

		$html = (string) ob_get_clean();

		// ✅ Hook: allow overriding markup (per site).
		return (string) apply_filters( 'wrsp_slot_detail_markup', $html, $slot_id, $data );
	}
}
