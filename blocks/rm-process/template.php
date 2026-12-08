<?php
/**
 * Process block (acf/rm-process).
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
$items  = isset( $fields['items'] ) && is_array( $fields['items'] ) ? $fields['items'] : array();

$cards = array();
foreach ( $items as $item ) {
	if ( ! is_array( $item ) ) {
		continue;
	}
	$item_step  = isset( $item['item_step'] ) ? trim( (string) $item['item_step'] ) : '';
	$item_title = isset( $item['item_title'] ) ? trim( (string) $item['item_title'] ) : '';
	$item_text  = isset( $item['item_text'] ) ? trim( (string) $item['item_text'] ) : '';
	if ( '' === $item_step && '' === $item_title && '' === $item_text ) {
		continue;
	}
	$cards[] = array(
		'step'  => $item_step,
		'title' => $item_title,
		'text'  => $item_text,
	);
}

$has_content = '' !== $title || $cards !== array();

if ( ! $has_content ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add a heading and process steps.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'process' ) : '';
Block_Shell::open( $block, 'process', $heading_id );
?>
	<?php if ( '' !== $title ) : ?>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>
	<?php if ( $cards ) : ?>
		<div class="grid grid-2">
			<?php foreach ( $cards as $card ) : ?>
				<div class="stack-card">
					<?php if ( '' !== $card['step'] || '' !== $card['title'] ) : ?>
						<h3>
							<?php if ( '' !== $card['step'] ) : ?>
								<span class="step"><?php echo esc_html( $card['step'] ); ?></span>
							<?php endif; ?>
							<?php echo esc_html( $card['title'] ); ?>
						</h3>
					<?php endif; ?>
					<?php if ( '' !== $card['text'] ) : ?>
						<p><?php echo nl2br( esc_html( $card['text'] ) ); ?></p>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
<?php
Block_Shell::close();
