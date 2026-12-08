<?php
/**
 * Loads each block's class.block.php and registers block category.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Per-block PHP hooks + editor category.
 */
final class Block_Loader {

	public function __construct() {
		add_action( 'init', array( $this, 'load_block_classes' ) );
		add_filter( 'block_categories_all', array( $this, 'register_block_category' ), 10, 2 );
	}

	public function load_block_classes(): void {
		$blocks_dir = RM_BLOCKS_PATH . 'blocks';
		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		$block_dirs = glob( $blocks_dir . '/*', GLOB_ONLYDIR );
		if ( ! is_array( $block_dirs ) ) {
			return;
		}

		foreach ( $block_dirs as $block_dir ) {
			$class_file = $block_dir . '/class.block.php';
			if ( file_exists( $class_file ) ) {
				require_once $class_file;
			}
		}
	}

	/**
	 * @param array<int, array<string, mixed>> $categories Categories.
	 * @param mixed                             $context    Block editor context.
	 * @return array<int, array<string, mixed>>
	 */
	public function register_block_category( array $categories, $context ): array {
		return array_merge(
			array(
				array(
					'slug'  => 'rm',
					'title' => __( 'RM', 'rm-blocks' ),
				),
			),
			$categories
		);
	}
}

new Block_Loader();
