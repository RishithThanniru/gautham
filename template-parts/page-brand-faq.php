<?php
$brand = ge_get_brand_template_data();
if (!$brand || empty($brand['faqs']) || !is_array($brand['faqs'])) {
  return;
}

$faqs = $brand['faqs'];
$brand_name = !empty($brand['name']) ? $brand['name'] : 'Brand';
?>

<section class="ge-bp-faq" id="brand-faq" aria-labelledby="brand-faq-title">
  <div class="ge-container ge-bp-faq__inner">
    <div class="ge-bp-faq__head">
      <div class="ge-bp-seo__label">
        <span class="ge-bp-range__slash">\</span>
        FAQ
        <span class="ge-bp-range__slash">\</span>
      </div>
      <h2 id="brand-faq-title" class="ge-bp-faq__title">
        Frequently asked questions about <?php echo esc_html($brand_name); ?>
      </h2>
    </div>

    <div class="ge-bp-faq__list" data-faq-list>
      <?php foreach ($faqs as $i => $faq) : ?>
        <?php
        if (empty($faq['q']) || empty($faq['a'])) {
          continue;
        }
        $is_open = $i === 0;
        ?>
        <article class="ge-bp-faq__item<?php echo $is_open ? ' is-open' : ''; ?>" data-faq-item>
          <button class="ge-bp-faq__question" type="button" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
            <span><?php echo esc_html($faq['q']); ?></span>
            <span class="ge-bp-faq__toggle" aria-hidden="true">
              <span class="ge-bp-faq__toggle-icon ge-bp-faq__toggle-icon--minus"><?php echo ge_lucide_icon('minus'); ?></span>
              <span class="ge-bp-faq__toggle-icon ge-bp-faq__toggle-icon--plus"><?php echo ge_lucide_icon('plus'); ?></span>
            </span>
          </button>
          <div class="ge-bp-faq__answer">
            <p><?php echo esc_html($faq['a']); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
