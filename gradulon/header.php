<?php
/**
 * Theme header.
 *
 * @package Gradulon
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="<?php echo esc_url(gradulon_asset('assets/images/favicon.svg')); ?>" type="image/svg+xml">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
	<a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>" aria-label="Gradulon home">gradulon<span>.</span></a>
	<nav class="desktop-nav" aria-label="Main navigation">
		<a href="<?php echo esc_url(home_url('/')); ?>"<?php echo is_front_page() ? ' aria-current="page"' : ''; ?>>Home</a>
		<a href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Programmes</a>
		<a href="<?php echo esc_url(gradulon_page_url('network')); ?>">Network</a>
		<a href="<?php echo esc_url(gradulon_page_url('news')); ?>">Insights</a>
		<a href="<?php echo esc_url(gradulon_page_url('events')); ?>">Events</a>
		<a href="<?php echo esc_url(gradulon_page_url('resources')); ?>">Resources</a>
		<a href="<?php echo esc_url(gradulon_page_url('about')); ?>">About</a>
		<a href="<?php echo esc_url(gradulon_page_url('contact')); ?>">Contact</a>
	</nav>
	<a class="button header-cta" href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">
		Book a conversation <?php echo gradulon_icon_arrow(16); ?>
	</a>
	<button class="menu-button" type="button" aria-label="Toggle navigation" aria-expanded="false" data-menu-toggle>
		<?php echo gradulon_icon('menu', 22); ?>
	</button>
	<nav class="mobile-nav" aria-label="Mobile navigation" hidden data-mobile-nav>
		<a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
		<a href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Programmes</a>
		<a href="<?php echo esc_url(gradulon_page_url('network')); ?>">Network</a>
		<a href="<?php echo esc_url(gradulon_page_url('news')); ?>">Insights</a>
		<a href="<?php echo esc_url(gradulon_page_url('events')); ?>">Events</a>
		<a href="<?php echo esc_url(gradulon_page_url('resources')); ?>">Resources</a>
		<a href="<?php echo esc_url(gradulon_page_url('about')); ?>">About us</a>
		<a href="<?php echo esc_url(gradulon_page_url('contact')); ?>">Contact</a>
		<a href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">Book a conversation</a>
	</nav>
</header>
