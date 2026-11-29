<?php
/**
 * Theme setup and assets.
 *
 * @package Gradulon
 */

declare(strict_types=1);

if (!defined('ABSPATH')) {
	exit;
}

add_action('after_setup_theme', static function (): void {
	add_theme_support('title-tag');
	add_theme_support('post-thumbnails');
	add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
	add_theme_support('custom-logo', [
		'height'      => 80,
		'width'       => 240,
		'flex-height' => true,
		'flex-width'  => true,
	]);

	register_nav_menus([
		'primary' => __('Primary Menu', 'gradulon'),
		'footer'  => __('Footer Menu', 'gradulon'),
	]);
});

add_action('wp_enqueue_scripts', static function (): void {
	wp_enqueue_style(
		'gradulon-fonts',
		'https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Source+Serif+4:opsz,wght@8..60,400;8..60,600&display=swap',
		[],
		null
	);

	wp_enqueue_style(
		'gradulon-main',
		GRADULON_URI . '/assets/css/main.css',
		['gradulon-fonts'],
		GRADULON_VERSION
	);

	wp_enqueue_style(
		'gradulon-theme',
		get_stylesheet_uri(),
		['gradulon-main'],
		GRADULON_VERSION
	);

	wp_enqueue_script(
		'gradulon-main',
		GRADULON_URI . '/assets/js/main.js',
		[],
		GRADULON_VERSION,
		true
	);
});

add_filter('nav_menu_css_class', static function (array $classes, $item): array {
	if (in_array('current-menu-item', $classes, true) || in_array('current_page_item', $classes, true)) {
		$classes[] = 'active';
	}
	return $classes;
}, 10, 2);

/**
 * Handle contact / newsletter form posts (stores as WordPress posts in admin).
 */
add_action('admin_post_nopriv_gradulon_enquiry', 'gradulon_handle_enquiry');
add_action('admin_post_gradulon_enquiry', 'gradulon_handle_enquiry');
add_action('admin_post_nopriv_gradulon_newsletter', 'gradulon_handle_newsletter');
add_action('admin_post_gradulon_newsletter', 'gradulon_handle_newsletter');

function gradulon_handle_enquiry(): void {
	if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'gradulon_enquiry')) {
		wp_die(esc_html__('Invalid form submission.', 'gradulon'));
	}

	$consent = sanitize_text_field(wp_unslash($_POST['consent'] ?? ''));
	if ($consent !== 'true' && $consent !== 'on' && $consent !== '1') {
		wp_die(esc_html__('Please confirm your consent before submitting.', 'gradulon'));
	}

	$name    = sanitize_text_field(wp_unslash($_POST['name'] ?? ''));
	$email   = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	$phone   = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
	$interest = sanitize_text_field(wp_unslash($_POST['interest'] ?? ''));
	$message = sanitize_textarea_field(wp_unslash($_POST['message'] ?? ''));
	$kind    = sanitize_text_field(wp_unslash($_POST['kind'] ?? 'enquiry'));
	$date    = sanitize_text_field(wp_unslash($_POST['preferred_date'] ?? ''));

	$content = "Name: {$name}\nEmail: {$email}\nPhone: {$phone}\nInterest: {$interest}\nKind: {$kind}\nPreferred date: {$date}\nConsent: yes\n\n{$message}";

	wp_insert_post([
		'post_type'    => 'gradulon_enquiry',
		'post_status'  => 'private',
		'post_title'   => sprintf('%s — %s', $kind, $name),
		'post_content' => $content,
	]);

	wp_safe_redirect(add_query_arg('sent', '1', wp_get_referer() ?: home_url('/')));
	exit;
}

function gradulon_handle_newsletter(): void {
	if (!isset($_POST['_wpnonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce'])), 'gradulon_newsletter')) {
		wp_die(esc_html__('Invalid form submission.', 'gradulon'));
	}

	$consent = sanitize_text_field(wp_unslash($_POST['consent'] ?? ''));
	if ($consent !== 'true' && $consent !== 'on' && $consent !== '1') {
		wp_die(esc_html__('Please confirm your consent before submitting.', 'gradulon'));
	}

	$email = sanitize_email(wp_unslash($_POST['email'] ?? ''));
	wp_insert_post([
		'post_type'    => 'gradulon_signup',
		'post_status'  => 'private',
		'post_title'   => $email,
		'post_content' => "Email: {$email}\nConsent: yes",
	]);

	wp_safe_redirect(add_query_arg('subscribed', '1', wp_get_referer() ?: home_url('/')));
	exit;
}

add_action('init', static function (): void {
	register_post_type('gradulon_enquiry', [
		'labels' => [
			'name'          => __('Enquiries', 'gradulon'),
			'singular_name' => __('Enquiry', 'gradulon'),
		],
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-email-alt',
		'supports'     => ['title', 'editor'],
	]);

	register_post_type('gradulon_signup', [
		'labels' => [
			'name'          => __('Newsletter sign-ups', 'gradulon'),
			'singular_name' => __('Sign-up', 'gradulon'),
		],
		'public'       => false,
		'show_ui'      => true,
		'show_in_menu' => true,
		'menu_icon'    => 'dashicons-email',
		'supports'     => ['title', 'editor'],
	]);
});
