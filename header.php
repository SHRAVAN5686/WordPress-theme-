<?php
/**
 * Theme Header
 *
 * @package VeerPath_Master
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#primary">
    <?php esc_html_e( 'Skip to content', 'veerpath-master' ); ?>
</a>

<header class="site-header">
    <div class="container header-inner">

        <div class="site-branding">
            <?php if ( has_custom_logo() ) : ?>
                <?php the_custom_logo(); ?>
            <?php else : ?>
                <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                    <?php bloginfo( 'name' ); ?>
                </a>
            <?php endif; ?>
        </div>

        <button class="menu-toggle"
            aria-controls="primary-navigation"
            aria-expanded="false">
            <span class="menu-toggle-label">
                <?php esc_html_e( 'Menu', 'veerpath-master' ); ?>
            </span>
            <span aria-hidden="true">&#9776;</span>
        </button>

        <nav id="primary-navigation" class="primary-navigation"
            aria-label="<?php esc_attr_e( 'Primary navigation', 'veerpath-master' ); ?>">

            <?php
            wp_nav_menu( array(
                'theme_location' => 'primary',
                'container'      => false,
                'fallback_cb'    => false,
                'menu_class'     => 'primary-menu',
            ) );
            ?>

        </nav>

    </div>
</header>
