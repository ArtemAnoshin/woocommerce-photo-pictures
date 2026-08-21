<?php
defined('ABSPATH') || exit;
$values = chique_photography_shop_filter_values();
$tags = get_terms(array('taxonomy' => 'product_tag', 'hide_empty' => true));
$sizes = taxonomy_exists('pa_size') ? get_terms(array('taxonomy' => 'pa_size', 'hide_empty' => true)) : array();
?>
<section class="photo-shop-heading">
    <p class="photo-shop-eyebrow">Авторские фотокартины</p>
    <h1>Магазин</h1>
    <p>Выберите фотографию и подходящий размер. Все работы поставляются в едином оформлении.</p>
</section>
<form id="photo-shop-filters" class="photo-shop-filters" method="get">
    <label><span>Сюжет</span><select name="shop_tag">
        <option value="">Все работы</option>
        <?php foreach (is_wp_error($tags) ? array() : $tags as $tag) : ?>
            <option value="<?= esc_attr($tag->slug); ?>" <?= selected($values['shop_tag'], $tag->slug, false); ?>><?= esc_html($tag->name); ?></option>
        <?php endforeach; ?>
    </select></label>
    <label><span>Размер</span><select name="shop_size">
        <option value="">Любой размер</option>
        <?php foreach (is_wp_error($sizes) ? array() : $sizes as $size) : ?>
            <option value="<?= esc_attr($size->slug); ?>" <?= selected($values['shop_size'], $size->slug, false); ?>><?= esc_html($size->name); ?></option>
        <?php endforeach; ?>
    </select></label>
    <div class="photo-shop-price"><span>Цена</span><input name="min_price" type="number" min="0" step="1" value="<?= esc_attr($values['min_price']); ?>" placeholder="от"><input name="max_price" type="number" min="0" step="1" value="<?= esc_attr($values['max_price']); ?>" placeholder="до"></div>
    <label><span>Сортировка</span><select name="orderby">
        <option value="date" <?= selected($values['orderby'], 'date', false); ?>>Сначала новые</option>
        <option value="price" <?= selected($values['orderby'], 'price', false); ?>>Цена: по возрастанию</option>
        <option value="price-desc" <?= selected($values['orderby'], 'price-desc', false); ?>>Цена: по убыванию</option>
        <option value="popularity" <?= selected($values['orderby'], 'popularity', false); ?>>По популярности</option>
    </select></label>
    <button type="submit">Показать</button>
    <a class="photo-shop-reset" href="<?= esc_url(wc_get_page_permalink('shop')); ?>">Сбросить</a>
</form>
<div id="photo-shop-state" data-page="<?= esc_attr(max(1, absint($_GET['shop_page'] ?? 1))); ?>"></div>
