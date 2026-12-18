<?php
/**
 * Gautam Enterprises theme functions.
 */

if (!function_exists('esc_html')) {
  function esc_html($text) { return $text; }
}
if (!function_exists('esc_attr')) {
  function esc_attr($text) { return $text; }
}
if (!function_exists('esc_url')) {
  function esc_url($url) { return $url; }
}
if (!function_exists('esc_html_e')) {
  function esc_html_e($text, $domain = 'default') { echo esc_html($text); }
}
if (!function_exists('esc_attr_e')) {
  function esc_attr_e($text, $domain = 'default') { echo esc_attr($text); }
}
if (!function_exists('wp_enqueue_style')) {
  function wp_enqueue_style() { return true; }
}
if (!function_exists('wp_enqueue_script')) {
  function wp_enqueue_script() { return true; }
}
if (!function_exists('get_template_directory_uri')) {
  function get_template_directory_uri() { return ''; }
}
if (!function_exists('get_stylesheet_uri')) {
  function get_stylesheet_uri() { return ''; }
}
if (!function_exists('add_theme_support')) {
  function add_theme_support() { return true; }
}
if (!function_exists('register_nav_menus')) {
  function register_nav_menus() { return true; }
}
if (!function_exists('__')) {
  function __($text, $domain = 'default') { return $text; }
}
if (!function_exists('wp_json_encode')) {
  function wp_json_encode($data, $options = 0, $depth = 512) { return json_encode($data, $options, $depth); }
}
if (!function_exists('sanitize_html_class')) {
  function sanitize_html_class($class) { return preg_replace('/[^A-Za-z0-9_-]+/', '-', strtolower(trim((string) $class))); }
}
if (!function_exists('register_setting')) {
  function register_setting($option_group, $option_name, $args = array()) { return true; }
}
if (!function_exists('absint')) {
  function absint($value) { return (int) $value; }
}
if (!function_exists('sanitize_textarea_field')) {
  function sanitize_textarea_field($value) { return trim((string) $value); }
}
if (!function_exists('sanitize_email')) {
  function sanitize_email($email) { return trim((string) $email); }
}
if (!function_exists('sanitize_text_field')) {
  function sanitize_text_field($value) { return trim((string) $value); }
}
if (!function_exists('current_user_can')) {
  function current_user_can($capability) { return true; }
}
if (!function_exists('esc_textarea')) {
  function esc_textarea($text) { return $text; }
}
if (!function_exists('selected')) {
  function selected($selected, $current = true, $echo = true) { if ($echo) { echo $selected == $current ? ' selected="selected"' : ''; } return $selected == $current ? ' selected="selected"' : ''; }
}
if (!function_exists('admin_url')) {
  function admin_url($path = '') { return $path; }
}
if (!function_exists('esc_html__')) {
  function esc_html__($text, $domain = 'default') { return esc_html($text); }
}
if (!function_exists('get_template_part')) {
  function get_template_part($slug, $name = null, $args = array()) {
    $templates = array();
    if ($name) {
      $templates[] = $slug . '-' . $name . '.php';
    }
    $templates[] = $slug . '.php';
    $located = '';
    foreach ($templates as $template) {
      if (file_exists(get_template_directory() . '/' . $template)) {
        $located = get_template_directory() . '/' . $template;
        break;
      }
    }
    if ($located) {
      load_template($located, false);
    }
  }
}
if (!function_exists('load_template')) {
  function load_template($template, $load = true) {
    if ($load && file_exists($template)) {
      include $template;
    }
    return $template;
  }
}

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

define('GE_THEME_VERSION', '2.12.7');

add_action('init', 'ge_create_policy_pages', 20);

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

  $description = 'Reach Gautham Enterprises for Honeywell, Atomberg, Luker, Polycab and Skava quotes, project supply and after-sales service. Visit the showroom or send a message.';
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

  $description = 'Gautham Enterprises has powered homes, offices and worksites across South India since 2021 — Luker and Skava authorised dealer and dealer for Honeywell, Atomberg and Polycab.';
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

  $title = !empty($brand['meta_title']) ? $brand['meta_title'] : ($brand['name'] . ' — Gautham Enterprises');
  $description = !empty($brand['meta_description'])
    ? $brand['meta_description']
    : ('Explore the complete ' . $brand['name'] . ' range available at Gautham Enterprises.');
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  if (!empty($brand['focus_keyword'])) {
    echo '<meta name="keywords" content="' . esc_attr($brand['focus_keyword']) . '">' . "\n";
  }
  echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_brand_page_meta', 5);

function ge_blog_page_meta()
{
  if (!ge_is_blog_context() || ge_rank_math_active()) {
    return;
  }

  $description = 'Guides, product insights and electrical trade updates from Gautham Enterprises — Honeywell, Luker, Atomberg, Polycab and Skava supply across South India.';
  echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:title" content="Blog — Gautham Enterprises">' . "\n";
  echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
  echo '<meta property="og:type" content="website">' . "\n";
}
add_action('wp_head', 'ge_blog_page_meta', 5);

function ge_faq_schema()
{
  $faqs = array();

  if (is_front_page()) {
    $faqs = ge_get_faqs();
  } elseif (function_exists('ge_is_brand_page') && ge_is_brand_page() && function_exists('ge_get_brand_page')) {
    $brand = ge_get_brand_page(ge_current_brand_slug());
    if (!empty($brand['faqs']) && is_array($brand['faqs'])) {
      $faqs = $brand['faqs'];
    }
  }

  if (!$faqs) {
    return;
  }

  $entities = array();
  foreach ($faqs as $faq) {
    if (empty($faq['q']) || empty($faq['a'])) {
      continue;
    }
    $entities[] = array(
      '@type' => 'Question',
      'name' => $faq['q'],
      'acceptedAnswer' => array(
        '@type' => 'Answer',
        'text' => $faq['a'],
      ),
    );
  }

  if (!$entities) {
    return;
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
