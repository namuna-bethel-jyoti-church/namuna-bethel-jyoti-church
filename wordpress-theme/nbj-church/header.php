<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>">
      <?php if (has_custom_logo()) { the_custom_logo(); } ?>
      <span><span class="brand-name"><?php bloginfo('name'); ?></span><span class="brand-tagline"><?php bloginfo('description'); ?></span></span>
    </a>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-menu"><?php esc_html_e('Menu','nbj-church'); ?></button>
    <nav class="main-navigation" aria-label="<?php esc_attr_e('Primary navigation','nbj-church'); ?>" id="primary-menu">
      <?php wp_nav_menu(array('theme_location'=>'primary','container'=>false,'fallback_cb'=>'wp_page_menu')); ?>
    </nav>
  </div>
</header>
