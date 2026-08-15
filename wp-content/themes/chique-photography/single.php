<?php get_header(); ?>

<div class="single-post-wrapper">
	<div id="primary" class="content-area content-area-single-post">
		<main id="main" class="site-main">
			<div class="singular-content-wrap">
				<?php
				while (have_posts()) : the_post();

					get_template_part('template-parts/content/content', 'single');

					the_post_navigation(array(
						'prev_text' => '<span class="nav-subtitle">' . __('Prev', 'chique') . '</span>' . '<span class="nav-title">' . '%title' . '</span>',
						'next_text' => '<span class="nav-subtitle">' . __('Next', 'chique') . '</span>' . '<span class="nav-title">' .  '%title' . '</span>',
					));

					//get_template_part('template-parts/content/content', 'comment');

				endwhile; // End of the loop.
				?>
			</div> <!--  .singular-content-wrap -->
		</main><!-- #main -->
	</div><!-- #primary -->

	<?php get_sidebar(); ?>
</div>

<?php get_footer();
