<?php
/**
 * "Health guides worth reading" — a port of GuidesTeaser in
 * src/components/home/PromoBanner.tsx.
 *
 * Four post cards between the two product rows and the support banner. Another
 * section that was missing from the WordPress homepage. Hides itself when the blog
 * has no posts yet, rather than printing a heading over an empty grid.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_posts = powpills_recent_posts( 4 );

if ( ! $powpills_posts ) {
	return;
}

$powpills_blog = get_post_type_archive_link( 'post' );
if ( ! $powpills_blog ) {
	$powpills_page = (int) get_option( 'page_for_posts' );
	$powpills_blog = $powpills_page ? (string) get_permalink( $powpills_page ) : home_url( '/' );
}
?>
<section class="pp-container pp-section">
	<div class="pp-rowhead pp-rowhead--wide">
		<div>
			<h2 class="pp-heading__title pp-heading__title--left">
				<?php esc_html_e( 'Health guides worth reading', 'powpills' ); ?>
			</h2>
			<p class="pp-heading__subtitle pp-heading__subtitle--left">
				<?php esc_html_e( 'Honest, practical advice on the treatments we stock — what works and how long it takes.', 'powpills' ); ?>
			</p>
		</div>
		<a class="pp-rowhead__link" href="<?php echo esc_url( $powpills_blog ); ?>">
			<?php esc_html_e( 'All guides →', 'powpills' ); ?>
		</a>
	</div>

	<div class="pp-guides">
		<?php foreach ( $powpills_posts as $powpills_post ) : ?>
			<a class="pp-postcard" href="<?php echo esc_url( (string) get_permalink( $powpills_post ) ); ?>">
				<p class="pp-card__kicker"><?php echo esc_html( powpills_post_kicker( (int) $powpills_post->ID ) ); ?></p>
				<h3 class="pp-postcard__title"><?php echo esc_html( get_the_title( $powpills_post ) ); ?></h3>
				<p class="pp-postcard__excerpt"><?php echo esc_html( get_the_excerpt( $powpills_post ) ); ?></p>
				<p class="pp-card__meta">
					<?php
					printf(
						/* translators: %d: minutes. */
						esc_html__( '%d min read', 'powpills' ),
						powpills_post_read_minutes( $powpills_post )
					);
					?>
				</p>
			</a>
		<?php endforeach; ?>
	</div>
</section>
