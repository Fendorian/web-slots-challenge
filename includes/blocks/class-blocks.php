<?php
namespace WRSP\Blocks;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Blocks {

	public static function register(): void {
		// register blocks
		Slots_Grid_Block::register();
		Slot_Detail_Block::register();
	}

	public static function get_style_handle(): ?string {
		$should_enqueue = (bool) apply_filters( 'wrsp_enqueue_styles', true );
		if ( ! $should_enqueue ) {
			return null;
		}

		if ( ! wp_style_is( 'wrsp-blocks', 'registered' ) ) {
			wp_register_style(
				'wrsp-blocks',
				WRSP_URL . 'assets/css/blocks.css',
				[],
				WRSP_VERSION
			);
		}

		return 'wrsp-blocks';
	}
}
