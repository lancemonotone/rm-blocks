<?php

/**
 * Work block (acf/rm-work).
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
use Rm_Blocks\Project_Card;

$fields       = get_fields() ?: array();
$title        = isset( $fields['title'] ) ? trim( (string) $fields['title'] ) : '';
$instructions = isset( $fields['instructions'] ) ? trim( (string) $fields['instructions'] ) : '';
$projects     = isset( $fields['projects'] ) && is_array( $fields['projects'] ) ? $fields['projects'] : array();

$cards = array();
foreach ( $projects as $project ) {
	if ( $project instanceof WP_Post ) {
		$project_post = $project;
	} elseif ( is_numeric( $project ) && (int) $project > 0 ) {
		$project_post = get_post( (int) $project );
	} else {
		continue;
	}

	if ( ! $project_post instanceof WP_Post ) {
		continue;
	}

	$card = Project_Card::from_post( $project_post, (bool) $is_preview );
	if ( null === $card ) {
		continue;
	}

	$cards[] = $card;
}

$has_content = '' !== $title || '' !== $instructions || $cards !== array();

if ( ! $has_content ) {
	if ( ! empty( $is_preview ) ) {
		echo '<p class="rm-block-empty">', esc_html__( 'Add a heading and select projects.', 'rm-blocks' ), '</p>';
	}
	return;
}

$heading_id = '' !== $title ? Block_Shell::heading_id( $block, 'work' ) : '';
Block_Shell::open( $block, 'work', $heading_id );
?>
<?php if ( '' !== $instructions ) : ?>
	<div class="section-heading">
		<?php if ( '' !== $title ) : ?>
			<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
		<?php endif; ?>
		<p class="section-instructions"><?php echo esc_html( $instructions ); ?></p>
	</div>
<?php elseif ( '' !== $title ) : ?>
	<h2 id="<?php echo esc_attr( $heading_id ); ?>"><?php echo esc_html( $title ); ?></h2>
<?php endif; ?>
<?php if ( $cards ) : ?>
	<div class="work-stage">
		<div
			class="work-scroll"
			role="region"
			aria-label="<?php echo esc_attr__( 'Selected work', 'rm-blocks' ); ?>"
		>
			<div class="work-track">
				<?php foreach ( $cards as $card ) : ?>
					<?php Project_Card::render( $card ); ?>
				<?php endforeach; ?>
			</div>
		</div>
		<div class="work-glass work-glass-start" aria-hidden="true"></div>
		<div class="work-glass work-glass-end" aria-hidden="true"></div>
		<button type="button" class="button work-nav work-nav-prev" aria-label="<?php echo esc_attr__( 'Previous projects', 'rm-blocks' ); ?>">
			<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
				<path fill="currentColor" d="M12.7 4.3a1 1 0 0 1 0 1.4L8.4 10l4.3 4.3a1 1 0 1 1-1.4 1.4l-5-5a1 1 0 0 1 0-1.4l5-5a1 1 0 0 1 1.4 0z"/>
			</svg>
		</button>
		<button type="button" class="button work-nav work-nav-next" aria-label="<?php echo esc_attr__( 'Next projects', 'rm-blocks' ); ?>">
			<svg width="20" height="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false">
				<path fill="currentColor" d="M7.3 4.3a1 1 0 0 1 1.4 0l5 5a1 1 0 0 1 0 1.4l-5 5a1 1 0 1 1-1.4-1.4L11.6 10 7.3 5.7a1 1 0 0 1 0-1.4z"/>
			</svg>
		</button>
	</div>
<?php endif; ?>
<?php
Block_Shell::close();
