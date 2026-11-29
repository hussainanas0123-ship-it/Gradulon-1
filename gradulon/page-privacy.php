<?php
/**
 * Template Name: Privacy
 * @package Gradulon
 */
get_header();
?>
<main id="content">
	<section class="section-rail article policy-page">
		<p class="eyebrow">Legal</p>
		<h1>Privacy notice</h1>
		<p class="policy-updated">Last updated: November 2026</p>
		<p class="article-intro">How Gradulon collects and uses information from programme enquiries, consultations, chat messages and email update sign-ups.</p>
		<h2>Information we collect</h2>
		<p>Name, email, programme interests, messages, appointment preferences, newsletter consent and limited technical data from cookies you allow.</p>
		<h2>How we use it</h2>
		<p>We respond to enquiries, arrange consultations and send updates only with consent. We do not sell personal data. Submissions are not publicly listed.</p>
		<h2>Your choices</h2>
		<p>You may request access, correction or deletion via the contact page. Manage optional cookies in your browser or site cookie settings.</p>
		<p>See also: <a href="<?php echo esc_url(gradulon_page_url('terms')); ?>">Terms</a>,
			<a href="<?php echo esc_url(gradulon_page_url('refund-policy')); ?>">Refunds</a>,
			<a href="<?php echo esc_url(gradulon_page_url('cookie-policy')); ?>">Cookies</a>.</p>
	</section>
</main>
<?php get_footer(); ?>
