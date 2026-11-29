<?php
/**
 * Fallback index template.
 *
 * @package Gradulon
 */

get_header();
?>
<main id="content" class="section-rail">
	<div class="section-heading">
		<div>
			<p class="eyebrow">Gradulon</p>
			<h1><?php echo esc_html(get_bloginfo('name')); ?></h1>
		</div>
	</div>
	<?php if (have_posts()) : ?>
		<div class="news-list">
			<?php while (have_posts()) : the_post(); ?>
				<a class="news-item" href="<?php the_permalink(); ?>">
					<?php if (has_post_thumbnail()) : ?>
						<div class="news-art"><?php the_post_thumbnail('large'); ?></div>
					<?php endif; ?>
					<div class="news-meta">
						<?php echo esc_html(get_the_date()); ?>
					</div>
					<h3><?php the_title(); ?></h3>
					<p class="news-intro"><?php echo esc_html(wp_trim_words(get_the_excerpt(), 24)); ?></p>
				</a>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p>No content found.</p>
	<?php endif; ?>
</main>
<?php
get_footer();
