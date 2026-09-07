<?php
    $intro = get_field('intro') ?? [];
    $introUpHeading = $intro['up_heading'] ?? '';
    $introHeading = $intro['heading'] ?? '';
    $introDescription = $intro['description'] ?? '';
?>

<?php if ($intro) : ?>
<section class="intro page-shell">
	<div>

        <?php if ($introUpHeading) : ?>
            <p class="eyebrow">
                <?= $introUpHeading; ?>
            </p>
        <?php endif; ?>
        
        <?php if ($introHeading) : ?>
            <h2>
                <?= $introHeading; ?>
            </h2>
        <?php endif; ?>
    </div>

    <?php if ($introDescription) : ?>
        <p class="intro-text">
            <?= $introDescription; ?>
        </p>
    <?php endif; ?>
</section>
<?php endif;