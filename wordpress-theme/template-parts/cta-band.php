<?php
/**
 * Reusable conversion CTA band.
 *
 * @package Skyline_Balloons
 */

$biz = skyline_get_business_info();
?>
<section class="cta-band">
	<div class="container cta-band__inner">
		<div>
			<h2>Need Custom Branding or Bulk Event Pricing?</h2>
			<p>Share your size, artwork, or event date with Skyline Balloons. Get factory-direct pricing and fast dispatch from New Delhi across India.</p>
		</div>
		<div class="cta-band__actions">
			<a class="btn btn--outline-white btn--lg" href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>">
				<?php echo skyline_icon( 'phone' ); ?>
				Call <?php echo esc_html( $biz['phone'] ); ?>
			</a>
			<a class="btn btn--whatsapp btn--lg" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>?text=<?php echo rawurlencode( 'Hi Skyline Balloons, please share pricing and availability details.' ); ?>" target="_blank" rel="noopener">
				<?php echo skyline_icon( 'whatsapp' ); ?>
				WhatsApp Quote
			</a>
		</div>
	</div>
</section>
