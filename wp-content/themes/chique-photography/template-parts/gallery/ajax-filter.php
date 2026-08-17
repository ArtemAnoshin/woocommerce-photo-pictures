<div 
    id="gallery-ajax-filter"
    class="categories-and-tags"
>
    <ul class="categories-filter" name="categoryfilter">
        <li>
            <button 
                id="gallery-ajax-filter-reset" 
                type="button" 
                data-posttype="photo" 
                name="all" 
                class="js-filter-item active"
            >All</button>
        </li>

        <?php
        $terms = get_terms([
            'taxonomy' => 'photo_category',
        ]);

        if($terms) : ?>
            <?php foreach ($terms as $term) : ?>
            <li>
                <button
                    data-category="<?= $term->term_id; ?>" 
                    data-posttype="photo" 
                    data-taxonomy="<?= $term->taxonomy; ?>" 
                    class="js-filter-item"
                >
                    <?= $term->name; ?>
                </button>
            </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>

    <ul class="tags-filter" name="tagsfilter">
        <?php
        $tags = get_terms([
            'taxonomy' => 'photo_tag',
        ]);

        if($tags) : ?>
            <?php foreach ($tags as $tag) : ?>
            <li>
                <button
                    data-category="<?= $tag->term_id; ?>" 
                    data-posttype="photo" 
                    data-taxonomy="<?= $tag->taxonomy; ?>" 
                    class="js-filter-item"
                >
                    <?= $tag->name; ?>
                </button>
            </li>
            <?php endforeach; ?>
        <?php endif; ?>
    </ul>
</div>

<div id="response">
    <?php
    $args = array(
        'post_type' => 'photo',
        'posts_per_page' => -1
    );
        
    $the_query = new WP_Query( $args ); ?>
   
    <div class="grid grid-3">
        <?php if ( $the_query->have_posts() ) : while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
            <div class="photo-item" data-id="<?php the_ID(); ?>">
                <?php if (has_post_thumbnail()) : ?>
                    <a href="<?php the_permalink(); ?>">
                        <?php the_post_thumbnail('medium_large'); ?>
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