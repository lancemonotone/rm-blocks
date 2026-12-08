<?php
/**
 * Hero block (acf/rm-hero).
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
use Rm_Blocks\Section_Render;

$fields  = get_fields() ?: array();
$title   = isset( $fields['title'] ) ? trim( (string) $fields['title'] ) : '';
$text    = isset( $fields['text'] ) ? trim( (string) $fields['text'] ) : '';
$actions = isset( $fields['actions'] ) && is_array( $fields['actions'] ) ? $fields['actions'] : array();

$action_links = array();
foreach ( $actions as $cta ) {
	if ( ! is_array( $cta ) ) {
		continue;
	}
	$link  = $cta['action_link'] ?? null;
	$url   = Section_Render::link_href( $link );
	$label = Section_Render::link_anchor_text( $link );
	if ( '' === $label || '' === $url ) {
		continue;
	}
	list( $tgt, $rel ) = Section_Render::link_target_and_rel( $link );
	$action_links[]    = array(
		'url'     => $url,
		'label'   => $label,
		'target'  => $tgt,
		'rel'     => $rel,
		'primary' => ! empty( $cta['primary_style'] ),
	);
}

$has_content = '' !== $title || '' !== $text || $action_links !== array();

if ( ! $has_content ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add hero content.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'hero' ) : '';
Block_Shell::open( $block, 'hero', $heading_id );
?>
	<?php if ( '' !== $title ) : ?>
		<h1 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h1>
	<?php endif; ?>
	<?php if ( '' !== $text ) : ?>
		<p><?php echo nl2br( esc_html( $text ) ); ?></p>
	<?php endif; ?>
	<?php if ( $action_links ) : ?>
		<p><?php foreach ( $action_links as $cta ) : ?>
				<?php
				$btn_classes = array( 'btn' );
				if ( $cta['primary'] ) {
					$btn_classes[] = 'btn-primary';
				}
				?><a class="<?php echo esc_attr( implode( ' ', $btn_classes ) ); ?>" href="<?php echo esc_url( $cta['url'] ); ?>"
					<?php
					if ( $cta['target'] ) {
						echo ' target="' . esc_attr( $cta['target'] ) . '"';
					}
					if ( $cta['rel'] ) {
						echo ' rel="' . esc_attr( $cta['rel'] ) . '"';
					}
					?>><?php echo esc_html( $cta['label'] ); ?></a><?php endforeach; ?></p>
	<?php endif; ?>
<?php
Block_Shell::close();
