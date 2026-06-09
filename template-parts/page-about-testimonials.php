<?php
$testimonials = ge_get_about_testimonials();
$logos = ge_get_about_brand_logos();
?>

<section class="ge-ap-testimonials">
  <div class="ge-container">
    <div class="ge-ap-testimonials__grid">
      <div class="ge-ap-testimonials__intro">
        <span class="ge-ap-kicker">
          <span class="ge-ap-kicker__mark">\</span>
          Testimonials
          <span class="ge-ap-kicker__mark">\</span>
        </span>
        <h2 class="ge-ap-testimonials__title">
          Trusted by homeowners,<br>
          builders &amp; contractors
        </h2>
        <p class="ge-ap-testimonials__blurb">
          Our customers trust us for genuine products, fair pricing and
          after-sales that actually picks up the phone.
        </p>
        <?php echo ge_lucide_icon('quote', 'ge-ap-testimonials__quote-icon'); ?>
      </div>

      <div class="ge-ap-testimonials__carousel" data-about-testimonials data-interval="5000">
        <?php foreach ($testimonials as $i => $t) : ?>
          <div class="ge-ap-testimonials__slide" data-slide="<?php echo (int) $i; ?>"<?php echo $i ? ' hidden' : ''; ?>>
            <blockquote class="ge-ap-testimonials__quote">
              &ldquo;<?php echo esc_html($t['quote']); ?>&rdquo;
            </blockquote>
            <div class="ge-ap-testimonials__rule" aria-hidden="true"></div>
            <div class="ge-ap-testimonials__meta">
              <div class="ge-ap-testimonials__person">
                <?php ge_image($t['avatar'], $t['name'], array('class' => 'ge-ap-testimonials__avatar', 'width' => '56', 'height' => '56')); ?>
                <div>
                  <p class="ge-ap-testimonials__name"><?php echo esc_html($t['name']); ?></p>
                  <p class="ge-ap-testimonials__role"><?php echo esc_html($t['role']); ?></p>
                </div>
              </div>
              <div class="ge-ap-testimonials__nav">
                <button type="button" class="ge-ap-testimonials__btn" data-testimonial-prev aria-label="Previous testimonial">
                  <?php echo ge_lucide_icon('arrow-left'); ?>
                </button>
                <button type="button" class="ge-ap-testimonials__btn" data-testimonial-next aria-label="Next testimonial">
                  <?php echo ge_lucide_icon('arrow-right'); ?>
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="ge-ap-testimonials__brands">
      <div class="ge-ap-testimonials__brands-label">
        <span>we're proud to partner with best-in-class brands</span>
      </div>
      <div class="ge-ap-testimonials__logos">
        <?php foreach ($logos as $logo) : ?>
          <div class="ge-ap-testimonials__logo">
            <img src="<?php echo esc_url(ge_asset_uri($logo)); ?>" alt="Brand partner" loading="lazy">
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
