<?php
defined('ABSPATH') || exit;

/** Legt fehlende Seiten, Termine und das Menü an. Vorhandenes wird nie überschrieben. */
function weltclub_einrichten(): array {
    $daten = json_decode((string) file_get_contents(__DIR__ . '/inhalte.json'), true);
    $neu = []; $da = [];
    $frisch = !get_option('page_on_front');
    foreach ($daten['seiten'] as $s) {
        $vorhanden = get_page_by_path($s['pfad']);
        if ($vorhanden) { $da[] = $s['pfad']; continue; }
        $eltern = str_contains($s['pfad'], '/') ? get_page_by_path(dirname($s['pfad'])) : null;
        wp_insert_post(wp_slash(['post_type' => 'page', 'post_status' => 'publish', 'post_title' => $s['titel'], 'post_name' => basename($s['pfad']),
            'post_parent' => $eltern->ID ?? 0, 'menu_order' => $s['reihenfolge'], 'post_excerpt' => $s['beschreibung'], 'post_content' => $s['inhalt']]));
        $neu[] = $s['pfad'];
    }
    foreach ($daten['termine'] as $t) {
        if (get_page_by_path($t['slug'], OBJECT, 'termin')) { continue; }
        wp_insert_post(wp_slash(['post_type' => 'termin', 'post_status' => 'publish', 'post_title' => $t['titel'], 'post_name' => $t['slug'],
            'post_excerpt' => $t['beschreibung'], 'post_content' => $t['inhalt'], 'meta_input' => ['termin_start' => $t['start'], 'termin_ganztags' => $t['ganztags']]]));
    }
    // Grundeinstellungen nur auf einer neuen Installation ändern.
    if ($frisch && ($start = get_page_by_path('start'))) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $start->ID);
        update_option('blogname', 'Weltclub Dresden');
        update_option('blogdescription', 'Afropa e.V.');
        update_option('timezone_string', 'Europe/Berlin');
        update_option('default_comment_status', 'closed');
        global $wp_rewrite;
        $wp_rewrite->set_permalink_structure('/%postname%/');
    }
    if (!wp_get_nav_menu_object('Weltclub Hauptmenü')) {
        $menu = wp_create_nav_menu('Weltclub Hauptmenü');
        $ids = [];
        foreach ($daten['menue'] as $i => $m) {
            $seite = get_page_by_path($m['pfad']);
            $ids[$m['id']] = wp_update_nav_menu_item($menu, 0, ['menu-item-title' => $m['titel'], 'menu-item-status' => 'publish', 'menu-item-position' => $i + 1,
                'menu-item-parent-id' => $m['eltern'] ? $ids[$m['eltern']] : 0]
                + ($seite ? ['menu-item-type' => 'post_type', 'menu-item-object' => 'page', 'menu-item-object-id' => $seite->ID]
                          : ['menu-item-type' => 'custom', 'menu-item-url' => home_url($m['pfad'] === 'start' ? '/' : '/' . $m['pfad'] . '/')]));
        }
        $orte = get_theme_mod('nav_menu_locations', []);
        if (empty($orte['haupt'])) { set_theme_mod('nav_menu_locations', ['haupt' => $menu] + $orte); }
    }
    weltclub_register_termin();
    flush_rewrite_rules();
    return ['neu' => $neu, 'uebersprungen' => $da];
}

add_action('admin_menu', function () {
    add_management_page('Weltclub einrichten', 'Weltclub einrichten', 'manage_options', 'weltclub', function () {
        echo '<div class="wrap"><h1>Weltclub einrichten</h1>';
        if (isset($_POST['weltclub_los']) && check_admin_referer('weltclub_einrichten')) {
            $r = weltclub_einrichten();
            echo '<p>Neu angelegt: ' . esc_html(implode(', ', $r['neu']) ?: 'nichts') . '</p><p>Schon vorhanden, unverändert: ' . esc_html(implode(', ', $r['uebersprungen']) ?: 'nichts') . '</p>';
        }
        echo '<p>Legt fehlende Seiten, Termine und das Menü an. Vorhandene Inhalte bleiben unverändert. Vorher eine Sicherung erstellen.</p><form method="post">';
        wp_nonce_field('weltclub_einrichten');
        submit_button('Jetzt einrichten', 'primary', 'weltclub_los');
        echo '</form></div>';
    });
});
