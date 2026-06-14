<?php
/**
 * Blog helpers — WordPress Posts from admin.
 */

if (!defined('ABSPATH')) {
  exit;
}

if (!function_exists('add_action')) {
  function add_action($hook, $function_to_add, $priority = 10, $accepted_args = 1) { return true; }
}
if (!function_exists('get_option')) {
  function get_option($option, $default = false) { return $default; }
}
if (!function_exists('get_permalink')) {
  function get_permalink($post) { return ''; }
}
if (!function_exists('get_page_by_path')) {
  function get_page_by_path($path) { return null; }
}
if (!function_exists('home_url')) {
  function home_url($path = '') { return $path; }
}
if (!function_exists('is_singular')) {
  function is_singular($post_type = '') { return false; }
}
if (!function_exists('is_home')) {
  function is_home() { return false; }
}
if (!function_exists('is_front_page')) {
  function is_front_page() { return false; }
}
if (!function_exists('is_category')) {
  function is_category() { return false; }
}
if (!function_exists('is_tag')) {
  function is_tag() { return false; }
}
if (!function_exists('is_date')) {
  function is_date() { return false; }
}
if (!function_exists('is_author')) {
  function is_author() { return false; }
}
if (!function_exists('is_search')) {
  function is_search() { return false; }
}
if (!function_exists('is_page')) {
  function is_page($page = '') { return false; }
}
if (!function_exists('get_the_title')) {
  function get_the_title($id = 0) { return ''; }
}
if (!function_exists('get_the_ID')) {
  function get_the_ID() { return 0; }
}
if (!function_exists('get_the_date')) {
  function get_the_date($format = '', $post = null) { return ''; }
}
if (!function_exists('get_the_category')) {
  function get_the_category($id = 0) { return array(); }
}
if (!function_exists('get_the_excerpt')) {
  function get_the_excerpt($id = 0) { return ''; }
}
if (!function_exists('get_post_field')) {
  function get_post_field($field, $post_id = 0, $context = 'display') { return ''; }
}
if (!function_exists('wp_strip_all_tags')) {
  function wp_strip_all_tags($string) { return $string; }
}
if (!function_exists('wp_trim_words')) {
  function wp_trim_words($text, $num_words = 55, $more = '') { return $text; }
}
if (!function_exists('get_search_query')) {
  function get_search_query($escaped = true) { return ''; }
}
if (!function_exists('get_posts')) {
  function get_posts($args = array()) { return array(); }
}
if (!function_exists('category_description')) {
  function category_description() { return ''; }
}
if (!function_exists('single_cat_title')) {
  function single_cat_title($prefix = '', $display = false) { return ''; }
}
if (!function_exists('single_tag_title')) {
  function single_tag_title($prefix = '', $display = false) { return ''; }
}
if (!function_exists('is_admin')) {
  function is_admin() { return false; }
}
if (!function_exists('trailingslashit')) {
  function trailingslashit($string) { return rtrim($string, '/') . '/'; }
}
if (!function_exists('esc_attr')) {
  function esc_attr($text) { return $text; }
}
if (!function_exists('esc_url')) {
  function esc_url($url) { return $url; }
}
if (!function_exists('wp_insert_post')) {
  function wp_insert_post($postarr = array(), $wp_error = false) { return 0; }
}
if (!function_exists('update_option')) {
  function update_option($option, $value) { return true; }
}

function ge_get_blog_url()
{
  $posts_page = (int) get_option('page_for_posts');
  if ($posts_page) {
    return get_permalink($posts_page);
  }

  $blog_page = get_page_by_path('blog');
  if ($blog_page) {
    return get_permalink($blog_page);
  }

  return home_url('/blog/');
}

function ge_is_blog_context()
{
  if (is_singular('post')) {
    return true;
  }

  if (is_home() && !is_front_page()) {
    return true;
  }

  if (is_category() || is_tag() || is_date() || is_author()) {
    return true;
  }

  if (is_search() && !is_page()) {
    return true;
  }

  return false;
}

function ge_blog_hero_context()
{
  if (is_singular('post')) {
    return array(
      'title' => get_the_title(),
      'tagline' => ge_blog_post_meta_line(get_the_ID()),
      'breadcrumb' => get_the_title(),
    );
  }

  if (is_category()) {
    return array(
      'title' => single_cat_title('', false),
      'tagline' => category_description() ? wp_strip_all_tags(category_description()) : 'Articles in this category.',
      'breadcrumb' => single_cat_title('', false),
    );
  }

  if (is_tag()) {
    return array(
      'title' => single_tag_title('', false),
      'tagline' => 'Posts tagged with this topic.',
      'breadcrumb' => single_tag_title('', false),
    );
  }

  if (is_search()) {
    return array(
      'title' => 'Search Results',
      'tagline' => 'Showing results for “' . get_search_query() . '”.',
      'breadcrumb' => 'Search',
    );
  }

  return array(
    'title' => 'Blog',
    'tagline' => 'Product guides, project insights and electrical trade updates from Gautham Enterprises.',
    'breadcrumb' => 'Blog',
  );
}

function ge_blog_post_meta_line($post_id = null)
{
  $post_id = $post_id ? $post_id : get_the_ID();
  $date = get_the_date('j M Y', $post_id);
  $cats = get_the_category($post_id);
  $cat_label = $cats ? $cats[0]->name : 'Article';

  return $cat_label . ' · ' . $date;
}

function ge_blog_excerpt($post_id = null, $length = 22)
{
  $post_id = $post_id ? $post_id : get_the_ID();
  $excerpt = get_the_excerpt($post_id);

  if (!$excerpt) {
    $excerpt = wp_strip_all_tags(get_post_field('post_content', $post_id));
  }

  return wp_trim_words($excerpt, $length, '…');
}

function ge_maybe_setup_blog_page()
{
  if (get_option('page_for_posts')) {
    return;
  }

  $page = get_page_by_path('blog');
  if (!$page) {
    $page_id = wp_insert_post(array(
      'post_title' => 'Blog',
      'post_name' => 'blog',
      'post_status' => 'publish',
      'post_type' => 'page',
      'post_content' => '',
    ), true);
  } else {
    $page_id = $page->ID;
  }

  if ($page_id) {
    update_option('page_for_posts', (int) $page_id);
  }
}

function ge_nav_is_legacy_section_link($url, $title = '')
{
  if (stripos($title, 'project') !== false || stripos($title, 'space') !== false) {
    return true;
  }

  if ($url && (strpos($url, '#projects') !== false || strpos($url, '#spaces') !== false)) {
    return true;
  }

  return false;
}

function ge_nav_is_blog_link($url, $title = '')
{
  if (stripos($title, 'blog') !== false) {
    return true;
  }

  $blog_url = trailingslashit(ge_get_blog_url());
  return $url && trailingslashit($url) === $blog_url;
}

function ge_get_recent_blog_posts($count = 5)
{
  return get_posts(array(
    'numberposts' => $count,
    'post_status' => 'publish',
    'post_type' => 'post',
    'suppress_filters' => false,
  ));
}

function ge_search_only_posts($query)
{
  if (is_admin() || !$query->is_main_query() || !$query->is_search()) {
    return;
  }

  $query->set('post_type', 'post');
}
add_action('pre_get_posts', 'ge_search_only_posts');

function ge_render_blog_nav_link($class = 'ge-nav__link')
{
  $class = trim($class);
  if ($class) {
    printf(
      '<li><a class="%s" href="%s">Blog</a></li>',
      esc_attr($class),
      esc_url(ge_get_blog_url())
    );
    return;
  }

  printf(
    '<li><a href="%s">Blog</a></li>',
    esc_url(ge_get_blog_url())
  );
}

function ge_render_nav_extras_after_brands()
{
  ge_render_blog_nav_link();
}
