<?php
/**
 * Loads sibling class.*.php files (namefcu-blocks / Lux pattern).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Glob-require plugin classes (excluding this file).
 */
final class Autoloader {

	public function __construct() {
		$dir = dirname( __FILE__ );
		foreach ( glob( $dir . '/class.*.php' ) as $file ) {
			if ( 'class.autoloader.php' === basename( $file ) ) {
				continue;
			}
			require_once $file;
		}
	}
}

new Autoloader();
