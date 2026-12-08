<?php
/**
 * Loads each block's fields.json into ACF (namefcu-blocks / Lux pattern).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Registers local field groups from JSON on acf/init.
 */
final class Field_Groups {

	/**
	 * @var array<string, true>
	 */
	private array $registered_groups = array();

	public function __construct() {
		add_action( 'acf/init', array( $this, 'register_field_groups' ), 20 );
	}

	public function register_field_groups(): void {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		$this->register_plugin_field_groups();
		$this->register_block_fields();
	}

	private function register_plugin_field_groups(): void {
		$dirs = array(
			RM_BLOCKS_PATH . 'acf',
			RM_BLOCKS_PATH . 'acf-json',
		);

		foreach ( $dirs as $acf_dir ) {
			if ( ! is_dir( $acf_dir ) ) {
				continue;
			}

			$files = glob( $acf_dir . '/group_*.json' );
			if ( ! is_array( $files ) ) {
				continue;
			}

			foreach ( $files as $file ) {
				$this->register_field_group_file( $file );
			}
		}
	}

	private function register_block_fields(): void {
		$blocks_dir = RM_BLOCKS_PATH . 'blocks';
		if ( ! is_dir( $blocks_dir ) ) {
			return;
		}

		$block_dirs = glob( $blocks_dir . '/*', GLOB_ONLYDIR );
		if ( ! is_array( $block_dirs ) ) {
			return;
		}

		foreach ( $block_dirs as $block_dir ) {
			$block_name = basename( $block_dir );
			$this->register_block_field_group( $block_name );
		}
	}

	private function register_block_field_group( string $block_name ): void {
		$fields_file = RM_BLOCKS_PATH . 'blocks/' . $block_name . '/fields.json';
		$this->register_field_group_file( $fields_file, 'group_' . sanitize_title( $block_name ) );
	}

	/**
	 * @param string $fields_file Absolute path to a field group JSON file.
	 * @param string $fallback_key Used when JSON omits `key`.
	 */
	private function register_field_group_file( string $fields_file, string $fallback_key = '' ): void {
		if ( ! file_exists( $fields_file ) ) {
			return;
		}

		$raw = file_get_contents( $fields_file );
		if ( false === $raw ) {
			return;
		}

		/** @var array<string, mixed>|null $fields_config */
		$fields_config = json_decode( $raw, true );

		if ( JSON_ERROR_NONE !== json_last_error() || ! is_array( $fields_config ) ) {
			return;
		}

		if ( empty( $fields_config['key'] ) ) {
			if ( '' === $fallback_key ) {
				$fallback_key = 'group_' . sanitize_title( basename( $fields_file, '.json' ) );
			}
			$fields_config['key'] = $fallback_key;
		}

		$key = (string) $fields_config['key'];
		if ( isset( $this->registered_groups[ $key ] ) ) {
			return;
		}

		acf_add_local_field_group( $fields_config );
		$this->registered_groups[ $key ] = true;
	}
}

new Field_Groups();
