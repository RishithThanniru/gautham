<?php
$commitments = ge_get_about_commitments();
$home = esc_url(home_url('/'));
$last = count($commitments) - 1;
?>

<section class="ge-ap-commitment">
  <div class="ge-container">
    <div class="ge-ap-section-head ge-ap-section-head--light">
      <div class="ge-ap-section-head__label">
        <span class="ge-ap-kicker">
          <span class="ge-ap-kicker__mark">\</span>
          Our Commitment
          <span class="ge-ap-kicker__mark">\</span>
        </span>
      </div>
      <div class="ge-ap-section-head__title">
        <h2>We don't just sell electrical — we stand behind every switch, fan and metre of wire.</h2>
      </div>
      <div class="ge-ap-section-head__action">
        <a href="<?php echo $home; ?>#contact" class="ge-ap-btn ge-ap-btn--brand ge-ap-btn--sm">
          Know More
          <span class="ge-ap-btn__icon ge-ap-btn__icon--ink"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
        </a>
      </div>
    </div>

    <div class="ge-ap-commitment__grid">
      <div class="ge-ap-commitment__visual">
        <?php
        ge_image('assets/images/about-commitment.jpg', 'Installing a modern switch plate', array(
          'class' => 'ge-ap-commitment__img',
          'width' => '1024',
          'height' => '1024',
        ));
        ?>
      </div>

      <ol class="ge-ap-commitment__list">
        <?php foreach ($commitments as $i => $item) : ?>
          <li class="ge-ap-commitment__item<?php echo $i === $last ? ' is-last' : ''; ?>">
            <span class="ge-ap-commitment__num"><?php echo esc_html($item['n']); ?></span>
            <div>
              <h3 class="ge-ap-commitment__title"><?php echo esc_html($item['title']); ?></h3>
              <p class="ge-ap-commitment__body"><?php echo esc_html($item['body']); ?></p>
            </div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>
