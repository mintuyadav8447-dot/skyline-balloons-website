<?php
/**
 * Template Name: Contact Us
 *
 * @package Skyline_Balloons
 */

get_header();
$biz      = skyline_get_business_info();
$products = skyline_get_products();
$status   = isset( $_GET['inquiry'] ) ? sanitize_text_field( wp_unslash( $_GET['inquiry'] ) ) : '';
?>

<section class="page-banner">
	<img class="page-banner__bg" src="<?php echo skyline_img( 'hero-banner.jpg' ); ?>" alt="" aria-hidden="true">
	<div class="container page-banner__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
			<span class="breadcrumbs__sep">/</span>
			<span>Contact Us</span>
		</nav>
		<h1>Contact Us</h1>
		<p>Get factory-direct quotes for Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Trampolines, and Walking &amp; Standing Characters.</p>
	</div>
</section>

<section class="section">
	<div class="container contact-grid">
		<div class="contact-card">
			<span class="eyebrow">Reach Us Directly</span>
			<h2 style="font-size:1.75rem;margin-bottom:6px;">Skyline Balloons</h2>
			<p>Visit our New Delhi workshop or call us directly for quick pricing and custom order guidance.</p>

			<div class="contact-item">
				<div class="contact-item__icon"><?php echo skyline_icon( 'phone' ); ?></div>
				<div>
					<div class="contact-item__label">Contact Number</div>
					<div class="contact-item__value"><a href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>"><?php echo esc_html( $biz['phone'] ); ?></a></div>
				</div>
			</div>

			<div class="contact-item">
				<div class="contact-item__icon"><?php echo skyline_icon( 'whatsapp' ); ?></div>
				<div>
					<div class="contact-item__label">WhatsApp</div>
					<div class="contact-item__value">
						<a href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>" target="_blank" rel="noopener">Chat on +91 <?php echo esc_html( $biz['phone'] ); ?></a>
					</div>
				</div>
			</div>

			<div class="contact-item">
				<div class="contact-item__icon"><?php echo skyline_icon( 'mail' ); ?></div>
				<div>
					<div class="contact-item__label">Email / Website</div>
					<div class="contact-item__value">
						<a href="mailto:<?php echo esc_attr( $biz['email'] ); ?>"><?php echo esc_html( $biz['email'] ); ?></a><br>
						<span style="font-size:0.9rem;color:var(--ink-muted);font-weight:500;">skylineballoons.in</span>
					</div>
				</div>
			</div>

			<div class="contact-item">
				<div class="contact-item__icon"><?php echo skyline_icon( 'map-pin' ); ?></div>
				<div>
					<div class="contact-item__label">Our Location</div>
					<div class="contact-item__value" style="font-size:0.96rem;"><?php echo esc_html( $biz['address'] ); ?></div>
				</div>
			</div>

			<div class="contact-item">
				<div class="contact-item__icon"><?php echo skyline_icon( 'clock' ); ?></div>
				<div>
					<div class="contact-item__label">Business Hours</div>
					<div class="contact-item__value" style="font-size:0.96rem;"><?php echo esc_html( $biz['hours'] ); ?></div>
				</div>
			</div>
		</div>

		<div class="contact-card">
			<span class="eyebrow">Request a Quote</span>
			<h2 style="font-size:1.75rem;margin-bottom:6px;">Send an Inquiry</h2>
			<p style="margin-bottom:22px;">Share your product requirement and our team will call or WhatsApp you back promptly.</p>

			<?php if ( 'sent' === $status ) : ?>
				<div class="alert alert--success" role="status">Thank you! Your inquiry has been received. We will contact you shortly on the phone number provided.</div>
			<?php elseif ( 'missing' === $status ) : ?>
				<div class="alert alert--error" role="alert">Please enter both your name and phone number before submitting.</div>
			<?php elseif ( 'error' === $status ) : ?>
				<div class="alert alert--error" role="alert">Sorry, we could not verify your submission. Please try again or call us directly at <?php echo esc_html( $biz['phone'] ); ?>.</div>
			<?php endif; ?>

			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="skyline_inquiry">
				<input type="hidden" name="skyline_inquiry_action" value="1">
				<?php wp_nonce_field( 'skyline_inquiry_submit', 'skyline_nonce' ); ?>
				<div class="sr-only" aria-hidden="true">
					<label for="website_url">Leave blank</label>
					<input type="text" id="website_url" name="website_url" tabindex="-1" autocomplete="off">
				</div>

				<div class="form-grid">
					<div class="form-field">
						<label for="customer_name">Your Name *</label>
						<input id="customer_name" name="customer_name" type="text" placeholder="Enter your full name" required>
					</div>
					<div class="form-field">
						<label for="customer_phone">Phone / WhatsApp *</label>
						<input id="customer_phone" name="customer_phone" type="tel" placeholder="e.g. 9911859118" required>
					</div>
					<div class="form-field">
						<label for="customer_email">Email (Optional)</label>
						<input id="customer_email" name="customer_email" type="email" placeholder="you@company.com">
					</div>
					<div class="form-field">
						<label for="product_interest">Product Required</label>
						<select id="product_interest" name="product_interest">
							<?php foreach ( $products as $prod ) : ?>
								<option value="<?php echo esc_attr( $prod['short_title'] ); ?>"><?php echo esc_html( $prod['short_title'] ); ?></option>
							<?php endforeach; ?>
							<option value="Multiple / Custom Order">Multiple / Custom Order</option>
						</select>
					</div>
					<div class="form-field form-field--full">
						<label for="customer_city">City / Delivery Location</label>
						<input id="customer_city" name="customer_city" type="text" placeholder="e.g. New Delhi, Noida, Jaipur">
					</div>
					<div class="form-field form-field--full">
						<label for="customer_message">Size, Quantity &amp; Branding Details</label>
						<textarea id="customer_message" name="customer_message" placeholder="Tell us preferred size, custom printing requirement, or event date..."></textarea>
					</div>
				</div>

				<button class="btn btn--primary btn--lg" style="width:100%;" type="submit">
					Submit Inquiry <?php echo skyline_icon( 'arrow-right' ); ?>
				</button>
			</form>
		</div>
	</div>
</section>

<section class="section section--alt" style="padding-top:56px;">
	<div class="container">
		<div class="section-header" style="margin-bottom:24px;">
			<span class="eyebrow">Find Us on Map</span>
			<h2>Prem Nagar, Kirari Suleman Nagar, New Delhi-110086</h2>
		</div>
		<div class="map-frame">
			<iframe
				title="Skyline Balloons Location Map"
				loading="lazy"
				referrerpolicy="no-referrer-when-downgrade"
				src="https://maps.google.com/maps?q=<?php echo rawurlencode( $biz['maps_query'] ); ?>&t=&z=15&ie=UTF8&iwloc=&output=embed">
			</iframe>
		</div>
	</div>
</section>

<?php get_footer(); ?>
