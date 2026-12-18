
<?php
/**
 * Search Template
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container content-area">

    <header class="archive-header">
        <h1>
            <?php
            printf(
                esc_html__( 'Search results for: %s', 'veerpath-master' ),
                esc_html( get_search_query() )
            );
            ?>
        </h1>

        <?php get_search_form(); ?>
    </header>

    <?php if ( have_posts() ) : ?>

        <div class="post-grid">

            <?php while ( have_posts() ) : the_post(); ?>

                <article <?php post_class( 'post-card' ); ?>>

                    <div class="post-card-content">
                        <h2>
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <?php the_excerpt(); ?>
                    </div>

                </article>

            <?php endwhile; ?>

        </div>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p><?php esc_html_e( 'Sorry, no results were found.', 'veerpath-master' ); ?></p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
