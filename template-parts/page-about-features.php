<?php
$features = ge_get_about_features();
$home = esc_url(home_url('/'));
?>

<section class="ge-ap-features">
  <div class="ge-container">
    <div class="ge-ap-section-head">
      <div class="ge-ap-section-head__label">
        <span class="ge-ap-pill ge-ap-pill--outline">
          <span class="ge-ap-pill__line" aria-hidden="true"></span>
          Our Features
        </span>
      </div>
      <div class="ge-ap-section-head__title">
        <h2>We deliver more than promises — we wire spaces with purpose and precision.</h2>
      </div>
      <div class="ge-ap-section-head__action">
        <a href="<?php echo $home; ?>#contact" class="ge-ap-btn ge-ap-btn--brand ge-ap-btn--sm">
          Know More
          <span class="ge-ap-btn__icon ge-ap-btn__icon--ink"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
        </a>
      </div>
    </div>

    <div class="ge-ap-features__grid">
      <div class="ge-ap-features__visual">
        <?php
        ge_image('assets/images/about-features.jpg', 'Modern interior fitted with Gautham Enterprises products', array(
          'class' => 'ge-ap-features__img',
          'width' => '1024',
          'height' => '1280',
        ));
        ?>
      </div>

      <div class="ge-ap-features__cards">
        <?php foreach ($features as $feature) : ?>
          <article class="ge-ap-feature ge-ap-feature--<?php echo esc_attr($feature['tone']); ?>">
            <div class="ge-ap-feature__top">
              <div class="ge-ap-feature__icon-wrap">
                <?php echo ge_lucide_icon('sparkles'); ?>
              </div>
              <span class="ge-ap-feature__num"><?php echo esc_html($feature['n']); ?></span>
            </div>
            <div class="ge-ap-feature__rule" aria-hidden="true"></div>
            <h3 class="ge-ap-feature__title"><?php echo esc_html($feature['title']); ?></h3>
            <p class="ge-ap-feature__body"><?php echo esc_html($feature['body']); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
