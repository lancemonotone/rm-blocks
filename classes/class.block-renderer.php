<?php
/**
 * Shared ACF block renderCallback (namefcu-blocks / Lux pattern).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Picks template-editor.php vs template.php and includes block template.
 */
final class Block_Renderer {

	/**
	 * @param array<string, mixed> $block      Block instance.
	 * @param string               $content    Inner content.
	 * @param bool                 $is_preview Editor preview.
	 * @param int|string           $post_id    Post ID.
	 */
	public static function render_block( $block, $content = '', $is_preview = false, $post_id = 0 ): void {
		if ( ! is_array( $block ) || ! function_exists( 'acf_register_block_type' ) ) {
			return;
		}

		$name = $block['name'] ?? '';
		if ( ! is_string( $name ) || ! preg_match( '~^acf/(rm-[a-z0-9-]+)$~D', $name, $matches ) ) {
			return;
		}

		$root = realpath( RM_BLOCKS_PATH . 'blocks' );
		$path = false !== $root ? $root . DIRECTORY_SEPARATOR . $matches[1] : '';
		if ( '' === $path || ! is_file( $path . '/block.json' ) ) {
			return;
		}

		$is_editor = $is_preview && is_admin();
		$template  = $is_editor && is_file( $path . '/template-editor.php' ) ? 'template-editor.php' : 'template.php';

		$template_path = realpath( $path . '/' . $template );
		if ( false === $template_path || dirname( $template_path ) !== $path || ! is_file( $template_path ) || ! is_readable( $template_path ) ) {
			return;
		}

		include $template_path;

		if ( $is_editor ) {
			Editor_Block_Label::maybe_render( $block, true );
		}
	}
}

new Block_Renderer();
