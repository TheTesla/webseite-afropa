<?php get_header(); ?>
<?php while (have_posts()) : the_post(); ?>
<article><h1><?php the_title(); ?></h1><?php the_content(); ?></article>
<?php
$kinder = get_pages(['parent' => get_the_ID(), 'sort_column' => 'menu_order']);
if ($kinder) : ?>
<ul class="grid"><?php foreach ($kinder as $k) : ?><li class="card"><h2><a href="<?php echo esc_url(get_permalink($k)); ?>"><?php echo esc_html($k->post_title); ?></a></h2><p><?php echo esc_html($k->post_excerpt); ?></p></li><?php endforeach; ?></ul>
<?php endif; endwhile; ?>
<?php get_footer(); ?>
