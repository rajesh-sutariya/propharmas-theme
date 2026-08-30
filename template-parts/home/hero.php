<?php
/**
 * Homepage hero — a port of src/components/home/Hero.tsx.
 *
 * Copy, button labels and the four trust cards match the React component exactly.
 *
 * Two things work differently, both because the React values were static:
 *
 *   - The background image is the **featured image of the page you set as your front
 *     page**. There is no Customizer in this theme, so this is the one place a
 *     background can be chosen from the ordinary editor. Set it in Pages → your home
 *     page → Featured image. With no image the panel uses the brand gradient rather
 *     than laying a dark scrim over nothing.
 *   - The rating badge is built from real WooCommerce review data. React hard-coded
 *     "Rated 4.8 / 5 by 10,000+ customers"; here the badge is hidden until there are
 *     genuine reviews to quote.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Featured image of the front page, used as the hero background.
$powpills_hero_image = '';
$powpills_front_id   = (int) get_option( 'page_on_front' );

if ( $powpills_front_id && has_post_thumbnail( $powpills_front_id ) ) {
	$powpills_hero_image = (string) get_the_post_thumbnail_url( $powpills_front_id, 'full' );
}

/*
 * Store-wide rating, averaged across products that actually have reviews. Returns an
 * empty badge when the store has none, instead of inventing a score.
 */
$powpills_badge = '';

if ( powpills_has_woocommerce() ) {
	$powpills_rated = get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => 100,
			'fields'         => 'ids',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_wc_review_count',
					'value'   => 0,
					'compare' => '>',
					'type'    => 'NUMERIC',
				),
			),
		)
	);

	if ( is_array( $powpills_rated ) && $powpills_rated ) {
		$powpills_sum   = 0.0;
		$powpills_count = 0;
		$powpills_revs  = 0;

		foreach ( $powpills_rated as $powpills_pid ) {
			$powpills_avg = (float) get_post_meta( (int) $powpills_pid, '_wc_average_rating', true );
			$powpills_n   = (int) get_post_meta( (int) $powpills_pid, '_wc_review_count', true );

			if ( $powpills_avg > 0 && $powpills_n > 0 ) {
				$powpills_sum += $powpills_avg * $powpills_n;
				$powpills_revs += $powpills_n;
				++$powpills_count;
			}
		}

		if ( $powpills_count > 0 && $powpills_revs > 0 ) {
			$powpills_badge = sprintf(
				/* translators: 1: average rating, 2: number of reviews. */
				_n(
					'Rated %1$s / 5 by %2$s customer',
					'Rated %1$s / 5 by %2$s customers',
					$powpills_revs,
					'powpills'
				),
				number_format_i18n( $powpills_sum / $powpills_revs, 1 ),
				number_format_i18n( $powpills_revs )
			);
		}
	}
}

// Blog link for the second call to action.
$powpills_blog = get_post_type_archive_link( 'post' );
if ( ! $powpills_blog ) {
	$powpills_posts_page = (int) get_option( 'page_for_posts' );
	$powpills_blog       = $powpills_posts_page ? (string) get_permalink( $powpills_posts_page ) : '';
}

/**
 * The four cards under the hero — same icons, titles and subtitles as React.
 */
$powpills_trust = array(
	array( 'icon' => 'package-check', 'title' => __( 'Discreet', 'powpills' ), 'sub' => __( 'Plain packaging', 'powpills' ) ),
	array( 'icon' => 'shield-check', 'title' => __( 'Secure', 'powpills' ), 'sub' => __( 'Encrypted checkout', 'powpills' ) ),
	array( 'icon' => 'truck', 'title' => __( 'Trackable', 'powpills' ), 'sub' => __( 'Tracked worldwide', 'powpills' ) ),
	array( 'icon' => 'headphones', 'title' => __( '24/7', 'powpills' ), 'sub' => __( 'Real human support', 'powpills' ) ),
);
?>
<section class="pp-hero">
	<div class="pp-container pp-hero__inner">

		<div class="pp-hero__panel<?php echo '' !== $powpills_hero_image ? '' : ' pp-hero__panel--plain'; ?>">
			<?php if ( '' !== $powpills_hero_image ) : ?>
				<img
					class="pp-hero__media"
					src="<?php echo esc_url( $powpills_hero_image ); ?>"
					alt=""
					width="1920"
					height="760"
					fetchpriority="high"
					decoding="async"
				/>
				<div class="pp-hero__scrim"></div>
			<?php endif; ?>

			<div class="pp-hero__body">
				<div class="pp-hero__content">

					<?php if ( '' !== $powpills_badge ) : ?>
						<p class="pp-hero__eyebrow">
							<?php powpills_the_icon( 'star', 'pp-hero__star', 14 ); ?>
							<?php echo esc_html( $powpills_badge ); ?>
						</p>
					<?php endif; ?>

					<h1 class="pp-hero__title">
						<?php esc_html_e( 'Your trusted online pharmacy & healthcare store', 'powpills' ); ?>
					</h1>

					<p class="pp-hero__text">
						<?php esc_html_e( 'Genuine medicines, supplements and wellness essentials at honest prices — sourced from licensed manufacturers and delivered discreetly to your door.', 'powpills' ); ?>
					</p>

					<div class="pp-hero__actions">
						<a class="pp-btn pp-btn--onbrand" href="<?php echo esc_url( powpills_shop_url() ); ?>">
							<?php esc_html_e( 'Shop All Products', 'powpills' ); ?>
							<?php powpills_the_icon( 'arrow-right', '', 16 ); ?>
						</a>

						<?php if ( '' !== $powpills_blog ) : ?>
							<a class="pp-btn pp-btn--ghostbrand" href="<?php echo esc_url( $powpills_blog ); ?>">
								<?php esc_html_e( 'Read Health Guides', 'powpills' ); ?>
							</a>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>

		<ul class="pp-trustrow">
			<?php foreach ( $powpills_trust as $powpills_item ) : ?>
				<li class="pp-trustrow__item">
					<span class="pp-trustrow__icon">
						<?php powpills_the_icon( $powpills_item['icon'], '', 16 ); ?>
					</span>
					<span>
						<span class="pp-trustrow__title"><?php echo esc_html( $powpills_item['title'] ); ?></span>
						<span class="pp-trustrow__sub"><?php echo esc_html( $powpills_item['sub'] ); ?></span>
					</span>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
