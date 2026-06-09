<?php
/**
 * Homepage template — all sections from the Lovable React site.
 */
get_header();
?>

<main id="primary" class="ge-home">
  <?php get_template_part('template-parts/hero'); ?>
  <?php get_template_part('template-parts/section-contact'); ?>
  <?php get_template_part('template-parts/section-about'); ?>
  <?php get_template_part('template-parts/section-brands'); ?>
  <?php get_template_part('template-parts/section-projects'); ?>
  <?php get_template_part('template-parts/section-marquee'); ?>
  <?php get_template_part('template-parts/section-spaces'); ?>
  <?php get_template_part('template-parts/section-why'); ?>
  <?php get_template_part('template-parts/section-faq'); ?>
  <?php get_template_part('template-parts/site-footer'); ?>
</main>

<?php
get_footer();
