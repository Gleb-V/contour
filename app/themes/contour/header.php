<?php
/**
 * Theme header.
 *
 * @package contour
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$site_description = get_bloginfo( 'description', 'display' );

$header_cta_label = get_theme_mod(
    'contour_header_cta_label',
    'Start a project'
);

$header_cta_url = get_theme_mod(
    'contour_header_cta_url',
    '#contact'
);
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="page" class="site">
    <a class="skip-link screen-reader-text" href="#site-content">Skip to content</a>

    <header class="site-header">
        <div class="site-header__shell">
            <div class="site-header__inner">
                <div class="site-branding">
                    <div class="site-branding__identity">
                        <?php if ( has_custom_logo() ) : ?>
                            <div class="site-branding__logo">
                                <?php the_custom_logo(); ?>
                            </div>
                        <?php else : ?>
                            <span class="site-branding__mark" aria-hidden="true"></span>
                        <?php endif; ?>

                        <div class="site-branding__text">
                            <a class="site-title" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
                                <?php bloginfo( 'name' ); ?>
                            </a>

                            <?php if ( ! empty( $site_description ) ) : ?>
                                <p class="site-description">
                                    <?php echo esc_html( $site_description ); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if ( has_nav_menu( 'primary' ) ) : ?>
                    <nav class="site-navigation" aria-label="<?php echo esc_attr__( 'Primary menu', 'contour' ); ?>">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'primary',
                                'container'      => false,
                                'menu_class'     => 'site-menu',
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    </nav>
                <?php endif; ?>

                <div class="site-header__actions">
                    <?php if ( ! empty( $header_cta_label ) ) : ?>
                        <a class="site-header__cta" href="<?php echo esc_url( $header_cta_url ); ?>">
                            <?php echo esc_html( $header_cta_label ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>

    <div id="site-content" class="site-content">