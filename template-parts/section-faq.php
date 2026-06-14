<?php $faqs = ge_get_faqs(); ?>
<section class="ge-faq ge-reveal" id="faq" data-marker="faq">
  <div class="ge-faq__glow" aria-hidden="true"></div>
  <div class="ge-container ge-faq__grid">
    <div class="ge-faq__left">
      <div class="ge-faq__spotlight ge-reveal">
        <div class="ge-faq__img-glow" aria-hidden="true"></div>
        <div class="ge-faq__img-wrap">
          <?php ge_image('assets/images/faq-spotlight.png', 'Modern ceiling fan', array('loading' => 'lazy')); ?>
        </div>
        <div class="ge-faq__intro">
          <span class="ge-kicker ge-kicker--light"><?php echo ge_lucide_icon('help-circle'); ?> Frequently Asked Questions</span>
          <h2 class="ge-faq__title">
            Everything you need to know <br class="ge-faq__title-break" />
            about our products &amp; support.
          </h2>
        </div>
      </div>
      <div class="ge-faq__info-cards">
        <div class="ge-faq__info ge-reveal">
          <span class="ge-faq__info-icon"><?php echo ge_lucide_icon('shield-check'); ?></span>
          <h3>100% Genuine Brands</h3>
          <p>Sourced direct from authorised distributors with full warranty.</p>
        </div>
        <div class="ge-faq__info ge-reveal">
          <span class="ge-faq__info-icon"><?php echo ge_lucide_icon('headphones'); ?></span>
          <h3>After-Sales Support</h3>
          <p>Warranty help, replacement coordination, and practical guidance when you need it.</p>
        </div>
      </div>
    </div>

    <div class="ge-faq__list" data-faq-list>
      <?php foreach ($faqs as $i => $faq) : ?>
        <article class="ge-faq__item<?php echo $i === 0 ? ' is-open' : ''; ?>" data-faq-item>
          <button class="ge-faq__question" type="button" aria-expanded="<?php echo $i === 0 ? 'true' : 'false'; ?>">
            <span><?php echo esc_html($faq['q']); ?></span>
            <span class="ge-faq__toggle" aria-hidden="true">
              <span class="ge-faq__toggle-icon ge-faq__toggle-icon--minus" data-faq-icon-minus><?php echo ge_lucide_icon('minus'); ?></span>
              <span class="ge-faq__toggle-icon ge-faq__toggle-icon--plus" data-faq-icon-plus><?php echo ge_lucide_icon('plus'); ?></span>
            </span>
          </button>
          <div class="ge-faq__answer">
            <p><?php echo esc_html($faq['a']); ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
