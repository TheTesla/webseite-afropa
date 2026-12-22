<?php get_header(); ?>
<div class="brand"><?php if (has_custom_logo()) { the_custom_logo(); } else { echo '<p class="name">Afropa e.V.</p>'; } ?>
<p>Verein für afrikanisch-europäische Verständigung<br>– Weltclub Café – Königsbrücker Str. 13, 01099 Dresden</p></div>
<h1>Aktuelles</h1>
<?php if (post_type_exists('termin')) : ?>
<h2 class="center">Jüngste Veranstaltungen</h2>
<?php $q = weltclub_termine('kommend', 5); weltclub_liste($q->have_posts() ? $q : weltclub_termine('vorbei', 5)); ?>
<?php endif; ?>
<article><?php while (have_posts()) : the_post(); the_content(); endwhile; ?></article>
<?php get_footer(); ?>
