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
		$keys = array(
			'group_rm_page_gallery',
			'group_rm_project_fields',
			'post_type_rm_project',
			'group_rm_about',
			'group_rm_contact',
			'group_rm_creative',
			'group_rm_hero',
			'group_rm_process',
			'group_rm_services',
			'group_rm_work',
		);
		foreach ( $keys as $key ) {
			add_filter( 'acf/settings/save_json/key=' . $key, array( self::class, 'dir' ) );
		}
		add_filter( 'acf/settings/load_json', array( self::class, 'load_json_paths' ) );
	}

	public static function dir(): string {
		return RM_BLOCKS_PATH . 'acf-json';
	}

	/**
	 * @param array<int, string> $paths Existing load paths.
	 * @return array<int, string>
	 */
	public static function load_json_paths( array $paths ): array {
		if ( ! in_array( self::dir(), $paths, true ) ) {
			$paths[] = self::dir();
		}
		return $paths;
	}
}

Acf_Json::init();
