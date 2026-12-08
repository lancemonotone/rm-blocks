<?php
/**
 * Button shortcode for theme `.btn` / `.btn-primary` markup (e.g. About WYSIWYG).
 *
 * Usage:
 *   [rm_button url="/music/"]Music[/rm_button]
 *   [rm_button url="/photography/" primary="1"]Photography[/rm_button]
 *
 * Adjacent buttons stay in a `<p>`; theme CSS (`p:has(> .btn)`) owns stack/row gap.
 * Fail Fast: no URL or empty label → no output.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Registers [rm_button], expands it in ACF WYSIWYG, and adds editor toolbar UI.
 */
final class Button_Shortcode {

	public function __construct() {
		add_action( 'init', array( $this, 'register' ) );
		add_filter( 'acf/format_value/type=wysiwyg', array( $this, 'format_wysiwyg' ), 20, 1 );
		add_filter( 'the_content', array( $this, 'coalesce_in_content' ), 12 );
		add_filter( 'mce_external_plugins', array( $this, 'mce_external_plugins' ) );
		add_filter( 'mce_buttons', array( $this, 'mce_buttons' ) );
		add_filter( 'acf/fields/wysiwyg/toolbars', array( $this, 'acf_toolbars' ) );
		add_action( 'enqueue_block_editor_assets', array( $this, 'enqueue_qtags' ) );
		add_action( 'acf/input/admin_enqueue_scripts', array( $this, 'enqueue_qtags' ) );
	}

	public function register(): void {
		add_shortcode( 'rm_button', array( $this, 'render' ) );
	}

	/**
	 * TinyMCE plugin script URL.
	 *
	 * @param array<string, string> $plugins External plugins.
	 * @return array<string, string>
	 */
	public function mce_external_plugins( array $plugins ): array {
		$plugins['rm_button'] = RM_BLOCKS_URL . 'assets/js/tinymce-rm-button.js';
		return $plugins;
	}

	/**
	 * Add control to the default TinyMCE row (Full toolbar / classic editor).
	 *
	 * @param list<string> $buttons Button ids.
	 * @return list<string>
	 */
	public function mce_buttons( array $buttons ): array {
		$buttons[] = 'rm_button';
		return $buttons;
	}

	/**
	 * Ensure Button appears on ACF Basic toolbar (About field uses Basic).
	 *
	 * @param array<string, array<int, list<string>>> $toolbars ACF toolbars.
	 * @return array<string, array<int, list<string>>>
	 */
	public function acf_toolbars( array $toolbars ): array {
		if ( isset( $toolbars['Basic'][1] ) && is_array( $toolbars['Basic'][1] ) ) {
			if ( ! in_array( 'rm_button', $toolbars['Basic'][1], true ) ) {
				$toolbars['Basic'][1][] = 'rm_button';
			}
		}
		if ( isset( $toolbars['Full'][1] ) && is_array( $toolbars['Full'][1] ) ) {
			if ( ! in_array( 'rm_button', $toolbars['Full'][1], true ) ) {
				$toolbars['Full'][1][] = 'rm_button';
			}
		}
		return $toolbars;
	}

	/**
	 * Text-mode Quicktags button (separate from TinyMCE plugin load).
	 */
	public function enqueue_qtags(): void {
		$path = RM_BLOCKS_PATH . 'assets/js/qtags-rm-button.js';
		if ( ! is_readable( $path ) ) {
			return;
		}
		$version = filemtime( $path );
		wp_enqueue_script(
			'rm-blocks-qtags-rm-button',
			RM_BLOCKS_URL . 'assets/js/qtags-rm-button.js',
			array( 'quicktags' ),
			false !== $version ? (string) $version : null,
			true
		);
	}

	/**
	 * Expand shortcodes in ACF WYSIWYG fields (block render skips the_content).
	 *
	 * @param mixed $value Field value.
	 * @return mixed
	 */
	public function format_wysiwyg( $value ) {
		if ( ! is_string( $value ) || '' === $value ) {
			return $value;
		}
		return self::coalesce_adjacent_buttons( do_shortcode( $value ) );
	}

	/**
	 * After core shortcode expand on post content, coalesce adjacent buttons into one `<p>`.
	 */
	public function coalesce_in_content( string $content ): string {
		return self::coalesce_adjacent_buttons( $content );
	}

	/**
	 * Coalesce paragraphs and legacy groups containing only RM buttons.
	 *
	 * Theme CSS (`p:has(> .btn)`) applies flex + gap; whitespace between anchors is stripped.
	 */
	public static function coalesce_adjacent_buttons( string $html ): string {
		if ( ! str_contains( $html, 'data-rm-button="1"' ) ) {
			return $html;
		}

		$button    = '<a class="btn(?: btn-primary)?" data-rm-button="1" href="[^"]*"(?: target="[^"]*")?(?: rel="[^"]*")?>[^<]*</a>';
		$spacing   = '(?:\s|&nbsp;)*';
		$run       = $button . '(?:' . $spacing . $button . ')*';
		$paragraph = '<p>' . $spacing . $run . $spacing . '</p>';
		$pattern   = '~<!--.*?(?:-->|$)|<(script|style|textarea|title|pre|code)\b[^>]*>.*?(?:</\1\s*>|$)'
			. '|(?P<group><div class="button-group">' . $spacing . $run . $spacing . '</div>'
			. '|' . $paragraph . '(?:\s*' . $paragraph . ')*)'
			. '|<(?:[^"\'<>]|"[^"]*"|\'[^\']*\')+>~is';

		$failed  = false;
		$updated = preg_replace_callback(
			$pattern,
			static function ( array $match ) use ( $button, &$failed ): string {
				if ( empty( $match['group'] ) ) {
					return $match[0];
				}

				$count = preg_match_all( '~' . $button . '~i', $match[0], $buttons );
				if ( false === $count ) {
					$failed = true;
					return $match[0];
				}
				if ( ! $count || ( 1 === $count && str_starts_with( $match[0], '<p>' ) ) ) {
					return $match[0];
				}

				return '<p>' . implode( '', $buttons[0] ) . '</p>';
			},
			$html
		);

		return $failed || null === $updated ? $html : $updated;
	}

	/**
	 * @param array<string, string> $atts    Shortcode attributes.
	 * @param string|null           $content Enclosed label.
	 */
	public function render( $atts, $content = null ): string {
		$atts = shortcode_atts(
			array(
				'url'     => '',
				'href'    => '',
				'primary' => '',
				'target'  => '',
				'rel'     => '',
			),
			is_array( $atts ) ? $atts : array(),
			'rm_button'
		);

		$url = trim( (string) $atts['url'] );
		if ( '' === $url ) {
			$url = trim( (string) $atts['href'] );
		}
		$label = trim( html_entity_decode( (string) $content, ENT_QUOTES | ENT_HTML5, 'UTF-8' ) );
		$label = wp_strip_all_tags( $label );

		if ( '' === $url || '' === $label ) {
			return '';
		}

		$classes = array( 'btn' );
		$primary = $atts['primary'];
		if ( '1' === $primary || 'true' === strtolower( $primary ) || 'yes' === strtolower( $primary ) ) {
			$classes[] = 'btn-primary';
		}

		$target = trim( (string) $atts['target'] );
		$rel    = trim( (string) $atts['rel'] );
		if ( '_blank' === $target && '' === $rel ) {
			$rel = 'noopener noreferrer';
		}

		$html  = '<a class="' . esc_attr( implode( ' ', $classes ) ) . '" data-rm-button="1" href="' . esc_url( $url ) . '"';
		if ( '' !== $target ) {
			$html .= ' target="' . esc_attr( $target ) . '"';
		}
		if ( '' !== $rel ) {
			$html .= ' rel="' . esc_attr( $rel ) . '"';
		}
		$html .= '>' . esc_html( $label ) . '</a>';

		return $html;
	}
}

new Button_Shortcode();
