<?php
/**
 * Front page contour section.
 *
 * @package contour
 */

$hero_eyebrow = get_theme_mod(
    'contour_home_eyebrow',
    'System of specialists in one contour'
);

$hero_title_first_line = get_theme_mod(
    'contour_home_title_first_line',
    'Marketing'
);

$hero_title_second_line = get_theme_mod(
    'contour_home_title_second_line',
    'Contour'
);

$hero_subtitle = get_theme_mod(
    'contour_home_subtitle',
    'An agency where marketing works as a connected system. Hover over the contour points to see which roles drive brand growth, traffic, and sales.'
);

$center_title_first_line = get_theme_mod(
    'contour_home_center_title_first_line',
    'Marketing'
);

$center_title_second_line = get_theme_mod(
    'contour_home_center_title_second_line',
    'Contour'
);

$center_description = get_theme_mod(
    'contour_home_center_description',
    'A full cycle of marketing solutions: strategy, traffic, content, analytics, design, development, and retention.'
);

$cta_label = get_theme_mod(
    'contour_home_cta_label',
    'Send request'
);

$cta_url = get_theme_mod(
    'contour_home_cta_url',
    '#contact'
);

$legend_text = get_theme_mod(
    'contour_home_legend_text',
    'On desktop, specialist descriptions open on hover. On touch devices, a card opens on tap.'
);

$specialists = array(
    array(
        'title'       => 'SEO Specialist',
        'description' => 'Responsible for search visibility, technical optimization, and stable organic traffic growth.',
        'node_style'  => '--x:50%; --y:15%; --node-color:#8ecbff;',
        'label_style' => '--x:50%; --y:15%; --lx:0px; --ly:-30px; --tx:-50%; --ty:-100%; --arrow-left:calc(50% - 7px); --arrow-bottom:-7px;',
    ),
    array(
        'title'       => 'Content Strategist',
        'description' => 'Builds the editorial system, content funnels, and messaging that strengthen trust in the brand.',
        'node_style'  => '--x:73.13%; --y:21.2%; --node-color:#b9d9ff;',
        'label_style' => '--x:73.13%; --y:21.2%; --lx:38px; --ly:-10px; --tx:0; --ty:-100%; --arrow-left:18px; --arrow-bottom:-7px;',
    ),
    array(
        'title'       => 'Paid Traffic Manager',
        'description' => 'Launches and scales paid traffic while controlling lead cost, segmentation, and campaign hypotheses.',
        'node_style'  => '--x:84.64%; --y:50%; --node-color:#7ed0ff;',
        'label_style' => '--x:84.64%; --y:50%; --lx:30px; --ly:0px; --tx:0; --ty:-50%; --arrow-left:18px; --arrow-top:calc(50% - 7px);',
    ),
    array(
        'title'       => 'Developer',
        'description' => 'Builds fast landing pages, integrations, and interfaces that convert traffic into leads and sales.',
        'node_style'  => '--x:73.13%; --y:78.8%; --node-color:#a8dcff;',
        'label_style' => '--x:73.13%; --y:78.8%; --lx:34px; --ly:12px; --tx:0; --ty:0; --arrow-left:18px; --arrow-top:-7px;',
    ),
    array(
        'title'       => 'CRM Marketer',
        'description' => 'Designs retention, segmentation, and customer return flows through automation and lifecycle communication.',
        'node_style'  => '--x:50%; --y:85%; --node-color:#ffd879;',
        'label_style' => '--x:50%; --y:85%; --lx:0px; --ly:36px; --tx:-50%; --ty:0; --arrow-left:calc(50% - 7px); --arrow-top:-7px;',
    ),
    array(
        'title'       => 'UX/UI Designer',
        'description' => 'Designs structure and visual language so the user journey is clear, intuitive, and conversion-oriented.',
        'node_style'  => '--x:26.87%; --y:78.8%; --node-color:#ffdb8e;',
        'label_style' => '--x:26.87%; --y:78.8%; --lx:-34px; --ly:12px; --tx:-100%; --ty:0; --arrow-left:auto; --arrow-top:-7px;',
    ),
    array(
        'title'       => 'Web Analyst',
        'description' => 'Collects data, configures events, and supports decisions based on the real efficiency of each channel.',
        'node_style'  => '--x:15.36%; --y:50%; --node-color:#ffd98a;',
        'label_style' => '--x:15.36%; --y:50%; --lx:-30px; --ly:0px; --tx:-100%; --ty:-50%; --arrow-left:auto; --arrow-top:calc(50% - 7px);',
    ),
    array(
        'title'       => 'Brand Strategist',
        'description' => 'Defines positioning, competitive framing, and core messaging so the whole marketing system stays coherent.',
        'node_style'  => '--x:26.87%; --y:21.2%; --node-color:#ffc88c;',
        'label_style' => '--x:26.87%; --y:21.2%; --lx:-36px; --ly:-8px; --tx:-100%; --ty:-100%; --arrow-left:auto; --arrow-bottom:-7px;',
    ),
);
?>

<main class="page">
    <section class="hero">
        <span class="eyebrow"><?php echo esc_html( $hero_eyebrow ); ?></span>

        <h1>
            <?php echo esc_html( $hero_title_first_line ); ?><br />
            <?php echo esc_html( $hero_title_second_line ); ?>
        </h1>

        <p class="subtitle"><?php echo esc_html( $hero_subtitle ); ?></p>
    </section>

    <section class="stage" aria-label="Specialists contour">
        <svg class="rings" viewBox="0 0 1000 1000" aria-hidden="true">
            <circle class="ring-glow" cx="500" cy="500" r="336" fill="none" stroke="#9ed3ff" stroke-width="20"></circle>
            <circle cx="500" cy="500" r="336" fill="none" stroke="#89bbe8" stroke-width="3"></circle>
            <circle cx="500" cy="500" r="318" fill="none" stroke="#bfd8f2" stroke-width="1.8" stroke-dasharray="4 10"></circle>
            <circle cx="500" cy="500" r="364" fill="none" stroke="#d9e9f8" stroke-width="1.2"></circle>
            <circle cx="500" cy="500" r="408" fill="none" stroke="#edf4fb" stroke-width="1"></circle>
        </svg>

        <div class="center-card">
            <h2>
                <?php echo esc_html( $center_title_first_line ); ?><br />
                <?php echo esc_html( $center_title_second_line ); ?>
            </h2>

            <p><?php echo esc_html( $center_description ); ?></p>

            <a class="cta" href="<?php echo esc_url( $cta_url ); ?>">
                <?php echo esc_html( $cta_label ); ?>
            </a>
        </div>

        <?php foreach ( $specialists as $specialist ) : ?>
            <button
                class="node"
                type="button"
                style="<?php echo esc_attr( $specialist['node_style'] ); ?>"
                aria-label="<?php echo esc_attr( $specialist['title'] ); ?>"
            ></button>

            <div
                class="label"
                style="<?php echo esc_attr( $specialist['label_style'] ); ?>"
            >
                <h3><?php echo esc_html( $specialist['title'] ); ?></h3>
                <p><?php echo esc_html( $specialist['description'] ); ?></p>
            </div>
        <?php endforeach; ?>
    </section>

    <div class="legend">
        <?php echo esc_html( $legend_text ); ?>
    </div>
</main>