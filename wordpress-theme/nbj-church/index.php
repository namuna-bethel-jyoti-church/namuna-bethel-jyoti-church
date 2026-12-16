<?php get_header(); ?>
<main><section class="page-header"><div class="container"><h1><?php echo is_home() ? esc_html__('Church Updates','nbj-church') : esc_html(get_the_archive_title()); ?></h1></div></section><section class="page-content"><div class="container"><div class="card-grid">
<?php if (have_posts()) : while (have_posts()) : the_post(); ?><article class="feature-card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php the_excerpt(); ?></p><a class="text-link" href="<?php the_permalink(); ?>"><?php esc_html_e('Read more →','nbj-church'); ?></a></article><?php endwhile; else : ?><p><?php esc_html_e('Content will be added soon.','nbj-church'); ?></p><?php endif; ?>
</div><div class="pagination"><?php the_posts_pagination(); ?></div></div></section></main>
<?php get_footer(); ?>
