<?php
$cats = get_the_category();
$tags = get_the_tags();
$author = get_the_author();
?>

<article <?php post_class('ge-blog-preview ge-reveal'); ?>>
  <header class="ge-blog-preview__head">
    <h2 class="ge-blog-preview__title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h2>
    <p class="ge-blog-preview__meta">
      <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time>
      <?php if ($author) : ?>
        <span aria-hidden="true">·</span>
        <span><?php echo esc_html($author); ?></span>
      <?php endif; ?>
    </p>
  </header>

  <?php if (has_post_thumbnail()) : ?>
    <a class="ge-blog-preview__thumb" href="<?php the_permalink(); ?>">
      <?php the_post_thumbnail('medium_large', array('class' => 'ge-blog-preview__img', 'loading' => 'lazy')); ?>
    </a>
  <?php endif; ?>

  <div class="ge-blog-preview__excerpt">
    <?php the_excerpt(); ?>
  </div>

  <a class="ge-blog-preview__more" href="<?php the_permalink(); ?>">Read more</a>

  <?php if ($cats || $tags) : ?>
    <footer class="ge-blog-preview__foot">
      <?php if ($cats) : ?>
        <div class="ge-blog-preview__terms">
          <span class="ge-blog-preview__terms-label">Categories</span>
          <?php foreach ($cats as $cat) : ?>
            <a href="<?php echo esc_url(get_category_link($cat)); ?>"><?php echo esc_html($cat->name); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <?php if ($tags) : ?>
        <div class="ge-blog-preview__terms">
          <span class="ge-blog-preview__terms-label">Tags</span>
          <?php foreach ($tags as $tag) : ?>
            <a href="<?php echo esc_url(get_tag_link($tag)); ?>"><?php echo esc_html($tag->name); ?></a>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </footer>
  <?php endif; ?>
</article>
