<?php get_header(); ?>
<div class="site-container content-layout">
  <main><?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article><h1 class="entry-title"><?php the_title(); ?></h1><div class="post-meta mb-3"><?php echo esc_html(get_the_date()); ?></div><?php if (has_post_thumbnail()) { the_post_thumbnail('large', array('class' => 'img-fluid rounded mb-4')); } ?><div class="entry-content"><?php the_content(); ?></div></article>
  <?php endwhile; endif; ?></main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
