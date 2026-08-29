<?php
/**
 * FAQ accordion — converted from Faq in HomeSections.tsx.
 *
 * Uses native <details>/<summary>, so it works with JavaScript disabled and needs
 * no accordion library. Also emits FAQPage structured data, matching the JSON-LD
 * the React build produced.
 *
 * Edit the questions below. Keep answers accurate — search engines surface this
 * markup directly, and inaccurate claims here are visible to customers.
 *
 * @package PowPills
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$powpills_faqs = array(
	array(
		'q' => __( 'How long does delivery take?', 'powpills' ),
		'a' => __( 'Delivery times depend on your destination and the shipping method chosen at checkout. Every order includes a tracking number.', 'powpills' ),
	),
	array(
		'q' => __( 'Are the products genuine?', 'powpills' ),
		'a' => __( 'All products are sourced from licensed manufacturers and checked against batch and expiry details before dispatch.', 'powpills' ),
	),
	array(
		'q' => __( 'Can I return or exchange a product?', 'powpills' ),
		'a' => __( 'Unopened products can be returned in line with our returns policy. Contact support and we will arrange a replacement or refund.', 'powpills' ),
	),
	array(
		'q' => __( 'How is my personal information handled?', 'powpills' ),
		'a' => __( 'Your details are used to process and deliver your order and are never sold to third parties. See our privacy policy for the full detail.', 'powpills' ),
	),
	array(
		'q' => __( 'Which payment methods can I use?', 'powpills' ),
		'a' => __( 'The payment methods available to you are shown at checkout. All payments are processed over an encrypted connection.', 'powpills' ),
	),
	array(
		'q' => __( 'How do I contact customer support?', 'powpills' ),
		'a' => __( 'Our team is reachable by email and phone — the current details are listed in the footer of every page.', 'powpills' ),
	),
);

// Split into two balanced columns, as the React version did.
$powpills_half    = (int) ceil( count( $powpills_faqs ) / 2 );
$powpills_columns = array_chunk( $powpills_faqs, $powpills_half );

// FAQPage structured data.
$powpills_schema = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		static fn( array $faq ): array => array(
			'@type'          => 'Question',
			'name'           => $faq['q'],
			'acceptedAnswer' => array(
				'@type' => 'Answer',
				'text'  => $faq['a'],
			),
		),
		$powpills_faqs
	),
);
?>
<section class="pp-container pp-section">

	<div class="pp-heading">
		<h2 class="pp-heading__title"><?php esc_html_e( 'Frequently asked questions', 'powpills' ); ?></h2>
	</div>

	<div class="pp-faqs">
		<?php foreach ( $powpills_columns as $powpills_column ) : ?>
			<div>
				<?php foreach ( $powpills_column as $powpills_faq ) : ?>
					<details class="pp-faq">
						<summary class="pp-faq__q"><?php echo esc_html( $powpills_faq['q'] ); ?></summary>
						<div class="pp-faq__a"><?php echo esc_html( $powpills_faq['a'] ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endforeach; ?>
	</div>
</section>

<script type="application/ld+json">
	<?php echo wp_json_encode( $powpills_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?>
</script>
