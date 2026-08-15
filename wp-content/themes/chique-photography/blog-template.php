<?php
/**
 * Template Name: Список постов
 * Template Post Type: page, post
 *
 * @package Chique
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<?php get_template_part('template-parts/blog/tags'); ?>

		<?php get_template_part('template-parts/blog/article-items'); ?>
	</main>
</div>

<?php get_footer();
