<?php
/**
 * Single post — converted from src/routes/blog.$slug.tsx.
 *
 * Includes the article header, an auto-generated "on this page" list built from
 * the post's own h2 headings, the medical disclaimer, related product categories
 * and Article structured data.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

while ( have_posts() ) :
	the_post();

	$powpills_content = (string) apply_filters( 'the_content', get_the_content() );
	$powpills_cats    = get_the_category();
	$powpills_kicker  = $powpills_cats ? $powpills_cats[0]->name : __( 'Health Guides', 'powpills' );

	/*
	 * Build an "on this page" list from the rendered h2 tags, and give each one an
	 * id so the links resolve. Purely additive — if the post has no headings the
	 * nav is skipped.
	 */
	$powpills_toc  = array();
	$powpills_seen = array();

	$powpills_content = (string) preg_replace_callback(
		'/<h2(?P<attrs>[^>]*)>(?P<inner>.*?)<\/h2>/is',
		static function ( array $m ) use ( &$powpills_toc, &$powpills_seen ): string {
			$label = trim( wp_strip_all_tags( $m['inner'] ) );

			if ( '' === $label ) {
				return $m[0];
			}

			// Respect an id the author already set in the editor.
			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $m['attrs'], $existing ) ) {
				$slug = $existing[1];
			} else {
				$slug = sanitize_title( $label );
			}

			// Guarantee uniqueness when two headings share the same text.
			$base = $slug;
			$n    = 2;
			while ( isset( $powpills_seen[ $slug ] ) ) {
				$slug = $base . '-' . $n;
				$n++;
			}
			$powpills_seen[ $slug ] = true;

			$powpills_toc[] = array(
				'label' => $label,
				'slug'  => $slug,
			);

			// Rebuild the tag with the anchor id, dropping any previous id attribute.
			$attrs = (string) preg_replace( '/\sid=["\'][^"\']*["\']/i', '', $m['attrs'] );

			return '<h2 id="' . esc_attr( $slug ) . '" style="scroll-margin-top:8rem;"' . $attrs . '>' . $m['inner'] . '</h2>';
		},
		$powpills_content
	);

	$powpills_schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'Article',
		'headline'         => get_the_title(),
		'description'      => get_the_excerpt(),
		'datePublished'    => get_the_date( 'c' ),
		'dateModified'     => get_the_modified_date( 'c' ),
		'author'           => array(
			'@type' => 'Person',
			'name'  => get_the_author(),
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
		'mainEntityOfPage' => get_permalink(),
	);
	?>

	<div style="border-bottom:1px solid var(--border);background-color:var(--brand-tint);">
		<div class="pp-container" style="padding-block:2rem;">
			<?php
			powpills_breadcrumbs( array(
				array(
					'label' => __( 'Home', 'powpills' ),
					'url'   => home_url( '/' ),
				),
				array(
					'label' => __( 'Health Guides', 'powpills' ),
					'url'   => get_option( 'page_for_posts' ) ? (string) get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ),
				),
				array( 'label' => $powpills_kicker ),
			) );
			?>

			<div style="margin-top:1.25rem;max-width:48rem;">
				<p class="pp-hero__eyebrow" style="background-color:var(--background);color:var(--brand);backdrop-filter:none;">
					<?php echo esc_html( $powpills_kicker ); ?>
				</p>

				<h1 class="pp-page__title" style="margin-top:1rem;"><?php the_title(); ?></h1>

				<p class="pp-prose" style="margin-top:1rem;"><?php echo esc_html( get_the_excerpt() ); ?></p>

				<div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;gap:0.5rem 1.25rem;font-size:0.75rem;color:var(--muted-foreground);">
					<span style="display:inline-flex;align-items:center;gap:0.375rem;">
						<?php powpills_the_icon( 'clock', '', 14 ); ?>
						<?php
						printf(
							/* translators: %d: reading time in minutes. */
							esc_html__( '%d min read', 'powpills' ),
							(int) powpills_read_minutes()
						);
						?>
					</span>
					<span style="display:inline-flex;align-items:center;gap:0.375rem;">
						<?php powpills_the_icon( 'user', '', 14 ); ?>
						<?php the_author(); ?>
					</span>
					<span style="display:inline-flex;align-items:center;gap:0.375rem;">
						<?php powpills_the_icon( 'clock', '', 14 ); ?>
						<?php
						printf(
							/* translators: %s: last updated date. */
							esc_html__( 'Updated %s', 'powpills' ),
							esc_html( get_the_modified_date() )
						);
						?>
					</span>
				</div>
			</div>
		</div>
	</div>

	<div class="pp-container" style="display:grid;gap:2.5rem;padding-block:2.5rem;">
		<article style="max-width:48rem;">

			<?php if ( has_post_thumbnail() ) : ?>
				<figure style="margin:0 0 2rem;">
					<?php the_post_thumbnail( 'large', array( 'style' => 'border-radius:var(--radius-2xl);width:100%;' ) ); ?>
				</figure>
			<?php endif; ?>

			<?php if ( count( $powpills_toc ) > 1 ) : ?>
				<nav
					aria-label="<?php esc_attr_e( 'On this page', 'powpills' ); ?>"
					style="border:1px solid var(--border);border-radius:var(--radius-2xl);background-color:var(--card);padding:1.5rem;"
				>
					<h2 style="font-size:0.8125rem;font-weight:700;text-transform:uppercase;letter-spacing:0.05em;color:var(--muted-foreground);">
						<?php esc_html_e( 'On this page', 'powpills' ); ?>
					</h2>
					<ol style="margin-top:0.75rem;display:grid;gap:0.5rem;font-size:0.875rem;">
						<?php foreach ( $powpills_toc as $powpills_i => $powpills_item ) : ?>
							<li style="display:flex;gap:0.5rem;">
								<span style="font-weight:600;color:var(--brand);"><?php echo esc_html( (string) ( $powpills_i + 1 ) ); ?>.</span>
								<a href="#<?php echo esc_attr( $powpills_item['slug'] ); ?>">
									<?php echo esc_html( $powpills_item['label'] ); ?>
								</a>
							</li>
						<?php endforeach; ?>
					</ol>
				</nav>
			<?php endif; ?>

			<div class="pp-prose">
				<?php
				// Already passed through the_content filters above.
				echo $powpills_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				?>
			</div>

			<div style="margin-top:3rem;border:1px solid var(--border);border-radius:var(--radius-2xl);background-color:var(--surface);padding:1.5rem;font-size:0.875rem;line-height:1.7;color:var(--muted-foreground);">
				<p>
					<strong style="color:var(--foreground);"><?php esc_html_e( 'Medical disclaimer:', 'powpills' ); ?></strong>
					<?php esc_html_e( 'This guide is general information, not medical advice. Always consult a qualified healthcare professional before starting, stopping or combining any medication.', 'powpills' ); ?>
				</p>
			</div>

			<div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:1rem;">
				<a
					href="<?php echo esc_url( get_option( 'page_for_posts' ) ? (string) get_permalink( (int) get_option( 'page_for_posts' ) ) : home_url( '/' ) ); ?>"
					style="display:inline-flex;align-items:center;gap:0.5rem;font-size:0.875rem;font-weight:600;color:var(--brand);"
				>
					<?php esc_html_e( '← All health guides', 'powpills' ); ?>
				</a>
				<a class="pp-btn pp-btn--primary" href="<?php echo esc_url( powpills_shop_url() ); ?>">
					<?php esc_html_e( 'Shop products', 'powpills' ); ?>
					<?php powpills_the_icon( 'arrow-right', '', 16 ); ?>
				</a>
			</div>
		</article>
	</div>

	<script type="application/ld+json">
		<?php echo wp_json_encode( $powpills_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
	</script>

	<?php
endwhile;

get_footer();
