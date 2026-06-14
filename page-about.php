<?php
/**
 * About page — matches src/routes/about.tsx
 */
get_header();
?>

<main id="primary" class="ge-about-page">
  <?php get_template_part('template-parts/page-about-hero'); ?>
  <?php get_template_part('template-parts/page-about-who'); ?>
  <?php get_template_part('template-parts/page-about-story'); ?>
  <?php get_template_part('template-parts/page-about-leadership'); ?>
  <?php get_template_part('template-parts/page-about-features'); ?>
  <?php get_template_part('template-parts/page-about-commitment'); ?>
  <?php get_template_part('template-parts/page-about-testimonials'); ?>
  <?php get_template_part('template-parts/page-about-cta'); ?>
  <?php get_template_part('template-parts/section-contact'); ?>
  <?php get_template_part('template-parts/site-footer'); ?>
</main>

<?php
get_footer();
