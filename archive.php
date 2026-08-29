<?php
/**
 * Archive — categories, tags, authors and date archives for blog posts.
 *
 * Note: WooCommerce product categories do NOT use this template. They render
 * through WooCommerce's own archive-product.php, styled by section 18 of
 * style.css, which is what keeps product SEO server-rendered.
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
		array( 'label' => wp_strip_all_tags( get_the_archive_title() ) ),
	) );
	?>

	<header style="margin-top:1rem;max-width:42rem;">
		<h1 class="pp-page__title"><?php echo esc_html( wp_strip_all_tags( get_the_archive_title() ) ); ?></h1>
		<?php if ( get_the_archive_description() ) : ?>
			<div class="pp-prose"><?php echo wp_kses_post( get_the_archive_description() ); ?></div>
		<?php endif; ?>
	</header>

	<?php if ( have_posts() ) : ?>
		<div class="pp-cards">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article class="pp-card">
					<?php
					$powpills_cats = get_the_category();
					if ( $powpills_cats ) :
						?>
						<p class="pp-card__kicker"><?php echo esc_html( $powpills_cats[0]->name ); ?></p>
					<?php endif; ?>

					<h2 class="pp-card__title">
						<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
					</h2>

					<p class="pp-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>

					<p class="pp-card__meta">
						<?php powpills_the_icon( 'clock', '', 14 ); ?>
						<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
							<?php echo esc_html( get_the_date() ); ?>
						</time>
					</p>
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
		<p class="pp-prose"><?php esc_html_e( 'Nothing found in this archive.', 'powpills' ); ?></p>
	<?php endif; ?>
</div>
<?php
get_footer();
