<?php
/**
 * Blog helpers — WordPress Posts from admin.
 */

if (!defined('ABSPATH')) {
  exit;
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

  if (!is_wp_error($page_id) && $page_id) {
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
