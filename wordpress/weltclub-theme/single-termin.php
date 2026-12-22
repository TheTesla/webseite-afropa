<?php get_header(); ?>
<?php while (have_posts()) : the_post(); $start = weltclub_termin_start(get_the_ID()); ?>
<article><h1><?php the_title(); ?></h1>
<p class="date"><time datetime="<?php echo esc_attr($start->format(DATE_ATOM)); ?>"><?php echo esc_html(wp_date('l, j. F Y', $start->getTimestamp())); if (!get_post_meta(get_the_ID(), 'termin_ganztags', true)) { echo ', ' . esc_html($start->format('H:i')) . ' Uhr'; } ?></time> · Weltclub</p>
<?php the_content(); ?></article>
<?php endwhile; ?>
<?php get_footer(); ?>
