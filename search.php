<?php
/**
 * Search results.
 *
 * The header search adds post_type=product when WooCommerce is active, so
 * product searches land on WooCommerce's own results loop. This template covers
 * mixed and post-only searches.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="pp-container" style="padding-block:3rem;">

	<header style="max-width:42rem;">
		<h1 class="pp-page__title">
			<?php
			printf(
				/* translators: %s: search term. */
				esc_html__( 'Search results for “%s”', 'powpills' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="pp-mt-1 pp-muted" style="font-size:0.875rem;">
			<?php
			printf(
				/* translators: %d: number of results. */
				esc_html( _n( '%d result found', '%d results found', (int) $GLOBALS['wp_query']->found_posts, 'powpills' ) ),
				(int) $GLOBALS['wp_query']->found_posts
			);
			?>
		</p>
		<div style="margin-top:1.5rem;max-width:32rem;">
			<?php get_search_form(); ?>
		</div>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="pp-cards">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="pp-card">
					<p class="pp-card__kicker"><?php echo esc_html( get_post_type() ); ?></p>

					<h2 class="pp-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<p class="pp-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'class'     => 'pp-pagination',
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'Previous', 'powpills' ),
			'next_text' => esc_html__( 'Next', 'powpills' ),
		) );
		?>
	<?php else : ?>
		<p class="pp-prose">
			<?php esc_html_e( 'Nothing matched your search. Try a different product name, ingredient or condition.', 'powpills' ); ?>
		</p>
		<p class="pp-mt-2">
			<a class="pp-btn pp-btn--primary" href="<?php echo esc_url( powpills_shop_url() ); ?>">
				<?php esc_html_e( 'Browse all products', 'powpills' ); ?>
			</a>
		</p>
	<?php endif; ?>
</div>
<?php
get_footer();
