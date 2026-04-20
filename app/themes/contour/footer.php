<?php
/**
 * Theme footer.
 *
 * @package contour
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

$current_year = gmdate( 'Y' );

$footer_title = get_theme_mod(
    'contour_footer_title',
    get_bloginfo( 'name' )
);

$footer_text = get_theme_mod(
    'contour_footer_text',
    'A connected marketing system: strategy, traffic, content, analytics, design, development, and retention.'
);

$footer_email = get_theme_mod(
    'contour_footer_email',
    'hello@example.com'
);

$footer_phone = get_theme_mod(
    'contour_footer_phone',
    '+1 000 000 00 00'
);

$footer_cta_label = get_theme_mod(
    'contour_footer_cta_label',
    'Discuss a project'
);

$footer_cta_url = get_theme_mod(
    'contour_footer_cta_url',
    '#contact'
);
?>
</div><!-- #site-content -->

<footer class="site-footer">
    <div class="site-footer__shell">
        <div class="site-footer__inner">
            <div class="site-footer__top">
                <div class="site-footer__brand">
                    <span class="site-footer__mark" aria-hidden="true"></span>

                    <div class="site-footer__brand-text">
                        <h2 class="site-footer__title">
                            <?php echo esc_html( $footer_title ); ?>
                        </h2>

                        <p class="site-footer__text">
                            <?php echo esc_html( $footer_text ); ?>
                        </p>
                    </div>
                </div>

                <div class="site-footer__contacts">
                    <?php if ( ! empty( $footer_email ) ) : ?>
                        <a class="site-footer__contact-link" href="mailto:<?php echo esc_attr( antispambot( $footer_email ) ); ?>">
                            <?php echo esc_html( antispambot( $footer_email ) ); ?>
                        </a>
                    <?php endif; ?>

                    <?php if ( ! empty( $footer_phone ) ) : ?>
                        <a class="site-footer__contact-link" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', $footer_phone ) ); ?>">
                            <?php echo esc_html( $footer_phone ); ?>
                        </a>
                    <?php endif; ?>
                </div>

                <?php if ( ! empty( $footer_cta_label ) ) : ?>
                    <div class="site-footer__actions">
                        <a class="site-footer__cta" href="<?php echo esc_url( $footer_cta_url ); ?>">
                            <?php echo esc_html( $footer_cta_label ); ?>
                        </a>
                    </div>
                <?php endif; ?>
            </div>

            <div class="site-footer__bottom">
                <p class="site-footer__copyright">
                    © <?php echo esc_html( $current_year ); ?> <?php bloginfo( 'name' ); ?>
                </p>

                <?php if ( has_nav_menu( 'footer' ) ) : ?>
                    <nav class="site-footer__nav" aria-label="<?php echo esc_attr__( 'Footer menu', 'contour' ); ?>">
                        <?php
                        wp_nav_menu(
                            array(
                                'theme_location' => 'footer',
                                'container'      => false,
                                'menu_class'     => 'site-footer__menu',
                                'fallback_cb'    => false,
                            )
                        );
                        ?>
                    </nav>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>
</div><!-- #page -->

<?php wp_footer(); ?>
</body>
</html>