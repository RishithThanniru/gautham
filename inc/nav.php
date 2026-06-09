<?php
/**
 * Primary navigation with Brands mega menu.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_nav_link_attrs($url, $current = false)
{
  $class = 'ge-nav__link';
  if ($current) {
    $class .= ' is-current';
  }
  return array(
    'href' => $url,
    'class' => $class,
  );
}

function ge_render_brands_mega_menu()
{
  $brands = ge_get_nav_brands();
  ?>
  <li class="ge-nav__dropdown">
    <button class="ge-nav__dropdown-btn" type="button" aria-expanded="false">
      Brands <?php echo ge_icon('chevron-down'); ?>
    </button>
    <div class="ge-nav__mega">
      <div class="ge-nav__mega-inner">
        <div class="ge-nav__mega-head">
          <h3>Our Brand Partners</h3>
          <span>Tap a brand to explore its catalogue</span>
        </div>
        <div class="ge-nav__mega-grid">
          <?php foreach ($brands as $brand) : ?>
            <a class="ge-nav__brand-link" href="<?php echo esc_url(home_url('/brands/' . $brand['slug'])); ?>">
              <div class="ge-nav__brand-top">
                <span class="ge-nav__brand-logo">
                  <img src="<?php echo esc_url(ge_asset_uri($brand['logo'])); ?>" alt="<?php echo esc_attr($brand['name']); ?>">
                </span>
                <div>
                  <div class="ge-nav__brand-name"><?php echo esc_html($brand['name']); ?></div>
                  <div class="ge-nav__brand-cat"><?php echo esc_html($brand['category']); ?></div>
                </div>
              </div>
              <ul class="ge-nav__brand-subs">
                <?php foreach ($brand['sub'] as $sub) : ?>
                  <li><?php echo esc_html($sub); ?></li>
                <?php endforeach; ?>
              </ul>
            </a>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </li>
  <?php
}

function ge_render_primary_nav()
{
  $home = home_url('/');

  if (has_nav_menu('primary')) {
    $locations = get_nav_menu_locations();
    $items = wp_get_nav_menu_items($locations['primary']);
    if ($items) {
      echo '<ul class="ge-nav__links" role="list">';
      $inserted_brands = false;
      foreach ($items as $item) {
        if ((int) $item->menu_item_parent !== 0) {
          continue;
        }
        $url = $item->url;
        $title = $item->title;
        $is_brands = stripos($title, 'brand') !== false;

        if ($is_brands && !$inserted_brands) {
          ge_render_brands_mega_menu();
          $inserted_brands = true;
          continue;
        }
        if ($is_brands) {
          continue;
        }

        printf(
          '<li><a class="ge-nav__link" href="%s"%s>%s</a></li>',
          esc_url($url),
          $item->target ? ' target="' . esc_attr($item->target) . '" rel="noopener noreferrer"' : '',
          esc_html($title)
        );

        if (!$inserted_brands && stripos($title, 'about') !== false) {
          ge_render_brands_mega_menu();
          $inserted_brands = true;
        }
      }
      if (!$inserted_brands) {
        ge_render_brands_mega_menu();
      }
      echo '</ul>';
      return;
    }
  }

  ge_render_primary_nav_fallback();
}

function ge_render_primary_nav_fallback()
{
  $home = esc_url(home_url('/'));
  ?>
  <ul class="ge-nav__links" role="list">
    <li><a class="ge-nav__link" href="<?php echo $home; ?>">Home</a></li>
    <li><a class="ge-nav__link" href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
    <?php ge_render_brands_mega_menu(); ?>
    <li><a class="ge-nav__link" href="<?php echo $home; ?>#projects">Projects</a></li>
    <li><a class="ge-nav__link" href="<?php echo $home; ?>#spaces">Spaces</a></li>
    <li><a class="ge-nav__link" href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
  </ul>
  <?php
}

function ge_render_mobile_nav()
{
  $home = esc_url(home_url('/'));

  if (has_nav_menu('primary')) {
    wp_nav_menu(array(
      'theme_location' => 'primary',
      'container' => false,
      'items_wrap' => '<ul role="list">%3$s</ul>',
      'fallback_cb' => false,
    ));
    echo '<ul role="list"><li><a href="' . $home . '#contact" class="ge-nav__mobile-cta">Get Started</a></li></ul>';
    return;
  }
  ?>
  <ul role="list">
    <li><a href="<?php echo $home; ?>">Home</a></li>
    <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
    <li><a href="<?php echo $home; ?>#brands">Brands</a></li>
    <li><a href="<?php echo $home; ?>#projects">Projects</a></li>
    <li><a href="<?php echo $home; ?>#spaces">Spaces</a></li>
    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
    <li><a href="<?php echo $home; ?>#contact" class="ge-nav__mobile-cta">Get Started</a></li>
  </ul>
  <?php
}
