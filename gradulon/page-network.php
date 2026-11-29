<?php
/**
 * Template Name: Network
 * @package Gradulon
 */
get_header();

$partners = [
	[
		'name'    => 'Dunster Business School',
		'region'  => 'Europe · Switzerland',
		'short'   => 'An official Gradulon academic partner for doctoral pathway guidance.',
		'website' => 'https://dunster.ch/',
		'verify'  => 'https://dunster.ch/validated-partners/',
	],
	[
		'name'    => 'London School of Business and Science',
		'region'  => 'Europe · United Kingdom',
		'short'   => 'An official Gradulon academic partner for doctoral and specialist pathway guidance.',
		'website' => 'https://lsbs.org.uk/',
		'verify'  => 'https://dunster.ch/validated-partners/',
	],
];
?>
<main id="content">
	<section class="page-heading section-rail">
		<p class="eyebrow">Global academic network</p>
		<h1>Verified partnerships,<br />listed with integrity.</h1>
		<p>Gradulon is building a network of institutional partners. We list partners only after confirming each relationship, so the information you see is accurate and current.</p>
	</section>

	<section class="network-grid section-rail">
		<?php foreach ($partners as $partner) : ?>
			<article class="institution-card">
				<div class="institution-card-main">
					<div class="institution-top">
						<?php echo gradulon_icon('globe', 26); ?>
						<span class="status-badge verified">Verified partner</span>
					</div>
					<p class="eyebrow"><?php echo esc_html($partner['region']); ?></p>
					<h3><?php echo esc_html($partner['name']); ?></h3>
					<p class="institution-short"><?php echo esc_html($partner['short']); ?></p>
				</div>
				<a class="partner-site-link" href="<?php echo esc_url($partner['verify']); ?>" target="_blank" rel="noopener noreferrer">
					Verify on official website <?php echo gradulon_icon_arrow(16); ?>
				</a>
			</article>
		<?php endforeach; ?>
	</section>

	<section class="network-disclosure section-rail">
		<div class="network-cta">
			<h2>Represent an institution?</h2>
			<p>If you represent an institution and would like to discuss a verified academic relationship, we’d welcome a conversation.</p>
			<a class="button" href="<?php echo esc_url(gradulon_page_url('contact')); ?>">Contact the Gradulon team <?php echo gradulon_icon_arrow(16); ?></a>
		</div>
	</section>
</main>
<?php get_footer(); ?>
