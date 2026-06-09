<?php
$brand = get_query_var('ge_brand_data');
if (!$brand) {
  return;
}

$home = esc_url(home_url('/'));
?>

<section class="ge-bp-cta">
  <div class="ge-container ge-bp-cta__inner">
    <div>
      <span class="ge-bp-cta__eyebrow">
        <?php echo ge_lucide_icon('sparkles'); ?>
        Authorised Dealer
      </span>
      <h2 class="ge-bp-cta__title"><?php echo esc_html($brand['cta_title']); ?></h2>
    </div>
    <a href="<?php echo $home; ?>#contact" class="ge-ap-btn ge-ap-btn--brand ge-ap-btn--lg">
      Request a Quote
      <span class="ge-ap-btn__icon ge-ap-btn__icon--ink"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
    </a>
  </div>
</section>
