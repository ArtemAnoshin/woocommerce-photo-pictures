<!-- Вывод постов в 2 колонки -->
<?php
$paged = (get_query_var('paged')) ? get_query_var('paged') : 1;

$args = array(
    'post_type' => 'post',
    'post_status' => 'publish',
    'posts_per_page' => 10,
    'paged' => $paged,
);

// Проверяем, есть ли активный тег (из URL или параметра)
if (is_tag()) {
    // Мы на стандартной странице тега WordPress
    $current_tag = get_queried_object();
    if ($current_tag && isset($current_tag->slug)) {
        $args['tag'] = $current_tag->slug;
    }
} else {
    // Проверяем, может быть передан параметр тега вручную
    $selected_tag_slug = isset($_GET['tag']) ? sanitize_text_field($_GET['tag']) : '';
    if (!empty($selected_tag_slug)) {
        $args['tag'] = $selected_tag_slug;
    }
}

$blog_posts = new WP_Query($args);

if ($blog_posts->have_posts()) :
    echo '<div class="blog-posts-container">';

    while ($blog_posts->have_posts()) : $blog_posts->the_post();
?>
        <article class="blog-post-card">
            <div class="post-image">
                <?php
                    // Вывод миниатюры поста
                    if (has_post_thumbnail()) :
                        the_post_thumbnail('chique-hero-content', array('class' => 'post-thumbnail'));
                    else:
                        // Заглушка, если нет миниатюры
                        echo '<img src="https://placehold.co/750x500" alt="Заглушка" class="post-thumbnail">';
                    endif;
                ?>
            </div>

            <div class="post-content">
                <div class="post-date"><?php echo get_the_date(); ?></div>

                <h3 class="post-title">
                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                </h3>

                <div class="post-excerpt">
                    <?php the_excerpt(); ?>
                </div>

                <div class="more-button">
                    <a href="<?php the_permalink(); ?>" class="more-link">
                        Продолжить чтение
                        <i class="fa fa-angle-right" aria-hidden="true"></i>
                    </a>
                </div>
            </div>
        </article>
<?php
    endwhile;

    echo '</div>';

    // Пагинация
    echo '<div class="pagination" style="margin-top: 40px; text-align: center;">';
    echo paginate_links(array(
        'total' => $blog_posts->max_num_pages,
        'current' => $paged,
        'format' => '?paged=%#%',
        'show_all' => false,
        'end_size' => 1,
        'mid_size' => 2,
        'prev_next' => true,
        'prev_text' => '&laquo; Предыдущие',
        'next_text' => 'Следующие &raquo;',
    ));
    echo '</div>';

    wp_reset_postdata();
else :
    echo '<p>Записей не найдено.</p>';
endif;
?>