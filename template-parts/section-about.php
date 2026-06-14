<?php $features = array('Multi-Brand Electrical Dealer', 'On-Site Consultation', 'Bulk & Project Pricing', 'After-Sales Service'); ?>
<section class="ge-about ge-section-light ge-reveal" id="about" data-marker="about">
  <div class="ge-about__wash" aria-hidden="true"></div>
  <?php ge_image('assets/images/line-art-bg.png', '', array('class' => 'ge-about__lineart', 'loading' => 'lazy')); ?>
  <div class="ge-container ge-about__grid">
    <div class="ge-about__images">
      <div class="ge-about__blob" aria-hidden="true"></div>
      <div class="ge-about__main-img">
        <?php ge_image('assets/images/about-shop.jpg', 'Gautham Enterprises electrical showroom interior', array('loading' => 'lazy')); ?>
      </div>
      <div class="ge-about__float">
        <?php ge_image('assets/images/about-light.jpg', 'Modern designer pendant lighting', array('loading' => 'lazy')); ?>
        <button type="button" class="ge-about__play" aria-label="Play showcase" data-video-open>
          <span><?php echo ge_lucide_icon('play'); ?></span>
        </button>
      </div>
    </div>

    <div class="ge-about__copy-col">
      <span class="ge-kicker ge-kicker--brand"><?php echo ge_lucide_icon('sparkles'); ?> Why Choose Gautham Enterprises</span>
      <h2 class="ge-about__title">
        <?php echo esc_html(ge_field('about_title', ge_default_site_options()['about_title'])); ?>
      </h2>
      <p class="ge-about__lead">
        <?php echo esc_html(ge_field('about_body', ge_default_site_options()['about_body'])); ?>
      </p>
      <div class="ge-about__divider"></div>
      <ul class="ge-about__features">
        <?php foreach ($features as $feature) : ?>
          <li>
            <span class="ge-about__check"><?php echo ge_lucide_icon('check'); ?></span>
            <?php echo esc_html($feature); ?>
          </li>
        <?php endforeach; ?>
      </ul>
      <div class="ge-about__divider"></div>
      <div class="ge-about__cta-row">
        <a href="#contact" class="ge-btn-brand ge-btn-brand--about">
          More About Us
          <span class="ge-btn-brand__icon"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
        </a>
        <div class="ge-about__phone">
          <span class="ge-about__phone-icon"><?php echo ge_lucide_icon('phone'); ?></span>
          <div class="ge-about__phone-text">
            <div class="ge-about__phone-label">Call Us 24/7</div>
            <div class="ge-about__phone-number"><?php echo esc_html(ge_get_phone()); ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<div class="ge-modal" data-video-modal aria-hidden="true">
  <div class="ge-modal__inner">
    <button type="button" class="ge-modal__close" data-video-close aria-label="Close video"><?php echo ge_lucide_icon('x'); ?></button>
    <?php if (ge_asset_exists('assets/videos/showcase.mp4')) : ?>
      <video controls playsinline data-showcase-video src="<?php echo esc_url(ge_asset_uri('assets/videos/showcase.mp4')); ?>"></video>
    <?php endif; ?>
  </div>
</div>
