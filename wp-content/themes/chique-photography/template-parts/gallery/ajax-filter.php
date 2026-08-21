<?php
$selected_category = absint($_GET['category'] ?? 0);
$selected_tag = absint($_GET['tag'] ?? 0);
$gallery_page = max(1, absint($_GET['gallery_page'] ?? 1));
$photo_categories = get_terms(array('taxonomy' => 'photo_category'));
$photo_tags = get_terms(array('taxonomy' => 'photo_tag'));
?>
<div id="gallery-ajax-filter" class="categories-and-tags">
    <select name="category" id="filter-category" class="filter-select">
        <option value="">Все категории</option>
        <?php foreach (is_wp_error($photo_categories) ? array() : $photo_categories as $term) : ?>
            <option value="<?= esc_attr($term->term_id); ?>" <?= selected($selected_category, $term->term_id, false); ?>><?= esc_html($term->name); ?></option>
        <?php endforeach; ?>
    </select>
    <select name="tag" id="filter-tag" class="filter-select">
        <option value="">Все теги</option>
        <?php foreach (is_wp_error($photo_tags) ? array() : $photo_tags as $tag) : ?>
            <option value="<?= esc_attr($tag->term_id); ?>" <?= selected($selected_tag, $tag->term_id, false); ?>><?= esc_html($tag->name); ?></option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="gallery-ajax-filter-reset" class="reset-btn">Сбросить</button>
</div>

<div id="response" data-page="<?= esc_attr($gallery_page); ?>">
    <?php
    $args = array(
        'post_type' => 'photo', 'post_status' => 'publish',
        'posts_per_page' => 6 * $gallery_page, 'paged' => 1, 'tax_query' => array(),
    );
    if ($selected_category) $args['tax_query'][] = array('taxonomy' => 'photo_category', 'field' => 'term_id', 'terms' => $selected_category);
    if ($selected_tag) $args['tax_query'][] = array('taxonomy' => 'photo_tag', 'field' => 'term_id', 'terms' => $selected_tag);
    if (count($args['tax_query']) > 1) $args['tax_query']['relation'] = 'AND';
    $the_query = new WP_Query($args);
    ?>
    <div class="grid">
        <?php while ($the_query->have_posts()) : $the_query->the_post(); ?>
            <div class="photo-item grid-item" data-id="<?php the_ID(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                    <button type="button" class="gallery-photo-button"
                        data-full="<?= esc_url(get_the_post_thumbnail_url(get_the_ID(), 'full')); ?>"
                        data-alt="<?= esc_attr(get_the_title()); ?>"
                        aria-label="<?= esc_attr(sprintf('Открыть фотографию «%s»', get_the_title())); ?>">
                        <?php the_post_thumbnail('gallery'); ?>
                    </button>
                <?php else : ?>
                    <div class="gallery-photo-placeholder" aria-label="Изображение отсутствует"></div>
                <?php endif; ?>
                <div class="overlay"><h3><?php the_title(); ?></h3></div>
            </div>
        <?php endwhile; ?>
    </div>
    <?php wp_reset_postdata(); ?>
</div>
<div id="gallery-load-trigger" aria-hidden="true"></div>
<p id="gallery-status" class="gallery-status" aria-live="polite"></p>
<div id="gallery-lightbox" class="gallery-lightbox" hidden role="dialog" aria-modal="true" aria-label="Просмотр фотографии">
    <button type="button" class="gallery-lightbox-close" aria-label="Закрыть">&times;</button>
    <img class="gallery-lightbox-image" src="" alt="">
</div>
