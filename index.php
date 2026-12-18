<?php
/**
 * Main Template
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main container">

    <?php if ( have_posts() ) : ?>

        <div class="post-grid">

            <?php while ( have_posts() ) : the_post(); ?>

                <article <?php post_class( 'post-card' ); ?>>

                    <?php if ( has_post_thumbnail() ) : ?>
                        <a href="<?php the_permalink(); ?>">
                            <?php the_post_thumbnail( 'large' ); ?>
                        </a>
                    <?php endif; ?>

                    <div class="post-card-content">
                        <h2 class="post-title">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_title(); ?>
                            </a>
                        </h2>

                        <div class="post-excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                    </div>

                </article>

            <?php endwhile; ?>

        </div>

        <?php the_posts_pagination(); ?>

    <?php else : ?>

        <p><?php esc_html_e( 'No content found.', 'veerpath-master' ); ?></p>

    <?php endif; ?>

</main>

<?php get_footer(); ?>
