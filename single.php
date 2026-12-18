
<?php
/**
 * Single Post Template
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container content-area">

    <?php while ( have_posts() ) : the_post(); ?>

        <article <?php post_class( 'single-article' ); ?>>

            <header class="entry-header">
                <div class="entry-meta">
                    <?php echo esc_html( get_the_date() ); ?>
                </div>

                <h1><?php the_title(); ?></h1>
            </header>

            <?php if ( has_post_thumbnail() ) : ?>
                <div class="featured-image">
                    <?php the_post_thumbnail( 'large' ); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php the_content(); ?>
                <?php wp_link_pages(); ?>
            </div>

            <footer class="entry-footer">
                <?php the_category( ', ' ); ?>
                <?php the_tags( '<div class="post-tags">', ', ', '</div>' ); ?>
            </footer>

        </article>

        <?php
        if ( comments_open() || get_comments_number() ) {
            comments_template();
        }
        ?>

    <?php endwhile; ?>

</main>

<?php get_footer(); ?>
