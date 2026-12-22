<?php
defined('ABSPATH') || exit;

function weltclub_register_termin(): void {
    register_post_type('termin', [
        'labels' => ['name' => 'Termine', 'singular_name' => 'Termin', 'add_new_item' => 'Neuen Termin anlegen', 'edit_item' => 'Termin bearbeiten'],
        'public' => true, 'show_in_rest' => true, 'menu_icon' => 'dashicons-calendar-alt',
        'has_archive' => 'veranstaltungen', 'rewrite' => ['slug' => 'veranstaltungen', 'with_front' => false],
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail'],
    ]);
}
add_action('init', 'weltclub_register_termin');
register_activation_hook(__DIR__ . '/weltclub-kern.php', function () { weltclub_register_termin(); flush_rewrite_rules(); });

function weltclub_termin_start(int $id): DateTimeImmutable {
    $wert = (string) get_post_meta($id, 'termin_start', true);
    $d = DateTimeImmutable::createFromFormat('!Y-m-d\TH:i', $wert, wp_timezone());
    return $d ?: get_post_datetime($id);
}

add_action('add_meta_boxes_termin', function () {
    add_meta_box('termin_zeit', 'Datum und Uhrzeit', function (WP_Post $post) {
        wp_nonce_field('termin_zeit', 'termin_nonce');
        printf('<p><label>Beginn<br><input type="datetime-local" name="termin_start" value="%s" required></label></p><p><label><input type="checkbox" name="termin_ganztags" value="1" %s> ohne Uhrzeit anzeigen</label></p>',
            esc_attr(get_post_meta($post->ID, 'termin_start', true)), checked(get_post_meta($post->ID, 'termin_ganztags', true), '1', false));
    }, null, 'side', 'high');
});
add_action('save_post_termin', function (int $id) {
    if (!isset($_POST['termin_nonce']) || !wp_verify_nonce(sanitize_key($_POST['termin_nonce']), 'termin_zeit') || !current_user_can('edit_post', $id)) {
        return;
    }
    $start = sanitize_text_field(wp_unslash($_POST['termin_start'] ?? ''));
    if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/', $start)) {
        update_post_meta($id, 'termin_start', $start);
    }
    update_post_meta($id, 'termin_ganztags', empty($_POST['termin_ganztags']) ? '' : '1');
});
