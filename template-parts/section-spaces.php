<?php $spaces = ge_get_spaces(); ?>
<section class="ge-spaces ge-section-light ge-reveal" id="spaces" data-marker="spaces">
  <?php ge_image('assets/images/line-art-bg.png', '', array('class' => 'ge-spaces__lineart', 'loading' => 'lazy')); ?>
  <div class="ge-container">
    <div class="ge-spaces__head">
      <div class="ge-brands__divider-row">
        <span aria-hidden="true"></span>
        <span class="ge-eyebrow"><?php echo ge_lucide_icon('sparkles'); ?> The Spaces We Power</span>
        <span aria-hidden="true"></span>
      </div>
      <h2 class="ge-section-title ge-section-title--lg ge-spaces__title">
        From compact studios to sprawling factories — <br class="ge-spaces__title-break" />
        we wire every kind of space.
      </h2>
    </div>
    <div class="ge-spaces__grid">
      <?php foreach ($spaces as $space) : ?>
        <article class="ge-spaces__item ge-reveal">
          <span class="ge-spaces__icon"><?php echo ge_lucide_icon($space['icon'], 'ge-lucide--thin'); ?></span>
          <h3><?php echo esc_html($space['name']); ?></h3>
          <p><?php echo esc_html($space['count']); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
