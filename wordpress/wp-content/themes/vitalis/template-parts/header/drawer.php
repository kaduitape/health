<?php
/**
 * Mobile navigation drawer.
 *
 * Mirrors the mega menu structure as an accordion; the JS focus trap keeps
 * keyboard and screen-reader users inside the panel while it is open.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$vitalis_menu = vitalis_mega_menu();
?>
<div class="v-drawer" id="v-drawer" data-drawer aria-hidden="true">
	<div class="v-drawer__scrim" data-drawer-close></div>

	<div class="v-drawer__panel" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Site menu', 'vitalis' ); ?>">
		<div class="v-drawer__head">
			<a class="v-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php get_template_part( 'template-parts/global/logo' ); ?>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>
			<button class="v-icon-btn" type="button" data-drawer-close aria-label="<?php esc_attr_e( 'Close menu', 'vitalis' ); ?>">
				<?php echo vitalis_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

		<?php foreach ( $vitalis_menu as $index => $item ) : ?>
			<?php $vitalis_sub_id = 'drawer-sub-' . $index; ?>
			<div class="v-drawer__group">
				<button
					class="v-drawer__toggle"
					type="button"
					data-drawer-toggle
					aria-expanded="false"
					aria-controls="<?php echo esc_attr( $vitalis_sub_id ); ?>"
				>
					<?php echo esc_html( $item['label'] ); ?>
					<?php echo vitalis_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>

				<div class="v-drawer__sub" id="<?php echo esc_attr( $vitalis_sub_id ); ?>">
					<div>
						<ul>
							<li><a href="<?php echo esc_url( $item['url'] ); ?>"><strong><?php esc_html_e( 'All articles', 'vitalis' ); ?></strong></a></li>
							<?php foreach ( $item['columns'] as $column ) : ?>
								<?php foreach ( $column['links'] as $link ) : ?>
									<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
								<?php endforeach; ?>
							<?php endforeach; ?>
						</ul>
					</div>
				</div>
			</div>
		<?php endforeach; ?>

		<div class="v-drawer__group">
			<ul style="list-style:none;padding:0;margin:var(--v-space-5) 0 0">
				<li><a class="v-drawer__toggle" href="<?php echo esc_url( get_post_type_archive_link( 'review' ) ); ?>"><?php esc_html_e( 'Reviews', 'vitalis' ); ?></a></li>
				<li><a class="v-drawer__toggle" href="<?php echo esc_url( get_post_type_archive_link( 'study' ) ); ?>"><?php esc_html_e( 'Research', 'vitalis' ); ?></a></li>
				<li><a class="v-drawer__toggle" href="<?php echo esc_url( home_url( '/experts/' ) ); ?>"><?php esc_html_e( 'Our experts', 'vitalis' ); ?></a></li>
			</ul>
		</div>

		<a class="v-btn v-btn--block" style="margin-top:var(--v-space-5)" href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>">
			<?php echo vitalis_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php esc_html_e( 'Join the newsletter', 'vitalis' ); ?>
		</a>
	</div>
</div>
