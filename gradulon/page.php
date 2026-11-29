<?php
/**
 * Default page template.
 *
 * @package Gradulon
 */

get_header();
?>
<main id="content" class="section-rail">
	<?php while (have_posts()) : the_post(); ?>
		<article <?php post_class('article'); ?>>
			<p class="eyebrow"><?php echo esc_html(get_the_title()); ?></p>
			<h1><?php the_title(); ?></h1>
			<div class="page-content">
				<?php the_content(); ?>
			</div>
		</article>
	<?php endwhile; ?>
</main>
<?php
get_footer();
