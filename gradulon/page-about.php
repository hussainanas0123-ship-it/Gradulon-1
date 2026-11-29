<?php
/**
 * Template Name: About
 *
 * @package Gradulon
 */

get_header();
?>
<main id="content">
	<section class="section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">About Gradulon</p>
				<h1>Knowledge with purpose.</h1>
			</div>
			<p>An education and professional development provider helping ambitious people explore doctoral pathways and future-ready skills.</p>
		</div>
		<div class="introduction-copy" style="max-width:900px;margin-top:40px">
			<p>Progress looks different for everyone. For some, it’s advancing original research. For others, it’s leading with confidence, mastering emerging technology or recognising a lifetime of contribution.</p>
			<p>Gradulon brings these ambitions together through doctoral pathway guidance and specialist professional development — with clarity, purpose and people at the centre.</p>
		</div>
	</section>
	<section class="final-cta section-rail">
		<div class="final-cta-inner">
			<p class="eyebrow">Your next chapter starts here</p>
			<h2>Start with a conversation.</h2>
			<p>Explore a pathway or book a consultation — whichever moves you forward.</p>
			<div class="final-cta-actions">
				<a class="button" href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Explore programmes <?php echo gradulon_icon_arrow(18); ?></a>
				<a class="button outline" href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">Book a consultation <?php echo gradulon_icon_arrow(18); ?></a>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
