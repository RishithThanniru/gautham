<?php
$page = ge_get_brand_template_data();
if (!$page || empty($page['intro'])) {
  return;
}

$intro = $page['intro'];
?>

<section class="ge-bp-intro">
  <div class="ge-container ge-bp-intro__inner">
    <div class="ge-bp-intro__label">
      <span class="ge-bp-range__slash">\</span>
      <?php echo esc_html($intro['kicker']); ?>
      <span class="ge-bp-range__slash">\</span>
    </div>
    <h2 class="ge-bp-intro__title"><?php echo esc_html($intro['title']); ?></h2>
    <p class="ge-bp-intro__body"><?php echo esc_html($intro['body']); ?></p>
  </div>
</section>
