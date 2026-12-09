<?php
/**
 * Standalone regression checks for the plugin's hooks and templates.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

use Rm_Blocks\Block_Renderer;
use Rm_Blocks\Button_Shortcode;

if ( 'cli' !== PHP_SAPI ) {
	exit;
}

define( 'RM_BLOCKS_PATH', dirname( __DIR__ ) . '/' );

function add_filter( $hook, $callback, $priority = 10 ) {
	$GLOBALS['hooks'][ $hook ][ $priority ][] = $callback;
}

function add_action( ...$args ) {
	add_filter( ...$args );
}

function run_hook( $hook, $value = null ) {
	$callbacks = $GLOBALS['hooks'][ $hook ] ?? array();
	ksort( $callbacks );
	foreach ( $callbacks as $group ) {
		foreach ( $group as $callback ) {
			$value = $callback( $value );
		}
	}
	return $value;
}

function capture( callable $callback ): string {
	ob_start();
	$callback();
	return ob_get_clean();
}

function check( bool $passed, string $message ): void {
	if ( ! $passed ) {
		throw new RuntimeException( $message );
	}
}

function current_user_can( $capability, $id = 0 ) {
	return 'manage_options' === $capability ? $GLOBALS['admin'] : 2 === $id && $GLOBALS['can_edit_project'];
}

function __( $text ) { return $text; }
function esc_html__( $text ) { return esc_html( $text ); }
function esc_attr__( $text ) { return esc_attr( $text ); }
function esc_html( $text ) { return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8', false ); }
function esc_attr( $text ) { return esc_html( $text ); }
function esc_url( $url ) { return esc_attr( $url ); }
function sanitize_html_class( $text ) { return preg_replace( '/[^a-z0-9_-]/i', '', $text ); }
function sanitize_title( $text ) { return $text; }
function is_admin() { return $GLOBALS['admin']; }
function add_shortcode( ...$args ) {}
function shortcode_exists( $tag ) { return false; }
function shortcode_atts( $defaults, $atts ) { return array_replace( $defaults, $atts ); }
function wp_strip_all_tags( $text ) { return strip_tags( $text ); }
function wp_unique_id( $prefix ) {
	static $id = 0;
	return $prefix . ++$id;
}

function register_block_type( $path ) {
	$GLOBALS['registered_blocks'][] = basename( $path );
}

class WP_Block_Supports {
	public static $block_to_render = null;
}

class WP_Post {
	public string $post_type = 'project';

	public function __construct( public int $ID, public string $post_status, public string $post_password = '' ) {}
}

$GLOBALS['admin'] = true;
$GLOBALS['can_edit_project'] = false;
$GLOBALS['registered_blocks'] = array();
require RM_BLOCKS_PATH . 'classes/class.autoloader.php';

$with_acf = ! in_array( '--without-acf', $argv, true );
if ( ! $with_acf ) {
	run_hook( 'init' );
	check( array() === $GLOBALS['registered_blocks'], 'Blocks registered without ACF Pro' );
	check( '' === capture( static fn() => Block_Renderer::render_block( array( 'name' => 'acf/rm-work' ) ) ), 'Rendered without ACF Pro' );
	check( str_contains( capture( static fn() => run_hook( 'admin_notices' ) ), 'requires Advanced Custom Fields Pro' ), 'Missing administrator notice' );
	$GLOBALS['admin'] = false;
	check( '' === capture( static fn() => run_hook( 'admin_notices' ) ), 'Notice shown to a non-administrator' );
	echo "Dependency checks passed.\n";
	exit;
}

// Conditional declarations keep the no-ACF run free of ACF functions.
if ( $with_acf ) {
	function acf_register_block_type() {}
	function acf_is_local_field_group( $key ) { return isset( $GLOBALS['acf_groups'][ $key ] ); }
	function acf_add_local_field_group( $group ) {
		check( ! acf_is_local_field_group( $group['key'] ), 'Duplicate field group registration' );
		$GLOBALS['acf_groups'][ $group['key'] ] = $group;
	}
	function get_fields() { return $GLOBALS['fields']; }
	function get_field( $field, $id ) {
		$GLOBALS['field_reads'][] = $id;
		return 'project_gallery' === $field ? array( array( 'ID' => 10, 'url' => "/gallery-$id.jpg", 'alt' => 'Gallery <caption>' ) ) : "metadata-$id";
	}
}

function get_permalink( $post ) { return "/project/$post->ID"; }
function get_the_title( $post ) { return 'Project <title>'; }
function get_post_thumbnail_id( $id ) { return 9; }
function get_post( $id ) { return $GLOBALS['posts'][ $id ] ?? null; }
function get_post_meta( ...$args ) { return ''; }
function get_the_terms( ...$args ) { return false; }
function wp_get_attachment_image( ...$args ) { return '<img src="/thumbnail.jpg" alt="">'; }
function sanitize_hex_color( $color ) {
	if ( ! is_string( $color ) ) {
		return null;
	}
	return preg_match( '/^#([0-9A-Fa-f]{3}){1,2}$/', $color ) ? $color : null;
}

run_hook( 'init' );
check( 7 === count( $GLOBALS['registered_blocks'] ), 'ACF blocks missing' );
check( '' === capture( static fn() => run_hook( 'admin_notices' ) ), 'Dependency notice shown with ACF Pro' );

$paths = array( '/theme/acf-json', '/other/acf-json' );
$plugin_json = RM_BLOCKS_PATH . 'acf-json';
check( $paths[0] === run_hook( 'acf/settings/save_json', $paths[0] ), 'Global save path changed' );
check( $paths[0] === run_hook( 'acf/settings/save_json/key=group_rm_unrelated', $paths[0] ), 'Unrelated key redirected' );
check( array_merge( $paths, array( $plugin_json ) ) === run_hook( 'acf/settings/load_json', $paths ), 'Existing load paths changed' );
check( array( $plugin_json ) === run_hook( 'acf/settings/load_json', array( $plugin_json ) ), 'Load path duplicated' );

$configs = array_merge( glob( RM_BLOCKS_PATH . 'acf-json/*.json' ), glob( RM_BLOCKS_PATH . 'blocks/*/fields.json' ) );
foreach ( $configs as $file ) {
	$config = json_decode( file_get_contents( $file ), true, 512, JSON_THROW_ON_ERROR );
	check( $plugin_json === run_hook( 'acf/settings/save_json/key=' . $config['key'], $paths[0] ), 'Owned configuration was not routed: ' . $config['key'] );
}
$GLOBALS['acf_groups'] = array( 'group_rm_hero' => 'Local JSON override' );
run_hook( 'acf/init' );
run_hook( 'acf/init' );
check( 7 === count( $GLOBALS['acf_groups'] ) && 'Local JSON override' === $GLOBALS['acf_groups']['group_rm_hero'], 'Block field groups were replaced or shared JSON was registered manually' );

$GLOBALS['admin'] = false;
$GLOBALS['posts'][1] = new WP_Post( 1, 'publish' );
$GLOBALS['fields'] = array(
	'title'    => 'Work & projects',
	'projects' => array(
		1,
		new WP_Post( 2, 'draft' ),
		new WP_Post( 3, 'private' ),
		new WP_Post( 4, 'publish', 'protected' ),
		new WP_Post( 5, 'future' ),
	),
);
$block = array( 'name' => 'acf/rm-work', 'id' => 'same-block', 'path' => RM_BLOCKS_PATH . 'blocks/rm-about' );
$render = static fn( bool $preview = false ) => capture( static fn() => Block_Renderer::render_block( $block, '', $preview ) );
$GLOBALS['field_reads'] = array();
$html = $render();
check( array( 1 ) === array_values( array_unique( $GLOBALS['field_reads'] ) ), 'Public render read restricted project metadata' );
check( str_contains( $html, '/gallery-1.jpg' ) && str_contains( $html, 'Project &lt;title&gt;' ), 'Public card or output escaping is missing' );
check( ! str_contains( $html, 'has-project-color' ), 'Invalid project color leaked onto cards' );
check( str_contains( $html, 'Gallery &lt;caption&gt;' ) && str_contains( $html, 'Work &amp; projects' ), 'Caption or heading is unescaped' );
check( ! str_contains( $render( true ), '/gallery-2.jpg' ), 'Unauthorized preview exposed a draft' );
$GLOBALS['can_edit_project'] = true;
$GLOBALS['admin'] = true;
$preview = $render( true );
check( str_contains( $preview, '/gallery-2.jpg' ) && str_contains( $preview, 'rm-block-label' ), 'Authorized editor preview lost the draft' );
$GLOBALS['admin'] = false;
check( ! str_contains( $render(), '/gallery-2.jpg' ), 'Editor access changed public output' );

preg_match_all( '/aria-labelledby="([^"]+)"[^>]*>.*?<h2 id="\1"/s', $html . $render(), $headings );
check( 2 === count( array_unique( $headings[1] ) ), 'Repeated headings lack distinct matching IDs' );
preg_match_all( '/data-fancybox="([^"]+)"/', $html . $render(), $galleries );
check( 2 === count( array_unique( $galleries[1] ) ), 'Repeated cards share a lightbox group' );
check( '' === capture( static fn() => Block_Renderer::render_block( array( 'name' => 'acf/rm-work/../rm-about', 'path' => $block['path'] ) ) ), 'Unexpected template path was accepted' );

foreach ( array( 'hero' => 'actions', 'services' => 'items', 'process' => 'items', 'creative' => 'items' ) as $slug => $field ) {
	$GLOBALS['fields'] = array( 'title' => 'Heading', $field => '' );
	$render_repeater = static fn() => capture( static fn() => Block_Renderer::render_block( array( 'name' => 'acf/rm-' . $slug ) ) );
	check( str_contains( $render_repeater(), 'Heading' ), "Empty string broke $slug rendering" );
	$GLOBALS['fields'][ $field ] = array();
	check( str_contains( $render_repeater(), 'Heading' ), "Empty array broke $slug rendering" );
}
$content = addslashes( '<!-- wp:acf/rm-hero {"data":{"actions":"","title":"O\'Brien \\\\ Demo"}} /-->' );
check( $content === run_hook( 'wp_insert_post_data', array( 'post_content' => $content ) )['post_content'], 'Post content was rewritten' );

$GLOBALS['fields'] = array( 'contact_form' => 7 );
$render_contact = static fn( bool $preview ) => capture( static fn() => Block_Renderer::render_block( array( 'name' => 'acf/rm-contact' ), '', $preview ) );
check( '' === $render_contact( false ), 'Unavailable form produced public output' );
check( str_contains( $render_contact( true ), 'Contact Form 7 is inactive' ), 'Missing form preview notice' );

$shortcode = new Button_Shortcode();
$one = $shortcode->render( array( 'url' => '/one' ), 'One' );
$two = $shortcode->render( array( 'url' => '/two', 'primary' => '1', 'target' => '_blank' ), 'Two' );
$group = "<p>$one</p>\n<p>$two</p>";
check( "<p>$one$two</p>" === Button_Shortcode::coalesce_adjacent_buttons( $group ), 'Adjacent RM buttons were not grouped' );
check( "<p>$one$two</p>" === Button_Shortcode::coalesce_adjacent_buttons( "<div class=\"button-group\">$one&nbsp;$two</div>" ), 'RM legacy button group lost its layout' );
$unrelated = '<div class="button-group"><p><a class="btn">Theme</a></p><p><a class="btn-like">Other</a></p></div>';
$preserved = $unrelated . "<p id=\"keep\">$one</p><!-- $group --><textarea>$group</textarea><p>Text $one $two</p>";
check( $preserved === Button_Shortcode::coalesce_adjacent_buttons( $preserved ), 'Unrelated markup was changed' );
$old_limit = ini_set( 'pcre.backtrack_limit', '1' );
check( $group === Button_Shortcode::coalesce_adjacent_buttons( $group ) && PREG_NO_ERROR !== preg_last_error(), 'Regex failure did not preserve HTML' );
ini_set( 'pcre.backtrack_limit', $old_limit );

echo "Reliability checks passed.\n";
