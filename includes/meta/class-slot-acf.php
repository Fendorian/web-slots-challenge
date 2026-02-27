<?php
namespace WRSP\Meta;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Slot_ACF {

	public static function register(): void {
		// Register local field group once ACF is ready.
		add_action( 'acf/init', [ __CLASS__, 'register_group' ] );
	}

	public static function register_group(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group( [
			'key'                   => 'group_wrsp_slot_fields',
			'title'                 => 'Slot Fields',
			'fields'                => [
				[
					'key'      => 'field_wrsp_star_rating',
					'label'    => 'Star Rating',
					'name'     => 'wrsp_star_rating',
					'type'     => 'number',
					'required' => 1,
					'min'      => 1,
					'max'      => 5,
					'step'     => 1,
				],
				[
					'key'      => 'field_wrsp_provider_name',
					'label'    => 'Provider Name',
					'name'     => 'wrsp_provider_name',
					'type'     => 'text',
					'required' => 1,
				],
				[
					'key'      => 'field_wrsp_rtp',
					'label'    => 'RTP',
					'name'     => 'wrsp_rtp',
					'type'     => 'number',
					'required' => 0,
					'step'     => 0.01,
					'prepend'  => '',
					'append'   => '%',
				],
				[
					'key'      => 'field_wrsp_min_wager',
					'label'    => 'Minimum Wager',
					'name'     => 'wrsp_min_wager',
					'type'     => 'number',
					'required' => 1,
					'step'     => 0.01,
				],
				[
					'key'      => 'field_wrsp_max_wager',
					'label'    => 'Maximum Wager',
					'name'     => 'wrsp_max_wager',
					'type'     => 'number',
					'required' => 1,
					'step'     => 0.01,
				],
			],
			'location'              => [
				[
					[
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'slot',
					],
				],
			],
			'menu_order'            => 0,
			'position'              => 'normal',
			'style'                 => 'default',
			'label_placement'       => 'top',
			'instruction_placement' => 'label',
			'hide_on_screen'        => '',
			'active'                => true,
			'description'           => '',
		] );
	}
}
