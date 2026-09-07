<?php
    $hero = get_field('hero') ?? [];
    $heroBGImage = $hero['background_image'] ?? '';
    $heroUpHeading = $hero['up_heading'] ?? '';
    $heroHeading = $hero['heading'] ?? '';
    $heroSubHeading = $hero['sub_heading'] ?? '';
    $heroBGImageCaption = $hero['background_image_caption'] ?? '';
?>

<?php if ($hero) : ?>
<section 
    class="hero"
    <?php echo $heroBGImage? ' style="background-image:url(' . esc_url( $heroBGImage ) . ')"' : ''; ?>
>
    <div class="hero-shade"></div>
	<div class="hero-copy">
        <?php if ($heroUpHeading) : ?>
            <p class="eyebrow light">
                <?= $heroUpHeading; ?>
            </p>
        <?php endif; ?>

        <?php if ($heroHeading) : ?>
            <h1>
                <?= $heroHeading; ?>
            </h1>
        <?php endif; ?>
		
        <?php if ($heroSubHeading) : ?>
            <p>
                <?= $heroSubHeading; ?>
            </p>
        <?php endif; ?>
		
		<a 
            href="<?php echo esc_url( renata_editorial_page_url( 'blog' ) ); ?>" 
            class="arrow-link light"
        >
            <?php esc_html_e( 'Читать истории', 'renata-editorial' ); ?> <span>↗</span>
        </a>
	</div>

    <?php if ($heroBGImageCaption) : ?>
	    <div class="hero-index"><?= $heroBGImageCaption; ?></div>
    <?php endif; ?>
</section>
<?php endif;