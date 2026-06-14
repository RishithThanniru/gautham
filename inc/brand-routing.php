<?php
/**
 * Brand page routing — /brands/{slug}
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_brand_rewrite_rules()
{
  add_rewrite_rule('^brands/honeywell/cable-management/?$', 'index.php?ge_cable_management=1', 'top');
  add_rewrite_rule('^brands/([^/]+)/?$', 'index.php?ge_brand=$matches[1]', 'top');
}
add_action('init', 'ge_brand_rewrite_rules');

function ge_brand_query_vars($vars)
{
  $vars[] = 'ge_brand';
  $vars[] = 'ge_cable_management';
  return $vars;
}
add_filter('query_vars', 'ge_brand_query_vars');

function ge_brand_template_include($template)
{
  if (get_query_var('ge_cable_management')) {
    return get_template_directory() . '/page-cable-management.php';
  }

  $slug = get_query_var('ge_brand');
  if (!$slug) {
    return $template;
  }

  if (!ge_get_brand_page($slug)) {
    global $wp_query;
    $wp_query->set_404();
    status_header(404);
    return get_404_template();
  }

  return get_template_directory() . '/page-brand.php';
}
add_filter('template_include', 'ge_brand_template_include');

function ge_brand_flush_rewrites_on_switch()
{
  ge_brand_rewrite_rules();
  flush_rewrite_rules();
}
add_action('after_switch_theme', 'ge_brand_flush_rewrites_on_switch');

function ge_maybe_flush_rewrites()
{
  $stored = get_option('ge_theme_version', '');
  if ($stored !== GE_THEME_VERSION) {
    ge_maybe_setup_blog_page();
    flush_rewrite_rules(false);
    update_option('ge_theme_version', GE_THEME_VERSION);
  }
}
add_action('init', 'ge_maybe_flush_rewrites', 99);

function ge_is_brand_page()
{
  $slug = get_query_var('ge_brand');
  return $slug && ge_get_brand_page($slug);
}

function ge_current_brand_slug()
{
  return ge_is_brand_page() ? get_query_var('ge_brand') : '';
}

function ge_is_cable_management_page()
{
  return (bool) get_query_var('ge_cable_management');
}

function ge_brand_document_title($title)
{
  if (ge_is_cable_management_page()) {
    $page = ge_get_cable_management_page();
    return $page['name'] . ' — ' . $page['dealer_badge'] . ' | Gautham Enterprises';
  }

  if (!ge_is_brand_page()) {
    return $title;
  }

  $brand = ge_get_brand_page(ge_current_brand_slug());
  if (!$brand) {
    return $title;
  }

  return $brand['name'] . ' — ' . (!empty($brand['dealer_badge']) ? $brand['dealer_badge'] : 'Dealer') . ' | Gautham Enterprises';
}
add_filter('pre_get_document_title', 'ge_brand_document_title');
