<?php
/**
 * Template Name: Галерея с фильтрацией
 *
 * @package Chique
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main">
		<?php get_template_part('template-parts/gallery/ajax-filter'); ?>
	</main>
</div>

<?php get_footer();
