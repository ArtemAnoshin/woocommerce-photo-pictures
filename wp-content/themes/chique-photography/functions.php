<?php
/*
 * Load the parent style.css and rtl.css file
 */
function chique_photography_enqueue_styles() {
    // Include parent theme CSS.
    wp_enqueue_style( 'chique-style', get_template_directory_uri() . '/style.css', null, date( 'Ymd-Gis', filemtime( get_template_directory() . '/style.css' ) ) );

    // Include child theme CSS.
    wp_enqueue_style( 'chique-photography-style', get_stylesheet_directory_uri() . '/style.css', array( 'chique-style' ), date( 'Ymd-Gis', filemtime( get_stylesheet_directory() . '/style.css' ) ) );

    // Load the stylesheet
    if ( is_rtl() ) {
        wp_enqueue_style( 'chique-rtl', get_template_directory_uri() . '/rtl.css', array( 'chique-style' ), filemtime( get_stylesheet_directory() . '/rtl.css' ) );
    }

    // Enqueue child block styles after parent block style.
    wp_enqueue_style( 'chique-photography-block-style', get_stylesheet_directory_uri() . '/assets/css/child-blocks.css', array( 'chique-block-style' ), date( 'Ymd-Gis', filemtime( get_stylesheet_directory() . '/assets/css/child-blocks.css' ) ) );
}
add_action( 'wp_enqueue_scripts', 'chique_photography_enqueue_styles' );

/**
 * Add child theme editor styles
 */
function chique_photography_editor_style() {
    add_editor_style( array(
            'assets/css/child-editor-style.css',
            chique_fonts_url(),
            get_theme_file_uri( 'assets/css/font-awesome/css/font-awesome.css' ),
        )
    );

    add_image_size( 'gallery', 350 );
}
add_action( 'after_setup_theme', 'chique_photography_editor_style', 11 );

/**
 * Enqueue editor styles for Gutenberg
 */
function chique_photography_block_editor_styles() {
    // Enqueue child block editor style after parent editor block css.
    wp_enqueue_style( 'chique-photography-block-editor-style', get_stylesheet_directory_uri() . '/assets/css/child-editor-blocks.css', array( 'chique-block-editor-style' ), date( 'Ymd-Gis', filemtime( get_stylesheet_directory() . '/assets/css/child-editor-blocks.css' ) ) );
}
add_action( 'enqueue_block_editor_assets', 'chique_photography_block_editor_styles', 11 );

/**
 * Display Sections on header and footer with respect to the section option set in chique_sections_sort
 */
function chique_sections( $selector = 'header' ) {
    get_template_part( 'template-parts/header/header', 'media' );
    get_template_part( 'template-parts/slider/display', 'slider' );
    get_template_part( 'template-parts/hero-content/content','hero' );
    //get_template_part( 'template-parts/portfolio/display', 'portfolio' );
    //get_template_part( 'template-parts/team/display', 'team' );
    //get_template_part( 'template-parts/services/display', 'services' );
    get_template_part( 'template-parts/testimonials/display', 'testimonial' );
    get_template_part( 'template-parts/featured-content/display', 'featured' );
}

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */
function chique_photography_body_classes( $classes ) {
    // Added color scheme to body class.
    $classes['color-scheme'] = 'color-scheme-photography';

    return $classes;
}
add_filter( 'body_class', 'chique_photography_body_classes', 11 );

/**
 * Change default background color
 */
function chique_photography_background_default_color( $args ) {
    $args['default-color'] = '#000000';

    return $args;
}
add_filter( 'chique_custom_background_args', 'chique_photography_background_default_color' );

/**
 * Change default header text color
 */
function chique_photography_header_default_color( $args ) {
	$args['default-image'] =  get_theme_file_uri( 'assets/images/header-image.jpg' );
	$args['default-text-color'] = '#ffffff';

	return $args;
}
add_filter( 'chique_custom_header_args', 'chique_photography_header_default_color' );

/**
 * Load Customizer Options for Team
 */
require trailingslashit( get_stylesheet_directory() ) . 'inc/customizer/team.php';

/**
 * Специальный тип для фотографий
 * @return void
 */
function create_photo_post_type() {
    register_post_type('photo', [
        'labels' => [
            'name'          => 'Фотографии',
            'singular_name' => 'Фотография',
        ],
        'public'             => true,
        'has_archive'        => true,
        'supports'           => ['title', 'editor', 'thumbnail', 'custom-fields'],
        'show_in_rest'       => false,
        'rewrite'            => ['slug' => 'photos'],
    ]);

    // Регистрация таксономии (например, "Категории фото")
    register_taxonomy('photo_category', 'photo', [
        'label'        => 'Категории фото',
        'hierarchical' => true,
        'show_in_rest' => true,
    ]);

    // Регистрация тегов для фото
    register_taxonomy('photo_tag', 'photo', [
        'label'        => 'Теги фото',
        'hierarchical' => false,
        'show_in_rest' => true,
    ]);
}
add_action('init', 'create_photo_post_type');

/**
 * JQuery для галереи
 * @return void
 */
function enqueue_ajax_script() {
    if (!is_page_template('gallery-template.php')) {
        return;
    }

    wp_enqueue_script('jquery');

    wp_enqueue_script(
        'ajax-filter-script',
        get_stylesheet_directory_uri() . '/assets/js/ajax-filter.js',
        ['jquery', 'masonry-js', 'imagesloaded-js'],
        '2.0',
        true
    );

    wp_localize_script('ajax-filter-script', 'ajax_object', [
        'ajax_url' => admin_url('admin-ajax.php'),
        'nonce'    => wp_create_nonce('filter_photos_nonce'),
        'per_page' => 6,
    ]);
}
add_action('wp_enqueue_scripts', 'enqueue_ajax_script');

function load_masonry_and_imagesloaded() {
    if (!is_page_template('gallery-template.php')) {
        return;
    }

    wp_enqueue_script('masonry-js', get_stylesheet_directory_uri() . '/assets/js/libs/masonry.pkgd.min.js', [], '4.2.2', true);
    wp_enqueue_script('imagesloaded-js', 'https://unpkg.com/imagesloaded@4/imagesloaded.pkgd.min.js', [], '4.1.4', true);
}
add_action('wp_enqueue_scripts', 'load_masonry_and_imagesloaded');

/**
 * Обработка запроса с фильтра галереи
 * @return void
 */
function handle_filter_photos() {
    check_ajax_referer('filter_photos_nonce', 'nonce');

    $category = intval($_POST['category'] ?? 0);
    $tag = intval($_POST['tag'] ?? 0);
    $paged = max(1, intval($_POST['page'] ?? 1));

    $args = [
        'post_type'      => 'photo',
        'posts_per_page' => 6,
        'paged'          => $paged,
        'post_status'    => 'publish',
        'tax_query'      => [],
    ];

    if ($category) {
        $args['tax_query'][] = [
            'taxonomy' => 'photo_category',
            'field'    => 'id',
            'terms'    => $category,
        ];
    }

    if ($tag) {
        $args['tax_query'][] = [
            'taxonomy' => 'photo_tag',
            'field'    => 'id',
            'terms'    => $tag,
        ];
    }

    if (!empty($args['tax_query'])) {
        $args['tax_query']['relation'] = 'AND'; // Можно заменить на 'OR', если нужно
    }

    $query = new WP_Query($args);

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $title = get_the_title();
            $full_image = get_the_post_thumbnail_url(get_the_ID(), 'full');
            echo '<div class="photo-item grid-item" data-id="' . esc_attr(get_the_ID()) . '">';
            if (has_post_thumbnail()) {
                echo '<button type="button" class="gallery-photo-button" data-full="' . esc_url($full_image) . '" data-alt="' . esc_attr($title) . '" aria-label="' . esc_attr(sprintf('Открыть фотографию «%s»', $title)) . '">';
                the_post_thumbnail('gallery');
                echo '</button>';
            } else {
                echo '<div class="gallery-photo-placeholder" aria-label="Изображение отсутствует"></div>';
            }
            echo '<div class="overlay"><h3>' . esc_html($title) . '</h3></div>';
            echo '</div>';
        }
        wp_reset_postdata();
    } else {
        echo '<p>Фотографии не найдены.</p>';
    }

    wp_die();
}
add_action('wp_ajax_nopriv_filter_photos', 'handle_filter_photos');
add_action('wp_ajax_filter_photos', 'handle_filter_photos');

/**
 * Shop catalogue: filters, cards and infinite loading.
 */
function chique_photography_is_shop_view() {
    return function_exists('is_shop') && is_shop();
}

function chique_photography_shop_scripts() {
    if (!chique_photography_is_shop_view()) {
        return;
    }

    wp_enqueue_script(
        'chique-photography-shop',
        get_stylesheet_directory_uri() . '/assets/js/shop-catalog.js',
        array(),
        '1.0',
        true
    );
    wp_localize_script('chique-photography-shop', 'shopCatalog', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('chique_shop_catalog'),
        'perPage' => 9,
    ));
}
add_action('wp_enqueue_scripts', 'chique_photography_shop_scripts', 20);

function chique_photography_shop_filter_values($source = null) {
    $source = is_array($source) ? $source : $_GET;
    return array(
        'shop_tag'  => sanitize_title(wp_unslash($source['shop_tag'] ?? '')),
        'shop_size' => sanitize_title(wp_unslash($source['shop_size'] ?? '')),
        'min_price' => isset($source['min_price']) && '' !== $source['min_price'] ? max(0, (float) $source['min_price']) : '',
        'max_price' => isset($source['max_price']) && '' !== $source['max_price'] ? max(0, (float) $source['max_price']) : '',
        'orderby'   => sanitize_key($source['orderby'] ?? 'date'),
    );
}

function chique_photography_apply_shop_filters($query, $values) {
    $tax_query = (array) $query->get('tax_query');
    if ($values['shop_tag']) {
        $tax_query[] = array('taxonomy' => 'product_tag', 'field' => 'slug', 'terms' => $values['shop_tag']);
    }
    if ($values['shop_size'] && taxonomy_exists('pa_size')) {
        $tax_query[] = array('taxonomy' => 'pa_size', 'field' => 'slug', 'terms' => $values['shop_size']);
    }
    if (count($tax_query) > 1) {
        $tax_query['relation'] = 'AND';
    }
    $query->set('tax_query', $tax_query);

    $meta_query = (array) $query->get('meta_query');
    if ('' !== $values['min_price'] || '' !== $values['max_price']) {
        $price_filter = array('key' => '_price', 'type' => 'DECIMAL');
        if ('' !== $values['min_price'] && '' !== $values['max_price']) {
            $price_filter += array('value' => array($values['min_price'], $values['max_price']), 'compare' => 'BETWEEN');
        } elseif ('' !== $values['min_price']) {
            $price_filter += array('value' => $values['min_price'], 'compare' => '>=');
        } else {
            $price_filter += array('value' => $values['max_price'], 'compare' => '<=');
        }
        $meta_query[] = $price_filter;
    }
    $query->set('meta_query', $meta_query);

    if (in_array($values['orderby'], array('price', 'price-desc'), true)) {
        $query->set('meta_key', '_price');
        $query->set('orderby', 'meta_value_num');
        $query->set('order', 'price-desc' === $values['orderby'] ? 'DESC' : 'ASC');
    } elseif ('popularity' === $values['orderby']) {
        $query->set('meta_key', 'total_sales');
        $query->set('orderby', 'meta_value_num');
        $query->set('order', 'DESC');
    } else {
        $query->set('orderby', 'date');
        $query->set('order', 'DESC');
    }
}

function chique_photography_shop_query($query) {
    if (is_admin() || !$query->is_main_query() || !chique_photography_is_shop_view()) {
        return;
    }
    $page = max(1, absint($_GET['shop_page'] ?? 1));
    $query->set('posts_per_page', 9 * $page);
    $query->set('paged', 1);
    chique_photography_apply_shop_filters($query, chique_photography_shop_filter_values());
}
add_action('pre_get_posts', 'chique_photography_shop_query', 30);

function chique_photography_shop_filters_markup() {
    get_template_part('template-parts/shop/catalog-filters');
}
add_action('woocommerce_before_shop_loop', 'chique_photography_shop_filters_markup', 5);

function chique_photography_shop_loop_controls() {
    if (!chique_photography_is_shop_view()) return;
    remove_action('woocommerce_before_shop_loop', 'woocommerce_result_count', 20);
    remove_action('woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30);
    remove_action('woocommerce_after_shop_loop', 'woocommerce_pagination', 10);
}
add_action('wp', 'chique_photography_shop_loop_controls');

function chique_photography_shop_load_trigger() {
    echo '<div id="photo-shop-load-trigger" aria-hidden="true"></div>';
    echo '<p id="photo-shop-status" class="photo-shop-status" aria-live="polite"></p>';
}
add_action('woocommerce_after_shop_loop', 'chique_photography_shop_load_trigger', 20);

function chique_photography_shop_load_more() {
    check_ajax_referer('chique_shop_catalog', 'nonce');
    $page = max(1, absint($_POST['page'] ?? 1));
    $query = new WP_Query();
    $query->set('post_type', 'product');
    $query->set('post_status', 'publish');
    $query->set('posts_per_page', 9);
    $query->set('paged', $page);
    if (function_exists('wc_get_product_visibility_term_ids')) {
        $visibility = wc_get_product_visibility_term_ids();
        $excluded = array_filter(array(
            $visibility['exclude-from-catalog'] ?? 0,
            'yes' === get_option('woocommerce_hide_out_of_stock_items') ? ($visibility['outofstock'] ?? 0) : 0,
        ));
        if ($excluded) {
            $query->set('tax_query', array(array(
                'taxonomy' => 'product_visibility', 'field' => 'term_taxonomy_id',
                'terms' => $excluded, 'operator' => 'NOT IN',
            )));
        }
    }
    chique_photography_apply_shop_filters($query, chique_photography_shop_filter_values($_POST));
    $query->get_posts();
    ob_start();
    while ($query->have_posts()) {
        $query->the_post();
        wc_get_template_part('content', 'product');
    }
    wp_reset_postdata();
    wp_send_json_success(array(
        'html' => ob_get_clean(),
        'hasMore' => $page < (int) $query->max_num_pages,
    ));
}
add_action('wp_ajax_chique_shop_load_more', 'chique_photography_shop_load_more');
add_action('wp_ajax_nopriv_chique_shop_load_more', 'chique_photography_shop_load_more');

function chique_photography_shop_page_title($show) {
    return chique_photography_is_shop_view() ? false : $show;
}
add_filter('woocommerce_show_page_title', 'chique_photography_shop_page_title');
