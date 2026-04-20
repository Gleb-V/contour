<?php
/**
 * Fallback template.
 *
 * @package contour
 */

get_header();
?>

    <main class="site-main">
        <div class="container">
            <h1><?php bloginfo('name'); ?></h1>
            <p><?php bloginfo('description'); ?></p>
        </div>
    </main>

<?php get_footer(); ?>