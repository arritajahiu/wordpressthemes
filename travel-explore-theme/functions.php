<?php
if (!defined('ABSPATH')) { exit; }

function travel_explore_setup() {
    load_theme_textdomain('travel-explore', get_template_directory() . '/languages');
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo', array('height' => 80, 'width' => 240, 'flex-height' => true, 'flex-width' => true));
    add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));
    register_nav_menus(array(
        'primary' => __('Main Menu', 'travel-explore'),
        'footer' => __('Footer Menu', 'travel-explore')
    ));
    add_image_size('travel-card', 700, 450, true);
}
add_action('after_setup_theme', 'travel_explore_setup');

function travel_explore_assets() {
    wp_enqueue_style('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css', array(), '5.3.3');
    wp_enqueue_style('travel-explore-style', get_stylesheet_uri(), array('bootstrap'), '1.0');
    wp_enqueue_script('bootstrap', 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js', array(), '5.3.3', true);
    wp_enqueue_script('travel-explore-slider', get_template_directory_uri() . '/js/slider.js', array(), '1.0', true);
}
add_action('wp_enqueue_scripts', 'travel_explore_assets');

function travel_explore_widgets_init() {
    register_sidebar(array(
        'name' => __('Main Sidebar', 'travel-explore'),
        'id' => 'main-sidebar',
        'description' => __('Widgets shown beside posts and pages.', 'travel-explore'),
        'before_widget' => '<section class="widget">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>'
    ));
    register_sidebar(array(
        'name' => __('Recent Posts Sidebar', 'travel-explore'),
        'id' => 'recent-posts-sidebar',
        'description' => __('A sidebar area for recent travel posts.', 'travel-explore'),
        'before_widget' => '<section class="widget">',
        'after_widget' => '</section>',
        'before_title' => '<h3 class="widget-title">',
        'after_title' => '</h3>'
    ));
}
add_action('widgets_init', 'travel_explore_widgets_init');

function travel_explore_menu_fallback() {
    echo '<ul><li><a href="' . esc_url(home_url('/')) . '">Home</a></li><li><a href="' . esc_url(home_url('/gallery/')) . '">Gallery</a></li><li><a href="' . esc_url(home_url('/about/')) . '">About</a></li></ul>';
}
