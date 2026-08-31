<?php
/**
 * Template Name: Галерея Ренаты
 * @package RenataEditorial
 */
get_header();
$tags = get_terms( array( 'taxonomy' => 'photo_tag', 'hide_empty' => true ) );
$selected_tag = absint( $_GET['tag'] ?? 0 );
$query_args = array( 'post_type' => 'photo', 'post_status' => 'publish', 'posts_per_page' => 8, 'paged' => 1, 'meta_query' => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ) );
if ( $selected_tag ) {
	$query_args['tax_query'] = array( array( 'taxonomy' => 'photo_tag', 'field' => 'term_id', 'terms' => $selected_tag ) );
}
$photos = new WP_Query( $query_args );
?>
<div class="page-shell listing-page gallery-page" data-gallery>
	<header class="page-title gallery-title"><p class="eyebrow"><?php esc_html_e( 'Фотоархив', 'renata-editorial' ); ?></p><h1><?php the_title(); ?></h1><p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : 'Коллекция света, ландшафтов и случайных встреч.' ); ?></p></header>
	<div class="filter-row" role="group" aria-label="<?php esc_attr_e( 'Фильтр фотографий', 'renata-editorial' ); ?>">
		<button type="button" class="<?php echo $selected_tag ? '' : 'active'; ?>" data-gallery-tag="0"><?php esc_html_e( 'Все', 'renata-editorial' ); ?></button>
		<?php if ( ! is_wp_error( $tags ) ) : foreach ( $tags as $tag ) : ?><button type="button" class="<?php echo $selected_tag === (int) $tag->term_id ? 'active' : ''; ?>" data-gallery-tag="<?php echo esc_attr( $tag->term_id ); ?>"><?php echo esc_html( $tag->name ); ?></button><?php endforeach; endif; ?>
	</div>
	<div class="gallery-grid" data-gallery-grid>
		<?php while ( $photos->have_posts() ) : $photos->the_post(); renata_editorial_photo_card( get_the_ID() ); endwhile; wp_reset_postdata(); ?>
	</div>
	<?php if ( ! $photos->have_posts() && 0 === (int) $photos->found_posts ) : ?><p class="empty-state" data-gallery-empty><?php esc_html_e( 'Добавьте фотографии с миниатюрами — они появятся здесь.', 'renata-editorial' ); ?></p><?php endif; ?>
	<div class="gallery-sentinel" data-gallery-sentinel aria-hidden="true"></div>
	<p class="gallery-status" data-gallery-status aria-live="polite"></p>
</div>
<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Просмотр фотографии', 'renata-editorial' ); ?>">
	<button class="lightbox-close" type="button" data-lightbox-close aria-label="<?php esc_attr_e( 'Закрыть', 'renata-editorial' ); ?>">×</button>
	<button class="lightbox-nav lightbox-prev" type="button" data-lightbox-prev aria-label="<?php esc_attr_e( 'Предыдущая фотография', 'renata-editorial' ); ?>">←</button>
	<figure><img src="" alt="" data-lightbox-image><figcaption data-lightbox-caption></figcaption></figure>
	<button class="lightbox-nav lightbox-next" type="button" data-lightbox-next aria-label="<?php esc_attr_e( 'Следующая фотография', 'renata-editorial' ); ?>">→</button>
</div>
<?php get_footer(); ?>
