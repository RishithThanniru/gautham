<?php
$slides = ge_get_hero_slides();
?>

<section class="ge-hero-wrap" id="home" aria-label="Featured brands hero">
  <div class="ge-hero-bg" data-hero-bg>
    <?php foreach ($slides as $i => $slide) : ?>
      <div class="ge-hero-bg__slide<?php echo $i === 0 ? ' is-active' : ''; ?>" data-hero-slide="<?php echo esc_attr($i); ?>">
        <?php
        $video_path = !empty($slide['video']) ? $slide['video'] : '';
        $has_video = $video_path && (ge_asset_exists($video_path) || ge_asset_json_path($video_path));
        if ($has_video) :
          $video_src = ge_asset_uri($video_path);
          ?>
          <video autoplay loop muted playsinline poster="<?php echo esc_url(ge_asset_uri($slide['poster'])); ?>">
            <source src="<?php echo esc_url($video_src); ?>" type="video/mp4">
          </video>
        <?php else : ?>
          <?php ge_image($slide['poster'], $slide['badge'], array('loading' => 'eager')); ?>
        <?php endif; ?>
      </div>
    <?php endforeach; ?>
    <div class="ge-hero-bg__overlay" aria-hidden="true"></div>
  </div>

  <div class="ge-hero-indicators" aria-hidden="true">
    <?php foreach ($slides as $i => $slide) : ?>
      <button type="button" aria-label="<?php echo esc_attr('Go to slide ' . ($i + 1)); ?>" data-hero-dot="<?php echo esc_attr($i); ?>" class="<?php echo $i === 0 ? 'is-active' : ''; ?>"></button>
    <?php endforeach; ?>
  </div>

  <?php get_template_part('template-parts/navbar', null, array('transparent' => true)); ?>

  <div class="ge-hero-content">
    <div class="ge-hero-content__inner">
    <?php foreach ($slides as $i => $slide) : ?>
      <div class="ge-hero-copy<?php echo $i === 0 ? ' is-active' : ''; ?>" data-hero-copy="<?php echo esc_attr($i); ?>" <?php echo $i !== 0 ? 'hidden' : ''; ?>>
        <div class="ge-hero-mark">
          <span class="ge-hero-mark__line" aria-hidden="true"></span>
          <span class="ge-hero-mark__word"><?php echo esc_html($slide['wordmark']); ?></span>
          <span class="ge-hero-mark__tag">· <?php echo esc_html($slide['tagline']); ?></span>
        </div>

        <h1 class="ge-hero-title">
          <span class="line-brand"><?php echo esc_html($slide['headline'][0]); ?></span>
          <span class="line-white"><?php echo esc_html($slide['headline'][1]); ?></span>
        </h1>

        <div class="ge-hero-dealer">
          <span class="ge-hero-dealer__dot" aria-hidden="true"></span>
          <?php echo esc_html($slide['dealer_label']); ?>
        </div>

        <div class="ge-hero-actions">
          <a href="#brands" class="ge-btn-brand">
            View Services
            <span class="ge-btn-brand__icon"><?php echo ge_icon('arrow-up-right'); ?></span>
          </a>

          <div class="ge-hero-reviews">
            <div class="ge-hero-avatars">
              <?php ge_image('assets/images/avatar-1.jpg', '', array('class' => 'ge-hero-avatars__img')); ?>
              <?php ge_image('assets/images/avatar-2.jpg', '', array('class' => 'ge-hero-avatars__img')); ?>
              <?php ge_image('assets/images/avatar-3.jpg', '', array('class' => 'ge-hero-avatars__img')); ?>
              <span class="ge-hero-avatars__more" aria-hidden="true">+</span>
            </div>
            <div class="ge-hero-reviews__text">
              <div class="ge-hero-reviews__label">
                <span class="ge-hero-reviews__star-white"><?php echo ge_icon('star'); ?></span> Reviews
              </div>
              <div class="ge-hero-reviews__rating">
                <span class="ge-hero-stars" aria-hidden="true">
                  <?php for ($s = 0; $s < 5; $s++) : echo ge_icon('star'); endfor; ?>
                </span>
                <span class="ge-hero-reviews__count">5k+ Clients</span>
              </div>
            </div>
          </div>
        </div>

        <p class="ge-hero-para"><?php echo esc_html($slide['paragraph']); ?></p>
      </div>
    <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="ge-brand-cards" aria-label="Brand selector">
  <div class="ge-brand-cards__grid">
    <?php foreach ($slides as $i => $slide) : ?>
      <button type="button" class="ge-brand-card<?php echo $i === 0 ? ' is-active' : ''; ?>" data-brand-card="<?php echo esc_attr($i); ?>">
        <div class="ge-brand-card__logo">
          <img src="<?php echo esc_url(ge_asset_uri($slide['logo'])); ?>" alt="<?php echo esc_attr($slide['brand']); ?> logo" loading="lazy">
        </div>
        <div class="ge-brand-card__foot">
          <h3><?php echo esc_html($slide['brand']); ?></h3>
          <p><?php echo esc_html($slide['category']); ?></p>
        </div>
      </button>
    <?php endforeach; ?>
  </div>
</section>
