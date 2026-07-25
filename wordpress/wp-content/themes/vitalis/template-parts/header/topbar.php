<?php
/**
 * Utility bar — trust signals above the masthead.
 *
 * These four statements answer, in one line, the questions a first-time reader
 * of a health site asks: who checks this, how is it funded, and is it current.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="v-topbar">
	<div class="v-topbar__inner">
		<div class="v-topbar__trust">
			<span class="v-topbar__badge">
				<?php echo vitalis_icon( 'shield' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Every article medically reviewed', 'vitalis' ); ?>
			</span>
			<span class="v-topbar__badge">
				<?php echo vitalis_icon( 'flask' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'Sourced from peer-reviewed research', 'vitalis' ); ?>
			</span>
			<span class="v-topbar__badge">
				<?php echo vitalis_icon( 'lock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php esc_html_e( 'No sponsored rankings', 'vitalis' ); ?>
			</span>
		</div>

		<?php
		if ( has_nav_menu( 'topbar' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'topbar',
					'container'      => 'nav',
					'container_class'=> 'v-topbar__nav',
					'menu_class'     => 'v-row',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
		} else {
			?>
			<nav class="v-topbar__nav" aria-label="<?php esc_attr_e( 'Utility', 'vitalis' ); ?>">
				<a href="<?php echo esc_url( home_url( '/editorial-policy/' ) ); ?>"><?php esc_html_e( 'Editorial policy', 'vitalis' ); ?></a>
				<span aria-hidden="true">·</span>
				<a href="<?php echo esc_url( home_url( '/experts/' ) ); ?>"><?php esc_html_e( 'Our experts', 'vitalis' ); ?></a>
				<span aria-hidden="true">·</span>
				<a href="<?php echo esc_url( home_url( '/newsletter/' ) ); ?>"><?php esc_html_e( 'Newsletter', 'vitalis' ); ?></a>
			</nav>
			<?php
		}
		?>
	</div>
</div>
