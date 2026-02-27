<?php
namespace WRSP;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}



final class Plugin {

	private static ?Plugin $instance = null;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	private function __construct() {
		$this->includes();
		// Register ACF local fields as early as possible (before acf/init fires).
		\WRSP\Meta\Slot_ACF::register();
		$this->init_hooks();
	}



	    private function includes(): void {
            require_once WRSP_PATH . 'includes/post-types/class-slot-cpt.php';
            require_once WRSP_PATH . 'includes/meta/class-slot-meta.php';
            require_once WRSP_PATH . 'includes/meta/class-slot-acf.php';
            require_once WRSP_PATH . 'includes/blocks/class-slots-grid-block.php';
            require_once WRSP_PATH . 'includes/blocks/class-blocks.php';
			require_once WRSP_PATH . 'includes/blocks/class-slot-detail-block.php';
        }

	private function init_hooks(): void {
		add_action( 'init', [ $this, 'init' ] );
	}

	public function init(): void {
	\WRSP\PostTypes\Slot_CPT::register();
	\WRSP\Meta\Slot_Meta::register();
	\WRSP\Blocks\Blocks::register();
    }
}
