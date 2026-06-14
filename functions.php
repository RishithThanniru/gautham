<?php
/**
 * Gautam Enterprises theme functions.
 */

require_once get_template_directory() . '/inc/helpers.php';
require_once get_template_directory() . '/inc/cms.php';
require_once get_template_directory() . '/inc/forms.php';
require_once get_template_directory() . '/inc/data.php';
require_once get_template_directory() . '/inc/brand-data.php';
require_once get_template_directory() . '/inc/cable-management-data.php';
require_once get_template_directory() . '/inc/brand-routing.php';
require_once get_template_directory() . '/inc/blog.php';
require_once get_template_directory() . '/inc/nav.php';
require_once get_template_directory() . '/inc/admin-settings.php';
require_once get_template_directory() . '/inc/acf-fields.php';

define('GE_THEME_VERSION', '2.9.4');

function ge_enqueue_assets()
{
  wp_enqueue_style(
    'ge-google-fonts',
    'https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap',
    array(),
    null
  );

  wp_enqueue_style('ge-main', get_template_directory_uri() . '/assets/css/main.css', array('ge-google-fonts'), GE_THEME_VERSION);
  wp_enqueue_style('ge-style', get_stylesheet_uri(), array('ge-main'), GE_THEME_VERSION);

  wp_enqueue_script(
    'lucide',
    'https://unpkg.com/lucide@0.469.0/dist/umd/lucide.min.js',
    array(),
    '0.469.0',
    true
  );

  wp_enqueue_script('ge-main', get_template_directory_uri() . '/assets/js/main.js', array('lucide'), GE_THEME_VERSION, true);

  if (is_front_page()) {
    wp_enqueue_script('ge-home-hero', get_template_directory_uri() . '/assets/js/home-hero.js', array('ge-main'), GE_THEME_VERSION, true);
  }
}
add_action('wp_enqueue_scripts', 'ge_enqueue_assets');

function ge_theme_setup()
{
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('custom-logo', array(
    'height' => 80,
    'width' => 240,
    'flex-height' => true,
    'flex-width' => true,
  ));
  add_theme_support('html5', array('search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script'));

  register_nav_menus(array(
    'primary' => __('Primary Menu', 'gautam-enterprises'),
  ));
}
add_action('after_setup_theme', 'ge_theme_setup');

function ge_front_page_meta()
{
  if (!is_front_page() || ge_rank_math_active()) {
    return;
  }

  $description = 'Delivering innovative lighting solutions, energy-efficient appliances, and cutting-edge electrical components built for precision and durability.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="Gautham Enterprises — High Quality Electrical Products">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
  echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
}
add_action('wp_head', 'ge_front_page_meta', 5);

function ge_contact_page_meta()
{
  if (!is_page('contact') || ge_rank_math_active()) {
    return;
  }

  $description = 'Reach Gautham Enterprises for Honeywell, Atomberg, Luker and Polycab quotes, project supply and after-sales service. Visit the showroom or send a message.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="Contact Us — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="Talk to our team about switches, fans, lighting and wires — for a single room or an entire tower.">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_contact_page_meta', 5);

function ge_about_page_meta()
{
  if (!is_page('about') || ge_rank_math_active()) {
    return;
  }

  $description = 'Gautham Enterprises has powered homes, offices and worksites across South India since 2021 — Luker authorised dealer and dealer for Honeywell, Atomberg and Polycab.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="About Us — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="From a neighbourhood counter to a trusted multi-brand electrical destination — discover the story, values and people behind Gautham Enterprises.">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_about_page_meta', 5);

function ge_cable_management_page_meta()
{
  if (!ge_is_cable_management_page() || ge_rank_math_active()) {
    return;
  }

  $description = 'Honeywell MK cable management systems — floor distribution, raceways, access outlets, Premier and Prestige trunking, and desk pop-up solutions from Gautham Enterprises.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="Honeywell Cable Management — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_cable_management_page_meta', 5);

function ge_brand_page_meta()
{
  if (!ge_is_brand_page() || ge_rank_math_active()) {
    return;
  }

  $brand = ge_get_brand_page(ge_current_brand_slug());
  if (!$brand) {
    return;
  }

  $title = $brand['name'];
  $description = 'Explore the complete ' . $title . ' range available at Gautham Enterprises.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="' . esc_attr($title) . ' — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_brand_page_meta', 5);

function ge_blog_page_meta()
{
  if (!ge_is_blog_context() || ge_rank_math_active()) {
    return;
  }

  $description = 'Guides, product insights and electrical trade updates from Gautham Enterprises — Honeywell, Luker, Atomberg and Polycab supply across South India.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="Blog — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_blog_page_meta', 5);

function ge_faq_schema()
{
  if (!is_front_page()) {
    return;
  }

  $faqs = ge_get_faqs();
  if (!$faqs) {
    return;
  }

  $entities = array();
  foreach ($faqs as $faq) {
    $entities[] = array(
      '@type' => 'Question',
      'name' => $faq['q'],
      'acceptedAnswer' => array(
        '@type' => 'Answer',
        'text' => $faq['a'],
      ),
    );
  }

  $schema = array(
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => $entities,
  );

  echo '<script type="application/ld+json">' . wp_json_encode($schema) . '</script>' . "\n";
}
add_action('wp_head', 'ge_faq_schema', 20);

function ge_body_classes($classes)
{
  if (is_front_page()) {
    $classes[] = 'ge-front-page';
  }
  if (is_page('contact')) {
    $classes[] = 'ge-contact-page-body';
  }
  if (is_page('about')) {
    $classes[] = 'ge-about-page-body';
  }
  if (ge_is_blog_context()) {
    $classes[] = 'ge-blog-page-body';
  }
  if (ge_is_cable_management_page()) {
    $classes[] = 'ge-brand-page-body';
    $classes[] = 'ge-cable-management-page-body';
  }
  if (ge_is_brand_page()) {
    $classes[] = 'ge-brand-page-body';
    $classes[] = 'ge-brand-page-body--' . sanitize_html_class(ge_current_brand_slug());
  }
  return $classes;
}
add_filter('body_class', 'ge_body_classes');
