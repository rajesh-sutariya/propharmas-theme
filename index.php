<?php
/**
 * Main template — blog listing and universal fallback.
 *
 * Mirrors src/routes/blog.index.tsx: a lead article followed by a card grid.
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

	<?php
	powpills_breadcrumbs( array(
		array(
			'label' => __( 'Home', 'powpills' ),
			'url'   => home_url( '/' ),
		),
		array( 'label' => __( 'Health Guides', 'powpills' ) ),
	) );
	?>

	<header style="margin-top:1rem;max-width:42rem;">
		<h1 class="pp-page__title"><?php esc_html_e( 'Health guides', 'powpills' ); ?></h1>
		<p class="pp-prose" style="margin-top:1rem;">
			<?php esc_html_e( 'Practical guides on the products we stock — what they do, how long they take, and what to watch out for.', 'powpills' ); ?>
		</p>
	</header>

	<?php if ( have_posts() ) : ?>

		<?php
		$powpills_is_first = ! is_paged();
		$powpills_index    = 0;
		?>

		<div class="pp-cards">
			<?php
			while ( have_posts() ) :
				the_post();
				$powpills_index++;

				// First post on page one gets a full-width lead card.
				$powpills_lead = ( $powpills_is_first && 1 === $powpills_index );
				?>
				<article
					class="pp-card"
					<?php if ( $powpills_lead ) : ?>
						style="grid-column:1/-1;padding:2rem;"
					<?php endif; ?>
				>
					<?php
					$powpills_cats = get_the_category();
					if ( $powpills_cats ) :
						?>
						<p class="pp-card__kicker"><?php echo esc_html( $powpills_cats[0]->name ); ?></p>
					<?php endif; ?>

					<h2 class="pp-card__title" <?php if ( $powpills_lead ) : ?>style="font-size:1.5rem;"<?php endif; ?>>
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<p class="pp-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

					<p class="pp-card__meta">
						<?php powpills_the_icon( 'clock', '', 14 ); ?>
						<?php
						printf(
							/* translators: %d: reading time in minutes. */
							esc_html__( '%d min read', 'powpills' ),
							(int) powpills_read_minutes()
						);
						?>
						<span aria-hidden="true">·</span>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</p>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		the_posts_pagination( array(
			'class'              => 'pp-pagination',
			'mid_size'           => 1,
			'prev_text'          => esc_html__( 'Previous', 'powpills' ),
			'next_text'          => esc_html__( 'Next', 'powpills' ),
			'screen_reader_text' => esc_html__( 'Posts navigation', 'powpills' ),
		) );
		?>

	<?php else : ?>
		<p class="pp-prose"><?php esc_html_e( 'No posts published yet.', 'powpills' ); ?></p>
	<?php endif; ?>

	<?php
	$powpills_categories = powpills_product_categories();
	if ( $powpills_categories ) :
		?>
		<section style="margin-top:3.5rem;border-radius:var(--radius-2xl);background-color:var(--brand-tint);padding:2rem;">
			<h2 class="pp-heading__title" style="font-size:1.25rem;">
				<?php esc_html_e( 'Shop by category', 'powpills' ); ?>
			</h2>
			<p class="pp-mt-1 pp-muted" style="font-size:0.875rem;">
				<?php esc_html_e( 'Jump straight to the range you were reading about.', 'powpills' ); ?>
			</p>
			<div class="pp-chips" style="margin-top:1.25rem;margin-bottom:0;">
				<?php foreach ( $powpills_categories as $powpills_term ) : ?>
					<a class="pp-chip" href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
						<?php echo esc_html( $powpills_term->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
