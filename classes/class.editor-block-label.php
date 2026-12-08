<?php
/**
 * Editor-only block type labels on RM ACF blocks.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Decorative uppercase labels for the block editor canvas.
 */
final class Editor_Block_Label {

	/** @var array<string, string> Block name => short label. */
	private const LABELS = array(
		'acf/rm-hero'     => 'HERO',
		'acf/rm-work'     => 'WORK',
		'acf/rm-services' => 'SERVICES',
		'acf/rm-process'  => 'PROCESS',
		'acf/rm-creative' => 'CREATIVE',
		'acf/rm-about'    => 'ABOUT',
		'acf/rm-contact'  => 'CONTACT',
	);

	/**
	 * @param array<string, mixed> $block      ACF block instance.
	 * @param bool                 $is_preview Editor canvas preview.
	 */
	public static function maybe_render( array $block, bool $is_preview ): void {
		if ( ! $is_preview || ! is_admin() ) {
			return;
		}

		$name = isset( $block['name'] ) ? (string) $block['name'] : '';
		if ( '' === $name || ! isset( self::LABELS[ $name ] ) ) {
			return;
		}

		printf(
			'<div class="rm-block-label" aria-hidden="true"><span class="rm-block-label-text">%s</span></div>',
			esc_html( self::LABELS[ $name ] )
		);
	}
}
