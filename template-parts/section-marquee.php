<?php
$logos = array(
  array('name' => 'Honeywell', 'src' => 'assets/images/logo-honeywell.png'),
  array('name' => 'Atomberg', 'src' => 'assets/images/logo-atomberg.svg'),
  array('name' => 'Luker', 'src' => 'assets/images/logo-luker.svg'),
  array('name' => 'Polycab', 'src' => 'assets/images/logo-polycab.png'),
);
$loop = array_merge($logos, $logos, $logos);
?>
<section class="ge-marquee" aria-label="Partner brands">
  <div class="ge-marquee__label">We're proud to partner with best-in-class brands</div>
  <div class="ge-marquee__wrap">
    <div class="ge-marquee__track">
      <?php foreach ($loop as $i => $logo) : ?>
        <img src="<?php echo esc_url(ge_asset_uri($logo['src'])); ?>" alt="<?php echo esc_attr($logo['name']); ?>" loading="lazy">
      <?php endforeach; ?>
    </div>
  </div>
</section>
