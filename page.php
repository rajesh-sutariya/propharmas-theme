<?php
/**
 * Static page — used for About, Contact, Privacy Policy, Drug Policy and any
 * other page you create in wp-admin.
 *
 * Replaces the hard-coded React routes about.tsx, contact.tsx,
 * privacy-policy.tsx and drug-policy.tsx. Because the copy now lives in the
 * editor, you can update these pages yourself without touching code.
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
	?>
	<div class="pp-container">
		<div class="pp-page">

			<?php
			powpills_breadcrumbs( array(
				array(
					'label' => __( 'Home', 'powpills' ),
					'url'   => home_url( '/' ),
				),
				array( 'label' => get_the_title() ),
			) );
			?>

			<h1 class="pp-page__title pp-mt-4"><?php the_title(); ?></h1>

			<?php if ( has_post_thumbnail() ) : ?>
				<figure class="pp-page__figure">
					<?php the_post_thumbnail( 'large', array( 'class' => 'pp-page__thumb' ) ); ?>
				</figure>
			<?php endif; ?>

			<div class="pp-prose"><?php the_content(); ?></div>

			<?php
			wp_link_pages( array(
				'before' => '<nav class="pp-pagination">',
				'after'  => '</nav>',
			) );
			?>
		</div>
	</div>
	<?php
endwhile;

get_footer();
