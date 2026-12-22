<?php
/**
 * Main fallback template.
 *
 * @package Skyline_Balloons
 */

get_header();
?>
<section class="section">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?> style="margin-bottom:40px;">
					<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
					<?php the_excerpt(); ?>
				</article>
			<?php endwhile; ?>
		<?php else : ?>
			<h1>Skyline Balloons</h1>
			<p>No content found. Visit our <a href="<?php echo esc_url( skyline_page_url( 'our-products' ) ); ?>" style="color:var(--brand);font-weight:600;">Our Products</a> page to explore our range.</p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
