<?php 
    $photos = $args['photos'];
?>

<?php if ($photos->have_posts()) : ?>
<section class="gallery-preview">
	<div class="page-shell section-head inverse">
        <div>
            <p class="eyebrow light">
                <?php esc_html_e( 'Избранные кадры', 'renata-editorial' ); ?>
            </p>
            
            <h2>
                <?php esc_html_e( 'Галерея', 'renata-editorial' ); ?>
            </h2>
        </div>
        
        <a href="<?php echo esc_url( renata_editorial_page_url( 'gallery', 'page-gallery.php' ) ); ?>" class="arrow-link light">
            <?php esc_html_e( 'Смотреть все', 'renata-editorial' ); ?> <span>↗</span>
        </a>
    
    </div>
	
    <div class="photo-strip">
		<?php $index = 1; while ( $photos->have_posts() ) : $photos->the_post(); $tags = get_the_terms( get_the_ID(), 'photo_tag' ); ?>
		    <figure class="strip-<?php echo esc_attr( $index ); ?>">
                <?php the_post_thumbnail( 'renata-gallery' ); ?>
                <figcaption>
                    <span><?php the_title(); ?></span>
                    <small><?php echo esc_html( $tags && ! is_wp_error( $tags ) ? $tags[0]->name : '' ); ?></small>
                </figcaption>
            </figure>
		<?php ++$index; endwhile; wp_reset_postdata(); ?>
	</div>
</section>
<?php endif;