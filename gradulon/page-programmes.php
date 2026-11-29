<?php
/**
 * Template Name: Programmes
 *
 * @package Gradulon
 */

get_header();
$programmes = gradulon_programmes();
?>
<main id="content">
	<section class="programmes section-rail" id="programmes">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Different paths. Shared ambition.</p>
				<h1>Find your next chapter.</h1>
			</div>
			<p>Whether you’re pursuing deeper knowledge, professional recognition or skills for what’s next, there’s a pathway to explore.</p>
		</div>
		<div class="programme-grid">
			<?php foreach ($programmes as $programme) : ?>
				<a class="programme-card" href="<?php echo esc_url(home_url('/programmes/' . $programme['slug'] . '/')); ?>">
					<div class="card-top">
						<?php echo gradulon_icon($programme['icon'], 29); ?>
						<span><?php echo esc_html($programme['number']); ?></span>
					</div>
					<p class="eyebrow"><?php echo esc_html($programme['category']); ?></p>
					<h3><?php echo esc_html($programme['name']); ?></h3>
					<p><?php echo esc_html($programme['short']); ?></p>
					<span class="card-bottom">Discover programme <?php echo gradulon_icon_arrow(19); ?></span>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php get_template_part('template-parts/newsletter'); ?>
</main>
<?php
get_footer();
