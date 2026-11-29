<?php
/**
 * Template Name: Events
 * @package Gradulon
 */
get_header();
?>
<main id="content">
	<section class="section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Events &amp; webinars</p>
				<h1>Learn together.</h1>
			</div>
			<p>Educational webinars, doctoral information sessions, AI learning events and professional development sessions.</p>
		</div>
		<p style="margin-top:40px;color:#666">Upcoming sessions will appear here. Book a conversation to hear about the next event.</p>
		<p style="margin-top:28px"><a class="button" href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">Book a conversation <?php echo gradulon_icon_arrow(18); ?></a></p>
	</section>
</main>
<?php get_footer(); ?>
