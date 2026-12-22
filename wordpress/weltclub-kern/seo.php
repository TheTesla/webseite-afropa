<?php
defined('ABSPATH') || exit;

add_action('init', function () { add_post_type_support('page', 'excerpt'); });

function weltclub_beschreibung(): string {
    $text = is_singular() ? (string) get_post_field('post_excerpt', get_queried_object_id()) : '';
    return $text !== '' ? $text : 'Interkulturelles Zentrum in der Dresdner Neustadt: Café, Veranstaltungen, Migrationsberatung und Projekte von Afropa e.V.';
}

add_action('wp_head', function () {
    if (is_404()) { return; }
    echo '<meta name="description" content="' . esc_attr(weltclub_beschreibung()) . '">' . "\n";
    $adresse = ['@type' => 'PostalAddress', 'streetAddress' => 'Königsbrücker Straße 13', 'postalCode' => '01099', 'addressLocality' => 'Dresden', 'addressCountry' => 'DE'];
    $graph = [];
    if (is_front_page()) {
        $graph[] = ['@type' => 'NGO', 'name' => 'Afropa e.V.', 'url' => home_url('/'), 'email' => 'verein@afropa.org', 'telephone' => '+4935127808752', 'address' => $adresse];
    }
    if (is_front_page() || is_page('weltclub')) {
        $graph[] = ['@type' => 'CafeOrCoffeeShop', 'name' => 'Weltclub Café', 'url' => home_url('/weltclub/'), 'address' => $adresse,
            'openingHoursSpecification' => ['@type' => 'OpeningHoursSpecification', 'dayOfWeek' => ['Friday', 'Saturday'], 'opens' => '17:00', 'closes' => '23:00']];
    }
    if (is_singular('termin')) {
        $graph[] = ['@type' => 'Event', 'name' => get_the_title(), 'startDate' => weltclub_termin_start(get_queried_object_id())->format(DATE_ATOM),
            'location' => ['@type' => 'Place', 'name' => 'Weltclub Dresden', 'address' => $adresse], 'url' => get_permalink()];
    }
    if ($graph) {
        echo '<script type="application/ld+json">' . wp_json_encode(['@context' => 'https://schema.org', '@graph' => $graph], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) . "</script>\n";
    }
}, 5);

// Alte Adressen dauerhaft weiterleiten (greift nur, wenn sonst ein 404 käme).
add_action('template_redirect', function () {
    if (!is_404()) { return; }
    $neu = ['uber-uns' => 'ueber-uns/', 'cafe' => 'weltclub/', 'events' => 'veranstaltungen/', 'ausstellungen' => 'projekte/ausstellungen-und-konzerte/',
        'wasserprojekte-in-uganda' => 'projekte/wasser-fuer-uganda/', 'solidarity-womens-club' => 'projekte/solidarity-womens-club/',
        'weltclub-kids' => 'projekte/kigra/', 'abgeschlossene-projekte' => 'projekte/abgeschlossene-projekte/'];
    $pfad = trim((string) wp_parse_url(esc_url_raw(wp_unslash($_SERVER['REQUEST_URI'] ?? '')), PHP_URL_PATH), '/');
    $slug = basename(preg_replace('#^index\.php/?#', '', $pfad));
    if (isset($neu[$slug])) { wp_safe_redirect(home_url('/' . $neu[$slug]), 301); exit; }
}, 1);
