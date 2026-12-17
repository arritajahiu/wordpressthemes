<aside class="sidebar">
  <?php if (is_active_sidebar('main-sidebar')) : dynamic_sidebar('main-sidebar'); else : ?>
    <section class="widget"><h3 class="widget-title">Search Destinations</h3><div class="widget-content"><?php get_search_form(); ?></div></section>
    <section class="widget"><h3 class="widget-title">Recent Posts</h3><div class="widget-content"><ul><?php
      $recent = wp_get_recent_posts(array('numberposts' => 5, 'post_status' => 'publish'));
      foreach ($recent as $item) { echo '<li><a href="' . esc_url(get_permalink($item['ID'])) . '">' . esc_html($item['post_title']) . '</a></li>'; }
    ?></ul></div></section>
    <section class="widget"><h3 class="widget-title">Travel Categories</h3><div class="widget-content"><?php wp_list_categories(array('title_li' => '')); ?></div></section>
  <?php endif; ?>
</aside>
