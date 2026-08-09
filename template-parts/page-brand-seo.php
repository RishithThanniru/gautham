<?php
$brand = ge_get_brand_template_data();
if (!$brand || empty($brand['seo'])) {
  return;
}

$seo = $brand['seo'];
?>

<section class="ge-bp-seo">
  <div class="ge-container ge-bp-seo__inner">
    <?php if (!empty($seo['kicker'])) : ?>
      <div class="ge-bp-seo__label">
        <span class="ge-bp-range__slash">\</span>
        <?php echo esc_html($seo['kicker']); ?>
        <span class="ge-bp-range__slash">\</span>
      </div>
    <?php endif; ?>

    <?php if (!empty($seo['title'])) : ?>
      <h2 class="ge-bp-seo__title"><?php echo esc_html($seo['title']); ?></h2>
    <?php endif; ?>

    <?php if (!empty($seo['paragraphs']) && is_array($seo['paragraphs'])) : ?>
      <div class="ge-bp-seo__lead">
        <?php foreach ($seo['paragraphs'] as $paragraph) : ?>
          <p><?php echo esc_html($paragraph); ?></p>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($seo['sections']) && is_array($seo['sections'])) : ?>
      <?php foreach ($seo['sections'] as $section) : ?>
        <div class="ge-bp-seo__block">
          <?php if (!empty($section['title'])) : ?>
            <h3 class="ge-bp-seo__heading"><?php echo esc_html($section['title']); ?></h3>
          <?php endif; ?>

          <?php if (!empty($section['intro'])) : ?>
            <p class="ge-bp-seo__intro"><?php echo esc_html($section['intro']); ?></p>
          <?php endif; ?>

          <?php if (!empty($section['paragraphs']) && is_array($section['paragraphs'])) : ?>
            <?php foreach ($section['paragraphs'] as $paragraph) : ?>
              <p><?php echo esc_html($paragraph); ?></p>
            <?php endforeach; ?>
          <?php endif; ?>

          <?php if (!empty($section['items']) && is_array($section['items'])) : ?>
            <ul class="ge-bp-seo__list">
              <?php foreach ($section['items'] as $item) : ?>
                <li>
                  <?php if (is_array($item)) : ?>
                    <?php if (!empty($item['label'])) : ?>
                      <strong><?php echo esc_html($item['label']); ?></strong>
                      <?php if (!empty($item['text'])) : ?>
                        <span> — <?php echo esc_html($item['text']); ?></span>
                      <?php endif; ?>
                    <?php elseif (!empty($item['text'])) : ?>
                      <?php echo esc_html($item['text']); ?>
                    <?php endif; ?>
                  <?php else : ?>
                    <?php echo esc_html($item); ?>
                  <?php endif; ?>
                </li>
              <?php endforeach; ?>
            </ul>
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
                    <tr>
                      <td><?php echo esc_html($row[0]); ?></td>
                      <td><?php echo esc_html($row[1]); ?></td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <?php if (!empty($seo['closing'])) : ?>
      <p class="ge-bp-seo__closing"><?php echo esc_html($seo['closing']); ?></p>
    <?php endif; ?>
  </div>
</section>
