<?php
/**
 * Registers ACF blocks from block.json (namefcu-blocks / Lux pattern).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * register_block_type() for each block folder that has block.json.
 *
 * Each block.json should set acf.mode to "auto" so the block editor offers
 * both Preview and Edit (fields) modes via the toolbar toggle.
 */
final class Block_Registry {

	public function __construct() {
		add_action( 'init', array( $this, 'register_blocks' ), 5 );
	}

	public function register_blocks(): void {
		$blocks_dir = RM_BLOCKS_PATH . 'blocks';
		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		$block_dirs = glob( $blocks_dir . '/*', GLOB_ONLYDIR );
		if ( ! is_array( $block_dirs ) ) {
			return;
		}

		foreach ( $block_dirs as $block_dir ) {
			$block_json = $block_dir . '/block.json';
			if ( file_exists( $block_json ) ) {
				register_block_type( $block_dir );
			}
		}
	}
}

new Block_Registry();
