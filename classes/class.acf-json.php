<?php
/**
 * ACF local JSON under this plugin (CPT / field groups / taxonomies).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Points ACF save/load JSON at rm-blocks/acf-json.
 */
final class Acf_Json {

	public static function init(): void {
		add_filter( 'acf/settings/save_json', array( self::class, 'save_json_path' ) );
		add_filter( 'acf/settings/load_json', array( self::class, 'load_json_paths' ) );
	}

	public static function dir(): string {
		return RM_BLOCKS_PATH . 'acf-json';
	}

	/**
	 * @param string $path Default ACF save path.
	 */
	public static function save_json_path( string $path ): string {
		unset( $path );
		return self::dir();
	}

	/**
	 * @param array<int, string> $paths Existing load paths.
	 * @return array<int, string>
	 */
	public static function load_json_paths( array $paths ): array {
		$paths[] = self::dir();
		return $paths;
	}
}

Acf_Json::init();
