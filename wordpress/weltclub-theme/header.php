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
<header><div class="w">
<a class="logo" href="<?php echo esc_url(home_url('/')); ?>">Weltclub<span>.</span>Dresden</a>
<nav aria-label="Hauptmenü"><?php wp_nav_menu(['theme_location' => 'haupt', 'container' => false, 'depth' => 1, 'fallback_cb' => false]); ?></nav>
</div></header>
<main id="inhalt" class="w">
