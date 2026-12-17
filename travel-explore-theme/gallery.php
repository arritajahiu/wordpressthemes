<?php
/*
Template Name: Travel Gallery
*/
get_header(); ?>
<main class="site-container section-block">
  <h1 class="section-title"><?php the_title(); ?></h1>
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?><div class="entry-content mb-4"><?php the_content(); ?></div><?php endwhile; endif; ?>
  <div class="travel-gallery-grid">
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=900&q=85" alt="Paris"></div>
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=900&q=85" alt="Tropical island"></div>
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=900&q=85" alt="Mountains"></div>
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=900&q=85" alt="Coast"></div>
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1519681393784-d120267933ba?auto=format&fit=crop&w=900&q=85" alt="Mountain night"></div>
    <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1470770841072-f978cf4d019e?auto=format&fit=crop&w=900&q=85" alt="Lake"></div>
  </div>
</main>
<?php get_footer(); ?>
