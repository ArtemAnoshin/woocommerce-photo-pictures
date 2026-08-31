<?php
/** Photo archive redirects visually to the gallery layout. @package RenataEditorial */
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
	<header class="page-title gallery-title"><p class="eyebrow"><?php esc_html_e( 'Фотоархив', 'renata-editorial' ); ?></p><h1><?php esc_html_e( 'Мир в кадре', 'renata-editorial' ); ?></h1><p><?php esc_html_e( 'Коллекция света, ландшафтов и случайных встреч.', 'renata-editorial' ); ?></p></header>
	<div class="filter-row"><button type="button" class="<?php echo $selected_tag ? '' : 'active'; ?>" data-gallery-tag="0"><?php esc_html_e( 'Все', 'renata-editorial' ); ?></button><?php if ( ! is_wp_error( $tags ) ) : foreach ( $tags as $tag ) : ?><button type="button" class="<?php echo $selected_tag === (int) $tag->term_id ? 'active' : ''; ?>" data-gallery-tag="<?php echo esc_attr( $tag->term_id ); ?>"><?php echo esc_html( $tag->name ); ?></button><?php endforeach; endif; ?></div>
	<div class="gallery-grid" data-gallery-grid><?php while ( $photos->have_posts() ) : $photos->the_post(); renata_editorial_photo_card( get_the_ID() ); endwhile; wp_reset_postdata(); ?></div>
	<div class="gallery-sentinel" data-gallery-sentinel></div><p class="gallery-status" data-gallery-status aria-live="polite"></p>
</div>
<div class="lightbox" data-lightbox hidden role="dialog" aria-modal="true"><button class="lightbox-close" type="button" data-lightbox-close>×</button><button class="lightbox-nav lightbox-prev" type="button" data-lightbox-prev>←</button><figure><img src="" alt="" data-lightbox-image><figcaption data-lightbox-caption></figcaption></figure><button class="lightbox-nav lightbox-next" type="button" data-lightbox-next>→</button></div>
<?php get_footer(); ?>
