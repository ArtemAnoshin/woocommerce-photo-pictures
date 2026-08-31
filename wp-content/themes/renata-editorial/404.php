<?php get_header(); ?>
<section class="not-found page-shell"><p class="eyebrow">404</p><h1><?php esc_html_e( 'Эта дорога закончилась', 'renata-editorial' ); ?></h1><p><?php esc_html_e( 'Страница не найдена, но путешествие можно продолжить с главной.', 'renata-editorial' ); ?></p><a class="button-link" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'На главную', 'renata-editorial' ); ?></a></section>
<?php get_footer(); ?>

