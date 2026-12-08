<?php
/**
 * Plugin Name: RM Blocks
 * Description: Page-body section blocks for rm-portfolio.
 * Version: 1.0.0
 * Requires at least: 6.5
 * Requires PHP: 8.0
 * Author: Rus Miller
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/old-licenses/gpl-2.0.html
 * Text Domain: rm-blocks
 *
 * @package rm_blocks
 */

declare(strict_types=1);

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RM_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'RM_BLOCKS_URL', plugin_dir_url( __FILE__ ) );

require_once RM_BLOCKS_PATH . 'classes/class.autoloader.php';
