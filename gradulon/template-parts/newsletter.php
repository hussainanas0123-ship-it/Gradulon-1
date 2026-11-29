<?php
/**
 * Newsletter signup block.
 *
 * @package Gradulon
 */
?>
<section class="newsletter">
	<div>
		<p class="eyebrow">Stay one step ahead</p>
		<h2>New thinking. New possibilities.</h2>
		<p>Programme updates and fresh perspectives, straight to your inbox.</p>
	</div>
	<form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
		<input type="hidden" name="action" value="gradulon_newsletter" />
		<?php wp_nonce_field('gradulon_newsletter'); ?>
		<label for="updates-email">Your email address</label>
		<div class="email-row">
			<input id="updates-email" name="email" type="email" required placeholder="you@example.com" />
			<button class="button" type="submit">Sign me up <?php echo gradulon_icon_arrow(17); ?></button>
		</div>
		<label class="checkbox-label">
			<input name="consent" type="checkbox" value="true" required />
			I agree to receive Gradulon news and programme updates.
		</label>
	</form>
</section>
