</main>
<footer class="site-footer">
	<div class="footer-intro"><span class="footer-mark">R</span><p><?php esc_html_e( 'Истории о местах, людях', 'renata-editorial' ); ?><br><?php esc_html_e( 'и свете между ними.', 'renata-editorial' ); ?></p></div>
	<nav class="footer-links" aria-label="<?php esc_attr_e( 'Навигация в подвале', 'renata-editorial' ); ?>">
		<?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => 'renata_editorial_fallback_menu', 'depth' => 1 ) ); ?>
	</nav>
	<p class="copyright">© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ?: 'Рената' ); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>

