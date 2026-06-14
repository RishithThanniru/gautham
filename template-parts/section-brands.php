<?php $brands = ge_get_brands_grid(); ?>
<section class="ge-brands ge-section-light ge-reveal" id="brands" data-marker="brands">
  <?php ge_image('assets/images/line-art-bg.png', '', array('class' => 'ge-brands__lineart', 'loading' => 'lazy')); ?>
  <div class="ge-container">
    <div class="ge-brands__head">
      <div class="ge-brands__divider-row">
        <span aria-hidden="true"></span>
        <span class="ge-eyebrow"><?php echo ge_lucide_icon('cable'); ?> Brand Partners</span>
        <span aria-hidden="true"></span>
      </div>
      <h2 class="ge-section-title ge-section-title--lg">
        Genuine products from the brands India trusts.
      </h2>
    </div>
    <div class="ge-brands__grid">
      <?php foreach ($brands as $brand) : ?>
        <a href="<?php echo esc_url(home_url('/brands/' . $brand['slug'])); ?>" class="ge-brands__card ge-reveal">
          <div class="ge-brands__card-img">
            <img src="<?php echo esc_url(ge_asset_uri($brand['logo'])); ?>" alt="<?php echo esc_attr($brand['name']); ?> logo" loading="lazy">
          </div>
          <div class="ge-brands__card-foot">
            <h3><?php echo esc_html($brand['name']); ?></h3>
            <p><?php echo esc_html($brand['tagline']); ?></p>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
