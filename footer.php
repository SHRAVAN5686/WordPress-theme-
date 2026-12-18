
<?php
/**
 * Theme Footer
 *
 * @package VeerPath_Master
 */
?>

<footer class="site-footer">

    <div class="container footer-inner">

        <div class="footer-brand">
            <h2><?php bloginfo( 'name' ); ?></h2>

            <p>
                <?php
                echo esc_html(
                    get_bloginfo( 'description' )
                );
                ?>
            </p>
        </div>

        <nav class="footer-navigation"
            aria-label="<?php esc_attr_e( 'Footer navigation', 'veerpath-master' ); ?>">

            <?php
            wp_nav_menu( array(
                'theme_location' => 'footer',
                'container'      => false,
                'fallback_cb'    => false,
                'menu_class'     => 'footer-menu',
            ) );
            ?>

        </nav>

        <div class="footer-copyright">
            <p>
                &copy; <?php echo esc_html( gmdate( 'Y' ) ); ?>
                <?php bloginfo( 'name' ); ?>.
                <?php esc_html_e( 'All rights reserved.', 'veerpath-master' ); ?>
            </p>
        </div>

    </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
