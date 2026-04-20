<?php
/**
 * Theme asset loading.
 *
 * @package contour
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enqueue theme assets.
 *
 * @return void
 */
function contour_enqueue_assets(): void {
    $theme_version = wp_get_theme()->get( 'Version' );

    wp_enqueue_style(
        'contour-main-style',
        get_stylesheet_uri(),
        array(),
        $theme_version
    );

    if ( is_front_page() ) {
        wp_enqueue_style(
            'contour-front-page',
            get_theme_file_uri( '/assets/css/front-page.css' ),
            array( 'contour-main-style' ),
            $theme_version
        );

        wp_enqueue_script(
            'contour-front-page',
            get_theme_file_uri( '/assets/js/front-page.js' ),
            array(),
            $theme_version,
            true
        );
    }
}
add_action( 'wp_enqueue_scripts', 'contour_enqueue_assets' );