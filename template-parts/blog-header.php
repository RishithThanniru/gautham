<?php
if (!function_exists('get_template_part')) {
  function get_template_part($slug, $name = null, $args = array()) {
    $templates = array();
    if ($name) {
      $templates[] = $slug . '-' . $name . '.php';
    }
    $templates[] = $slug . '.php';
    $located = '';
    foreach ($templates as $template) {
      if (file_exists(dirname(__FILE__) . '/' . $template)) {
        $located = dirname(__FILE__) . '/' . $template;
        break;
      }
    }
    if ($located) {
      include $located;
    }
  }
}
if (!function_exists('esc_html')) {
  function esc_html($text) { return $text; }
}

/**
 * Compact blog header — solid nav + title band (not full-page hero).
 */
$ctx = ge_blog_hero_context();
$home = esc_url(home_url('/'));
$blog_url = esc_url(ge_get_blog_url());
$is_single = is_singular('post');
?>

<header class="ge-blog-header">
  <?php get_template_part('template-parts/navbar', null, array('transparent' => false)); ?>

  <div class="ge-container ge-blog-header__inner">
    <nav class="ge-blog-header__crumbs" aria-label="Breadcrumb">
      <a href="<?php echo $home; ?>">Home</a>
      <span aria-hidden="true">/</span>
      <?php if ($is_single || is_category() || is_tag() || is_search()) : ?>
        <a href="<?php echo $blog_url; ?>">Blog</a>
        <span aria-hidden="true">/</span>
      <?php endif; ?>
      <span><?php echo esc_html($ctx['breadcrumb']); ?></span>
    </nav>

    <?php if (!$is_single) : ?>
      <h1 class="ge-blog-header__title"><?php echo esc_html($ctx['title']); ?></h1>
      <p class="ge-blog-header__lead"><?php echo esc_html($ctx['tagline']); ?></p>
    <?php endif; ?>
  </div>
</header>
