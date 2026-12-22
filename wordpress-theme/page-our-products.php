<?php
/**
 * Template Name: Our Products
 *
 * @package Skyline_Balloons
 */

get_header();
$biz      = skyline_get_business_info();
$products = skyline_get_products();
?>

<section class="page-banner">
	<img class="page-banner__bg" src="<?php echo skyline_img( 'hero-banner.jpg' ); ?>" alt="" aria-hidden="true">
	<div class="container page-banner__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
			<span class="breadcrumbs__sep">/</span>
			<span>Our Products</span>
		</nav>
		<h1>Our Products</h1>
		<p>Complete range of custom promotional inflatables, kids’ bouncy castles, outdoor safety trampolines, and walking &amp; standing character mascots.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="product-sub-pills">
			<?php foreach ( $products as $slug => $prod ) : ?>
				<a class="pill-link" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
					<?php echo esc_html( $prod['short_title'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="product-grid product-grid--2">
			<?php foreach ( $products as $slug => $prod ) : ?>
				<article class="product-card">
					<a class="product-card__media" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
						<img src="<?php echo skyline_img( $prod['primary_img'] ); ?>" alt="<?php echo esc_attr( $prod['title'] ); ?>">
						<span class="product-card__tag"><?php echo esc_html( $prod['tag'] ); ?></span>
					</a>
					<div class="product-card__body">
						<h2 class="product-card__title" style="font-size:1.4rem;"><?php echo esc_html( $prod['title'] ); ?></h2>
						<p class="product-card__desc"><?php echo esc_html( $prod['description'] ); ?></p>
						<div class="product-card__actions">
							<a class="btn btn--primary btn--sm" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $slug ) ); ?>">
								View Details <?php echo skyline_icon( 'arrow-right' ); ?>
							</a>
							<a class="btn btn--whatsapp btn--sm" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>?text=<?php echo rawurlencode( 'Hello Skyline Balloons, please share pricing for ' . $prod['title'] . '.' ); ?>" target="_blank" rel="noopener">
								<?php echo skyline_icon( 'whatsapp' ); ?> Quote
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>
<?php get_footer(); ?>
