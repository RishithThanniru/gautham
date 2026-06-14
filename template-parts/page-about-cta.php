<?php
$home = esc_url(home_url('/'));
?>

<section class="ge-ap-cta">
  <div class="ge-container ge-ap-cta__inner">
    <div>
      <span class="ge-ap-cta__eyebrow">
        <?php echo ge_lucide_icon('sparkles'); ?>
        Multi-Brand Dealer
      </span>
      <h2 class="ge-ap-cta__title">Planning a build or renovation? Let's spec it together.</h2>
    </div>
    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="ge-ap-btn ge-ap-btn--brand ge-ap-btn--lg">
      Talk To Our Team
      <span class="ge-ap-btn__icon ge-ap-btn__icon--ink"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
    </a>
  </div>
</section>
