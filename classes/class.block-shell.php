<?php
/**
 * Shared outer &lt;section&gt; wrapper for page-body section blocks.
 *
 * Section blocks own `.container` (theme main does not wrap content width).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Opens/closes the section landmark with layout class + block supports (anchor).
 */
final class Block_Shell {

	/**
	 * @param array<string, mixed> $block       Block instance (from template).
	 * @param string               $layout_slug Layout key: hero, work, …
	 * @param string               $labelledby  Optional heading element id for aria-labelledby.
	 */
	public static function open( array $block, string $layout_slug, string $labelledby = '' ): void {
		$classes = array(
			'container',
			sanitize_html_class( $layout_slug ),
		);

		if ( ! empty( $block['className'] ) ) {
			foreach ( array_filter( explode( ' ', (string) $block['className'] ) ) as $cn ) {
				$classes[] = sanitize_html_class( $cn );
			}
		}

		$class_string = implode( ' ', array_map( 'sanitize_html_class', $classes ) );

		$extra = array();
		if ( '' !== $labelledby ) {
			$extra['aria-labelledby'] = $labelledby;
		}

		// get_block_wrapper_attributes() requires WP_Block_Supports::$block_to_render.
		// ACF editor preview can run templates without that context.
		if ( is_array( \WP_Block_Supports::$block_to_render ) ) {
			$wrapper_attrs = get_block_wrapper_attributes(
				array_merge(
					array(
						'class' => $class_string,
					),
					$extra
				)
			);
		} else {
			$parts = array( 'class="' . esc_attr( $class_string ) . '"' );
			if ( ! empty( $block['anchor'] ) ) {
				$parts[] = 'id="' . esc_attr( (string) $block['anchor'] ) . '"';
			}
			foreach ( $extra as $attr => $value ) {
				$parts[] = esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
			}
			$wrapper_attrs = implode( ' ', $parts );
		}

		echo '<section ' . $wrapper_attrs . '>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Heading ID for this render's aria-labelledby reference.
	 *
	 * @param array<string, mixed> $block       Block instance.
	 * @param string               $layout_slug Layout key.
	 */
	public static function heading_id( array $block, string $layout_slug ): string {
		$base = sanitize_html_class( (string) ( $block['id'] ?? '' ) );
		return wp_unique_id( ( '' !== $base ? $base : 'rm-' . $layout_slug ) . '-heading-' );
	}

	public static function close(): void {
		echo '</section>';
	}
}
