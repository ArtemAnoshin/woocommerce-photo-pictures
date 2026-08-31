<?php
    $about_page = get_page_by_path('about');
    $about_url = $about_page ? get_permalink($about_page->ID) : '#';
?>

<a 
    class="about-link" 
    href="<?php echo esc_url($about_url); ?>"
>
    <?php esc_html_e('Обо мне', 'renata-editorial'); ?>
</a>