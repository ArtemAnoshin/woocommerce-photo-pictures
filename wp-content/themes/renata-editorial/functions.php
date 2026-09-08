<?php
/**
 * Theme bootstrap.
 *
 * @package RenataEditorial
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'RENATA_EDITORIAL_VERSION', '1.0.0' );

function renata_editorial_setup() {
	load_theme_textdomain( 'renata-editorial', get_template_directory() . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'custom-logo', array( 'height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true ) );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	register_nav_menus(
		array(
			'primary' => __( 'Основное меню', 'renata-editorial' ),
			'footer'  => __( 'Меню в подвале', 'renata-editorial' ),
		)
	);

	add_image_size( 'renata-hero', 1920, 1200, true );
	add_image_size( 'renata-card', 1000, 780, true );
	add_image_size( 'renata-gallery', 1200, 1500, false );
	add_editor_style( 'assets/css/editor.css' );
}
add_action( 'after_setup_theme', 'renata_editorial_setup' );

function renata_editorial_assets() {
	$style_path = get_theme_file_path( 'assets/css/main.css' );
	$script_path = get_theme_file_path( 'assets/js/theme.js' );

	wp_enqueue_style( 'renata-editorial', get_theme_file_uri( 'assets/css/main.css' ), array(), file_exists( $style_path ) ? filemtime( $style_path ) : RENATA_EDITORIAL_VERSION );
	wp_enqueue_script( 'renata-editorial', get_theme_file_uri( 'assets/js/theme.js' ), array(), file_exists( $script_path ) ? filemtime( $script_path ) : RENATA_EDITORIAL_VERSION, true );

	wp_localize_script(
		'renata-editorial',
		'renataTheme',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'renata_gallery' ),
			'perPage' => 8,
		)
	);
}
add_action( 'wp_enqueue_scripts', 'renata_editorial_assets' );

/**
 * Keep the existing photo content model available independently of the old theme.
 */
function renata_editorial_register_photos() {
	register_post_type(
		'photo',
		array(
			'labels' => array(
				'name'          => __( 'Фотографии', 'renata-editorial' ),
				'singular_name' => __( 'Фотография', 'renata-editorial' ),
				'add_new_item'  => __( 'Добавить фотографию', 'renata-editorial' ),
				'edit_item'     => __( 'Редактировать фотографию', 'renata-editorial' ),
			),
			'public'       => true,
			'has_archive'  => true,
			'menu_icon'    => 'dashicons-format-image',
			'show_in_rest' => true,
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'custom-fields' ),
			'rewrite'      => array( 'slug' => 'photos' ),
		)
	);

	register_taxonomy(
		'photo_tag',
		'photo',
		array(
			'label'        => __( 'Теги фотографий', 'renata-editorial' ),
			'hierarchical' => false,
			'show_in_rest' => true,
			'rewrite'      => array( 'slug' => 'photo-tag' ),
		)
	);
}
add_action( 'init', 'renata_editorial_register_photos' );

function renata_editorial_customize( $customizer ) {
	$customizer->add_section(
		'renata_home',
		array(
			'title'    => __( 'Главная страница Ренаты', 'renata-editorial' ),
			'priority' => 30,
		)
	);

	$fields = array(
		'hero_eyebrow' => array( 'label' => 'Надзаголовок', 'default' => 'Фотограф · путешественник · автор', 'sanitize' => 'sanitize_text_field' ),
		'hero_title'    => array( 'label' => 'Заголовок', 'default' => 'Увидеть мир чуть внимательнее', 'sanitize' => 'sanitize_text_field' ),
		'hero_text'     => array( 'label' => 'Описание', 'default' => 'Истории из путешествий и фотографии, которые можно унести с собой.', 'sanitize' => 'sanitize_textarea_field' ),
		'about_title'   => array( 'label' => 'Заголовок о проекте', 'default' => 'Путешествие не заканчивается, когда возвращаешься домой.', 'sanitize' => 'sanitize_text_field' ),
		'about_text'    => array( 'label' => 'Текст о проекте', 'default' => 'Оно остаётся в памяти, заметках и свете на фотографиях. Здесь Рената собирает истории из разных точек мира — честно, неспешно и очень лично.', 'sanitize' => 'sanitize_textarea_field' ),
	);

	foreach ( $fields as $id => $field ) {
		$customizer->add_setting( 'renata_' . $id, array( 'default' => $field['default'], 'sanitize_callback' => $field['sanitize'] ) );
		$customizer->add_control( 'renata_' . $id, array( 'section' => 'renata_home', 'label' => $field['label'], 'type' => 'textarea' ) );
	}

	$customizer->add_setting( 'renata_hero_image', array( 'sanitize_callback' => 'absint' ) );
	$customizer->add_control( new WP_Customize_Media_Control( $customizer, 'renata_hero_image', array( 'section' => 'renata_home', 'label' => __( 'Главная фотография', 'renata-editorial' ), 'mime_type' => 'image' ) ) );
}
add_action( 'customize_register', 'renata_editorial_customize' );

function renata_editorial_page_url( $path, $template = '' ) {
	if ( 'blog' === $path && get_option( 'page_for_posts' ) ) {
		return get_permalink( (int) get_option( 'page_for_posts' ) );
	}

	if ( $template ) {
		$pages = get_pages( array( 'meta_key' => '_wp_page_template', 'meta_value' => $template, 'number' => 1 ) );
		if ( $pages ) {
			return get_permalink( $pages[0] );
		}
	}

	$page = get_page_by_path( $path );
	return $page ? get_permalink( $page ) : home_url( '/' . trim( $path, '/' ) . '/' );
}

function renata_editorial_fallback_menu() {
	$items = array(
		array( 'label' => __( 'Блог', 'renata-editorial' ), 'url' => renata_editorial_page_url( 'blog' ) ),
		array( 'label' => __( 'Галерея', 'renata-editorial' ), 'url' => renata_editorial_page_url( 'gallery', 'page-gallery.php' ) ),
		array( 'label' => __( 'Магазин', 'renata-editorial' ), 'url' => function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/shop/' ) ),
	);

	echo '<ul class="menu">';
	foreach ( $items as $item ) {
		printf( '<li><a href="%1$s">%2$s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

function renata_editorial_post_meta() {
	printf( '<p class="card-meta">%1$s</p>', esc_html( get_the_date( 'd.m.Y' ) ) );
}

function renata_editorial_photo_card( $post_id ) {
	$image = get_the_post_thumbnail_url( $post_id, 'renata-gallery' );
	$full  = get_the_post_thumbnail_url( $post_id, 'full' );
	if ( ! $image || ! $full ) {
		return;
	}
	$terms = get_the_terms( $post_id, 'photo_tag' );
	$location = get_post_meta( $post_id, 'location', true );
	$tag_names = $terms && ! is_wp_error( $terms ) ? wp_list_pluck( $terms, 'name' ) : array();
	?>
	<article class="gallery-item" data-tags="<?php echo esc_attr( implode( ',', wp_list_pluck( $terms && ! is_wp_error( $terms ) ? $terms : array(), 'term_id' ) ) ); ?>">
		<button class="gallery-photo-button" type="button" data-full="<?php echo esc_url( $full ); ?>" data-alt="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">
			<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( get_post_meta( get_post_thumbnail_id( $post_id ), '_wp_attachment_image_alt', true ) ?: get_the_title( $post_id ) ); ?>" loading="lazy">
			<span><strong><?php echo esc_html( get_the_title( $post_id ) ); ?></strong><small><?php echo esc_html( $location ?: implode( ' · ', $tag_names ) ); ?></small></span>
		</button>
	</article>
	<?php
}

function renata_editorial_gallery_ajax() {
	check_ajax_referer( 'renata_gallery', 'nonce' );
	$page = max( 1, absint( $_POST['page'] ?? 1 ) );
	$tag = absint( $_POST['tag'] ?? 0 );
	$args = array( 'post_type' => 'photo', 'post_status' => 'publish', 'posts_per_page' => 8, 'paged' => $page, 'meta_query' => array( array( 'key' => '_thumbnail_id', 'compare' => 'EXISTS' ) ) );
	if ( $tag ) {
		$args['tax_query'] = array( array( 'taxonomy' => 'photo_tag', 'field' => 'term_id', 'terms' => $tag ) );
	}
	$query = new WP_Query( $args );
	ob_start();
	while ( $query->have_posts() ) {
		$query->the_post();
		renata_editorial_photo_card( get_the_ID() );
	}
	$html = ob_get_clean();
	wp_reset_postdata();
	wp_send_json_success( array( 'html' => $html, 'hasMore' => $page < (int) $query->max_num_pages ) );
}
add_action( 'wp_ajax_renata_gallery', 'renata_editorial_gallery_ajax' );
add_action( 'wp_ajax_nopriv_renata_gallery', 'renata_editorial_gallery_ajax' );

function renata_editorial_body_classes( $classes ) {
	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		$classes[] = 'renata-woocommerce';
	}
	return $classes;
}
add_filter( 'body_class', 'renata_editorial_body_classes' );

add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Use an uncropped source in editorial product cards.
 */
function renata_editorial_loop_product_image() {
	global $product;
	if ( ! $product instanceof WC_Product ) {
		return;
	}

	$image_id = $product->get_image_id();
	if ( $image_id ) {
		echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'renata-product-photo', 'loading' => 'lazy' ) );
	} else {
		echo wc_placeholder_img( 'large', array( 'class' => 'renata-product-photo' ) );
	}
}

function renata_editorial_woocommerce_hooks() {
	remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
	add_action( 'woocommerce_before_shop_loop_item_title', 'renata_editorial_loop_product_image', 10 );
}
add_action( 'wp', 'renata_editorial_woocommerce_hooks' );

// Добавляем колонку в список записей
add_filter('manage_photo_posts_columns', 'add_photo_thumbnail_column');
function add_photo_thumbnail_column($columns) {
    $new_columns = [];
    
    foreach ($columns as $key => $value) {
        // Добавляем колонку с миниатюрой перед колонкой title
        if ($key === 'title') {
            $new_columns['photo_thumbnail'] = 'Миниатюра';
        }
        $new_columns[$key] = $value;
    }
    
    return $new_columns;
}

// Заполняем колонку содержимым
add_action('manage_photo_posts_custom_column', 'show_photo_thumbnail_column', 10, 2);
function show_photo_thumbnail_column($column_name, $post_id) {
    if ($column_name === 'photo_thumbnail') {
        if (has_post_thumbnail($post_id)) {
            echo get_the_post_thumbnail($post_id, [100, 100]);
        } else {
            echo '—';
        }
    }
}