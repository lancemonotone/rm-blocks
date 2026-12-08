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
 * The block metadata opts into ACF Blocks v3.
 */
final class Block_Registry {

	public function __construct() {
		add_action( 'init', array( $this, 'register_blocks' ), 5 );
		add_action( 'admin_notices', array( $this, 'dependency_notice' ) );
	}

	public function register_blocks(): void {
		if ( ! function_exists( 'acf_register_block_type' ) ) {
			return;
		}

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

	public function dependency_notice(): void {
		if ( ! function_exists( 'acf_register_block_type' ) && current_user_can( 'manage_options' ) ) {
			echo '<div class="notice notice-warning"><p>';
			echo esc_html__( 'RM Blocks requires Advanced Custom Fields Pro to display and edit its blocks.', 'rm-blocks' );
			echo '</p></div>';
		}
	}
}

new Block_Registry();
