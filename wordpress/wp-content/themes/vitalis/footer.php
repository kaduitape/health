<?php
/**
 * Site footer.
 *
 * Carries the transparency payload every YMYL publication needs: who runs the
 * site, how it makes money, how corrections are handled, and the medical
 * disclaimer.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;
?>
</main><!-- /#main -->

<footer class="v-footer">
	<div class="v-footer__top">
		<div>
			<a class="v-footer__brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php get_template_part( 'template-parts/global/logo' ); ?>
				<span><?php bloginfo( 'name' ); ?></span>
			</a>

			<p class="v-footer__about">
				<?php
				echo esc_html(
					vitalis_option(
						'footer_about',
						__( 'Independent health journalism for readers in the US, Canada, the UK and Australia. Written by qualified nutrition professionals, reviewed by licensed clinicians and sourced exclusively from peer-reviewed research.', 'vitalis' )
					)
				);
				?>
			</p>

			<div class="v-footer__social">
				<?php
				$vitalis_socials = array(
					'twitter'   => vitalis_option( 'social_twitter', '#' ),
					'facebook'  => vitalis_option( 'social_facebook', '#' ),
					'instagram' => vitalis_option( 'social_instagram', '#' ),
					'linkedin'  => vitalis_option( 'social_linkedin', '#' ),
					'youtube'   => vitalis_option( 'social_youtube', '#' ),
				);

				foreach ( $vitalis_socials as $vitalis_network => $vitalis_url ) :
					if ( ! $vitalis_url ) {
						continue;
					}
					?>
					<a href="<?php echo esc_url( $vitalis_url ); ?>" rel="noopener me" aria-label="<?php echo esc_attr( ucfirst( $vitalis_network ) ); ?>">
						<?php echo vitalis_icon( $vitalis_network ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="v-footer__badges">
				<span class="v-footer__badge">
					<?php echo vitalis_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'HTTPS secured', 'vitalis' ); ?>
				</span>
				<span class="v-footer__badge">
					<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Medically reviewed', 'vitalis' ); ?>
				</span>
				<span class="v-footer__badge">
					<?php echo vitalis_icon( 'flask' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php esc_html_e( 'Peer-reviewed sources', 'vitalis' ); ?>
				</span>
			</div>
		</div>

		<?php
		/*
		 * Four link columns. Each maps to a registered menu location so editors
		 * control them, with a hard-coded fallback that documents the intended
		 * information architecture.
		 */
		$vitalis_columns = array(
			'footer_1' => array(
				'title' => __( 'Topics', 'vitalis' ),
				'links' => array(
					__( 'Nutrition', 'vitalis' )       => '/topics/nutrition/',
					__( 'Supplements', 'vitalis' )     => '/topics/supplements/',
					__( 'Weight loss', 'vitalis' )     => '/topics/weight-loss/',
					__( 'Gut health', 'vitalis' )      => '/topics/gut-health/',
					__( 'Sleep', 'vitalis' )           => '/topics/sleep/',
					__( 'Longevity', 'vitalis' )       => '/topics/longevity/',
				),
			),
			'footer_2' => array(
				'title' => __( 'Editorial', 'vitalis' ),
				'links' => array(
					__( 'Editorial policy', 'vitalis' )       => '/editorial-policy/',
					__( 'Medical review process', 'vitalis' ) => '/medical-review-process/',
					__( 'Fact-checking policy', 'vitalis' )   => '/fact-checking-policy/',
					__( 'Corrections policy', 'vitalis' )     => '/corrections-policy/',
					__( 'Scientific sources', 'vitalis' )     => '/scientific-sources/',
				),
			),
			'footer_3' => array(
				'title' => __( 'Company', 'vitalis' ),
				'links' => array(
					__( 'About us', 'vitalis' )            => '/about/',
					__( 'Meet our experts', 'vitalis' )    => '/experts/',
					__( 'Contact', 'vitalis' )             => '/contact/',
					__( 'Advertising policy', 'vitalis' )  => '/advertising-policy/',
					__( 'Careers', 'vitalis' )             => '/careers/',
				),
			),
			'footer_4' => array(
				'title' => __( 'Legal', 'vitalis' ),
				'links' => array(
					__( 'Privacy policy', 'vitalis' )       => '/privacy-policy/',
					__( 'Cookie policy', 'vitalis' )        => '/cookie-policy/',
					__( 'Affiliate disclosure', 'vitalis' ) => '/affiliate-disclosure/',
					__( 'Terms of use', 'vitalis' )         => '/terms/',
					__( 'Accessibility', 'vitalis' )        => '/accessibility/',
				),
			),
		);

		foreach ( $vitalis_columns as $vitalis_location => $vitalis_column ) :
			?>
			<div>
				<span class="v-footer__col-title"><?php echo esc_html( $vitalis_column['title'] ); ?></span>
				<?php
				if ( has_nav_menu( $vitalis_location ) ) {
					wp_nav_menu(
						array(
							'theme_location' => $vitalis_location,
							'container'      => false,
							'depth'          => 1,
							'fallback_cb'    => false,
						)
					);
				} else {
					?>
					<ul>
						<?php foreach ( $vitalis_column['links'] as $vitalis_label => $vitalis_path ) : ?>
							<li><a href="<?php echo esc_url( home_url( $vitalis_path ) ); ?>"><?php echo esc_html( $vitalis_label ); ?></a></li>
						<?php endforeach; ?>
					</ul>
					<?php
				}
				?>
			</div>
		<?php endforeach; ?>
	</div>

	<div class="v-footer__disclaimer">
		<p>
			<strong><?php esc_html_e( 'Medical disclaimer:', 'vitalis' ); ?></strong>
			<?php echo esc_html( vitalis_option( 'medical_disclaimer', __( 'This site is for informational purposes only and is not a substitute for professional medical advice, diagnosis or treatment.', 'vitalis' ) ) ); ?>
		</p>
		<p>
			<strong><?php esc_html_e( 'Affiliate disclosure:', 'vitalis' ); ?></strong>
			<?php echo esc_html( vitalis_option( 'affiliate_disclosure', __( 'We independently evaluate every product we recommend. When you buy through links on our site, we may earn a commission.', 'vitalis' ) ) ); ?>
		</p>
	</div>

	<div class="v-footer__legal">
		<div class="v-footer__legal-inner">
			<span>
				<?php
				printf(
					/* translators: 1: year, 2: site name. */
					esc_html__( '© %1$s %2$s. All rights reserved.', 'vitalis' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( vitalis_option( 'company_legal', get_bloginfo( 'name' ) ) )
				);
				?>
			</span>

			<?php
			if ( has_nav_menu( 'legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'legal',
						'container'      => 'nav',
						'depth'          => 1,
						'fallback_cb'    => false,
					)
				);
			} else {
				?>
				<nav aria-label="<?php esc_attr_e( 'Legal', 'vitalis' ); ?>">
					<a href="<?php echo esc_url( home_url( '/privacy-policy/' ) ); ?>"><?php esc_html_e( 'Privacy', 'vitalis' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>"><?php esc_html_e( 'Terms', 'vitalis' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>"><?php esc_html_e( 'Cookies', 'vitalis' ); ?></a>
					<a href="<?php echo esc_url( home_url( '/sitemap_index.xml' ) ); ?>"><?php esc_html_e( 'Sitemap', 'vitalis' ); ?></a>
				</nav>
				<?php
			}
			?>
		</div>
	</div>
</footer>

<button class="v-to-top" type="button" data-to-top aria-label="<?php esc_attr_e( 'Back to top', 'vitalis' ); ?>">
	<?php echo vitalis_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</button>

<aside class="v-notice-bar" data-notice hidden>
	<p>
		<?php esc_html_e( 'We use cookies to measure how our articles perform and to keep the site fast. Some product links earn us a commission — this never influences our scores.', 'vitalis' ); ?>
	</p>
	<div class="v-notice-bar__actions">
		<button class="v-btn v-btn--sm" type="button" data-notice-dismiss><?php esc_html_e( 'Got it', 'vitalis' ); ?></button>
		<a class="v-btn v-btn--sm v-btn--secondary" href="<?php echo esc_url( home_url( '/cookie-policy/' ) ); ?>"><?php esc_html_e( 'Cookie policy', 'vitalis' ); ?></a>
	</div>
</aside>

<?php wp_footer(); ?>
</body>
</html>
