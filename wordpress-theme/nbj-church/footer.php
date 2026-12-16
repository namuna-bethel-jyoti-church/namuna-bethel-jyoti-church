<footer class="site-footer">
  <div class="container">
    <div class="footer-inner">
      <div><div class="footer-title"><?php bloginfo('name'); ?></div><p><?php bloginfo('description'); ?></p></div>
      <div><?php esc_html_e('Worship · Grow · Serve','nbj-church'); ?></div>
    </div>
    <div class="footer-bottom"><?php echo esc_html(date_i18n('Y')); ?> · <?php bloginfo('name'); ?>. <?php esc_html_e('All rights reserved.','nbj-church'); ?></div>
  </div>
</footer>
<?php wp_footer(); ?>
</body></html>
