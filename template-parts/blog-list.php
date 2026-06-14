<section class="ge-blog-shell ge-section-light">
  <div class="ge-container ge-blog-shell__inner">
    <div class="ge-blog-main">
      <?php if (have_posts()) : ?>
        <div class="ge-blog-feed">
          <?php
          while (have_posts()) :
            the_post();
            get_template_part('template-parts/content', 'blog-card');
          endwhile;
          ?>
        </div>

        <nav class="ge-blog-pagination" aria-label="Blog pagination">
          <?php
          the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => '← Older posts',
            'next_text' => 'Newer posts →',
          ));
          ?>
        </nav>
      <?php else : ?>
        <div class="ge-blog-empty">
          <h2>No articles yet</h2>
          <p>Check back soon — or add your first post under <strong>Posts → Add New</strong> in WordPress admin.</p>
        </div>
      <?php endif; ?>
    </div>

    <?php get_template_part('template-parts/blog-sidebar'); ?>
  </div>
</section>
