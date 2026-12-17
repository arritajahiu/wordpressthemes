<?php
/*
Template Name: About Travel
*/
get_header(); ?>
<main class="site-container section-block">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <h1 class="entry-title"><?php the_title(); ?></h1>
    <div class="entry-content"><?php the_content(); ?></div>
  <?php endwhile; endif; ?>
</main>
<?php get_footer(); ?>
