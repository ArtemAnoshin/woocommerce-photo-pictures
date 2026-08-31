<?php
/** Single post. @package RenataEditorial */
get_header();
while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'story' ); ?>>
	<header><?php renata_editorial_post_meta(); ?><h1><?php the_title(); ?></h1><?php if ( has_excerpt() ) : ?><p><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></header>
	<?php if ( has_post_thumbnail() ) : ?><div class="story-cover"><?php the_post_thumbnail( 'full' ); ?></div><?php endif; ?>
	<div class="story-body entry-content"><?php the_content(); wp_link_pages(); ?></div>
</article>
<?php endwhile; get_footer(); ?>

