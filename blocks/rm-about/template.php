<?php
/**
 * About block (acf/rm-about).
 *
 * @package rm_blocks
 *
 * @var array      $block
 * @var string     $content
 * @var bool       $is_preview
 * @var int|string $post_id
 */

declare(strict_types=1);

use Rm_Blocks\Block_Shell;

$fields = get_fields() ?: array();
$title  = isset( $fields['title'] ) ? trim( (string) $fields['title'] ) : '';
$text   = isset( $fields['text'] ) ? trim( (string) $fields['text'] ) : '';

$has_content = '' !== $title || '' !== $text;

if ( ! $has_content ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add about content.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'about' ) : '';
Block_Shell::open( $block, 'about', $heading_id );
?>
	<?php if ( '' !== $title ) : ?>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>
	<?php if ( '' !== $text ) : ?>
		<?php echo wp_kses_post( $text ); ?>
	<?php endif; ?>
<?php
Block_Shell::close();
