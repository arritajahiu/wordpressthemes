<?php get_header(); ?>
<div class="site-container content-layout">
  <main>
    <h1 class="section-title"><?php bloginfo('name'); ?></h1>
    <div class="row g-4">
      <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <div class="col-md-6">
          <article class="post-card">
            <a href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) { the_post_thumbnail('travel-card'); } ?></a>
            <div class="post-card-body"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><div class="post-meta"><?php echo esc_html(get_the_date()); ?></div><?php the_excerpt(); ?></div>
          </article>
        </div>
      <?php endwhile; the_posts_pagination(); else : ?><p>No posts found. Add your first travel post from the WordPress dashboard.</p><?php endif; ?>
    </div>
  </main>
  <?php get_sidebar(); ?>
</div>
<?php get_footer(); ?>
