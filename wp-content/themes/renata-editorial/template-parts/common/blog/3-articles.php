<?php 
    $articles = $args['articles'];
?>

<?php if ($articles->have_posts()) : ?>
<section class="journal page-shell">
	<div class="section-head">
        <div>
            <p class="eyebrow">
                <?php esc_html_e( 'Последние истории', 'renata-editorial' ); ?>
            </p>
            <h2>
                <?php esc_html_e( 'Из журнала', 'renata-editorial' ); ?>
            </h2>
        </div>
        <a href="<?php echo esc_url( renata_editorial_page_url( 'blog' ) ); ?>" class="arrow-link">
            <?php esc_html_e( 'Все истории', 'renata-editorial' ); ?> <span>↗</span>
        </a>
    </div>

    <div class="article-grid">
		<?php $index = 0; while ( $articles->have_posts() ) : $articles->the_post(); ?>

		<article class="article-card<?php echo 0 === $index ? ' featured' : ''; ?>">
			<a href="<?php the_permalink(); ?>" class="media">
                <?php has_post_thumbnail() ? the_post_thumbnail( 'renata-card' ) : print '<span class="media-placeholder"></span>'; ?>
            </a>
            
			<?php renata_editorial_post_meta(); ?>
            
            <h3>
                <a href="<?php the_permalink(); ?>">
                    <?php the_title(); ?>
                </a>
            </h3>
            
            <p>
                <?php echo esc_html( wp_trim_words( get_the_excerpt(), 24 ) ); ?>
            </p>
		</article>

		<?php ++$index; endwhile; wp_reset_postdata(); ?>
	</div>
</section>
<?php endif;