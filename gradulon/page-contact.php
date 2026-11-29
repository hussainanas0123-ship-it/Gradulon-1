<?php
/**
 * Template Name: Contact
 *
 * @package Gradulon
 */

get_header();

$appointment = isset($_GET['kind']) && $_GET['kind'] === 'appointment';
$title       = $appointment ? 'Your future. Let’s talk.' : 'Great things start with a question.';
$intro       = $appointment
	? 'Request a complimentary programme consultation. Share your preferred time and our team will contact you to confirm availability.'
	: 'Tell us what you’re interested in and what you hope to achieve. Our team will help you explore your options.';
?>
<main id="content">
	<section class="contact-section section-rail">
		<div class="contact-intro">
			<p class="eyebrow">Let’s move forward, together</p>
			<h1><?php echo esc_html($title); ?></h1>
			<p><?php echo esc_html($intro); ?></p>
			<div class="contact-note">
				<p class="eyebrow">A conversation, not a commitment.</p>
				<p>Ask about programmes, eligibility or next steps. Admissions and awarding decisions always remain with the relevant institution.</p>
			</div>
		</div>
		<form class="enquiry-form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
			<input type="hidden" name="action" value="gradulon_enquiry" />
			<input type="hidden" name="kind" value="<?php echo esc_attr($appointment ? 'appointment' : 'enquiry'); ?>" />
			<?php wp_nonce_field('gradulon_enquiry'); ?>
			<div class="form-pair">
				<label>Full name<input type="text" name="name" required /></label>
				<label>Email<input type="email" name="email" required /></label>
			</div>
			<label>Phone (optional)<input type="tel" name="phone" /></label>
			<label>Interest
				<select name="interest" required>
					<option value="">Select a pathway</option>
					<option>Honorary Doctorate</option>
					<option>PhD</option>
					<option>DBA</option>
					<option>Agentic AI</option>
					<option>Cybersecurity</option>
					<option>General enquiry</option>
				</select>
			</label>
			<?php if ($appointment) : ?>
				<label>Preferred date<input type="date" name="preferred_date" required /></label>
			<?php endif; ?>
			<label>Message<textarea name="message" rows="5" required placeholder="Share your goals or questions"></textarea></label>
			<label class="checkbox-label">
				<input name="consent" type="checkbox" value="true" required />
				I agree to Gradulon using these details to respond to my request.
			</label>
			<button class="button" type="submit">Send message <?php echo gradulon_icon_arrow(16); ?></button>
		</form>
	</section>
</main>
<?php
get_footer();
