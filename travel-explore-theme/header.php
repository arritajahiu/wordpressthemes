<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div class="top-bar"><div class="site-container">Travel • Discover • Experience the World</div></div>
<header class="site-header">
  <div class="site-container header-inner">
    <div class="site-branding">
      <?php if (has_custom_logo()) { the_custom_logo(); } else { ?>
        <a href="<?php echo esc_url(home_url('/')); ?>">✈ Travel</a>
        <span class="site-tagline">Explore the World</span>
      <?php } ?>
    </div>
    <nav class="main-navigation" aria-label="Main navigation">
      <?php wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'fallback_cb' => 'travel_explore_menu_fallback')); ?>
    </nav>
  </div>
</header>
