<?php
/** WooCommerce wrapper. @package RenataEditorial */
get_header();
?>
<div class="page-shell woo-page">
	<?php if ( function_exists( 'is_shop' ) && ( is_shop() || is_product_taxonomy() ) ) : ?>
	<header class="page-title shop-title"><p class="eyebrow"><?php esc_html_e( 'Авторские отпечатки', 'renata-editorial' ); ?></p><h1><?php woocommerce_page_title(); ?></h1><p><?php esc_html_e( 'Музейная печать, паспарту и лаконичная рама. Каждый размер готовится под пропорции кадра.', 'renata-editorial' ); ?></p></header>
	<?php
	$product_tags = get_terms( array( 'taxonomy' => 'product_tag', 'hide_empty' => true ) );
	if ( ! is_wp_error( $product_tags ) && $product_tags ) :
		$current_tag = is_tax( 'product_tag' ) ? get_queried_object_id() : 0;
		?>
		<nav class="filter-row product-filters" aria-label="<?php esc_attr_e( 'Фильтр магазина', 'renata-editorial' ); ?>">
			<a class="<?php echo $current_tag ? '' : 'active'; ?>" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Все', 'renata-editorial' ); ?></a>
			<?php foreach ( $product_tags as $product_tag ) : ?><a class="<?php echo $current_tag === (int) $product_tag->term_id ? 'active' : ''; ?>" href="<?php echo esc_url( get_term_link( $product_tag ) ); ?>"><?php echo esc_html( $product_tag->name ); ?></a><?php endforeach; ?>
		</nav>
	<?php endif; ?>
	<?php endif; ?>
	<?php woocommerce_content(); ?>
</div>
<?php get_footer(); ?>
