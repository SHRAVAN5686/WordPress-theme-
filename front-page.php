
<?php
/**
 * Homepage Template
 *
 * @package VeerPath_Master
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header();
?>

<main id="primary" class="site-main">

    <section class="hero-section">
        <div class="container hero-content">

            <span class="hero-label">
                <?php esc_html_e( 'Welcome to VeerPath', 'veerpath-master' ); ?>
            </span>

            <h1>
                <?php esc_html_e( 'Your Journey. Your Future.', 'veerpath-master' ); ?>
            </h1>

            <p>
                <?php esc_html_e(
                    'Discover opportunities, knowledge and services in one place.',
                    'veerpath-master'
                ); ?>
            </p>

            <a class="button button-primary"
                href="<?php echo esc_url( get_permalink( get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>">
                <?php esc_html_e( 'Explore Now', 'veerpath-master' ); ?>
            </a>

        </div>
    </section>

    <section class="home-content section-padding">
        <div class="container">

            <div class="section-heading">
                <h2><?php esc_html_e( 'Latest Updates', 'veerpath-master' ); ?></h2>
                <p><?php esc_html_e( 'Explore our latest articles and updates.', 'veerpath-master' ); ?></p>
            </div>

            <?php
            $latest_posts = new WP_Query( array(
                'post_type'           => 'post',
                'post_status'         => 'publish',
                'posts_per_page'      => 6,
                'ignore_sticky_posts' => true,
            ) );
            ?>

            <?php if ( $latest_posts->have_posts() ) : ?>

                <div class="post-grid">

                    <?php while ( $latest_posts->have_posts() ) : $latest_posts->the_post(); ?>

                        <article <?php post_class( 'post-card' ); ?>>

                            <?php if ( has_post_thumbnail() ) : ?>
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail( 'large' ); ?>
                                </a>
                            <?php endif; ?>

                            <div class="post-card-content">
                                <h3>
                                    <a href="<?php the_permalink(); ?>">
                                        <?php the_title(); ?>
                                    </a>
                                </h3>

                                <?php the_excerpt(); ?>
                            </div>

                        </article>

                    <?php endwhile; ?>

                </div>

            <?php else : ?>

                <p><?php esc_html_e( 'Your latest posts will appear here.', 'veerpath-master' ); ?></p>

            <?php endif; ?>

            <?php wp_reset_postdata(); ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
