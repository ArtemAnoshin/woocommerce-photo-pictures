<?php
/** Posts page. @package RenataEditorial */
get_header();
?>
<div class="page-shell listing-page">
	<header class="page-title"><p class="eyebrow"><?php esc_html_e( 'Путевой журнал', 'renata-editorial' ); ?></p><h1><?php esc_html_e( 'Истории из дороги', 'renata-editorial' ); ?></h1><p><?php esc_html_e( 'Места, люди и детали, ради которых хочется идти дальше.', 'renata-editorial' ); ?></p></header>
	<?php if ( have_posts() ) : ?><div class="blog-list">
		<?php $index = 1; while ( have_posts() ) : the_post(); ?>
		<article><a href="<?php the_permalink(); ?>" class="media"><?php has_post_thumbnail() ? the_post_thumbnail( 'renata-card' ) : print '<span class="media-placeholder"></span>'; ?></a><div><?php renata_editorial_post_meta(); ?><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 34 ) ); ?></p><a href="<?php the_permalink(); ?>" class="arrow-link"><?php esc_html_e( 'Читать историю', 'renata-editorial' ); ?> <span>↗</span></a></div><span class="list-index"><?php echo esc_html( str_pad( (string) $index, 2, '0', STR_PAD_LEFT ) ); ?></span></article>
		<?php ++$index; endwhile; ?>
	</div><?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→' ) ); else : ?><p class="empty-state"><?php esc_html_e( 'Публикаций пока нет.', 'renata-editorial' ); ?></p><?php endif; ?>
</div>
<?php get_footer(); ?>

