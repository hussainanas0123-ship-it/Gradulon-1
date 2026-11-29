<?php
/**
 * Front page template — Gradulon homepage.
 *
 * @package Gradulon
 */

get_header();

$programmes = gradulon_programmes();
$features   = gradulon_features();
$steps      = gradulon_process_steps();
$faqs       = gradulon_faqs();
$insights   = array_slice(gradulon_insights(), 0, 6);
?>
<main id="content">
	<section class="hero">
		<div class="hero-topline">
			<span><i></i> YOUR NEXT CHAPTER STARTS HERE</span>
			<span>DOCTORAL PATHWAYS &amp; FUTURE-READY SKILLS</span>
		</div>
		<div class="hero-content">
			<p class="eyebrow">Doctoral pathways. Transformative skills. Meaningful recognition.</p>
			<h1>Go further.<br />Make your <span>mark.</span></h1>
			<p class="hero-description">At Gradulon, we bring together academic advancement, professional recognition and future-ready learning. Explore pathways designed to help you develop knowledge, strengthen your expertise and pursue meaningful professional goals.</p>
			<div class="hero-actions">
				<a class="button" href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Explore our programmes <?php echo gradulon_icon_arrow(18); ?></a>
				<a class="text-link light" href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">Book a consultation <?php echo gradulon_icon_arrow(18); ?></a>
			</div>
		</div>
		<div class="hero-bottom">
			<span><?php echo gradulon_icon('graduation', 20); ?> Built for ambitious minds.</span>
			<a href="#programmes">DISCOVER YOUR PATH <?php echo gradulon_icon('arrow-down', 17); ?></a>
			<span>KNOWLEDGE. PURPOSE. PROGRESS.</span>
		</div>
		<div class="hero-watermark" aria-hidden="true">g.</div>
	</section>

	<section class="introduction section-rail">
		<div class="introduction-inner">
			<p class="eyebrow">More than education</p>
			<h2>More Than Education.<br />A Pathway to What’s Next.</h2>
			<div class="introduction-copy">
				<p>Gradulon brings together three strands of professional and academic development: guidance for those exploring doctoral pathways, recognition for accomplished professionals, and specialist training in emerging fields such as Agentic AI and Cybersecurity.</p>
				<p>We exist to help you navigate your options with clarity and confidence — connecting ambition to a pathway that fits, while keeping admissions decisions firmly with the relevant awarding institutions.</p>
			</div>
		</div>
	</section>

	<section class="programmes section-rail" id="programmes">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Different paths. Shared ambition.</p>
				<h2>Your ambition.<br />Your programme.</h2>
			</div>
			<p>Whether you’re pursuing deeper knowledge,<br class="desktop-break" /> professional recognition or skills for what’s next,<br class="desktop-break" /> there’s a pathway to explore.</p>
		</div>
		<div class="programme-grid">
			<?php foreach ($programmes as $programme) : ?>
				<a class="programme-card" href="<?php echo esc_url(gradulon_page_url('programmes/' . $programme['slug'])); ?>">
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

	<section class="why-gradulon section-rail" id="why-gradulon">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Why Gradulon</p>
				<h2>Guidance grounded in clarity.</h2>
			</div>
			<p>Six principles that shape how we work with every learner.</p>
		</div>
		<div class="feature-grid">
			<?php foreach ($features as $feature) : ?>
				<article class="feature-card">
					<?php echo gradulon_icon($feature['icon'], 28); ?>
					<h3><?php echo esc_html($feature['title']); ?></h3>
					<p><?php echo esc_html($feature['description']); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="how-it-works section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">How Gradulon works</p>
				<h2>A clear path, step by step.</h2>
			</div>
			<p>From first conversation to informed decision.</p>
		</div>
		<div class="process-steps">
			<?php foreach ($steps as $index => $step) : ?>
				<article class="process-step">
					<span class="step-number">0<?php echo esc_html((string) ($index + 1)); ?></span>
					<h3><?php echo esc_html($step['title']); ?></h3>
					<p><?php echo esc_html($step['description']); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
		<p class="process-note">Admissions decisions belong to the relevant awarding institution. Gradulon provides guidance, not guarantees.</p>
	</section>

	<section class="network-preview section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Global academic network</p>
				<h2>Verified partnerships, listed with integrity.</h2>
			</div>
			<p>Gradulon is building a network of institutional partners. We list partners only after confirming each relationship, so the information you see is accurate and current.</p>
		</div>
		<p><a class="text-link" href="<?php echo esc_url(gradulon_page_url('network')); ?>">Represent an institution? Let’s talk <?php echo gradulon_icon_arrow(18); ?></a></p>
	</section>

	<section class="faqs section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Frequently asked questions</p>
				<h2>Questions, answered.</h2>
			</div>
			<p>Clear answers about programmes, eligibility and consultations.</p>
		</div>
		<div class="faq-list">
			<?php foreach ($faqs as $faq) : ?>
				<details class="faq-item">
					<summary><?php echo esc_html($faq['question']); ?></summary>
					<p><?php echo esc_html($faq['answer']); ?></p>
				</details>
			<?php endforeach; ?>
		</div>
	</section>

	<section class="news-section section-rail">
		<div class="section-heading">
			<div>
				<p class="eyebrow">Ideas for what’s next</p>
				<h2>Keep your mind moving.</h2>
			</div>
			<a class="text-link" href="<?php echo esc_url(gradulon_page_url('news')); ?>">All insights <?php echo gradulon_icon_arrow(18); ?></a>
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
							decoding="async"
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

	<section class="final-cta section-rail">
		<div class="final-cta-inner">
			<p class="eyebrow">Your next chapter starts here</p>
			<h2>Your Next Chapter Starts Here.</h2>
			<p>Explore a pathway or book a consultation — whichever moves you forward.</p>
			<div class="final-cta-actions">
				<a class="button" href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Explore programmes <?php echo gradulon_icon_arrow(18); ?></a>
				<a class="button outline" href="<?php echo esc_url(gradulon_page_url('contact', 'kind=appointment')); ?>">Book a consultation <?php echo gradulon_icon_arrow(18); ?></a>
			</div>
		</div>
	</section>

	<?php get_template_part('template-parts/newsletter'); ?>

	<section class="offices-section section-rail" aria-labelledby="offices-heading">
		<div class="offices-inner">
			<p class="eyebrow">Get in touch</p>
			<h2 id="offices-heading">Gradulon offices &amp; phone lines.</h2>
			<p class="offices-lead">Speak with our team in the United States or United Kingdom about programmes, consultations and next steps.</p>
			<div class="offices-grid offices-grid-regions">
				<article class="office-card">
					<h3>United States</h3>
					<ul class="footer-contact-list office-contact-list">
						<li><?php echo gradulon_icon('building', 16); ?><span>Gradulon</span></li>
						<li><?php echo gradulon_icon('mail', 16); ?><a href="mailto:admissions@gradulon.com">admissions@gradulon.com</a></li>
						<li><?php echo gradulon_icon('phone', 16); ?><a href="tel:+13862966724">+1 386 296 6724</a></li>
						<li><?php echo gradulon_icon('map-pin', 16); ?><address>1501 South Greeley Highway, Suite C, Cheyenne, WY 82007, United States</address></li>
					</ul>
				</article>
				<article class="office-card">
					<h3>United Kingdom</h3>
					<ul class="footer-contact-list office-contact-list">
						<li><?php echo gradulon_icon('building', 16); ?><span>Gradulon</span></li>
						<li><?php echo gradulon_icon('mail', 16); ?><a href="mailto:admissions@gradulon.com">admissions@gradulon.com</a></li>
						<li><?php echo gradulon_icon('phone', 16); ?><a href="tel:+447460677137">+44 7460 677137</a></li>
					</ul>
				</article>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
