<!-- Вывод списка тегов -->
<div class="tags-section">
    <?php
    $tags = get_tags(array('orderby' => 'name', 'order' => 'ASC'));

    // Определяем текущий тег (если мы на странице тега)
    $current_tag_id = is_tag() ? get_queried_object_id() : null;

    if ($tags) {
        echo '<ul class="tags-list">';
        foreach ($tags as $tag) {
            $tag_link = esc_url(get_tag_link($tag->term_id));
            $tag_name = esc_html($tag->name);

            // Проверяем, является ли текущий тег активным
            $is_active = ($current_tag_id == $tag->term_id) ? ' active-tag' : '';

            echo '<li><a href="' . $tag_link . '" class="tag-link' . $is_active . '">' . $tag_name . '</a></li>';
        }
        echo '</ul>';
    }
    ?>
</div>