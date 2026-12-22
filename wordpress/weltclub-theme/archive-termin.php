<?php get_header(); ?>
<h1>Termine</h1>
<h2>Demnächst</h2>
<?php $q = weltclub_termine('kommend');
if ($q->have_posts()) { weltclub_liste($q); }
else { echo '<p>Gerade ist kein neuer Termin eingetragen. Aktuelles steht auf <a href="https://www.instagram.com/afropa_ev_weltclub_dresden/">Instagram</a>.</p>'; } ?>
<h2>Rückblick</h2>
<?php weltclub_liste(weltclub_termine('vorbei', 30)); ?>
<?php get_footer(); ?>
