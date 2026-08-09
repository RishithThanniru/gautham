<?php
/**
 * Brand catalogue page — /brands/{slug}
 */
$brand = ge_get_brand_page(ge_current_brand_slug());
if (!$brand) {
  status_header(404);
  nocache_headers();
  include get_query_template('404');
  exit;
}

ge_set_brand_template_data($brand);

get_header();
?>

<main id="primary" class="ge-brand-page ge-brand-page--<?php echo esc_attr($brand['slug']); ?><?php echo !empty($brand['seo']) ? ' ge-brand-page--seo' : ''; ?>">
  <?php
  get_template_part('template-parts/page-brand-hero');
  get_template_part('template-parts/page-brand-seo');
  get_template_part('template-parts/page-brand-range');
  get_template_part('template-parts/page-brand-series');
  get_template_part('template-parts/page-brand-faq');
  get_template_part('template-parts/page-brand-cta');
  get_template_part('template-parts/section-contact');
  get_template_part('template-parts/site-footer');
  ?>
</main>

<?php
get_footer();
