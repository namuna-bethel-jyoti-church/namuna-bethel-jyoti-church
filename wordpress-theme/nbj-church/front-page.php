<?php get_header(); ?>
<main>
  <section class="hero">
    <div class="container hero-inner">
      <span class="eyebrow"><?php esc_html_e('You are welcome here','nbj-church'); ?></span>
      <h1><?php esc_html_e('A place to worship. A family to belong to.','nbj-church'); ?></h1>
      <p><?php esc_html_e('Growing together in faith, hope and love—and sharing the good news of Jesus with our community.','nbj-church'); ?></p>
      <div class="actions">
        <a class="button button-primary" href="<?php echo esc_url(home_url('/plan-your-visit/')); ?>"><?php esc_html_e('Plan your visit','nbj-church'); ?></a>
        <a class="button button-outline" href="<?php echo esc_url(home_url('/sermons/')); ?>"><?php esc_html_e('Watch sermons','nbj-church'); ?></a>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container">
      <div class="section-heading"><span class="eyebrow eyebrow-dark"><?php esc_html_e('Connect with us','nbj-church'); ?></span><h2><?php esc_html_e('Find your place in the church family','nbj-church'); ?></h2><p><?php esc_html_e('Explore worship, teaching, fellowship and ways to connect.','nbj-church'); ?></p></div>
      <div class="card-grid">
        <article class="feature-card"><div class="feature-icon">▶</div><h3><?php esc_html_e('Sermons & livestream','nbj-church'); ?></h3><p><?php esc_html_e('Watch messages and join worship online.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/sermons/')); ?>"><?php esc_html_e('Explore sermons →','nbj-church'); ?></a></article>
        <article class="feature-card"><div class="feature-icon">♫</div><h3><?php esc_html_e('Hymns & worship','nbj-church'); ?></h3><p><?php esc_html_e('Browse Nepali praise songs, worship songs, hymns and chorus.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/songs/')); ?>"><?php esc_html_e('Open song library →','nbj-church'); ?></a></article>
        <article class="feature-card"><div class="feature-icon">▦</div><h3><?php esc_html_e('Events & ministries','nbj-church'); ?></h3><p><?php esc_html_e('Stay connected with church gatherings and special events.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/events/')); ?>"><?php esc_html_e('View events →','nbj-church'); ?></a></article>
        <article class="feature-card"><div class="feature-icon">♡</div><h3><?php esc_html_e('Prayer requests','nbj-church'); ?></h3><p><?php esc_html_e('Share a request with the authorized church prayer team.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/prayer/')); ?>"><?php esc_html_e('Request prayer →','nbj-church'); ?></a></article>
        <article class="feature-card"><div class="feature-icon">✦</div><h3><?php esc_html_e('About our church','nbj-church'); ?></h3><p><?php esc_html_e('Learn about our faith, vision and leadership.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/about/')); ?>"><?php esc_html_e('Meet our church →','nbj-church'); ?></a></article>
        <article class="feature-card"><div class="feature-icon">♥</div><h3><?php esc_html_e('Giving','nbj-church'); ?></h3><p><?php esc_html_e('Find verified information about supporting the ministry.','nbj-church'); ?></p><a class="text-link" href="<?php echo esc_url(home_url('/giving/')); ?>"><?php esc_html_e('Giving information →','nbj-church'); ?></a></article>
      </div>
    </div>
  </section>
  <section class="section section-soft">
    <div class="container">
      <div class="section-heading"><span class="eyebrow eyebrow-dark"><?php esc_html_e('A church family','nbj-church'); ?></span><h2><?php esc_html_e('Growing in Christ. Serving in love. Shining His light.','nbj-church'); ?></h2><p><?php esc_html_e('We would be glad to welcome you to worship and fellowship. Contact the church for current gathering details.','nbj-church'); ?></p></div>
      <a class="button button-primary" href="<?php echo esc_url(home_url('/contact/')); ?>"><?php esc_html_e('Contact the church','nbj-church'); ?></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>
