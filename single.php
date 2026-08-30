<?php
/**
 * Single post — a port of src/routes/blog.$slug.tsx.
 *
 * Tinted header band (breadcrumb, category pill, title, excerpt, meta row), then a
 * two-column body: the article with an auto-built "On this page" list and the
 * medical disclaimer, beside a sticky sidebar of related categories, more guides and
 * a support card.
 *
 * The React version read a `sections` array from its seeded data. Here the same
 * structure is derived from the post's own <h2> headings, so an ordinary WordPress
 * post produces the same page.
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
	$powpills_kicker  = powpills_post_kicker( get_the_ID() );

	/*
	 * Build the "On this page" list from the rendered h2 tags, giving each an id so
	 * the links resolve. Ids the author set in the editor are respected, and repeated
	 * headings are de-duplicated so two identical titles cannot collide.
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

			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $m['attrs'], $existing ) ) {
				$slug = $existing[1];
			} else {
				$slug = sanitize_title( $label );
			}

			$base = $slug;
			$n    = 2;
			while ( isset( $powpills_seen[ $slug ] ) ) {
				$slug = $base . '-' . $n;
				++$n;
			}
			$powpills_seen[ $slug ] = true;

			$powpills_toc[] = array(
				'label' => $label,
				'slug'  => $slug,
			);

			$attrs = (string) preg_replace( '/\sid=["\'][^"\']*["\']/i', '', $m['attrs'] );

			return '<h2 id="' . esc_attr( $slug ) . '" class="pp-article__h2"' . $attrs . '>' . $m['inner'] . '</h2>';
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
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
		'mainEntityOfPage' => get_permalink(),
	);
	?>

	<article class="pp-article">

		<div class="pp-article__band">
			<div class="pp-container">
				<?php
				powpills_breadcrumbs( array(
					array( 'label' => __( 'Home', 'powpills' ), 'url' => home_url( '/' ) ),
					array( 'label' => __( 'Health Guides', 'powpills' ), 'url' => get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ),
					array( 'label' => $powpills_kicker ),
				) );
				?>

				<div class="pp-article__bandinner">
					<p class="pp-tagpill pp-tagpill--solid">
						<?php powpills_the_icon( 'book-open', '', 14 ); ?>
						<?php echo esc_html( $powpills_kicker ); ?>
					</p>

					<h1 class="pp-article__title"><?php the_title(); ?></h1>

					<?php if ( has_excerpt() ) : ?>
						<p class="pp-article__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<?php endif; ?>

					<div class="pp-article__meta">
						<span>
							<?php powpills_the_icon( 'clock', '', 14 ); ?>
							<?php
							printf(
								/* translators: %d: minutes. */
								esc_html__( '%d min read', 'powpills' ),
								(int) powpills_read_minutes()
							);
							?>
						</span>
						<span>
							<?php powpills_the_icon( 'user', '', 14 ); ?>
							<?php the_author(); ?>
						</span>
						<span>
							<?php powpills_the_icon( 'calendar-days', '', 14 ); ?>
							<?php
							printf(
								/* translators: %s: date. */
								esc_html__( 'Updated %s', 'powpills' ),
								esc_html( get_the_modified_date( 'F j, Y' ) )
							);
							?>
						</span>
					</div>
				</div>
			</div>
		</div>

		<div class="pp-container pp-article__grid">

			<div class="pp-article__body">

				<?php if ( count( $powpills_toc ) > 1 ) : ?>
					<nav class="pp-toc" aria-label="<?php esc_attr_e( 'On this page', 'powpills' ); ?>">
						<h2 class="pp-toc__title"><?php esc_html_e( 'On this page', 'powpills' ); ?></h2>
						<ol class="pp-toc__list">
							<?php foreach ( $powpills_toc as $powpills_i => $powpills_item ) : ?>
								<li>
									<span class="pp-toc__num"><?php echo esc_html( (string) ( $powpills_i + 1 ) ); ?>.</span>
									<a href="#<?php echo esc_attr( $powpills_item['slug'] ); ?>">
										<?php echo esc_html( $powpills_item['label'] ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ol>
					</nav>
				<?php endif; ?>

				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="pp-article__figure">
						<?php the_post_thumbnail( 'large', array( 'decoding' => 'async' ) ); ?>
					</figure>
				<?php endif; ?>

				<div class="pp-prose pp-article__prose">
					<?php echo wp_kses_post( $powpills_content ); ?>
				</div>

				<div class="pp-disclaimer">
					<p>
						<strong><?php esc_html_e( 'Medical disclaimer:', 'powpills' ); ?></strong>
						<?php esc_html_e( 'This guide is general information, not medical advice. Always consult a qualified healthcare professional before starting, stopping or combining any medication.', 'powpills' ); ?>
					</p>
				</div>

				<div class="pp-article__foot">
					<a class="pp-article__back" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>">
						<?php powpills_the_icon( 'arrow-left', '', 16 ); ?>
						<?php esc_html_e( 'All health guides', 'powpills' ); ?>
					</a>
					<a class="pp-btn pp-btn--brand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
						<?php esc_html_e( 'Shop treatments', 'powpills' ); ?>
						<?php powpills_the_icon( 'arrow-right', '', 16 ); ?>
					</a>
				</div>
			</div>

			<aside class="pp-article__aside">

				<?php
				$powpills_categories = powpills_product_categories( 6 );
				if ( $powpills_categories ) :
					?>
					<div class="pp-aside">
						<h2 class="pp-aside__title"><?php esc_html_e( 'Shop related products', 'powpills' ); ?></h2>
						<ul class="pp-aside__links">
							<?php foreach ( $powpills_categories as $powpills_term ) : ?>
								<li>
									<a href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
										<span><?php echo esc_html( $powpills_term->name ); ?></span>
										<?php powpills_the_icon( 'arrow-right', '', 14 ); ?>
									</a>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<?php
				$powpills_more = powpills_recent_posts( 4, array( get_the_ID() ) );
				if ( $powpills_more ) :
					?>
					<div class="pp-aside pp-aside--tint">
						<h2 class="pp-aside__title"><?php esc_html_e( 'More guides', 'powpills' ); ?></h2>
						<ul class="pp-aside__posts">
							<?php foreach ( $powpills_more as $powpills_post ) : ?>
								<li>
									<a href="<?php echo esc_url( (string) get_permalink( $powpills_post ) ); ?>">
										<?php echo esc_html( get_the_title( $powpills_post ) ); ?>
									</a>
									<p class="pp-aside__meta">
										<?php
										printf(
											/* translators: %d: minutes. */
											esc_html__( '%d min read', 'powpills' ),
											powpills_post_read_minutes( $powpills_post )
										);
										?>
									</p>
								</li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<div class="pp-aside">
					<h2 class="pp-aside__title"><?php esc_html_e( 'Still unsure?', 'powpills' ); ?></h2>
					<p class="pp-aside__text">
						<?php esc_html_e( 'Our support team can help you compare strengths and pack sizes, 24/7.', 'powpills' ); ?>
					</p>
					<a class="pp-btn pp-btn--outline pp-btn--block" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
						<?php esc_html_e( 'Contact support', 'powpills' ); ?>
					</a>
				</div>
			</aside>
		</div>

		<script type="application/ld+json">
			<?php echo wp_json_encode( $powpills_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
		</script>
	</article>

	<?php
endwhile;

get_footer();
