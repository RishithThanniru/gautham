<?php
$brand = get_query_var('ge_brand_data');
if (!$brand || empty($brand['series'])) {
  return;
}

foreach ($brand['series'] as $i => $series) :
  $reverse = $i % 2 === 1;
  $bg_class = 'ge-bp-series--' . $series['bg'];
  $tone_class = 'ge-bp-series--tone-' . $series['tone'];
  $eyebrow_class = 'ge-bp-series__eyebrow--' . $series['eyebrow_tone'];
  ?>
  <section
    id="<?php echo esc_attr($series['id']); ?>"
    class="ge-bp-series <?php echo esc_attr($bg_class . ' ' . $tone_class); ?>"
  >
    <div class="ge-container ge-bp-series__inner<?php echo $reverse ? ' ge-bp-series__inner--reverse' : ''; ?>">
      <div class="ge-bp-series__copy">
        <span class="ge-bp-series__eyebrow <?php echo esc_attr($eyebrow_class); ?>">
          <?php echo esc_html($series['eyebrow']); ?>
        </span>
        <h2 class="ge-bp-series__name"><?php echo esc_html($series['name']); ?></h2>
        <p class="ge-bp-series__blurb"><?php echo esc_html($series['blurb']); ?></p>

        <div class="ge-bp-series__features">
          <h3 class="ge-bp-series__features-label">Features</h3>
          <ul class="ge-bp-series__list">
            <?php foreach ($series['features'] as $feature) : ?>
              <li>
                <span class="ge-bp-series__bullet" aria-hidden="true"></span>
                <span><?php echo esc_html($feature); ?></span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

      <div class="ge-bp-series__visual">
        <div class="ge-bp-series__visual-glow" aria-hidden="true"></div>
        <?php
        ge_image($series['image'], $series['name'], array(
          'class' => 'ge-bp-series__img',
          'width' => '800',
          'height' => '800',
        ));
        ?>
      </div>
    </div>
  </section>
<?php endforeach; ?>
