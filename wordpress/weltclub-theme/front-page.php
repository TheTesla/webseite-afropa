<?php get_header(); ?>
<h1>Ein Haus für alle in der Dresdner Neustadt</h1>
<?php while (have_posts()) : the_post(); the_content(); endwhile; ?>
<?php if (post_type_exists('termin')) : ?>
<h2>Aktuelles im Weltclub</h2>
<?php $q = weltclub_termine('kommend', 3); weltclub_liste($q->have_posts() ? $q : weltclub_termine('vorbei', 3)); ?>
<?php endif; ?>
<?php get_footer(); ?>
