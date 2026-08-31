<?php
/** Front page. @package RenataEditorial */
get_header();

$hero_id  = absint( get_theme_mod( 'renata_hero_image' ) );
$hero_url = $hero_id ? wp_get_attachment_image_url( $hero_id, 'renata-hero' ) : '';
if ( ! $hero_url ) {
	$hero_photo = get_posts( array( 'post_type' => 'photo', 'posts_per_page' => 1, 'meta_key' => '_thumbnail_id' ) );
	$hero_url   = $hero_photo ? get_the_post_thumbnail_url( $hero_photo[0]->ID, 'renata-hero' ) : '';
}
if ( ! $hero_url ) {
	$latest_post = get_posts( array( 'posts_per_page' => 1, 'meta_key' => '_thumbnail_id' ) );
	$hero_url = $latest_post ? get_the_post_thumbnail_url( $latest_post[0]->ID, 'renata-hero' ) : '';
}
?>
<section class="hero<?php echo $hero_url ? '' : ' hero-empty'; ?>"<?php echo $hero_url ? ' style="background-image:url(' . esc_url( $hero_url ) . ')"' : ''; ?>>
	<div class="hero-shade"></div>
	<div class="hero-copy">
		<p class="eyebrow light"><?php echo esc_html( get_theme_mod( 'renata_hero_eyebrow', 'Фотограф · путешественник · автор' ) ); ?></p>
		<?php
		$title = get_theme_mod( 'renata_hero_title', 'Увидеть мир чуть внимательнее' );
		$words = preg_split( '/\s+/u', trim( $title ) );
		$tail = count( $words ) > 2 ? array_splice( $words, -2 ) : array();
		?>
		<h1><?php echo esc_html( implode( ' ', $words ) ); ?><?php if ( $tail ) : ?><br><em><?php echo esc_html( implode( ' ', $tail ) ); ?></em><?php endif; ?></h1>
		<p><?php echo esc_html( get_theme_mod( 'renata_hero_text', 'Истории из путешествий и фотографии, которые можно унести с собой.' ) ); ?></p>
		<a href="<?php echo esc_url( renata_editorial_page_url( 'blog' ) ); ?>" class="arrow-link light"><?php esc_html_e( 'Читать журнал', 'renata-editorial' ); ?> <span>↗</span></a>
	</div>
	<div class="hero-index">01 / <?php esc_html_e( 'В дороге', 'renata-editorial' ); ?></div>
</section>

<section class="intro page-shell">
	<p class="section-number">01</p>
	<div><p class="eyebrow"><?php esc_html_e( 'О проекте', 'renata-editorial' ); ?></p><h2><?php echo esc_html( get_theme_mod( 'renata_about_title', 'Путешествие не заканчивается, когда возвращаешься домой.' ) ); ?></h2></div>
	<p class="intro-text"><?php echo esc_html( get_theme_mod( 'renata_about_text', 'Оно остаётся в памяти, заметках и свете на фотографиях. Здесь Рената собирает истории из разных точек мира — честно, неспешно и очень лично.' ) ); ?></p>
</section>

<?php $journal = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 3, 'ignore_sticky_posts' => true ) ); ?>
<section class="journal page-shell">
	<div class="section-head"><div><p class="eyebrow"><?php esc_html_e( 'Последние истории', 'renata-editorial' ); ?></p><h2><?php esc_html_e( 'Из журнала', 'renata-editorial' ); ?></h2></div><a href="<?php echo esc_url( renata_editorial_page_url( 'blog' ) ); ?>" class="arrow-link"><?php esc_html_e( 'Все истории', 'renata-editorial' ); ?> <span>↗</span></a></div>
	<?php if ( $journal->have_posts() ) : ?><div class="article-grid">
		<?php $index = 0; while ( $journal->have_posts() ) : $journal->the_post(); ?>
		<article class="article-card<?php echo 0 === $index ? ' featured' : ''; ?>">
			<a href="<?php the_permalink(); ?>" class="media"><?php has_post_thumbnail() ? the_post_thumbnail( 'renata-card' ) : print '<span class="media-placeholder"></span>'; ?></a>
			<?php renata_editorial_post_meta(); ?><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?></p>
		</article>
		<?php ++$index; endwhile; wp_reset_postdata(); ?>
	</div><?php else : ?><p class="empty-state"><?php esc_html_e( 'Опубликуйте первые записи — они появятся здесь.', 'renata-editorial' ); ?></p><?php endif; ?>
</section>

<?php $photos = new WP_Query( array( 'post_type' => 'photo', 'posts_per_page' => 3, 'meta_key' => '_thumbnail_id' ) ); ?>
<section class="gallery-preview">
	<div class="page-shell section-head inverse"><div><p class="eyebrow light"><?php esc_html_e( 'Избранные кадры', 'renata-editorial' ); ?></p><h2><?php esc_html_e( 'Галерея', 'renata-editorial' ); ?></h2></div><a href="<?php echo esc_url( renata_editorial_page_url( 'gallery', 'page-gallery.php' ) ); ?>" class="arrow-link light"><?php esc_html_e( 'Смотреть все', 'renata-editorial' ); ?> <span>↗</span></a></div>
	<?php if ( $photos->have_posts() ) : ?><div class="photo-strip">
		<?php $index = 1; while ( $photos->have_posts() ) : $photos->the_post(); $tags = get_the_terms( get_the_ID(), 'photo_tag' ); ?>
		<figure class="strip-<?php echo esc_attr( $index ); ?>"><?php the_post_thumbnail( 'renata-gallery' ); ?><figcaption><span><?php the_title(); ?></span><small><?php echo esc_html( $tags && ! is_wp_error( $tags ) ? $tags[0]->name : '' ); ?></small></figcaption></figure>
		<?php ++$index; endwhile; wp_reset_postdata(); ?>
	</div><?php else : ?><div class="page-shell empty-state inverse-empty"><?php esc_html_e( 'Добавьте фотографии с миниатюрами в разделе «Фотографии».', 'renata-editorial' ); ?></div><?php endif; ?>
</section>

<?php if ( class_exists( 'WooCommerce' ) ) : $products = new WP_Query( array( 'post_type' => 'product', 'posts_per_page' => 3, 'post_status' => 'publish' ) ); ?>
<section class="shop-preview page-shell">
	<div class="section-head"><div><p class="eyebrow"><?php esc_html_e( 'Фотографии в интерьере', 'renata-editorial' ); ?></p><h2><?php esc_html_e( 'Из кадра — в пространство', 'renata-editorial' ); ?></h2></div><p><?php esc_html_e( 'Избранные работы доступны в виде музейной печати в лаконичной раме.', 'renata-editorial' ); ?></p></div>
	<?php if ( $products->have_posts() ) : ?><div class="product-grid">
		<?php while ( $products->have_posts() ) : $products->the_post(); $product = wc_get_product( get_the_ID() ); ?>
		<article class="product-card"><a href="<?php the_permalink(); ?>" class="product-image"><?php the_post_thumbnail( 'woocommerce_thumbnail' ); ?></a><div><p class="card-meta"><?php echo esc_html( wc_get_product_category_list( get_the_ID(), ' · ', '', '' ) ? wp_strip_all_tags( wc_get_product_category_list( get_the_ID(), ' · ' ) ) : __( 'Авторский отпечаток', 'renata-editorial' ) ); ?></p><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo wp_kses_post( $product->get_price_html() ); ?></p></div></article>
		<?php endwhile; wp_reset_postdata(); ?>
	</div><?php else : ?><p class="empty-state"><?php esc_html_e( 'Добавьте товары WooCommerce — они появятся здесь.', 'renata-editorial' ); ?></p><?php endif; ?>
	<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="button-link"><?php esc_html_e( 'Перейти в магазин', 'renata-editorial' ); ?></a>
</section>
<?php endif; ?>
<?php get_footer(); ?>

