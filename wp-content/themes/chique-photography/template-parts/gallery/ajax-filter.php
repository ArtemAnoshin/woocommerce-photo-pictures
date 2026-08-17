<div 
    id="gallery-ajax-filter"
    class="categories-and-tags"
>
    <!-- Селект для категорий -->
    <select name="category" id="filter-category" class="filter-select">
        <option value="">Все категории</option>
        <?php
        $terms = get_terms([
            'taxonomy' => 'photo_category',
        ]);

        if ($terms) :
            foreach ($terms as $term) :
        ?>
            <option value="<?= $term->term_id; ?>">
                <?= $term->name; ?>
            </option>
        <?php
            endforeach;
        endif;
        ?>
    </select>

    <!-- Селект для тегов -->
    <select name="tag" id="filter-tag" class="filter-select">
        <option value="">Все теги</option>
        <?php
        $tags = get_terms([
            'taxonomy' => 'photo_tag',
        ]);

        if ($tags) :
            foreach ($tags as $tag) :
        ?>
            <option value="<?= $tag->term_id; ?>">
                <?= $tag->name; ?>
            </option>
        <?php
            endforeach;
        endif;
        ?>
    </select>

    <!-- Кнопка сброса -->
    <button type="button" id="gallery-ajax-filter-reset" class="reset-btn">Сбросить</button>
</div>

<div id="response">
    <?php
    $args = array(
        'post_type' => 'photo',
        'posts_per_page' => -1
    );
        
    $the_query = new WP_Query( $args ); ?>
   
    <div class="grid">
        <?php if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
            <div class="photo-item grid-item" data-id="<?php the_ID(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('chique-portfolio'); ?>
                    </a>
                <?php else: ?>
                    <img src="https://via.placeholder.com/300x300" alt="No image">
                <?php endif; ?>
                <div class="overlay">
                    <h3><?php the_title(); ?></h3>
                </div>
            </div>
        <?php endwhile; endif; ?>
    </div>
    <?php wp_reset_postdata(); ?>
</div>