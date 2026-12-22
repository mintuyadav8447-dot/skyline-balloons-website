<?php
/**
 * Template Name: About Us
 *
 * @package Skyline_Balloons
 */

get_header();
$biz = skyline_get_business_info();
?>

<section class="page-banner">
	<img class="page-banner__bg" src="<?php echo skyline_img( 'workshop-about.jpg' ); ?>" alt="" aria-hidden="true">
	<div class="container page-banner__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
			<span class="breadcrumbs__sep">/</span>
			<span>About Us</span>
		</nav>
		<h1>About Skyline Balloons</h1>
		<p>Your trusted manufacturing partner in New Delhi for high-impact advertising balloons, air dancers, kids’ bouncies, trampolines, and custom mascot characters.</p>
	</div>
</section>

<section class="section">
	<div class="container split">
		<div>
			<span class="eyebrow">Who We Are</span>
			<h2>Built for Brands That Want to Stand Out Above the Crowd</h2>
			<p class="lead">At <strong>Skyline Balloons</strong> (<code>skylineballoons.in</code>), we combine durable industrial materials with sharp visual printing so every product performs reliably outdoors and turns heads immediately.</p>
			<p>Operating from our facility at Plot No -2 3 &amp; 4 Kh.No. 1052, near Vishal Mega Mart, Kirari Suleman Nagar Village, Prem Nagar, New Delhi-110086, we supply corporate marketing teams, automotive dealerships, petrol pumps, retail showrooms, political &amp; cultural organizers, schools, and amusement rental businesses.</p>
			<ul class="check-list">
				<li><?php echo skyline_icon( 'check' ); ?><span>Full customization across size, shape, color palette, and bilingual artwork</span></li>
				<li><?php echo skyline_icon( 'check' ); ?><span>Every unit undergoes full inflation and seam inspection before packing</span></li>
				<li><?php echo skyline_icon( 'check' ); ?><span>Direct factory pricing for both single orders and bulk dealer inquiries</span></li>
			</ul>
			<div style="display:flex;flex-wrap:wrap;gap:12px;">
				<a class="btn btn--primary" href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">Explore Products</a>
				<a class="btn btn--outline" href="<?php echo esc_url( skyline_page_url( 'contact-us' ) ); ?>">Visit / Contact Us</a>
			</div>
		</div>
		<div class="split__media">
			<img src="<?php echo skyline_img( 'workshop-about.jpg' ); ?>" alt="Skyline Balloons workshop technicians inspecting inflatable balloon">
		</div>
	</div>

	<div class="container">
		<div class="stats-row">
			<div class="stat-card">
				<div class="stat-card__num">5</div>
				<div class="stat-card__label">Core Product Lines</div>
			</div>
			<div class="stat-card">
				<div class="stat-card__num">100%</div>
				<div class="stat-card__label">QC Tested Before Dispatch</div>
			</div>
			<div class="stat-card">
				<div class="stat-card__num">7 Days</div>
				<div class="stat-card__label">Open Mon – Sun Support</div>
			</div>
			<div class="stat-card">
				<div class="stat-card__num">All India</div>
				<div class="stat-card__label">Shipping &amp; Supply Network</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<div class="section-header section-header--center">
			<span class="eyebrow">Why Choose Us</span>
			<h2>Quality You Can See From a Distance</h2>
		</div>
		<div class="feature-grid">
			<div class="feature-card">
				<div class="feature-card__icon"><?php echo skyline_icon( 'shield' ); ?></div>
				<h3>Durable Materials</h3>
				<p>We source tear-resistant ripstop fabrics, thick laminated PVC tarpaulin, and galvanized steel frames designed for repeated commercial use.</p>
			</div>
			<div class="feature-card">
				<div class="feature-card__icon"><?php echo skyline_icon( 'palette' ); ?></div>
				<h3>Crisp Custom Artwork</h3>
				<p>Your brand logo, campaign portrait, mascot face, or Hindi/English message is printed with vivid, fade-resistant inks.</p>
			</div>
			<div class="feature-card">
				<div class="feature-card__icon"><?php echo skyline_icon( 'award' ); ?></div>
				<h3>On-Time Commitment</h3>
				<p>Events and launches cannot wait. We maintain disciplined production schedules so your inflatables arrive ready to install.</p>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>
<?php get_footer(); ?>
