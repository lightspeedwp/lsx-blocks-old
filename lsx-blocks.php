<?php
/**
 * Plugin Name: LSX Blocks
 * Plugin URI: https://lsx.lsdev.biz/blocks/
 * Description: The LSX Blocks plugin gives you a collection of Gutenberg blocks that you can use and customize. All the blocks are built to work with our powerful LSX theme.
 * Author: LightSpeed
 * Author URI: https://www.lsdev.biz/
 * Version: 1.4.4
 * Requires at least: 6.0
 * Requires PHP: 8.3
 * Tested up to: 7.2
 * License: GPLv3 or later
 * License URI: https://www.gnu.org/licenses/gpl-3.0.html
 *
 * @package LSX BLOCKS
 */

define( 'LSX_BLOCKS_VER', '1.4.4' );

if ( ! function_exists( 'lsx_blocks_sanitize_color' ) ) {
	/**
	 * Returns a CSS colour that is safe inside a style attribute, or an empty string.
	 *
	 * @param mixed $color Hex, named, rgb(), hsl() or var() colour.
	 */
	function lsx_blocks_sanitize_color( $color ) {
		$color   = is_string( $color ) ? trim( $color ) : '';
		$pattern = '/^(#[0-9a-f]{3,8}|[a-z]+|(rgb|hsl)a?\([0-9a-z.,%\/\s+-]+\)|var\(\s*--[a-z0-9_-]+\s*\))$/i';
		return preg_match( $pattern, $color ) ? $color : '';
	}
}
define( 'LSX_BLOCKS_PATH', plugin_dir_path( __FILE__ ) );
define( 'LSX_BLOCKS_CORE', __FILE__ );
define( 'LSX_BLOCKS_URL', plugin_dir_url( __FILE__ ) );

/**
 * Exit if accessed directly
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Load internals.
require_once LSX_BLOCKS_PATH . 'classes/class-core.php';
$lsx_blocks = lsx\blocks\classes\Core::get_instance();
