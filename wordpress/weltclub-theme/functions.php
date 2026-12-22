<?php
defined('ABSPATH') || exit;

add_action('after_setup_theme', function () {
    add_theme_support('title-tag');
    add_theme_support('custom-logo');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['style', 'script']);
    register_nav_menus(['haupt' => 'Hauptmenü']);
});

// CSS inline statt Block-Stylesheets: kein blockierender Abruf.
add_action('wp_enqueue_scripts', function () {
    foreach (['wp-block-library', 'wp-block-library-theme', 'global-styles', 'classic-theme-styles'] as $handle) {
        wp_dequeue_style($handle);
    }
}, 100);
add_action('wp_head', function () {
    echo '<style>' . file_get_contents(get_template_directory() . '/style.css') . "</style>\n";
    echo '<link rel="icon" href="' . esc_url(get_template_directory_uri() . '/favicon.svg') . '" type="image/svg+xml">' . "\n";
}, 20);

function weltclub_termin_karte(): void {
    $start = weltclub_termin_start(get_the_ID());
    ?>
    <li class="row<?php echo has_post_thumbnail() ? ' has-img' : ''; ?>"><?php the_post_thumbnail('large', ['loading' => 'lazy']); ?>
    <div><p class="date"><time datetime="<?php echo esc_attr($start->format('Y-m-d')); ?>"><?php echo esc_html(wp_date('j. F Y', $start->getTimestamp())); ?></time></p>
    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><p><?php echo esc_html(get_the_excerpt()); ?></p></div></li>
    <?php
}

/** @param string $wann 'kommend' oder 'vorbei' */
function weltclub_termine(string $wann, int $anzahl = -1): WP_Query {
    $kommend = $wann === 'kommend';
    return new WP_Query([
        'post_type' => 'termin', 'posts_per_page' => $anzahl, 'no_found_rows' => true,
        'meta_key' => 'termin_start', 'orderby' => 'meta_value', 'order' => $kommend ? 'ASC' : 'DESC',
        'meta_query' => [['key' => 'termin_start', 'value' => current_datetime()->modify('-1 day')->format('Y-m-d\TH:i'), 'compare' => $kommend ? '>=' : '<']],
    ]);
}

function weltclub_liste(WP_Query $q): void {
    echo '<ul class="rows">';
    while ($q->have_posts()) { $q->the_post(); weltclub_termin_karte(); }
    echo '</ul>';
    wp_reset_postdata();
}
