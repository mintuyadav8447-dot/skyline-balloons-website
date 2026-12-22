<?php
/**
 * Home page template for Skyline Balloons.
 *
 * @package Skyline_Balloons
 */

get_header();

$biz      = skyline_get_business_info();
$products = skyline_get_products();
$gallery  = array_slice( skyline_get_gallery_items(), 0, 6 );
?>

<section class="hero">
	<div class="hero__media">
		<img src="<?php echo skyline_img( 'hero-banner.jpg' ); ?>" alt="Giant promotional sky balloon and air dancers at a grand showroom launch">
	</div>
	<div class="container">
		<div class="hero__content">
			<span class="hero__eyebrow">New Delhi Inflatable Manufacturer</span>
			<h1 class="hero__title">Sky-High Visibility for Every Brand &amp; Celebration</h1>
			<p class="hero__subtitle">Custom-printed Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Safety Trampolines, and Walking &amp; Standing Characters crafted in Prem Nagar, New Delhi with fast pan-India dispatch.</p>
			<div class="hero__actions">
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">
					Explore Our Products
					<?php echo skyline_icon( 'arrow-right' ); ?>
				</a>
				<a class="btn btn--whatsapp btn--lg" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>?text=<?php echo rawurlencode( 'Hello Skyline Balloons, I need pricing for promotional inflatables.' ); ?>" target="_blank" rel="noopener">
					<?php echo skyline_icon( 'whatsapp' ); ?>
					WhatsApp <?php echo esc_html( $biz['phone'] ); ?>
				</a>
			</div>
			<div class="hero__meta">
				<div class="hero__meta-item">
					<span class="hero__meta-val">5+</span>
					<span class="hero__meta-label">Product Categories</span>
				</div>
				<div class="hero__meta-item">
					<span class="hero__meta-val">100%</span>
					<span class="hero__meta-label">Custom Printing</span>
				</div>
				<div class="hero__meta-item">
					<span class="hero__meta-val">Pan-India</span>
					<span class="hero__meta-label">Safe Dispatch</span>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="trust-strip" aria-label="Why Businesses Trust Us">
	<div class="container trust-strip__grid">
		<div class="trust-item">
			<div class="trust-item__icon"><?php echo skyline_icon( 'shield' ); ?></div>
			<div>
				<div class="trust-item__title">Heavy-Duty PVC &amp; Nylon</div>
				<div class="trust-item__desc">Weather-resistant materials built for Indian outdoor conditions.</div>
			</div>
		</div>
		<div class="trust-item">
			<div class="trust-item__icon"><?php echo skyline_icon( 'palette' ); ?></div>
			<div>
				<div class="trust-item__title">Vibrant Custom Branding</div>
				<div class="trust-item__desc">Sharp logo, portrait &amp; Hindi/English artwork printing.</div>
			</div>
		</div>
		<div class="trust-item">
			<div class="trust-item__icon"><?php echo skyline_icon( 'zap' ); ?></div>
			<div>
				<div class="trust-item__title">Factory-Direct Pricing</div>
				<div class="trust-item__desc">Direct from our Kirari Suleman Nagar, Delhi production floor.</div>
			</div>
		</div>
		<div class="trust-item">
			<div class="trust-item__icon"><?php echo skyline_icon( 'truck' ); ?></div>
			<div>
				<div class="trust-item__title">Fast Dispatch Across India</div>
				<div class="trust-item__desc">Reliable packaging for events, dealers &amp; corporate launches.</div>
			</div>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-header section-header--center">
			<span class="eyebrow">Our Products</span>
			<h2>Commercial Inflatables Built to Draw Crowds</h2>
			<p class="lead">Choose from five specialized product lines engineered for outdoor advertising, retail grand openings, festivals, schools, and kids’ entertainment.</p>
		</div>

		<div class="product-grid">
			<?php foreach ( $products as $slug => $prod ) : ?>
				<article class="product-card">
					<a class="product-card__media" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
						<img src="<?php echo skyline_img( $prod['primary_img'] ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>">
						<span class="product-card__tag"><?php echo esc_html( $prod['tag'] ); ?></span>
					</a>
					<div class="product-card__body">
						<h3 class="product-card__title"><?php echo esc_html( $prod['short_title'] ); ?></h3>
						<p class="product-card__desc"><?php echo esc_html( $prod['excerpt'] ); ?></p>
						<div class="product-card__actions">
							<a class="text-link" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
								View Details <?php echo skyline_icon( 'arrow-right' ); ?>
							</a>
							<a class="btn btn--outline btn--sm" href="tel:+<?php echo esc_attr( $biz['phone_raw'] ); ?>">Call Now</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container split">
		<div class="split__media">
			<img src="<?php echo skyline_img( 'workshop-about.jpg' ); ?>" alt="Skyline Balloons inflatable manufacturing and quality inspection unit in New Delhi">
		</div>
		<div>
			<span class="eyebrow">About Skyline Balloons</span>
			<h2>Crafted in New Delhi. Seen Across the Country.</h2>
			<p class="lead">Located near Vishal Mega Mart in Kirari Suleman Nagar Village, Prem Nagar, New Delhi, Skyline Balloons delivers durable promotional inflatables and kids’ play equipment for brands, dealers, event planners, and institutions.</p>
			<ul class="check-list">
				<li><?php echo skyline_icon( 'check' ); ?><span>Precision cutting, double-reinforced stitching, and inflation leak testing before dispatch</span></li>
				<li><?php echo skyline_icon( 'check' ); ?><span>Custom sizes, colors, and multilingual graphics tailored to every campaign</span></li>
				<li><?php echo skyline_icon( 'check' ); ?><span>Dedicated support on phone &amp; WhatsApp for fast quotes and repeat bulk orders</span></li>
			</ul>
			<a class="btn btn--dark" href="<?php echo esc_url( skyline_page_url( 'about-us' ) ); ?>">
				More About Us <?php echo skyline_icon( 'arrow-right' ); ?>
			</a>
		</div>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="section-header section-header--center">
			<span class="eyebrow">Recent Work</span>
			<h2>From Our Production Floor &amp; Client Events</h2>
			<p class="lead">Real custom-printed Sky Balloons, Air Dancers, Mascots, Bouncies, and Safety Trampolines delivered by Skyline Balloons.</p>
		</div>

		<div class="gallery-grid">
			<?php foreach ( $gallery as $item ) : ?>
				<div class="gallery-item" data-cat="<?php echo esc_attr( $item['cat'] ); ?>" role="button" tabindex="0" aria-label="View <?php echo esc_attr( $item['title'] ); ?>">
					<img src="<?php echo skyline_img( $item['file'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
					<div class="gallery-item__caption">
						<span class="gallery-item__cat"><?php echo esc_html( $item['cat_label'] ); ?></span>
						<span class="gallery-item__title"><?php echo esc_html( $item['title'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div style="text-align:center;margin-top:36px;">
			<a class="btn btn--outline btn--lg" href="<?php echo esc_url( skyline_page_url( 'gallery' ) ); ?>">
				View Full Gallery <?php echo skyline_icon( 'arrow-right' ); ?>
			</a>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<div class="section-header section-header--center">
			<span class="eyebrow">Simple Ordering</span>
			<h2>How It Works</h2>
		</div>
		<div class="steps-grid">
			<div class="step-card">
				<span class="step-card__num">01 / SHARE REQUIREMENT</span>
				<h3>Call or WhatsApp</h3>
				<p>Tell us the product, size, quantity, and your event or store opening date at 99-118-59-118.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">02 / ARTWORK PROOF</span>
				<h3>Design &amp; Confirmation</h3>
				<p>Send your logo, text, or mascot reference. We confirm layout, color theme, and pricing clearly.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">03 / PRODUCTION</span>
				<h3>Printing &amp; QC Test</h3>
				<p>Your inflatable is fabricated, stitched, inflated, and checked inside our Prem Nagar workshop.</p>
			</div>
			<div class="step-card">
				<span class="step-card__num">04 / DELIVERY</span>
				<h3>Ready to Dispatch</h3>
				<p>Pick up directly from New Delhi or receive safely packed courier/transport delivery anywhere in India.</p>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>

<div id="gallery-lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
	<button id="lightbox-close" class="lightbox__close" type="button" aria-label="Close preview">&times;</button>
	<div class="lightbox__dialog">
		<img id="lightbox-image" class="lightbox__img" src="" alt="">
		<div id="lightbox-caption" class="lightbox__caption"></div>
	</div>
</div>

<?php get_footer(); ?>
