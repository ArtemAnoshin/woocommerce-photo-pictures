<?php
/**
 * Template Name: О Ренате
 * @package RenataEditorial
 */
get_header();
while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'about-page page-shell' ); ?>>
	<div class="about-image"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'full' ); } ?></div>
	<div><p class="eyebrow"><?php esc_html_e( 'О Ренате', 'renata-editorial' ); ?></p><h1><?php the_title(); ?></h1><div class="entry-content"><?php the_content(); ?></div></div>
</article>
<?php endwhile; get_footer(); ?>

