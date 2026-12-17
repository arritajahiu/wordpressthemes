<footer class="site-footer">
  <div class="site-container">
    <div class="footer-inner">
      <div><strong style="font-size:25px;">✈ Travel</strong><br><small>Explore the World</small></div>
      <nav aria-label="Footer navigation">
        <?php wp_nav_menu(array('theme_location' => 'footer', 'container' => false, 'fallback_cb' => false)); ?>
      </nav>
    </div>
    <div class="copyright">© <?php echo esc_html(wp_date('Y')); ?> Travel Explore. All Rights Reserved.</div>
  </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
