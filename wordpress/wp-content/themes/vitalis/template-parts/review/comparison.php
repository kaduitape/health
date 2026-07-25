<?php
/**
 * Price and alternatives comparison table.
 *
 * Lists the reviewed product alongside the highest-scoring alternatives in the
 * same product type, so a reader can see the trade-off rather than a single
 * pushed option. The reviewed product is highlighted, not privileged: if an
 * alternative scores higher it sorts above.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$types = get_the_terms( get_the_ID(), 'product_type' );

if ( ! $types || is_wp_error( $types ) ) {
	return;
}

$alternatives = get_posts(
	array(
		'post_type'      => 'review',
		'posts_per_page' => 4,
		'post__not_in'   => array( get_the_ID() ),
		'meta_key'       => '_vitalis_score', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => 'meta_value_num',
		'order'          => 'DESC',
		'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'product_type',
				'field'    => 'term_id',
				'terms'    => wp_list_pluck( $types, 'term_id' ),
			),
		),
	)
);

if ( ! $alternatives ) {
	return;
}

// Current review first in the data set, then sort everything by score.
$rows = array_merge( array( get_post() ), $alternatives );

usort(
	$rows,
	function ( $a, $b ) {
		return (float) get_post_meta( $b->ID, '_vitalis_score', true ) <=> (float) get_post_meta( $a->ID, '_vitalis_score', true );
	}
);
?>
<section class="v-comparison" aria-labelledby="comparison-title">
	<h2 id="comparison-title" class="screen-reader-text"><?php esc_html_e( 'Price and alternatives comparison', 'vitalis' ); ?></h2>

	<div class="v-comparison__scroll">
		<table>
			<caption class="screen-reader-text"><?php esc_html_e( 'How this product compares with the alternatives we have tested', 'vitalis' ); ?></caption>
			<thead>
				<tr>
					<th scope="col"><?php esc_html_e( 'Product', 'vitalis' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Our score', 'vitalis' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Price', 'vitalis' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Third-party tested', 'vitalis' ); ?></th>
					<th scope="col"><?php esc_html_e( 'Best for', 'vitalis' ); ?></th>
					<th scope="col"><span class="screen-reader-text"><?php esc_html_e( 'Link', 'vitalis' ); ?></span></th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( $rows as $row ) : ?>
					<?php
					$row_score = get_post_meta( $row->ID, '_vitalis_score', true );
					$row_price = get_post_meta( $row->ID, '_vitalis_price', true );
					$row_lab   = get_post_meta( $row->ID, '_vitalis_lab_tested', true );
					$row_buy   = vitalis_get_list( 'buy_if', $row->ID );
					$is_this   = get_the_ID() === $row->ID;
					?>
					<tr<?php echo $is_this ? ' class="is-winner"' : ''; ?>>
						<th scope="row">
							<span class="v-comparison__product">
								<?php echo vitalis_thumbnail( $row->ID, 'vitalis-square' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>
									<strong><?php echo esc_html( get_the_title( $row ) ); ?></strong>
									<span><?php echo esc_html( get_post_meta( $row->ID, '_vitalis_brand', true ) ); ?></span>
								</span>
							</span>
						</th>
						<td><span class="v-comparison__score"><?php echo esc_html( $row_score ? number_format_i18n( (float) $row_score, 1 ) : '—' ); ?></span></td>
						<td><?php echo esc_html( $row_price ? $row_price : '—' ); ?></td>
						<td><?php echo esc_html( $row_lab ? $row_lab : __( 'Not published', 'vitalis' ) ); ?></td>
						<td><?php echo esc_html( $row_buy ? $row_buy[0] : '—' ); ?></td>
						<td>
							<a class="v-btn v-btn--sm v-btn--secondary" href="<?php echo esc_url( get_permalink( $row ) ); ?>">
								<?php echo $is_this ? esc_html__( 'You are here', 'vitalis' ) : esc_html__( 'Read review', 'vitalis' ); ?>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<p class="v-comparison__note">
		<?php esc_html_e( 'Prices are checked weekly and may vary by retailer and region. Scores reflect our own testing only — no brand can pay for placement in this table.', 'vitalis' ); ?>
	</p>
</section>
