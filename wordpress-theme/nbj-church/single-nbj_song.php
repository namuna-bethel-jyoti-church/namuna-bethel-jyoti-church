<?php get_header(); ?>
<main>
  <section class="page-header"><div class="container"><span class="eyebrow eyebrow-dark"><?php echo wp_kses_post(get_the_term_list(get_the_ID(),'nbj_song_category','',', ')); ?></span><h1><?php the_title(); ?></h1></div></section>
  <section class="page-content"><div class="container"><article class="content-card">
    <div class="song-meta">
      <?php $scale=get_post_meta(get_the_ID(),'_nbj_scale',true); $time=get_post_meta(get_the_ID(),'_nbj_time_signature',true); ?>
      <?php if ($scale) : ?><span><?php esc_html_e('Scale:','nbj-church'); ?> <?php echo esc_html($scale); ?></span><?php endif; ?>
      <?php if ($time) : ?> · <span><?php esc_html_e('Time:','nbj-church'); ?> <?php echo esc_html($time); ?></span><?php endif; ?>
    </div>
    <div class="song-content"><?php the_content(); ?></div>
  </article></div></section>
</main>
<?php get_footer(); ?>
