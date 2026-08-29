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
	<div style="max-width:28rem;">
		<p class="pp-404__code">404</p>

		<h1 style="margin-top:1rem;font-size:1.25rem;font-weight:600;">
			<?php esc_html_e( 'Page not found', 'powpills' ); ?>
		</h1>

		<p class="pp-mt-1 pp-muted" style="font-size:0.875rem;">
			<?php esc_html_e( 'The page you are looking for does not exist or has been moved.', 'powpills' ); ?>
		</p>

		<div style="margin-top:1.5rem;display:flex;flex-wrap:wrap;justify-content:center;gap:0.75rem;">
			<a class="pp-btn pp-btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php esc_html_e( 'Go home', 'powpills' ); ?>
			</a>
			<a class="pp-btn pp-btn--outline" href="<?php echo esc_url( powpills_shop_url() ); ?>">
				<?php esc_html_e( 'Browse products', 'powpills' ); ?>
			</a>
		</div>

		<div style="margin-top:2rem;">
			<?php get_search_form(); ?>
		</div>
	</div>
</div>
<?php
get_footer();
