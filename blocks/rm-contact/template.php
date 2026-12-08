<?php
/**
 * Contact block (acf/rm-contact).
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

$fields  = get_fields() ?: array();
$title   = isset( $fields['title'] ) ? trim( (string) $fields['title'] ) : '';
$text    = isset( $fields['text'] ) ? trim( (string) $fields['text'] ) : '';
$form_id = isset( $fields['contact_form'] ) ? (int) $fields['contact_form'] : 0;

$form_html = '';
if ( $form_id > 0 && shortcode_exists( 'contact-form-7' ) ) {
	$form_html = (string) do_shortcode( sprintf( '[contact-form-7 id="%d"]', $form_id ) );
	$form_html = trim( $form_html );
}

$has_content      = '' !== $title || '' !== $text || '' !== $form_html;
$show_form_notice = ! empty( $is_preview ) && $form_id > 0 && '' === $form_html;

if ( ! $has_content && ! $show_form_notice ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add contact copy and select a Contact Form 7 form.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'contact' ) : '';
Block_Shell::open( $block, 'contact', $heading_id );
?>
	<?php if ( '' !== $title ) : ?>
		<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
	<?php endif; ?>
	<?php if ( '' !== $text ) : ?>
		<p><?php echo nl2br( esc_html( $text ) ); ?></p>
	<?php endif; ?>
	<?php if ( '' !== $form_html ) : ?>
		<div class="contact-form">
			<?php echo $form_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- CF7 shortcode HTML. ?>
		</div>
	<?php elseif ( $show_form_notice ) : ?>
		<p class="rm-block-empty"><?php echo esc_html__( 'Contact Form 7 is inactive or the form could not be rendered.', 'rm-blocks' ); ?></p>
	<?php endif; ?>
<?php
Block_Shell::close();
