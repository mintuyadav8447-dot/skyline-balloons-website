<?php
/**
 * Footer template for Skyline Balloons.
 *
 * @package Skyline_Balloons
 */

$biz      = skyline_get_business_info();
$products = skyline_get_products();
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<div class="footer-brand">
					<img src="<?php echo skyline_img( 'skyline-logo.png' ); ?>" alt="Skyline Balloons Logo" width="52" height="52">
					<div>
						<strong>Skyline Balloons</strong>
						<span>skylineballoons.in</span>
					</div>
				</div>
				<p style="font-size:0.9rem;color:rgba(255,255,255,0.72);max-width:340px;">
					Manufacturer and supplier of custom Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Safety Trampolines, and Walking &amp; Standing Characters from New Delhi with pan-India delivery.
				</p>
			</div>

			<div>
				<h4>Quick Links</h4>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( skyline_page_url( 'about-us' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">Our Products</a></li>
					<li><a href="<?php echo esc_url( skyline_page_url( 'gallery' ) ); ?>">Gallery</a></li>
					<li><a href="<?php echo esc_url( skyline_page_url( 'contact-us' ) ); ?>">Contact Us</a></li>
				</ul>
			</div>

			<div>
				<h4>Our Products</h4>
				<ul class="footer-links">
					<?php foreach ( $products as $slug => $prod ) : ?>
						<li><a href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>"><?php echo esc_html( $prod['short_title'] ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div>
				<h4>Contact &amp; Location</h4>
				<ul class="footer-contact-list">
					<li>
						<?php echo skyline_icon( 'phone' ); ?>
						<a href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>"><?php echo esc_html( $biz['phone'] ); ?></a>
					</li>
					<li>
						<?php echo skyline_icon( 'mail' ); ?>
						<a href="mailto:<?php echo esc_attr( $biz['email'] ); ?>"><?php echo esc_html( $biz['email'] ); ?></a>
					</li>
					<li>
						<?php echo skyline_icon( 'map-pin' ); ?>
						<span><?php echo esc_html( $biz['address'] ); ?></span>
					</li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<span>&copy; <?php echo esc_html( date( 'Y' ) ); ?> Skyline Balloons. All rights reserved.</span>
			<span>skylineballoons.in &bull; Prem Nagar, New Delhi-110086</span>
		</div>
	</div>
</footer>

<div class="floating-cta" aria-label="Quick Contact Actions">
	<a class="fab fab--whatsapp" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>?text=<?php echo rawurlencode( 'Hello Skyline Balloons, I would like a quote for your inflatable products.' ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
		<?php echo skyline_icon( 'whatsapp' ); ?>
	</a>
	<a class="fab fab--call" href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>" aria-label="Call Skyline Balloons">
		<?php echo skyline_icon( 'phone' ); ?>
	</a>
</div>

<?php wp_footer(); ?>
</body>
</html>
