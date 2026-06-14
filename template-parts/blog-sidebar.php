<?php
$categories = get_categories(array(
  'hide_empty' => true,
  'orderby' => 'name',
));
$recent_posts = ge_get_recent_blog_posts(5);
$archives = wp_get_archives(array(
  'type' => 'monthly',
  'limit' => 12,
  'echo' => false,
));
?>

<aside class="ge-blog-sidebar" aria-label="Blog sidebar">
  <div class="ge-blog-widget">
    <h2 class="ge-blog-widget__title">Search</h2>
    <?php get_search_form(); ?>
  </div>

  <?php if ($recent_posts) : ?>
    <div class="ge-blog-widget">
      <h2 class="ge-blog-widget__title">Recent Posts</h2>
      <ul class="ge-blog-widget__list">
        <?php foreach ($recent_posts as $recent) : ?>
          <li>
            <a href="<?php echo esc_url(get_permalink($recent)); ?>"><?php echo esc_html(get_the_title($recent)); ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($categories) : ?>
    <div class="ge-blog-widget">
      <h2 class="ge-blog-widget__title">Categories</h2>
      <ul class="ge-blog-widget__list ge-blog-widget__list--cats">
        <?php foreach ($categories as $cat) : ?>
          <li>
            <a href="<?php echo esc_url(get_category_link($cat)); ?>">
              <?php echo esc_html($cat->name); ?>
              <span class="ge-blog-widget__count"><?php echo esc_html($cat->count); ?></span>
            </a>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  <?php endif; ?>

  <?php if ($archives) : ?>
    <div class="ge-blog-widget">
      <h2 class="ge-blog-widget__title">Archives</h2>
      <ul class="ge-blog-widget__list ge-blog-widget__archives">
        <?php echo $archives; ?>
      </ul>
    </div>
  <?php endif; ?>
</aside>
