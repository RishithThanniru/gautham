<?php
$defaults = ge_default_site_options();
$home = esc_url(home_url('/'));
?>

<section class="ge-cp-hero">
  <?php
  ge_image('assets/images/contact-hero.jpg', 'Gautham Enterprises showroom', array(
    'class' => 'ge-cp-hero__bg',
    'loading' => 'eager',
    'width' => '1920',
    'height' => '1080',
  ));
  ?>
  <div class="ge-cp-hero__overlay" aria-hidden="true"></div>

  <div class="ge-cp-hero__inner">
    <?php get_template_part('template-parts/navbar', null, array('transparent' => true)); ?>

    <div class="ge-cp-hero__title-wrap">
      <h1 class="ge-cp-hero__title">Contact Us</h1>
    </div>

    <div class="ge-cp-hero__bar">
      <div class="ge-container ge-cp-hero__bar-inner">
        <nav class="ge-cp-hero__crumbs" aria-label="Breadcrumb">
          <a href="<?php echo $home; ?>">Home</a>
          <span class="ge-cp-hero__crumb-dot" aria-hidden="true"></span>
          <span>Contact Us</span>
        </nav>
        <p class="ge-cp-hero__tagline">
          <?php echo esc_html(ge_field('contact_page_tagline', $defaults['contact_page_tagline'])); ?>
        </p>
      </div>
    </div>
  </div>
</section>
