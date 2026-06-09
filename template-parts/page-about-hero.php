<?php
$home = esc_url(home_url('/'));
?>

<section class="ge-ap-hero">
  <?php
  ge_image('assets/images/about-hero.jpg', 'Gautham Enterprises showroom', array(
    'class' => 'ge-ap-hero__bg',
    'loading' => 'eager',
    'width' => '1920',
    'height' => '1080',
  ));
  ?>
  <div class="ge-ap-hero__overlay" aria-hidden="true"></div>

  <div class="ge-ap-hero__inner">
    <?php get_template_part('template-parts/navbar', null, array('transparent' => true)); ?>

    <div class="ge-ap-hero__title-wrap">
      <h1 class="ge-ap-hero__title">About Us</h1>
    </div>

    <div class="ge-ap-hero__bar">
      <div class="ge-container ge-ap-hero__bar-inner">
        <nav class="ge-ap-hero__crumbs" aria-label="Breadcrumb">
          <a href="<?php echo $home; ?>">Home</a>
          <span class="ge-ap-hero__crumb-dot" aria-hidden="true"></span>
          <span>About Us</span>
        </nav>
        <p class="ge-ap-hero__tagline">
          From a neighbourhood counter to a trusted multi-brand electrical destination.
        </p>
      </div>
    </div>
  </div>
</section>
