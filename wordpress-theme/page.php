<?php
/**
 * Generic page fallback template.
 *
 * @package Skyline_Balloons
 */

get_header();
?>
<section class="page-banner">
	<div class="container page-banner__inner">
		<h1><?php the_title(); ?></h1>
	</div>
</section>

<section class="section">
	<div class="container" style="max-width:860px;">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</div>
</section>
<?php get_footer(); ?>
