<?php
defined('ABSPATH') || exit;

// Keine Abrufe bei Dritten, keine Kommentare, weniger Angriffsfläche.
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_enqueue_scripts', 'wp_enqueue_emoji_styles');
remove_action('wp_head', 'wp_oembed_add_discovery_links');
remove_action('wp_head', 'wp_generator');
remove_action('wp_head', 'rsd_link');
add_filter('emoji_svg_url', '__return_false');
add_filter('embed_oembed_discover', '__return_false');
add_filter('pre_option_show_avatars', '__return_zero');
add_filter('comments_open', '__return_false', 20);
add_filter('pings_open', '__return_false', 20);
add_filter('xmlrpc_enabled', '__return_false');

// Benutzernamen nicht öffentlich preisgeben.
add_filter('rest_endpoints', function (array $e): array {
    if (!is_user_logged_in()) { unset($e['/wp/v2/users'], $e['/wp/v2/users/(?P<id>[\d]+)']); }
    return $e;
});
add_filter('wp_sitemaps_add_provider', fn ($p, $name) => $name === 'users' ? false : $p, 10, 2);
add_action('template_redirect', function () {
    if (is_author()) { wp_safe_redirect(home_url('/'), 301); exit; }
}, 0);

add_action('send_headers', function () {
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
});
