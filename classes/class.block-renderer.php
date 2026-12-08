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
		if ( ! is_array( $block ) ) {
			return;
		}

		$path = isset( $block['path'] ) ? (string) $block['path'] : '';
		if ( '' === $path ) {
			$name = isset( $block['name'] ) ? (string) $block['name'] : '';
			if ( str_starts_with( $name, 'acf/' ) ) {
				$slug = substr( $name, 4 );
				$path = RM_BLOCKS_PATH . 'blocks/' . $slug;
			}
		}
		if ( '' === $path || ! is_dir( $path ) ) {
			return;
		}

		$is_editor = $is_preview && is_admin();
		$template  = $is_editor ? 'template-editor.php' : 'template.php';

		$template_path = rtrim( $path, '/\\' ) . '/' . $template;

		if ( ! file_exists( $template_path ) ) {
			$template      = 'template.php';
			$template_path = rtrim( $path, '/\\' ) . '/' . $template;
			if ( ! file_exists( $template_path ) ) {
				return;
			}
		}

		include $template_path;

		if ( $is_editor ) {
			Editor_Block_Label::maybe_render( $block, true );
		}
	}
}

new Block_Renderer();
