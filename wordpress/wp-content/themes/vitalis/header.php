<?php
/**
 * Document head and site header.
 *
 * @package Vitalis
 */

defined( 'ABSPATH' ) || exit;
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<meta name="theme-color" content="#0e7a5f" media="(prefers-color-scheme: light)">
	<meta name="theme-color" content="#0a100e" media="(prefers-color-scheme: dark)">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php // Applied before first paint so the chosen theme never flashes. ?>
	<script><?php echo vitalis_head_boot_script(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></script>

	<?php wp_head(); ?>
</head>

<body <?php body_class( 'v-site' ); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to main content', 'vitalis' ); ?></a>

<?php if ( is_singular( array( 'post', 'review', 'study' ) ) ) : ?>
	<div class="v-progress" role="progressbar" aria-label="<?php esc_attr_e( 'Reading progress', 'vitalis' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
		<div class="v-progress__bar" data-progress></div>
	</div>
<?php endif; ?>

<?php get_template_part( 'template-parts/header/topbar' ); ?>
<?php get_template_part( 'template-parts/header/site-header' ); ?>
<?php get_template_part( 'template-parts/header/search-overlay' ); ?>
<?php get_template_part( 'template-parts/header/drawer' ); ?>

<main id="main" class="v-main">
