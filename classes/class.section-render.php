<?php
/**
 * Shared helpers for section blocks (called from each block template.php).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Link helpers for ACF link fields / action rows.
 */
final class Section_Render {

	/**
	 * Normalize ACF link field (array), URL string, or empty.
	 *
	 * @param mixed $value Field value from `link` field.
	 */
	public static function link_href( mixed $value ): string {
		if ( is_string( $value ) ) {
			return $value;
		}
		if ( is_array( $value ) && isset( $value['url'] ) && is_string( $value['url'] ) ) {
			return $value['url'];
		}
		return '';
	}

	/**
	 * Target and rel from ACF link array (e.g. open in new tab).
	 *
	 * @param mixed $value Field value from `link` field.
	 * @return array{0: string, 1: string} [target, rel] Empty strings when unused.
	 */
	public static function link_target_and_rel( mixed $value ): array {
		if ( ! is_array( $value ) || empty( $value['target'] ) || ! is_string( $value['target'] ) ) {
			return array( '', '' );
		}
		$target = $value['target'];
		if ( '_blank' === $target ) {
			return array( '_blank', 'noopener noreferrer' );
		}
		return array( $target, '' );
	}

	/**
	 * Anchor text from ACF link `title`.
	 *
	 * @param mixed  $value        Link field value.
	 * @param string $legacy_label Optional fallback label.
	 */
	public static function link_anchor_text( mixed $value, string $legacy_label = '' ): string {
		if ( is_array( $value ) && isset( $value['title'] ) && is_string( $value['title'] ) ) {
			$t = trim( $value['title'] );
			if ( '' !== $t ) {
				return $t;
			}
		}
		return trim( $legacy_label );
	}
}
