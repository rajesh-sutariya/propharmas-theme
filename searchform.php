<?php
/**
 * Search form.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_field_id = 'pp-search-' . wp_unique_id();
?>
<form role="search" method="get" class="pp-search" style="display:flex;max-width:none;" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $powpills_field_id ); ?>" class="sr-only">
		<?php esc_html_e( 'Search', 'powpills' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $powpills_field_id ); ?>"
		class="pp-search__input"
		name="s"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		placeholder="<?php esc_attr_e( 'Search…', 'powpills' ); ?>"
	/>
	<button type="submit" class="pp-search__submit" aria-label="<?php esc_attr_e( 'Search', 'powpills' ); ?>">
		<?php powpills_the_icon( 'search', '', 16 ); ?>
	</button>
</form>
