<?php get_header(); ?>
<div class="site-container content-layout">
  <main>
    <h1 class="section-title">Search results for: <?php echo esc_html(get_search_query()); ?></h1>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="post-card mb-4"><div class="post-card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></div></article>
    <?php endwhile; the_posts_pagination(); else : ?><p>No results found. Try another search.</p><?php endif; ?>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
