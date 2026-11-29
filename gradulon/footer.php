<?php
/**
 * Theme footer.
 *
 * @package Gradulon
 */
?>
<footer class="site-footer">
	<div class="footer-main footer-main-wide">
		<div class="footer-brand">
			<a class="wordmark" href="<?php echo esc_url(home_url('/')); ?>">gradulon<span>.</span></a>
			<p>Gradulon provides guidance across doctoral pathways, honorary recognition and specialist training in Agentic AI and Cybersecurity.</p>
			<span class="footer-badge">Doctoral pathways &amp; professional development</span>
		</div>
		<div>
			<p class="eyebrow">Explore</p>
			<a href="<?php echo esc_url(gradulon_page_url('programmes')); ?>">Our programmes</a>
			<a href="<?php echo esc_url(gradulon_page_url('network')); ?>">Academic network</a>
			<a href="<?php echo esc_url(gradulon_page_url('news')); ?>">Insights &amp; news</a>
			<a href="<?php echo esc_url(gradulon_page_url('events')); ?>">Events &amp; webinars</a>
			<a href="<?php echo esc_url(gradulon_page_url('resources')); ?>">Resources</a>
			<a href="<?php echo esc_url(gradulon_page_url('about')); ?>">About Gradulon</a>
			<a href="<?php echo esc_url(gradulon_page_url('contact')); ?>">Contact us</a>
		</div>
		<div class="footer-region">
			<p class="eyebrow">United States</p>
			<ul class="footer-contact-list">
				<li><?php echo gradulon_icon('building', 14); ?><span>Gradulon</span></li>
				<li><?php echo gradulon_icon('mail', 14); ?><a href="mailto:admissions@gradulon.com">admissions@gradulon.com</a></li>
				<li><?php echo gradulon_icon('phone', 14); ?><a href="tel:+13862966724">+1 386 296 6724</a></li>
				<li><?php echo gradulon_icon('map-pin', 14); ?><address>1501 South Greeley Highway, Suite C, Cheyenne, WY 82007, United States</address></li>
			</ul>
		</div>
		<div class="footer-region">
			<p class="eyebrow">United Kingdom</p>
			<ul class="footer-contact-list">
				<li><?php echo gradulon_icon('building', 14); ?><span>Gradulon</span></li>
				<li><?php echo gradulon_icon('mail', 14); ?><a href="mailto:admissions@gradulon.com">admissions@gradulon.com</a></li>
				<li><?php echo gradulon_icon('phone', 14); ?><a href="tel:+447460677137">+44 7460 677137</a></li>
			</ul>
		</div>
		<div>
			<p class="eyebrow">Legal</p>
			<a href="<?php echo esc_url(gradulon_page_url('privacy')); ?>">Privacy Policy</a>
			<a href="<?php echo esc_url(gradulon_page_url('terms')); ?>">Terms &amp; Conditions</a>
			<a href="<?php echo esc_url(gradulon_page_url('refund-policy')); ?>">Refund Policy</a>
		</div>
		<div>
			<p class="eyebrow">Cookies</p>
			<a href="<?php echo esc_url(gradulon_page_url('cookie-policy')); ?>">Cookie Policy</a>
		</div>
	</div>
	<div class="footer-bottom">
		<span>&copy; <?php echo esc_html(gmdate('Y')); ?> Gradulon. All rights reserved.</span>
		<div class="footer-legal">
			<a href="<?php echo esc_url(gradulon_page_url('privacy')); ?>">Privacy Policy</a>
			<a href="<?php echo esc_url(gradulon_page_url('terms')); ?>">Terms &amp; Conditions</a>
			<a href="<?php echo esc_url(gradulon_page_url('refund-policy')); ?>">Refund Policy</a>
			<a href="<?php echo esc_url(gradulon_page_url('cookie-policy')); ?>">Cookie Policy</a>
		</div>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
