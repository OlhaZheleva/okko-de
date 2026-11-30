<?php
/**
 * Template Name: Legal Page
 *
 * Impressum / Privacy policy / Cookie: заголовок сторінки + контент з редактора.
 */
get_header();
?>
<?php while ( have_posts() ) : the_post(); ?>
<main class="page">
	<section data-att-legal="" class="legal">
		<div class="legal__container">
			<article class="legal__card card">
				<h1 class="legal__title title"><?php the_title(); ?></h1>
				<div class="legal__content text">
					<?php the_content(); ?>
				</div>
			</article>
		</div>
	</section>
</main>
<?php endwhile; ?>
<?php get_footer(); ?>
