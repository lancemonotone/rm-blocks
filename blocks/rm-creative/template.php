<?php
/**
 * Creative block (acf/rm-creative).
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

$fields = get_fields() ?: array();
$title  = isset( $fields['title'] ) ? trim( (string) $fields['title'] ) : '';
$text   = isset( $fields['text'] ) ? trim( (string) $fields['text'] ) : '';
$items  = isset( $fields['items'] ) && is_array( $fields['items'] ) ? $fields['items'] : array();

$cards = array();
foreach ( $items as $item ) {
	if ( ! is_array( $item ) ) {
		continue;
	}
	$item_title = isset( $item['item_title'] ) ? trim( (string) $item['item_title'] ) : '';
	$item_text  = isset( $item['item_text'] ) ? trim( (string) $item['item_text'] ) : '';
	$link       = $item['item_link'] ?? null;
	$url        = Section_Render::link_href( $link );
	$label      = Section_Render::link_anchor_text( $link );
	if ( '' === $item_title && '' === $item_text && '' === $url ) {
		continue;
	}
	list( $tgt, $rel ) = Section_Render::link_target_and_rel( $link );
	$cards[]           = array(
		'title'  => $item_title,
		'text'   => $item_text,
		'url'    => $url,
		'label'  => $label,
		'target' => $tgt,
		'rel'    => $rel,
	);
}

$has_content = '' !== $title || '' !== $text || $cards !== array();

if ( ! $has_content ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add creative practice content.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'creative' ) : '';
Block_Shell::open( $block, 'creative', $heading_id );
?>
	<?php if ( '' !== $title ) : ?>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>
	<?php if ( '' !== $text ) : ?>
		<p><?php echo nl2br( esc_html( $text ) ); ?></p>
	<?php endif; ?>
	<?php if ( $cards ) : ?>
		<div class="grid grid-2">
			<?php foreach ( $cards as $card ) : ?>
				<article class="surface-card">
					<div class="card-header">
						<?php if ( '' !== $card['title'] ) : ?>
							<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<?php endif; ?>
						<?php if ( '' !== $card['url'] && '' !== $card['label'] ) : ?>
							<a
								class="text-link"
								href="<?php echo esc_url( $card['url'] ); ?>"
								<?php
								if ( $card['target'] ) {
									echo ' target="' . esc_attr( $card['target'] ) . '"';
								}
								if ( $card['rel'] ) {
									echo ' rel="' . esc_attr( $card['rel'] ) . '"';
								}
								?>
							><?php echo esc_html( $card['label'] ); ?></a>
						<?php endif; ?>
					</div>
					<?php if ( '' !== $card['text'] ) : ?>
						<p><?php echo nl2br( esc_html( $card['text'] ) ); ?></p>
					<?php endif; ?>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
<?php
Block_Shell::close();
