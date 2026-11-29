<?php
/**
 * Template Name: Insights / News
 *
 * @package Gradulon
 */

get_header();
$insights = gradulon_insights();
?>
<main id="content">
	<section class="news-section section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Ideas for what’s next</p>
				<h1>Insights &amp; perspectives.</h1>
			</div>
		</div>
		<div class="news-list">
			<?php foreach ($insights as $post) : ?>
				<a class="news-item" href="<?php echo esc_url(home_url('/news/' . $post['slug'] . '/')); ?>">
					<div class="news-art">
						<img
							src="<?php echo esc_url(gradulon_insight_image($post['image'])); ?>"
							alt="<?php echo esc_attr($post['image_alt']); ?>"
							width="960"
							height="640"
							loading="lazy"
						/>
						<span class="news-art-label"><?php echo esc_html($post['category']); ?></span>
					</div>
					<div class="news-meta">
						<?php echo esc_html($post['category']); ?>
						<span><?php echo esc_html($post['forthcoming'] ? 'Forthcoming' : $post['read']); ?></span>
					</div>
					<h3><?php echo esc_html($post['title']); ?></h3>
					<p class="news-intro"><?php echo esc_html($post['intro']); ?></p>
					<div class="news-date">
						<?php echo esc_html($post['date'] ?? 'Forthcoming'); ?>
						<?php echo gradulon_icon_arrow(20); ?>
					</div>
				</a>
			<?php endforeach; ?>
		</div>
	</section>
	<?php get_template_part('template-parts/newsletter'); ?>
</main>
<?php
get_footer();
