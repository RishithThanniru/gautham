<?php
/**
 * Category, tag, date and author archives.
 */
get_header();
?>

<main id="primary" class="ge-blog-page">
  <?php
  get_template_part('template-parts/blog-header');
  get_template_part('template-parts/blog-list');
  get_template_part('template-parts/site-footer');
  ?>
</main>

<?php
get_footer();
