<?php
/**
 * 404 — converted from the NotFoundComponent in src/routes/__root.tsx.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<div class="pp-404">
	<div class="pp-404__inner">
		<p class="pp-404__code">404</p>

		<h1 class="pp-404__title">
			<?php esc_html_e( 'Page not found', 'powpills' ); ?>
		</h1>

		<p class="pp-404__text">
			<?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'powpills' ); ?>
		</p>

		<div class="pp-404__actions">
			<a class="pp-btn pp-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Go home', 'powpills' ); ?>
			</a>
			<a class="pp-btn pp-btn--outline" href="<?php echo esc_url( powpills_shop_url() ); ?>">
				<?php esc_html_e( 'Browse products', 'powpills' ); ?>
			</a>
		</div>

		<div class="pp-404__search">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>
<?php
get_footer();
