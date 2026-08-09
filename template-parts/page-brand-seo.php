<?php
$brand = ge_get_brand_template_data();
if (!$brand || empty($brand['seo'])) {
  return;
}

$seo = $brand['seo'];
$phone = function_exists('ge_get_phone') ? ge_get_phone() : '';
$phone_href = $phone !== '' ? 'tel:' . preg_replace('/\s+/', '', $phone) : '#contact';
?>

<section class="ge-bp-seo">
  <div class="ge-container">
    <header class="ge-bp-seo__intro">
      <span class="ge-bp-seo__intro-deco" aria-hidden="true"></span>
      <?php if (!empty($seo['kicker'])) : ?>
        <div class="ge-bp-seo__label">
          <span class="ge-bp-range__slash">\</span>
          <?php echo esc_html($seo['kicker']); ?>
          <span class="ge-bp-range__slash">\</span>
        </div>
      <?php endif; ?>

      <?php if (!empty($seo['title'])) : ?>
        <h2 class="ge-bp-seo__title"><?php echo esc_html($seo['title']); ?></h2>
        <span class="ge-bp-seo__underline" aria-hidden="true"></span>
      <?php endif; ?>

      <?php if (!empty($seo['paragraphs']) && is_array($seo['paragraphs'])) : ?>
        <div class="ge-bp-seo__lead">
          <?php foreach ($seo['paragraphs'] as $paragraph) : ?>
            <p><?php echo esc_html($paragraph); ?></p>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </header>

    <?php if (!empty($seo['sections']) && is_array($seo['sections'])) : ?>
      <div class="ge-bp-seo__sections">
        <?php foreach ($seo['sections'] as $section) : ?>
          <?php
          $type = 'prose';
          if (!empty($section['table']['rows']) && is_array($section['table']['rows'])) {
            $type = 'table';
          } elseif (!empty($section['items']) && is_array($section['items'])) {
            $first = reset($section['items']);
            $type = (is_array($first) && (!empty($first['label']) || !empty($first['text']))) ? 'features' : 'points';
          }
          $section_icon = !empty($section['icon']) ? $section['icon'] : '';
          ?>
          <section class="ge-bp-seo__panel ge-bp-seo__panel--<?php echo esc_attr($type); ?><?php echo $section_icon !== '' ? ' ge-bp-seo__panel--has-icon' : ''; ?>">
            <?php if (!empty($section['title']) || !empty($section['intro']) || $section_icon !== '') : ?>
              <div class="ge-bp-seo__panel-head">
                <?php if ($section_icon !== '') : ?>
                  <span class="ge-bp-seo__panel-icon" aria-hidden="true">
                    <?php echo ge_lucide_icon($section_icon); ?>
                  </span>
                <?php endif; ?>
                <div class="ge-bp-seo__panel-copy">
                  <?php if (!empty($section['title'])) : ?>
                    <h3 class="ge-bp-seo__panel-title"><?php echo esc_html($section['title']); ?></h3>
                  <?php endif; ?>
                  <?php if (!empty($section['intro'])) : ?>
                    <p class="ge-bp-seo__panel-intro"><?php echo esc_html($section['intro']); ?></p>
                  <?php endif; ?>
                </div>
              </div>
            <?php endif; ?>

            <?php if (!empty($section['paragraphs']) && is_array($section['paragraphs'])) : ?>
              <div class="ge-bp-seo__prose">
                <?php foreach ($section['paragraphs'] as $paragraph) : ?>
                  <p><?php echo esc_html($paragraph); ?></p>
                <?php endforeach; ?>
              </div>
            <?php endif; ?>

            <?php if (!empty($section['items']) && is_array($section['items'])) : ?>
              <?php if ($type === 'features') : ?>
                <?php $feature_count = count($section['items']); ?>
                <div class="ge-bp-seo__grid ge-bp-seo__grid--count-<?php echo esc_attr((string) $feature_count); ?>">
                  <?php foreach ($section['items'] as $item) : ?>
                    <?php
                    $icon = !empty($item['icon']) ? $item['icon'] : 'badge-check';
                    $label = !empty($item['label']) ? $item['label'] : '';
                    $text = !empty($item['text']) ? $item['text'] : '';
                    ?>
                    <article class="ge-bp-seo__cell">
                      <div class="ge-bp-seo__icon" aria-hidden="true">
                        <?php echo ge_lucide_icon($icon); ?>
                      </div>
                      <?php if ($label !== '') : ?>
                        <h4 class="ge-bp-seo__cell-title"><?php echo esc_html($label); ?></h4>
                      <?php endif; ?>
                      <?php if ($text !== '') : ?>
                        <p class="ge-bp-seo__cell-text"><?php echo esc_html($text); ?></p>
                      <?php endif; ?>
                    </article>
                  <?php endforeach; ?>
                </div>
              <?php else : ?>
                <?php $point_count = count($section['items']); ?>
                <ul class="ge-bp-seo__points ge-bp-seo__points--count-<?php echo esc_attr((string) $point_count); ?>">
                  <?php foreach ($section['items'] as $item) : ?>
                    <li>
                      <span class="ge-bp-seo__points-check" aria-hidden="true">
                        <?php echo ge_lucide_icon('check'); ?>
                      </span>
                      <span><?php echo esc_html(is_array($item) ? (!empty($item['text']) ? $item['text'] : '') : $item); ?></span>
                    </li>
                  <?php endforeach; ?>
                </ul>
              <?php endif; ?>
            <?php endif; ?>

            <?php if (!empty($section['table']['rows']) && is_array($section['table']['rows'])) : ?>
              <?php
              $headers = !empty($section['table']['headers']) && is_array($section['table']['headers'])
                ? $section['table']['headers']
                : array('Feature', 'Benefit');
              ?>
              <div class="ge-bp-seo__table-wrap">
                <table class="ge-bp-seo__table">
                  <thead>
                    <tr>
                      <th scope="col"><?php echo esc_html($headers[0]); ?></th>
                      <th scope="col"><?php echo esc_html(isset($headers[1]) ? $headers[1] : 'Benefit'); ?></th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($section['table']['rows'] as $row) : ?>
                      <?php $row_icon = !empty($row[2]) ? $row[2] : ''; ?>
                      <tr>
                        <td>
                          <?php if ($row_icon !== '') : ?>
                            <span class="ge-bp-seo__table-feature">
                              <span class="ge-bp-seo__table-icon" aria-hidden="true"><?php echo ge_lucide_icon($row_icon); ?></span>
                              <span><?php echo esc_html($row[0]); ?></span>
                            </span>
                          <?php else : ?>
                            <?php echo esc_html($row[0]); ?>
                          <?php endif; ?>
                        </td>
                        <td><?php echo esc_html($row[1]); ?></td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php endif; ?>
          </section>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($seo['closing'])) : ?>
      <aside class="ge-bp-seo__cta">
        <span class="ge-bp-seo__cta-accent" aria-hidden="true"></span>
        <a class="ge-bp-seo__cta-icon" href="<?php echo esc_url($phone_href); ?>" aria-label="Call Gautham Enterprises">
          <?php echo ge_lucide_icon('phone'); ?>
        </a>
        <p class="ge-bp-seo__cta-text"><?php echo esc_html($seo['closing']); ?></p>
        <span class="ge-bp-seo__cta-deco" aria-hidden="true">
          <?php
          $cta_arrow = (!empty($brand['slug']) && $brand['slug'] === 'luker') ? 'arrow-right' : 'arrow-down-right';
          echo ge_lucide_icon($cta_arrow);
          ?>
        </span>
      </aside>
    <?php endif; ?>
  </div>
</section>
