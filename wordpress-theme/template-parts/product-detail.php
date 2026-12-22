<?php
/**
 * Shared layout for all 5 product sub-pages.
 *
 * Expected $args['slug'] matching a key in skyline_get_products().
 *
 * @package Skyline_Balloons
 */

$slug     = isset( $args['slug'] ) ? $args['slug'] : 'sky-balloons';
$products = skyline_get_products();
$product  = isset( $products[ $slug ] ) ? $products[ $slug ] : reset( $products );
$biz      = skyline_get_business_info();
$wa_msg   = rawurlencode( 'Hello Skyline Balloons, I am interested in ' . $product['title'] . '. Please share sizes and pricing.' );
?>

<section class="page-banner">
	<img class="page-banner__bg" src="<?php echo skyline_img( $product['primary_img'] ); ?>" alt="" aria-hidden="true">
	<div class="container page-banner__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
			<span class="breadcrumbs__sep">/</span>
			<a href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>">Our Products</a>
			<span class="breadcrumbs__sep">/</span>
			<span><?php echo esc_html( $product['short_title'] ); ?></span>
		</nav>
		<h1><?php echo esc_html( $product['title'] ); ?></h1>
		<p><?php echo esc_html( $product['excerpt'] ); ?></p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="product-sub-pills" aria-label="Product Categories">
			<?php foreach ( $products as $p_slug => $p_item ) : ?>
				<a class="pill-link <?php echo ( $p_slug === $slug ) ? 'is-active' : ''; ?>" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $p_slug ) ); ?>">
					<?php echo esc_html( $p_item['short_title'] ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="product-detail-layout">
			<div>
				<div class="product-gallery__main">
					<img id="product-main-image" src="<?php echo skyline_img( $product['primary_img'] ); ?>" alt="<?php echo esc_attr( $product['title'] ); ?>">
				</div>
				<?php if ( count( $product['images'] ) > 1 ) : ?>
					<div class="product-gallery__thumbs">
						<?php foreach ( $product['images'] as $idx => $img ) : ?>
							<button
								type="button"
								class="product-thumb <?php echo 0 === $idx ? 'is-active' : ''; ?>"
								data-full="<?php echo skyline_img( $img['file'] ); ?>"
								data-caption="<?php echo esc_attr( $img['caption'] ); ?>"
								aria-label="View <?php echo esc_attr( $img['caption'] ); ?>">
								<img src="<?php echo skyline_img( $img['file'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>">
							</button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<span class="eyebrow"><?php echo esc_html( $product['tag'] ); ?></span>
				<h2><?php echo esc_html( $product['title'] ); ?> Specifications</h2>
				<p><?php echo esc_html( $product['description'] ); ?></p>

				<table class="spec-table">
					<tbody>
						<?php foreach ( $product['specs'] as $label => $value ) : ?>
							<tr>
								<th scope="row"><?php echo esc_html( $label ); ?></th>
								<td><?php echo esc_html( $value ); ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>

				<h3 style="margin-top:28px;">Key Highlights</h3>
				<ul class="check-list" style="margin-top:14px;">
					<?php foreach ( $product['highlights'] as $point ) : ?>
						<li>
							<?php echo skyline_icon( 'check' ); ?>
							<span><?php echo esc_html( $point ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<div style="display:flex;flex-wrap:wrap;gap:12px;">
					<a class="btn btn--primary" href="<?php echo esc_url( skyline_page_url( 'contact-us' ) ); ?>">
						Get Custom Quote
						<?php echo skyline_icon( 'arrow-right' ); ?>
					</a>
					<a class="btn btn--whatsapp" href="https://wa.me/<?php echo esc_attr( $biz['phone_raw'] ); ?>?text=<?php echo esc_attr( $wa_msg ); ?>" target="_blank" rel="noopener">
						<?php echo skyline_icon( 'whatsapp' ); ?>
						WhatsApp Inquiry
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="section section--alt">
	<div class="container">
		<div class="section-header">
			<span class="eyebrow">Explore More</span>
			<h2>Other Products from Skyline Balloons</h2>
		</div>
		<div class="product-grid">
			<?php
			$shown = 0;
			foreach ( $products as $o_slug => $o_prod ) :
				if ( $o_slug === $slug || $shown >= 3 ) {
					continue;
				}
				++$shown;
				?>
				<article class="product-card">
					<a class="product-card__media" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $o_slug ) ); ?>">
						<img src="<?php echo skyline_img( $o_prod['primary_img'] ); ?>" alt="<?php echo esc_attr( $o_prod['title'] ); ?>">
						<span class="product-card__tag"><?php echo esc_html( $o_prod['tag'] ); ?></span>
					</a>
					<div class="product-card__body">
						<h3 class="product-card__title"><?php echo esc_html( $o_prod['short_title'] ); ?></h3>
						<p class="product-card__desc"><?php echo esc_html( $o_prod['excerpt'] ); ?></p>
						<div class="product-card__actions">
							<a class="text-link" href="<?php echo esc_url( skyline_page_url( 'our-products/' . $o_slug ) ); ?>">
								View Details <?php echo skyline_icon( 'arrow-right' ); ?>
							</a>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/cta-band' ); ?>
