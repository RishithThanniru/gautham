<?php
/**
 * Brand page routing — /brands/{slug}
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_maybe_create_brand_pages()
{
  if (!function_exists('wp_insert_post') || !function_exists('get_page_by_path') || !function_exists('get_post') || !function_exists('wp_update_post') || !function_exists('update_post_meta')) {
    return;
  }

  $brands = ge_get_valid_brand_slugs();
  if (empty($brands)) {
    return;
  }

  $parent_page = get_page_by_path('brands');
  if (!$parent_page) {
    $parent_page_id = wp_insert_post(array(
      'post_title' => 'Brands',
      'post_name' => 'brands',
      'post_status' => 'publish',
      'post_type' => 'page',
      'post_content' => '',
      'comment_status' => 'closed',
      'ping_status' => 'closed',
    ), true);

    if ($parent_page_id && !is_object($parent_page_id)) {
      $parent_page = get_post($parent_page_id);
    }
  }

  if (!$parent_page) {
    return;
  }

  foreach ($brands as $slug) {
    $brand = ge_get_brand_page($slug);
    $title = $brand && !empty($brand['name']) ? $brand['name'] : ucfirst($slug);
    $page_path = 'brands/' . $slug;
    $existing_page = get_page_by_path($page_path);

    if ($existing_page) {
      $needs_update = false;
      $update_args = array('ID' => $existing_page->ID, 'post_parent' => (int) $parent_page->ID);

      if ($existing_page->post_parent != (int) $parent_page->ID) {
        $needs_update = true;
      }

      if ($existing_page->post_title !== $title) {
        $update_args['post_title'] = $title;
        $needs_update = true;
      }

      if ($needs_update) {
        wp_update_post($update_args);
      }

      update_post_meta($existing_page->ID, '_wp_page_template', 'page-brand.php');
      continue;
    }

    $page_id = wp_insert_post(array(
      'post_title' => $title,
      'post_name' => $slug,
      'post_status' => 'publish',
      'post_type' => 'page',
      'post_parent' => (int) $parent_page->ID,
      'post_content' => '',
      'comment_status' => 'closed',
      'ping_status' => 'closed',
    ), true);

    if ($page_id) {
      update_post_meta($page_id, '_wp_page_template', 'page-brand.php');
    }
  }

  // Also create the Honeywell Cable Management sub-page.
  $honeywell_page = get_page_by_path('brands/honeywell');
  if ($honeywell_page) {
    $cm_path = 'brands/honeywell/cable-management';
    $cm_page = get_page_by_path($cm_path);
    if (!$cm_page) {
      wp_insert_post(array(
        'post_title'     => 'Honeywell Cable Management',
        'post_name'      => 'cable-management',
        'post_status'    => 'publish',
        'post_type'      => 'page',
        'post_parent'    => (int) $honeywell_page->ID,
        'post_content'   => '',
        'comment_status' => 'closed',
        'ping_status'    => 'closed',
      ));
    }
  }
}

function ge_brand_rewrite_rules()
{
  add_rewrite_rule('^brands/honeywell/cable-management/?$', 'index.php?ge_cable_management=1', 'top');
  add_rewrite_rule('^brands/([^/]+)/(home|contact|about)/?$', 'index.php?ge_brand=$matches[1]&ge_brand_page=$matches[2]', 'top');
  add_rewrite_rule('^brands/([^/]+)/?$', 'index.php?ge_brand=$matches[1]', 'top');
}
add_action('init', 'ge_brand_rewrite_rules');
add_action('init', 'ge_maybe_create_brand_pages', 20);

function ge_brand_query_vars($vars)
{
  $vars[] = 'ge_brand';
  $vars[] = 'ge_cable_management';
  $vars[] = 'ge_brand_page';
  return $vars;
}
add_filter('query_vars', 'ge_brand_query_vars');

function ge_brand_template_include($template)
{
  if (get_query_var('ge_cable_management')) {
    $cm_wp_page = get_page_by_path('brands/honeywell/cable-management');
    if ($cm_wp_page) {
      global $wp_query, $post;
      $wp_query->queried_object       = $cm_wp_page;
      $wp_query->queried_object_id    = $cm_wp_page->ID;
      $wp_query->post                 = $cm_wp_page;
      $wp_query->posts                = array($cm_wp_page);
      $wp_query->post_count           = 1;
      $wp_query->found_posts          = 1;
      $wp_query->is_page              = true;
      $wp_query->is_singular          = true;
      $wp_query->is_single            = false;
      $wp_query->is_home              = false;
      $wp_query->is_front_page        = false;
      $wp_query->is_archive           = false;
      $wp_query->is_post_type_archive = false;
      $wp_query->is_404               = false;
      $post = $cm_wp_page;
      setup_postdata($cm_wp_page);
    }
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

  $page_type = get_query_var('ge_brand_page') ?: 'home';

  if ($page_type === 'contact') {
    wp_redirect(home_url('/contact'), 301);
    exit;
  }

  if ($page_type === 'about') {
    wp_redirect(home_url('/about'), 301);
    exit;
  }

  // Override the main WP query so SEO plugins (Yoast, Rank Math) treat
  // this route as the brand's WP page and read the correct SEO meta.
  $wp_page = get_page_by_path('brands/' . $slug);
  if ($wp_page) {
    global $wp_query, $post;
    $wp_query->queried_object       = $wp_page;
    $wp_query->queried_object_id    = $wp_page->ID;
    $wp_query->post                 = $wp_page;
    $wp_query->posts                = array($wp_page);
    $wp_query->post_count           = 1;
    $wp_query->found_posts          = 1;
    $wp_query->is_page              = true;
    $wp_query->is_singular          = true;
    $wp_query->is_single            = false;
    $wp_query->is_home              = false;
    $wp_query->is_front_page        = false;
    $wp_query->is_archive           = false;
    $wp_query->is_post_type_archive = false;
    $wp_query->is_404               = false;
    $post = $wp_page;
    setup_postdata($wp_page);
  }

  return get_template_directory() . '/page-brand.php';
}
add_filter('template_include', 'ge_brand_template_include');

function ge_brand_flush_rewrites_on_switch()
{
  ge_brand_rewrite_rules();
  ge_maybe_create_brand_pages();
  flush_rewrite_rules();
}
add_action('after_switch_theme', 'ge_brand_flush_rewrites_on_switch');

function ge_maybe_flush_rewrites()
{
  $stored = get_option('ge_theme_version', '');
  if ($stored !== GE_THEME_VERSION) {
    ge_maybe_setup_blog_page();
    ge_maybe_create_brand_pages();
    flush_rewrite_rules(false);
    update_option('ge_theme_version', GE_THEME_VERSION);
  }
}
add_action('init', 'ge_maybe_flush_rewrites', 99);

function ge_is_brand_page()
{
  $slug = ge_current_brand_slug();
  return $slug && ge_get_brand_page($slug);
}

function ge_current_brand_slug()
{
  $slug = get_query_var('ge_brand');
  if ($slug) {
    return $slug;
  }

  if (is_page()) {
    $page = get_queried_object();
    if (is_object($page) && !empty($page->post_name) && ge_get_brand_page($page->post_name)) {
      return $page->post_name;
    }
  }

  return '';
}

function ge_is_cable_management_page()
{
  return (bool) get_query_var('ge_cable_management');
}

function ge_brand_document_title($title)
{
  // If an SEO plugin is active it reads the queried object we set in
  // ge_brand_template_include and handles the title itself — don't override it.
  if (ge_rank_math_active() || defined('WPSEO_VERSION')) {
    return $title;
  }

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

  if (!empty($brand['meta_title'])) {
    return $brand['meta_title'];
  }

  return $brand['name'] . ' — ' . (!empty($brand['dealer_badge']) ? $brand['dealer_badge'] : 'Dealer') . ' | Gautham Enterprises';
}
add_filter('pre_get_document_title', 'ge_brand_document_title');

function ge_brand_legacy_redirects()
{
  if (empty($_SERVER['REQUEST_URI'])) {
    return;
  }

  $path = trim((string) wp_parse_url(wp_unslash($_SERVER['REQUEST_URI']), PHP_URL_PATH), '/');
  $path_lower = strtolower($path);

  $redirects = array(
    'skava-authorized-dealer'         => '/brands/skava',
    'services/skava-modular-switches' => '/brands/skava#modular-switches',
    'services/switches-and-sockets'   => '/brands/skava#switches-and-sockets',
    'services/skava-fan-regulator'    => '/brands/skava#fan-regulator',
    'services/usb-charger'            => '/brands/skava#usb-charger',
  );

  if (isset($redirects[$path_lower])) {
    wp_redirect(home_url($redirects[$path_lower]), 301);
    exit;
  }
}
add_action('template_redirect', 'ge_brand_legacy_redirects');
