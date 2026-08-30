<?php
/**
 * Blog index and universal fallback — a port of src/routes/blog.index.tsx.
 *
 * Breadcrumb, "Health Guides" pill, headline, intro, one full-width lead card, a
 * three-across grid for everything after it, then the "Shop by category" panel.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="pp-container pp-blog">

	<?php
	powpills_breadcrumbs( array(
		array( 'label' => __( 'Home', 'powpills' ), 'url' => home_url( '/' ) ),
		array( 'label' => __( 'Health Guides', 'powpills' ) ),
	) );
	?>

	<header class="pp-blog__head">
		<p class="pp-tagpill">
			<?php powpills_the_icon( 'book-open', '', 14 ); ?>
			<?php esc_html_e( 'Health Guides', 'powpills' ); ?>
		</p>
		<h1 class="pp-blog__title"><?php esc_html_e( 'Advice you can actually act on', 'powpills' ); ?></h1>
		<p class="pp-blog__intro">
			<?php esc_html_e( 'Practical, honest guides on treatments we stock — what works, how long it takes and what to watch out for. No hype, no invented statistics.', 'powpills' ); ?>
		</p>
	</header>

	<?php if ( have_posts() ) : ?>

		<?php
		/*
		 * The React page destructured `[lead, ...rest]`, so only the very first article
		 * gets the large card. On page two and beyond there is no lead — otherwise every
		 * page would present a different article as the headline.
		 */
		$powpills_lead_used = is_paged();
		$powpills_rest      = array();

		while ( have_posts() ) :
			the_post();

			if ( ! $powpills_lead_used ) :
				$powpills_lead_used = true;
				?>
				<a class="pp-lead" href="<?php the_permalink(); ?>">
					<p class="pp-card__kicker"><?php echo esc_html( powpills_post_kicker( get_the_ID() ) ); ?></p>
					<h2 class="pp-lead__title"><?php the_title(); ?></h2>
					<p class="pp-lead__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
					<p class="pp-card__meta">
						<?php powpills_the_icon( 'clock', '', 14 ); ?>
						<?php
						printf(
							/* translators: %d: minutes. */
							esc_html__( '%d min read', 'powpills' ),
							(int) powpills_read_minutes()
						);
						?>
						<span aria-hidden="true">·</span>
						<?php
						printf(
							/* translators: %s: month and year, e.g. August 2026. */
							esc_html__( 'Updated %s', 'powpills' ),
							esc_html( get_the_modified_date( 'F Y' ) )
						);
						?>
					</p>
				</a>
				<?php
			else :
				$powpills_rest[] = get_the_ID();
			endif;
		endwhile;
		?>

		<?php if ( $powpills_rest ) : ?>
			<div class="pp-postgrid">
				<?php foreach ( $powpills_rest as $powpills_id ) : ?>
					<a class="pp-postcard" href="<?php echo esc_url( (string) get_permalink( $powpills_id ) ); ?>">
						<p class="pp-card__kicker"><?php echo esc_html( powpills_post_kicker( $powpills_id ) ); ?></p>
						<h3 class="pp-postcard__title"><?php echo esc_html( get_the_title( $powpills_id ) ); ?></h3>
						<p class="pp-postcard__excerpt"><?php echo esc_html( get_the_excerpt( $powpills_id ) ); ?></p>
						<p class="pp-card__meta">
							<?php powpills_the_icon( 'clock', '', 14 ); ?>
							<?php
							$powpills_post_obj = get_post( $powpills_id );
							printf(
								/* translators: %d: minutes. */
								esc_html__( '%d min read', 'powpills' ),
								$powpills_post_obj instanceof WP_Post ? powpills_post_read_minutes( $powpills_post_obj ) : 3
							);
							?>
						</p>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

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
		<p class="pp-blog__empty"><?php esc_html_e( 'No guides published yet.', 'powpills' ); ?></p>
	<?php endif; ?>

	<?php
	$powpills_categories = powpills_product_categories();
	if ( $powpills_categories ) :
		?>
		<section class="pp-shopby">
			<h2 class="pp-shopby__title"><?php esc_html_e( 'Shop by category', 'powpills' ); ?></h2>
			<p class="pp-shopby__sub">
				<?php esc_html_e( 'Ready to buy? Jump straight to the range you were reading about.', 'powpills' ); ?>
			</p>
			<div class="pp-shopby__chips">
				<?php foreach ( $powpills_categories as $powpills_term ) : ?>
					<a class="pp-chip pp-chip--outline" href="<?php echo esc_url( (string) get_term_link( $powpills_term ) ); ?>">
						<?php echo esc_html( $powpills_term->name ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
	<?php endif; ?>
</div>
<?php
get_footer();
