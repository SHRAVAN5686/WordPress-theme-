<?php
/**
 * 404 Template
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container error-page">

    <div class="error-content">

        <span class="error-code">404</span>

        <h1>
            <?php esc_html_e( 'Page Not Found', 'veerpath-master' ); ?>
        </h1>

        <p>
            <?php esc_html_e(
                'The page you are looking for may have been moved or deleted.',
                'veerpath-master'
            ); ?>
        </p>

        <a class="button button-primary"
            href="<?php echo esc_url( home_url( '/' ) ); ?>">
            <?php esc_html_e( 'Go to Homepage', 'veerpath-master' ); ?>
        </a>

        <?php get_search_form(); ?>

    </div>

</main>

<?php get_footer(); ?>
