<?php
/**
 * Project work-card data + markup (slider + archive).
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Shared contract for `.work-card` used by acf/rm-work and the project archive.
 */
final class Project_Card {

	/**
	 * Build card payload from a project post, or null if unusable.
	 *
	 * @return array{
	 *   id: int,
	 *   permalink: string,
	 *   title: string,
	 *   meta: string,
	 *   challenge: string,
	 *   outcome: string,
	 *   thumbnail_id: int,
	 *   gallery: array<int, mixed>,
	 *   tech: list<string>,
	 *   project_color: string
	 * }|null
	 */
	public static function from_post( \WP_Post $project_post, bool $is_preview = false ): ?array {
		if ( 'project' !== $project_post->post_type ) {
			return null;
		}

		$project_id = (int) $project_post->ID;
		if ( 'publish' !== $project_post->post_status || '' !== $project_post->post_password ) {
			if ( ! $is_preview || ! current_user_can( 'edit_post', $project_id ) ) {
				return null;
			}
		}

		$permalink  = get_permalink( $project_post );
		$card_title = get_the_title( $project_post );
		if ( ! is_string( $permalink ) || '' === $permalink || '' === $card_title ) {
			return null;
		}

		$meta         = function_exists( 'get_field' ) ? trim( (string) get_field( 'meta', $project_id ) ) : '';
		$challenge    = function_exists( 'get_field' ) ? trim( (string) get_field( 'challenge', $project_id ) ) : '';
		$outcome      = function_exists( 'get_field' ) ? trim( (string) get_field( 'outcome', $project_id ) ) : '';
		$thumbnail_id = (int) get_post_thumbnail_id( $project_id );
		$gallery      = function_exists( 'get_field' ) ? get_field( 'project_gallery', $project_id ) : null;
		$gallery      = is_array( $gallery ) ? $gallery : array();

		// Featured image is the card thumb only; never include it in the lightbox set.
		if ( $thumbnail_id > 0 && $gallery ) {
			$gallery = array_values(
				array_filter(
					$gallery,
					static function ( $image ) use ( $thumbnail_id ): bool {
						if ( ! is_array( $image ) ) {
							return false;
						}
						$image_id = isset( $image['ID'] ) ? (int) $image['ID'] : 0;
						return $image_id > 0 && $image_id !== $thumbnail_id;
					}
				)
			);
		}

		$tech_terms = get_the_terms( $project_id, 'technology' );
		$tech_names = array();
		if ( is_array( $tech_terms ) ) {
			foreach ( $tech_terms as $term ) {
				if ( $term instanceof \WP_Term && '' !== $term->name ) {
					$tech_names[] = $term->name;
				}
			}
		}

		$project_color = '';
		$raw_color     = function_exists( 'get_field' ) ? get_field( 'project_color', $project_id ) : '';
		if ( is_string( $raw_color ) && '' !== $raw_color && function_exists( 'sanitize_hex_color' ) ) {
			$sanitized = sanitize_hex_color( $raw_color );
			if ( is_string( $sanitized ) && '' !== $sanitized ) {
				$project_color = $sanitized;
			}
		}

		return array(
			'id'            => $project_id,
			'permalink'     => $permalink,
			'title'         => $card_title,
			'meta'          => $meta,
			'challenge'     => $challenge,
			'outcome'       => $outcome,
			'thumbnail_id'  => $thumbnail_id,
			'gallery'       => $gallery,
			'tech'          => $tech_names,
			'project_color' => $project_color,
		);
	}

	/**
	 * Featured image = card thumb. Project gallery = lightbox only (no featured).
	 *
	 * @param int               $thumbnail_id  Featured image attachment ID.
	 * @param array<int, mixed> $gallery       Gallery image arrays from ACF (featured already excluded).
	 * @param int               $project_id    Project ID for FancyBox group.
	 * @param string            $project_title Project title for gallery control name.
	 */
	public static function render_media( int $thumbnail_id, array $gallery, int $project_id, string $project_title ): void {
		if ( $thumbnail_id <= 0 ) {
			echo '<div class="work-card-media" aria-hidden="true"></div>';
			return;
		}

		$thumb_alt = (string) get_post_meta( $thumbnail_id, '_wp_attachment_image_alt', true );
		$group     = wp_unique_id( 'gallery-' . $project_id . '-' );
		$lightbox  = array();

		foreach ( $gallery as $image ) {
			if ( ! is_array( $image ) ) {
				continue;
			}
			$image_id  = isset( $image['ID'] ) ? (int) $image['ID'] : 0;
			$image_url = isset( $image['url'] ) ? (string) $image['url'] : '';
			if ( $image_id <= 0 || '' === $image_url ) {
				continue;
			}

			$alt = isset( $image['alt'] ) ? trim( (string) $image['alt'] ) : '';
			if ( '' === $alt ) {
				$alt = trim( (string) get_post_meta( $image_id, '_wp_attachment_image_alt', true ) );
			}

			$caption = isset( $image['caption'] ) ? trim( (string) $image['caption'] ) : '';
			if ( '' === $caption ) {
				$attachment = get_post( $image_id );
				if ( $attachment instanceof \WP_Post ) {
					$caption = trim( (string) $attachment->post_excerpt );
				}
			}

			$title = isset( $image['title'] ) ? trim( (string) $image['title'] ) : '';
			if ( '' === $title ) {
				$title = trim( (string) get_the_title( $image_id ) );
			}

			// Lightbox caption: alt, then caption, then title.
			$lightbox_caption = '' !== $alt ? $alt : ( '' !== $caption ? $caption : $title );

			$lightbox[] = array(
				'id'      => $image_id,
				'url'     => $image_url,
				'caption' => $lightbox_caption,
			);
		}

		$first      = $lightbox[0] ?? null;
		$open_label = sprintf(
			/* translators: %s: project title */
			__( 'Open gallery for %s', 'rm-blocks' ),
			$project_title
		);
		?>
	<div class="work-card-media">
		<?php if ( is_array( $first ) ) : ?>
			<a
				class="work-card-thumb fancybox"
				href="<?php echo esc_url( $first['url'] ); ?>"
				title="<?php echo esc_attr( $first['caption'] ); ?>"
				rel="<?php echo esc_attr( $group ); ?>"
				data-fancybox="<?php echo esc_attr( $group ); ?>"
				data-fancybox-group="<?php echo esc_attr( $group ); ?>"
				data-caption="<?php echo esc_attr( $first['caption'] ); ?>"
				aria-label="<?php echo esc_attr( $open_label ); ?>">
				<?php
				/*
				 * Empty alt: link already names the control; Fancybox titleFromAlt
				 * would otherwise use featured-image alt for the first gallery URL.
				 * Caption comes from data-caption / title on the anchor.
				 */
				echo wp_get_attachment_image(
					$thumbnail_id,
					'medium_large',
					false,
					array(
						'alt' => '',
					)
				);
				?>
			</a>
			<?php if ( count( $lightbox ) > 1 ) : ?>
				<ul class="work-card-gallery">
					<?php foreach ( array_slice( $lightbox, 1 ) as $image ) : ?>
						<li>
							<a
								class="fancybox"
								href="<?php echo esc_url( $image['url'] ); ?>"
								title="<?php echo esc_attr( $image['caption'] ); ?>"
								rel="<?php echo esc_attr( $group ); ?>"
								data-fancybox="<?php echo esc_attr( $group ); ?>"
								data-fancybox-group="<?php echo esc_attr( $group ); ?>"
								data-caption="<?php echo esc_attr( $image['caption'] ); ?>"
								tabindex="-1"
								aria-hidden="true"><?php echo esc_html( $image['caption'] !== '' ? $image['caption'] : __( 'Gallery image', 'rm-blocks' ) ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		<?php else : ?>
			<div class="work-card-thumb">
				<?php
				echo wp_get_attachment_image(
					$thumbnail_id,
					'medium_large',
					false,
					array(
						'alt' => '' !== $thumb_alt ? $thumb_alt : $project_title,
					)
				);
				?>
			</div>
		<?php endif; ?>
	</div>
		<?php
	}

	/**
	 * Echo one `.work-card` article.
	 *
	 * @param array{
	 *   id: int,
	 *   permalink: string,
	 *   title: string,
	 *   meta: string,
	 *   challenge: string,
	 *   outcome: string,
	 *   thumbnail_id: int,
	 *   gallery: array<int, mixed>,
	 *   tech: list<string>,
	 *   project_color: string
	 * } $card Card payload from {@see from_post()}.
	 */
	public static function render( array $card ): void {
		$project_color = isset( $card['project_color'] ) ? (string) $card['project_color'] : '';
		$classes       = array( 'work-card' );
		$style         = '';
		if ( '' !== $project_color ) {
			$classes[] = 'has-project-color';
			$style     = '--project-color:' . $project_color;
		}
		?>
		<article
			class="<?php echo esc_attr( implode( ' ', $classes ) ); ?>"
			<?php echo '' !== $style ? ' style="' . esc_attr( $style ) . '"' : ''; ?>
		>
			<a class="work-card-link" href="<?php echo esc_url( $card['permalink'] ); ?>" aria-label="<?php echo esc_attr( $card['title'] ); ?>"></a>
			<?php self::render_media( (int) $card['thumbnail_id'], $card['gallery'], (int) $card['id'], $card['title'] ); ?>
			<div class="work-card-body">
				<span class="work-meta"><?php echo esc_html( $card['meta'] ); ?></span>
				<h3><?php echo esc_html( $card['title'] ); ?></h3>
				<p class="work-challenge">
					<?php if ( '' !== $card['challenge'] ) : ?>
						<strong><?php echo esc_html__( 'Challenge:', 'rm-blocks' ); ?></strong>
						<?php echo ' ' . esc_html( $card['challenge'] ); ?>
					<?php endif; ?>
				</p>
				<p class="work-outcome">
					<?php if ( '' !== $card['outcome'] ) : ?>
						<strong><?php echo esc_html__( 'Outcome:', 'rm-blocks' ); ?></strong>
						<?php echo ' ' . esc_html( $card['outcome'] ); ?>
					<?php endif; ?>
				</p>
				<?php if ( $card['tech'] ) : ?>
					<ul class="tech-list">
						<?php foreach ( $card['tech'] as $tech_name ) : ?>
							<li><?php echo esc_html( $tech_name ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php else : ?>
					<ul class="tech-list" aria-hidden="true"></ul>
				<?php endif; ?>
			</div>
		</article>
		<?php
	}
}
