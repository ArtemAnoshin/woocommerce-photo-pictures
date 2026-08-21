<?php
defined('ABSPATH') || exit;
global $product;
if (!$product || !$product->is_visible()) return;
$size_names = array();
if ($product->is_type('variable')) {
    foreach ($product->get_variation_attributes() as $taxonomy => $options) {
        if ('pa_size' === $taxonomy) {
            foreach ($options as $slug) {
                $term = get_term_by('slug', $slug, $taxonomy);
                $size_names[] = $term ? $term->name : $slug;
            }
        }
    }
}
?>
<li <?php wc_product_class('photo-product-card', $product); ?>>
    <a class="photo-product-card__image" href="<?php the_permalink(); ?>">
        <?= $product->get_image('woocommerce_thumbnail', array('loading' => 'lazy')); ?>
        <?php if ($product->is_on_sale()) : ?><span class="photo-product-card__badge">Специальная цена</span><?php endif; ?>
    </a>
    <div class="photo-product-card__body">
        <div class="photo-product-card__meta">
            <?php echo wc_get_product_tag_list($product->get_id(), ' · '); ?>
        </div>
        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
        <?php if ($size_names) : ?><p class="photo-product-card__sizes"><?php foreach ($size_names as $size) : ?><span><?= esc_html($size); ?></span><?php endforeach; ?></p><?php endif; ?>
        <div class="photo-product-card__footer">
            <div class="photo-product-card__price"><?= wp_kses_post($product->get_price_html()); ?></div>
            <a class="photo-product-card__button" href="<?php the_permalink(); ?>"><?= $product->is_type('variable') ? 'Выбрать размер' : 'Подробнее'; ?></a>
        </div>
    </div>
</li>
