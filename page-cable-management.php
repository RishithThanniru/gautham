<?php
/**
 * Honeywell Cable Management — /brands/honeywell/cable-management
 */
$page = ge_get_cable_management_page();
ge_set_brand_template_data($page);

get_header();
?>

<main id="primary" class="ge-brand-page ge-cable-management-page">
  <?php
  get_template_part('template-parts/page-brand-hero');
  get_template_part('template-parts/page-cms-intro');
  get_template_part('template-parts/page-brand-range');
  get_template_part('template-parts/page-brand-series');
  get_template_part('template-parts/page-brand-cta');
  get_template_part('template-parts/section-contact');
  get_template_part('template-parts/site-footer');
  ?>
</main>

<?php
get_footer();
