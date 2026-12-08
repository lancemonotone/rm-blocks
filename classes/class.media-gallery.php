<?php
/**
 * Shared masonry gallery markup + Easy Fancybox group attrs.
 *
 * Used on project singles (`project_gallery`) and Photography (`page_gallery`).
 * Fail Fast: empty or all-invalid images → no output.
 *
 * @package rm_blocks
 */

declare(strict_types=1);

namespace Rm_Blocks;

/**
 * Normalizes ACF gallery rows and renders `.media-gallery` masonry.
 */
final class Media_Gallery {

	/**
	 * @param array<int, mixed> $images     ACF gallery arrays (return_format array).
	 * @param int               $exclude_id Attachment ID to omit (e.g. featured image).
	 * @return array<int, array{id: int, url: string, caption: string, thumb_id: int}>
	 */
	public static function normalize( array $images, int $exclude_id = 0 ): array {
		$out = array();

		foreach ( $images as $image ) {
			if ( ! is_array( $image ) ) {
				continue;
			}

			$image_id  = isset( $image['ID'] ) ? (int) $image['ID'] : 0;
			$image_url = isset( $image['url'] ) ? (string) $image['url'] : '';
			if ( $image_id <= 0 || '' === $image_url ) {
				continue;
			}
			if ( $exclude_id > 0 && $image_id === $exclude_id ) {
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

			$lightbox_caption = '' !== $alt ? $alt : ( '' !== $caption ? $caption : $title );

			$out[] = array(
				'id'       => $image_id,
				'url'      => $image_url,
				'caption'  => $lightbox_caption,
				'thumb_id' => $image_id,
			);
		}

		return $out;
	}

	/**
	 * @param array<int, mixed> $images     ACF gallery arrays.
	 * @param string            $group      Fancybox group id (e.g. gallery-123).
	 * @param int               $exclude_id Attachment ID to omit.
	 */
	public static function render( array $images, string $group, int $exclude_id = 0 ): void {
		$group = sanitize_html_class( $group );
		if ( '' === $group ) {
			return;
		}

		$items = self::normalize( $images, $exclude_id );
		if ( array() === $items ) {
			return;
		}
		?>
		<ul class="media-gallery">
			<?php foreach ( $items as $item ) : ?>
				<li class="media-gallery-item">
					<a
						class="media-gallery-link fancybox"
						href="<?php echo esc_url( $item['url'] ); ?>"
						title="<?php echo esc_attr( $item['caption'] ); ?>"
						rel="<?php echo esc_attr( $group ); ?>"
						data-fancybox="<?php echo esc_attr( $group ); ?>"
						data-fancybox-group="<?php echo esc_attr( $group ); ?>"
						data-caption="<?php echo esc_attr( $item['caption'] ); ?>">
						<?php
						echo wp_get_attachment_image(
							$item['thumb_id'],
							'large',
							false,
							array(
								'class'   => 'media-gallery-img',
								'loading' => 'lazy',
								'alt'     => $item['caption'],
							)
						);
						?>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
		<?php
	}
}
