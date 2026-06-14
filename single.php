<?php
/**
 * Single blog post.
 */
get_header();
?>

<main id="primary" class="ge-blog-page ge-blog-page--single">
  <?php
  while (have_posts()) :
    the_post();
    get_template_part('template-parts/blog-header');
    ?>
    <section class="ge-blog-shell ge-section-light">
      <div class="ge-container ge-blog-shell__inner">
        <article <?php post_class('ge-blog-main ge-blog-single'); ?>>
          <header class="ge-blog-single__head">
            <h1 class="ge-blog-single__title"><?php the_title(); ?></h1>
            <p class="ge-blog-single__meta">
              <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date('F j, Y')); ?></time>
              <span aria-hidden="true">·</span>
              <span><?php the_author(); ?></span>
            </p>
          </header>

          <?php if (has_post_thumbnail()) : ?>
            <div class="ge-blog-single__featured">
              <?php the_post_thumbnail('large', array('class' => 'ge-blog-single__img', 'loading' => 'eager')); ?>
            </div>
          <?php endif; ?>

          <div class="ge-blog-single__content entry-content">
            <?php the_content(); ?>
          </div>

          <?php
          $tags = get_the_tags();
          $cats = get_the_category();
          if ($cats || $tags) :
            ?>
            <footer class="ge-blog-single__foot">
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

          <a class="ge-blog-single__back" href="<?php echo esc_url(ge_get_blog_url()); ?>">
            <?php echo ge_lucide_icon('arrow-left'); ?> Back to blog
          </a>
        </article>

        <?php get_template_part('template-parts/blog-sidebar'); ?>
      </div>
    </section>
    <?php
  endwhile;

  get_template_part('template-parts/site-footer');
  ?>
</main>

<?php
get_footer();
