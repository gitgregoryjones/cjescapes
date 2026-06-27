<footer class="site-footer">
    <nav aria-label="<?php esc_attr_e( 'Footer navigation', 'cjescapes' ); ?>">
        <?php wp_nav_menu( array( 'theme_location' => 'footer', 'container' => false, 'fallback_cb' => false ) ); ?>
    </nav>
    <p>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?></p>
</footer>
<?php wp_footer(); ?>
</body>
</html>
