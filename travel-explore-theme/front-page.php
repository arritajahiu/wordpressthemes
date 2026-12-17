<?php get_header(); ?>
<section class="travel-slider" aria-label="Travel featured slider">
  <div class="slide active" style="background-image:linear-gradient(90deg,rgba(9,35,60,.65),rgba(9,35,60,.08)),url('https://images.unsplash.com/photo-1533105079780-92b9be482077?auto=format&fit=crop&w=1800&q=85')">
    <div class="slide-content"><span>Discover</span><h1>Explore the World</h1><p>Travel. Discover. Experience.</p><a class="travel-button" href="<?php echo esc_url(home_url('/gallery/')); ?>">Explore Destinations →</a></div>
  </div>
  <div class="slide" style="background-image:linear-gradient(90deg,rgba(9,35,60,.65),rgba(9,35,60,.08)),url('https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=1800&q=85')">
    <div class="slide-content"><span>Adventure</span><h1>Find Your Next Adventure</h1><p>Make every journey unforgettable.</p><a class="travel-button" href="<?php echo esc_url(home_url('/')); ?>">Read More →</a></div>
  </div>
  <button class="slider-arrow slider-prev" type="button" aria-label="Previous slide">‹</button>
  <button class="slider-arrow slider-next" type="button" aria-label="Next slide">›</button>
</section>

<main class="site-container section-block">
  <h2 class="section-title">Popular Destinations</h2>
  <div class="row g-4">
    <?php
    $travel_query = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 3));
    if ($travel_query->have_posts()) :
      while ($travel_query->have_posts()) : $travel_query->the_post(); ?>
        <div class="col-md-4">
          <article class="post-card">
            <a href="<?php the_permalink(); ?>">
              <?php if (has_post_thumbnail()) { the_post_thumbnail('travel-card'); } else { ?>
                <img src="https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=80" alt="Travel destination">
              <?php } ?>
            </a>
            <div class="post-card-body"><h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3><div class="post-meta"><?php echo esc_html(get_the_date()); ?></div><p><?php echo esc_html(wp_trim_words(get_the_excerpt(), 18)); ?></p></div>
          </article>
        </div>
      <?php endwhile; wp_reset_postdata();
    else : ?>
      <div class="col-12"><p>Add a few posts in WordPress (Posts → Add New) to show destinations here.</p></div>
    <?php endif; ?>
  </div>
</main>

<section class="section-block" style="background:#f0f6fc;">
  <div class="site-container">
    <h2 class="section-title">Travel Gallery</h2>
    <div class="travel-gallery-grid">
      <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1502602898657-3e91760cbb34?auto=format&fit=crop&w=700&q=80" alt="Paris"></div>
      <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1518548419970-58e3b4079ab2?auto=format&fit=crop&w=700&q=80" alt="Bali"></div>
      <div class="gallery-tile"><img src="https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=700&q=80" alt="Mountains"></div>
    </div>
    <p class="mt-4"><a class="travel-button" href="<?php echo esc_url(home_url('/gallery/')); ?>">View Gallery →</a></p>
  </div>
</section>
<?php get_footer(); ?>
