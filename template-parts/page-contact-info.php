<?php
$defaults = ge_default_site_options();
$cards = ge_get_contact_info_cards();
?>

<section class="ge-cp-info ge-reveal">
  <div class="ge-container">
    <div class="ge-cp-info__grid">
      <div class="ge-cp-info__visual">
        <?php
        ge_image('assets/images/contact-info.jpg', 'Customer service at Gautham Enterprises', array(
          'class' => 'ge-cp-info__img',
          'width' => '1024',
          'height' => '1280',
        ));
        ?>
      </div>

      <div class="ge-cp-info__content">
        <span class="ge-cp-info__kicker">
          <span class="ge-cp-info__kicker-mark">\</span>
          Get in Touch
          <span class="ge-cp-info__kicker-mark">\</span>
        </span>

        <h2 class="ge-cp-info__heading">
          <?php echo esc_html(ge_field('contact_page_heading', $defaults['contact_page_heading'])); ?>
        </h2>

        <div class="ge-cp-info__cards">
          <?php foreach ($cards as $card) : ?>
            <div class="ge-cp-info__card">
              <div class="ge-cp-info__card-icon">
                <?php echo ge_lucide_icon($card['icon']); ?>
              </div>
              <h3 class="ge-cp-info__card-title"><?php echo esc_html($card['title']); ?></h3>
              <div class="ge-cp-info__card-lines">
                <?php foreach ($card['lines'] as $line) : ?>
                  <?php if (($card['type'] ?? 'text') === 'email') : ?>
                    <p><a href="mailto:<?php echo esc_attr($line); ?>"><?php echo esc_html($line); ?></a></p>
                  <?php elseif (($card['type'] ?? 'text') === 'phone') : ?>
                    <p><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', $line)); ?>"><?php echo esc_html($line); ?></a></p>
                  <?php else : ?>
                    <p><?php echo esc_html($line); ?></p>
                  <?php endif; ?>
                <?php endforeach; ?>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>
