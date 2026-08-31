<?php
    $is_home   = is_front_page();
    $logo_id   = get_theme_mod('custom_logo');
    $logo_url  = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : '';
    $site_name = esc_html(get_bloginfo('name') ?: 'Рената');
    $tag       = $is_home ? 'div' : 'a';
    $attrs     = $is_home ? '' : 'href="' . esc_url(home_url('/')) . '" rel="home"';
?>

<<?php echo $tag; ?> class="brand" <?php echo $attrs; ?>>
    <?php if ($logo_url) : ?>
        <img 
            src="<?php echo esc_url($logo_url); ?>" 
            alt="<?php echo $site_name; ?>"
            class="brand-logo"
            width="37"
            height="37"
        >
    <?php else : ?>
        <span class="brand-letter">R</span>
        <strong class="brand-name"><?php echo $site_name; ?></strong>
    <?php endif; ?>
</<?php echo $tag; ?>>