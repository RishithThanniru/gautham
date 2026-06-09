<?php
/**
 * Contact page — matches src/routes/contact.tsx
 */
get_header();
?>

<main id="primary" class="ge-contact-page">
  <?php get_template_part('template-parts/page-contact-hero'); ?>
  <?php get_template_part('template-parts/page-contact-info'); ?>
  <?php get_template_part('template-parts/page-contact-form'); ?>
  <?php get_template_part('template-parts/site-footer'); ?>
</main>

<?php
get_footer();
