<?php
/**
 * Normalizes malformed ACF repeater JSON in saved block markup.
 *
 * Some editor flows persist empty ACF repeaters as `"actions":""` inside
 * `<!-- wp:acf/* -->` block comments. ACF Pro expects arrays.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Rewrites known-bad `actions` repeater serialization for RM ACF blocks on save.
 */
final class Acf_Repeater_Actions_Save_Fix {

	public static function init(): void {
		add_filter( 'wp_insert_post_data', array( self::class, 'filter_insert_post_data' ), 20, 2 );
	}

	/**
	 * @param array<string, mixed> $data    An array of slashed post data.
	 * @param array<string, mixed> $postarr An array of sanitized (but *not* slashed) post data.
	 * @return array<string, mixed>
	 */
	public static function filter_insert_post_data( array $data, array $postarr ): array {
		unset( $postarr );

		if ( ! isset( $data['post_content'] ) || ! is_string( $data['post_content'] ) ) {
			return $data;
		}

		$content = (string) $data['post_content'];
		if ( '' === $content ) {
			return $data;
		}

		$fixed = (string) preg_replace(
			'/(<!--\s*wp:acf\/rm-hero\b[^>]*?"actions":)""/u',
			'$1[]',
			$content
		);
		$fixed = (string) preg_replace(
			'/(<!--\s*wp:acf\/rm-services\b[^>]*?"items":)""/u',
			'$1[]',
			$fixed
		);
		$fixed = (string) preg_replace(
			'/(<!--\s*wp:acf\/rm-process\b[^>]*?"items":)""/u',
			'$1[]',
			$fixed
		);
		$fixed = (string) preg_replace(
			'/(<!--\s*wp:acf\/rm-creative\b[^>]*?"items":)""/u',
			'$1[]',
			$fixed
		);

		if ( $fixed !== $content ) {
			$data['post_content'] = $fixed;
		}

		return $data;
	}
}

Acf_Repeater_Actions_Save_Fix::init();
