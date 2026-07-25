<?php
/**
 * Sticky masthead with mega menu.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;

$vitalis_menu = vitalis_mega_menu();
?>
<header class="v-header" data-header>
	<div class="v-header__inner">

		<a class="v-header__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
			<?php get_template_part( 'template-parts/global/logo' ); ?>
			<span>
				<?php bloginfo( 'name' ); ?>
				<small><?php echo esc_html( vitalis_option( 'slogan', __( 'Evidence-based health', 'vitalis' ) ) ); ?></small>
			</span>
		</a>

		<nav class="v-nav" aria-label="<?php esc_attr_e( 'Primary', 'vitalis' ); ?>">
			<?php foreach ( $vitalis_menu as $index => $item ) : ?>
				<?php $vitalis_panel_id = 'mega-' . $index; ?>
				<div class="v-nav__item" data-mega-parent>
					<a
						class="v-nav__link"
						href="<?php echo esc_url( $item['url'] ); ?>"
						aria-expanded="false"
						aria-controls="<?php echo esc_attr( $vitalis_panel_id ); ?>"
					>
						<?php echo esc_html( $item['label'] ); ?>
						<?php echo vitalis_icon( 'chevron' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>

					<div class="v-mega" id="<?php echo esc_attr( $vitalis_panel_id ); ?>">
						<div class="v-mega__grid">
							<?php foreach ( $item['columns'] as $column ) : ?>
								<div>
									<?php if ( $column['title'] ) : ?>
										<span class="v-mega__col-title"><?php echo esc_html( $column['title'] ); ?></span>
									<?php endif; ?>
									<ul class="v-mega__list">
										<?php foreach ( $column['links'] as $link ) : ?>
											<li><a href="<?php echo esc_url( $link['url'] ); ?>"><?php echo esc_html( $link['label'] ); ?></a></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endforeach; ?>

							<?php if ( $item['feature'] ) : ?>
								<div class="v-mega__feature">
									<span class="v-mega__col-title"><?php esc_html_e( 'Featured', 'vitalis' ); ?></span>
									<div class="v-mega__feature-media">
										<?php echo vitalis_thumbnail( $item['feature']->ID, 'vitalis-card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
									<h4><a href="<?php echo esc_url( get_permalink( $item['feature'] ) ); ?>"><?php echo esc_html( get_the_title( $item['feature'] ) ); ?></a></h4>
									<span class="v-meta"><?php echo esc_html( sprintf( /* translators: %d: minutes */ __( '%d min read', 'vitalis' ), vitalis_reading_time( $item['feature']->ID ) ) ); ?></span>
								</div>
							<?php endif; ?>
						</div>

						<div class="v-mega__footer">
							<span><?php esc_html_e( 'All articles in this section are reviewed by our medical team.', 'vitalis' ); ?></span>
							<a class="v-section-head__link" href="<?php echo esc_url( $item['url'] ); ?>">
								<?php
								printf(
									/* translators: %s: topic name. */
									esc_html__( 'Browse %s', 'vitalis' ),
									esc_html( $item['label'] )
								);
								?>
								<?php echo vitalis_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</div>
				</div>
			<?php endforeach; ?>

			<div class="v-nav__item">
				<a class="v-nav__link" href="<?php echo esc_url( get_post_type_archive_link( 'review' ) ); ?>"><?php esc_html_e( 'Reviews', 'vitalis' ); ?></a>
			</div>
			<div class="v-nav__item">
				<a class="v-nav__link" href="<?php echo esc_url( get_post_type_archive_link( 'study' ) ); ?>"><?php esc_html_e( 'Research', 'vitalis' ); ?></a>
			</div>
		</nav>

		<div class="v-header__actions">
			<button class="v-icon-btn" type="button" data-search-open aria-label="<?php esc_attr_e( 'Open search', 'vitalis' ); ?>">
				<?php echo vitalis_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<button class="v-icon-btn v-theme-toggle" type="button" data-theme-toggle aria-pressed="false" aria-label="<?php esc_attr_e( 'Switch to dark theme', 'vitalis' ); ?>">
				<?php echo vitalis_icon( 'sun', 'v-theme-toggle__sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo vitalis_icon( 'moon', 'v-theme-toggle__moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a class="v-btn v-btn--sm d-none d-lg-inline-flex" href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>">
				<?php echo vitalis_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Newsletter', 'vitalis' ); ?>
			</a>

			<button class="v-icon-btn v-icon-btn--mobile-only" type="button" data-drawer-open aria-expanded="false" aria-controls="v-drawer" aria-label="<?php esc_attr_e( 'Open menu', 'vitalis' ); ?>">
				<?php echo vitalis_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>

	</div>
</header>
