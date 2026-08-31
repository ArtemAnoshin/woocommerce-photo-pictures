<?php get_header(); ?>

<div class="page-shell listing-page">
	<header class="page-title"><p class="eyebrow"><?php esc_html_e( 'Архив', 'renata-editorial' ); ?></p><h1><?php echo esc_html( get_the_archive_title() ?: get_bloginfo( 'name' ) ); ?></h1><?php the_archive_description( '<div>', '</div>' ); ?></header>
	<div class="blog-list">
	<?php while ( have_posts() ) : the_post(); ?><article><a href="<?php the_permalink(); ?>" class="media"><?php the_post_thumbnail( 'renata-card' ); ?></a><div><?php renata_editorial_post_meta(); ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 30 ) ); ?></p></div></article><?php endwhile; ?>
	</div><?php the_posts_pagination(); ?>
</div>

<?php get_footer(); ?>
