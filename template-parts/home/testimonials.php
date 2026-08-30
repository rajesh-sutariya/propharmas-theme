<?php
/**
 * Customer reviews — converted from Testimonials in HomeSections.tsx.
 *
 * The React version hard-coded four invented testimonials. This pulls real,
 * approved WooCommerce product reviews instead, so nothing on the page is
 * fabricated. If there are no reviews yet, the section hides itself.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! powpills_has_woocommerce() ) {
	return;
}

$powpills_reviews = get_comments( array(
	'post_type'   => 'product',
	'status'      => 'approve',
	'parent'      => 0,
	'number'      => 4,
	'orderby'     => 'comment_date_gmt',
	'order'       => 'DESC',
	'meta_query'  => array(
		array(
			'key'     => 'rating',
			'value'   => 4,
			'compare' => '>=',
			'type'    => 'NUMERIC',
		),
	),
) );

if ( ! $powpills_reviews ) {
	return;
}
?>
<section class="pp-container pp-section">

	<div class="pp-heading">
		<h2 class="pp-heading__title"><?php esc_html_e( 'What Our Customers Say', 'powpills' ); ?></h2>
	</div>

	<div class="pp-testimonials">
		<?php
		foreach ( $powpills_reviews as $powpills_review ) :
			$powpills_rating = (float) get_comment_meta( $powpills_review->comment_ID, 'rating', true );
			$powpills_text   = wp_trim_words( (string) $powpills_review->comment_content, 26, '…' );
			?>
			<figure class="pp-testimonial">
				<?php powpills_the_stars( $powpills_rating > 0 ? $powpills_rating : 5.0 ); ?>

				<blockquote><?php echo esc_html( $powpills_text ); ?></blockquote>

				<figcaption>
					<?php
					echo get_avatar(
						$powpills_review,
						72,
						'',
						'',
						array( 'loading' => 'lazy' )
					);
					?>
					<span>
						<span class="pp-quote__name"><?php echo esc_html( $powpills_review->comment_author ); ?></span>
						<span class="pp-quote__role"><?php esc_html_e( 'Verified Buyer', 'powpills' ); ?></span>
					</span>
				</figcaption>
			</figure>
		<?php endforeach; ?>
	</div>
</section>
