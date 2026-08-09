<?php
$brand = ge_get_brand_template_data();
if (!$brand) {
  return;
}

$home = esc_url(home_url('/'));
$has_headline = !empty($brand['range_headline']);
?>

<section class="ge-bp-range">
  <div class="ge-container">
    <div class="ge-bp-range__head<?php echo $has_headline ? '' : ' ge-bp-range__head--bare'; ?>">
      <div class="ge-bp-range__label-col">
        <div class="ge-bp-range__label">
          <span class="ge-bp-range__slash">\</span>
          <?php echo esc_html($brand['range_label']); ?>
          <span class="ge-bp-range__slash">\</span>
        </div>
      </div>
      <?php if ($has_headline) : ?>
      <div class="ge-bp-range__title-col">
        <h2 class="ge-bp-range__title"><?php echo esc_html($brand['range_headline']); ?></h2>
      </div>
      <?php endif; ?>
      <div class="ge-bp-range__deco-col" aria-hidden="true">
        <?php echo ge_lucide_icon('arrow-down-right', 'ge-bp-range__deco'); ?>
      </div>
    </div>

    <div class="ge-bp-range__grid">
      <?php foreach ($brand['categories'] as $idx => $cat) : ?>
        <article class="ge-bp-card">
          <div class="ge-bp-card__media">
            <?php
            ge_image($cat['image'], $cat['name'], array(
              'class' => 'ge-bp-card__img',
            ));
            ?>
          </div>
          <div class="ge-bp-card__body">
            <div class="ge-bp-card__top">
              <h3 class="ge-bp-card__name"><?php echo esc_html($cat['name']); ?></h3>
              <span class="ge-bp-card__num"><?php echo esc_html(str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)); ?></span>
            </div>
            <p class="ge-bp-card__desc"><?php echo esc_html($cat['desc']); ?></p>
            <div class="ge-bp-card__actions">
              <a href="#contact" class="ge-bp-card__btn ge-bp-card__btn--ink">Get Quote</a>
              <a href="#<?php echo esc_attr($cat['id']); ?>" class="ge-bp-card__btn ge-bp-card__btn--outline">
                View Range
                <?php echo ge_lucide_icon('arrow-up-right'); ?>
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
