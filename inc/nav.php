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

function ge_nav_sub_item($sub)
{
  if (is_array($sub)) {
    return array(
      'label' => $sub['label'],
      'url' => !empty($sub['url']) ? $sub['url'] : '',
    );
  }

  return array(
    'label' => $sub,
    'url' => '',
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
            <article class="ge-nav__brand-card">
              <a class="ge-nav__brand-top" href="<?php echo esc_url(home_url('/brands/' . $brand['slug'])); ?>">
                <span class="ge-nav__brand-logo">
                  <img src="<?php echo esc_url(ge_asset_uri($brand['logo'])); ?>" alt="<?php echo esc_attr($brand['name']); ?>">
                </span>
                <div>
                  <div class="ge-nav__brand-name"><?php echo esc_html($brand['name']); ?></div>
                  <div class="ge-nav__brand-cat"><?php echo esc_html($brand['category']); ?></div>
                </div>
              </a>
              <ul class="ge-nav__brand-subs">
                <?php foreach ($brand['sub'] as $sub) :
                  $item = ge_nav_sub_item($sub);
                  ?>
                  <li>
                    <?php if ($item['url']) : ?>
                      <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
                    <?php else : ?>
                      <?php echo esc_html($item['label']); ?>
                    <?php endif; ?>
                  </li>
                <?php endforeach; ?>
              </ul>
            </article>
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
      $inserted_extras = false;
      foreach ($items as $item) {
        if ((int) $item->menu_item_parent !== 0) {
          continue;
        }
        $url = $item->url;
        $title = $item->title;
        $is_brands = stripos($title, 'brand') !== false;

        if ($is_brands) {
          if (!$inserted_brands) {
            ge_render_brands_mega_menu();
            ge_render_nav_extras_after_brands();
            $inserted_brands = true;
            $inserted_extras = true;
          }
          continue;
        }

        if (ge_nav_is_brand_link($url, $title)) {
          continue;
        }

        if (ge_nav_is_legacy_section_link($url, $title)) {
          continue;
        }

        if (ge_nav_is_blog_link($url, $title)) {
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
          ge_render_nav_extras_after_brands();
          $inserted_brands = true;
          $inserted_extras = true;
        }
      }
      if (!$inserted_brands) {
        ge_render_brands_mega_menu();
      }
      if (!$inserted_extras) {
        ge_render_nav_extras_after_brands();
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
    <?php ge_render_nav_extras_after_brands(); ?>
    <li><a class="ge-nav__link" href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
  </ul>
  <?php
}

function ge_nav_is_brand_link($url, $title = '')
{
  $path = wp_parse_url($url, PHP_URL_PATH);
  if ($path && preg_match('#/brands/#', $path)) {
    return true;
  }

  if (stripos($title, 'cable management') !== false) {
    return true;
  }

  foreach (ge_get_nav_brands() as $brand) {
    if (stripos($title, $brand['name']) !== false) {
      return true;
    }
  }

  return false;
}

function ge_render_mobile_nav_brands()
{
  $brands = ge_get_nav_brands();
  ?>
  <li class="ge-nav__mobile-group">
    <span class="ge-nav__mobile-group-label">Brands</span>
    <ul class="ge-nav__mobile-sub" role="list">
      <?php foreach ($brands as $brand) : ?>
        <li>
          <a href="<?php echo esc_url(home_url('/brands/' . $brand['slug'])); ?>"><?php echo esc_html($brand['name']); ?></a>
          <?php if (!empty($brand['sub'])) : ?>
            <ul class="ge-nav__mobile-range" role="list">
              <?php foreach ($brand['sub'] as $sub) :
                $item = ge_nav_sub_item($sub);
                ?>
                <li>
                  <?php if ($item['url']) : ?>
                    <a href="<?php echo esc_url($item['url']); ?>"><?php echo esc_html($item['label']); ?></a>
                  <?php else : ?>
                    <?php echo esc_html($item['label']); ?>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </li>
  <?php
}

function ge_render_mobile_nav()
{
  $home = esc_url(home_url('/'));

  echo '<ul class="ge-nav__mobile-list" role="list">';

  if (has_nav_menu('primary')) {
    $locations = get_nav_menu_locations();
    $items = wp_get_nav_menu_items($locations['primary']);
    $inserted_brands = false;
    $inserted_extras = false;

    if ($items) {
      foreach ($items as $item) {
        if ((int) $item->menu_item_parent !== 0) {
          continue;
        }

        $title = $item->title;
        $is_brands = stripos($title, 'brand') !== false;

        if ($is_brands) {
          if (!$inserted_brands) {
            ge_render_mobile_nav_brands();
            ge_render_blog_nav_link('');
            $inserted_brands = true;
            $inserted_extras = true;
          }
          continue;
        }

        if (ge_nav_is_brand_link($item->url, $title)) {
          continue;
        }

        if (ge_nav_is_legacy_section_link($item->url, $title)) {
          continue;
        }

        if (ge_nav_is_blog_link($item->url, $title)) {
          continue;
        }

        printf(
          '<li><a href="%s"%s>%s</a></li>',
          esc_url($item->url),
          $item->target ? ' target="' . esc_attr($item->target) . '" rel="noopener noreferrer"' : '',
          esc_html($title)
        );

        if (!$inserted_brands && stripos($title, 'about') !== false) {
          ge_render_mobile_nav_brands();
          ge_render_blog_nav_link('');
          $inserted_brands = true;
          $inserted_extras = true;
        }
      }

      if (!$inserted_brands) {
        ge_render_mobile_nav_brands();
      }
      if (!$inserted_extras) {
        ge_render_blog_nav_link('');
      }
    }
  } else {
    ?>
    <li><a href="<?php echo $home; ?>">Home</a></li>
    <li><a href="<?php echo esc_url(home_url('/about')); ?>">About</a></li>
    <?php ge_render_mobile_nav_brands(); ?>
    <?php ge_render_blog_nav_link(''); ?>
    <li><a href="<?php echo esc_url(home_url('/contact')); ?>">Contact</a></li>
    <?php
  }

  echo '<li><a href="' . $home . '#contact" class="ge-nav__mobile-cta">Get Started</a></li>';
  echo '</ul>';
}
