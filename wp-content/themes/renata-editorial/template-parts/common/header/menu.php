<nav 
    class="primary-nav" 
>
    <?php 
        wp_nav_menu(
            [
                'theme_location' => 'primary',
                'container' => false,
                'menu_id' => 'primary-menu', 
                'fallback_cb' => 'renata_editorial_fallback_menu', 
                'depth' => 1
            ]
        );
    ?>
</nav>