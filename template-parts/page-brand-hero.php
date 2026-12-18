<?php
$brand = ge_get_brand_template_data();
if (!$brand) {
  return;
}

$home = esc_url(home_url('/'));
$video_path = !empty($brand['hero_video']) ? $brand['hero_video'] : '';
$has_video = $video_path && (ge_asset_exists($video_path) || ge_asset_json_path($video_path));
$video_src = $has_video ? ge_asset_uri($video_path) : '';
?>

<section class="ge-bp-hero">
  <?php if ($has_video) : ?>
    <video class="ge-bp-hero__bg" autoplay loop muted playsinline>
      <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
    </video>
  <?php else : ?>
    <?php
    ge_image('assets/images/brand-' . $brand['slug'] . '.jpg', $brand['name'], array(
      'class' => 'ge-bp-hero__bg',
      'loading' => 'eager',
    ));
    ?>
  <?php endif; ?>
  <div class="ge-bp-hero__overlay" aria-hidden="true"></div>

  <div class="ge-bp-hero__inner">
    <?php get_template_part('template-parts/navbar', null, array('transparent' => true)); ?>

    <div class="ge-bp-hero__title-wrap">
      <h1 class="ge-bp-hero__title"><?php echo esc_html($brand['hero_title']); ?></h1>
    </div>

    <div class="ge-bp-hero__bar">
      <div class="ge-container ge-bp-hero__bar-inner">
        <nav class="ge-bp-hero__crumbs" aria-label="Breadcrumb">
          <a href="<?php echo $home; ?>">Home</a>
          <span class="ge-bp-hero__crumb-dot" aria-hidden="true"></span>
          <?php if (!empty($brand['parent_crumb'])) : ?>
            <a href="<?php echo esc_url($brand['parent_crumb']['url']); ?>"><?php echo esc_html($brand['parent_crumb']['label']); ?></a>
            <span class="ge-bp-hero__crumb-dot" aria-hidden="true"></span>
          <?php endif; ?>
          <span><?php echo esc_html($brand['breadcrumb']); ?></span>
        </nav>
        <p class="ge-bp-hero__tagline"><?php echo esc_html($brand['hero_tagline']); ?></p>
      </div>
    </div>
  </div>
</section>
