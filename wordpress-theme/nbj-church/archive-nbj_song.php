<?php get_header(); ?>
<main>
  <section class="page-header"><div class="container"><span class="eyebrow eyebrow-dark"><?php esc_html_e('Church music library','nbj-church'); ?></span><h1><?php esc_html_e('Hymns & Worship Songs','nbj-church'); ?></h1><p><?php esc_html_e('Praise Songs · Worship Songs · Hymns · Chorus','nbj-church'); ?></p></div></section>
  <section class="page-content"><div class="container">
    <div class="song-toolbar">
      <form class="song-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>"><label class="screen-reader-text" for="song-search"><?php esc_html_e('Search songs','nbj-church'); ?></label><input id="song-search" type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="<?php esc_attr_e('Search song titles and lyrics…','nbj-church'); ?>"><input type="hidden" name="post_type" value="nbj_song"></form>
    </div>
    <div class="song-list">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article class="song-card"><div class="song-meta"><?php echo wp_kses_post(get_the_term_list(get_the_ID(),'nbj_song_category','',', ')); ?></div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html(wp_trim_words(get_the_excerpt() ?: wp_strip_all_tags(get_the_content()),24)); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Open song →','nbj-church'); ?></a></article>
    <?php endwhile; else : ?><p><?php esc_html_e('Songs will appear here after the church content is migrated.','nbj-church'); ?></p><?php endif; ?>
    </div>
    <div class="pagination"><?php the_posts_pagination(); ?></div>
  </div></section>
</main>
<?php get_footer(); ?>
