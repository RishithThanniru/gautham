<?php
$values = ge_get_why_values();
$stats = ge_get_why_stats();
?>
<section class="ge-why ge-section-light ge-reveal" id="why" data-marker="why">
  <?php ge_image('assets/images/line-art-bg.png', '', array('class' => 'ge-why__lineart', 'loading' => 'lazy')); ?>
  <div class="ge-container">
    <div class="ge-why__grid">
      <div class="ge-why__image-wrap ge-reveal">
        <div class="ge-why__image-back" aria-hidden="true"></div>
        <?php ge_image('assets/images/why-choose.jpg', 'Gautham Enterprises product supply and distribution', array('loading' => 'lazy')); ?>
      </div>
      <div class="ge-why__copy ge-reveal">
        <span class="ge-kicker ge-kicker--brand"><?php echo ge_lucide_icon('zap'); ?> Why Gautham Enterprises</span>
        <h2 class="ge-why__title">
          Trusted supply partner for every <span class="ge-text-brand">project &amp; purchase.</span>
        </h2>
        <p class="ge-why__lead">
          From the first quote to the final delivery — we supply homes, hotels and workplaces with genuine electrical products backed by 5+ years of brand trust across South India.
        </p>
        <div class="ge-why__cards">
          <?php foreach ($values as $value) : ?>
            <div class="ge-why__card">
              <div class="ge-why__card-num"><?php echo ge_lucide_icon('badge-check'); ?> <?php echo esc_html($value['num']); ?></div>
              <h3><?php echo esc_html($value['title']); ?></h3>
              <p><?php echo esc_html($value['body']); ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div class="ge-why__stats ge-reveal">
      <?php foreach ($stats as $stat) : ?>
        <div class="ge-why__stat">
          <div class="ge-why__stat-value"><?php echo ge_lucide_icon('chart-no-axes-column'); ?> <?php echo esc_html($stat['value']); ?></div>
          <div class="ge-why__stat-label"><?php echo esc_html($stat['label']); ?></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
