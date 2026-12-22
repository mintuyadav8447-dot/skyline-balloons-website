<?php
/**
 * Template Name: Gallery
 *
 * @package Skyline_Balloons
 */

get_header();
$gallery = skyline_get_gallery_items();
?>

<section class="page-banner">
	<img class="page-banner__bg" src="<?php echo skyline_img( 'sky-balloon-corporate.jpg' ); ?>" alt="" aria-hidden="true">
	<div class="container page-banner__inner">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( skyline_page_url( 'home' ) ); ?>">Home</a>
			<span class="breadcrumbs__sep">/</span>
			<span>Gallery</span>
		</nav>
		<h1>Photo Gallery</h1>
		<p>Browse our latest manufactured Sky Balloons, Air Dancers, Mickey Mouse Bouncies, Trampolines, and Walking &amp; Standing Characters.</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="filter-bar" role="tablist" aria-label="Filter gallery by product category">
			<button class="filter-btn is-active" type="button" data-filter="all">All Photos</button>
			<button class="filter-btn" type="button" data-filter="sky-balloons">Sky Balloons</button>
			<button class="filter-btn" type="button" data-filter="air-dancer">Air Dancer</button>
			<button class="filter-btn" type="button" data-filter="mickey-mouse">Mickey Mouse</button>
			<button class="filter-btn" type="button" data-filter="trampoline">Trampoline</button>
			<button class="filter-btn" type="button" data-filter="walking-standing-character">Walking &amp; Standing Character</button>
		</div>

		<div class="gallery-grid">
			<?php foreach ( $gallery as $item ) : ?>
				<div class="gallery-item" data-cat="<?php echo esc_attr( $item['cat'] ); ?>" role="button" tabindex="0" aria-label="Open <?php echo esc_attr( $item['title'] ); ?>">
					<img src="<?php echo skyline_img( $item['file'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>">
					<div class="gallery-item__caption">
						<span class="gallery-item__cat"><?php echo esc_html( $item['cat_label'] ); ?></span>
						<span class="gallery-item__title"><?php echo esc_html( $item['title'] ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<div id="gallery-lightbox" class="lightbox" role="dialog" aria-modal="true" aria-label="Image Preview">
	<button id="lightbox-close" class="lightbox__close" type="button" aria-label="Close preview">&times;</button>
	<div class="lightbox__dialog">
		<img id="lightbox-image" class="lightbox__img" src="" alt="">
		<div id="lightbox-caption" class="lightbox__caption"></div>
	</div>
</div>

<?php get_template_part( 'template-parts/cta-band' ); ?>
<?php get_footer(); ?>
