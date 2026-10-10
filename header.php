<?php
/**
 * Site header – shown on every page.
 */
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="ohc-skip" href="#ohc-main">Skip to content</a>

<header class="ohc-header" id="ohc-header">
	<div class="ohc-header__bar">
		<?php echo ohc_logo( 'ohc-logo', 'logo-header.png' ); // phpcs:ignore ?>

		<nav class="ohc-nav" id="ohc-nav" aria-label="Main menu">
			<div class="ohc-nav__group">
				<span class="ohc-nav__pill" aria-hidden="true"></span>
				<?php ohc_header_menu(); ?>
			</div>
			<div class="ohc-nav__mobile-actions">
				<a class="ohc-btn ohc-btn--primary ohc-btn--block" href="<?php echo esc_url( ohc_url( 'at-home-testing' ) ); ?>">Order Now <?php echo ohc_icon( 'arrow-right', 18 ); // phpcs:ignore ?></a>
			</div>
		</nav>

		<div class="ohc-header__actions">
			<a class="ohc-cta" href="<?php echo esc_url( ohc_url( 'at-home-testing' ) ); ?>">
				<span class="ohc-cta__text">Order Now</span>
				<span class="ohc-cta__icon"><?php echo ohc_icon( 'arrow-right', 16 ); // phpcs:ignore ?></span>
			</a>
			<button class="ohc-burger" type="button" aria-controls="ohc-nav" aria-expanded="false" aria-label="Open menu">
				<span class="ohc-burger__line"></span>
				<span class="ohc-burger__line"></span>
			</button>
		</div>
	</div>
</header>

<main id="ohc-main" class="ohc-main">
