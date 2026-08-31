<?php
/** Standard page. @package RenataEditorial */
get_header();
while ( have_posts() ) : the_post(); ?>
<article <?php post_class( 'standard-page page-shell' ); ?>><header class="page-title"><p class="eyebrow"><?php esc_html_e( 'Рената', 'renata-editorial' ); ?></p><h1><?php the_title(); ?></h1></header><div class="entry-content"><?php the_content(); ?></div></article>
<?php endwhile; get_footer(); ?>

