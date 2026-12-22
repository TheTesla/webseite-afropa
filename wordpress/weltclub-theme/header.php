<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width,initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip" href="#inhalt">Zum Inhalt springen</a>
<header><nav aria-label="Hauptmenü"><?php wp_nav_menu(['theme_location' => 'haupt', 'container' => false, 'depth' => 2, 'fallback_cb' => false]); ?></nav></header>
<main id="inhalt" class="w">
