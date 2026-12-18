<?php

$stats = ge_get_about_stats();

$home = esc_url(home_url('/'));

?>



<section class="ge-ap-who">

  <div class="ge-container">

    <div class="ge-ap-who__intro">

      <div class="ge-ap-who__copy">

        <span class="ge-ap-kicker">

          <span class="ge-ap-kicker__mark">\</span>

          Who We Are

          <span class="ge-ap-kicker__mark">\</span>

        </span>

        <h2 class="ge-ap-who__title">

          A trusted electrical dealer, committed to wiring stronger, safer, brighter spaces.

        </h2>

        <p class="ge-ap-who__lead">

          Founded in 2021 by Siddhartha Gandavarapu — with strategic guidance from Ramesh Kidambi —

          Gautham Enterprises began as a focused counter for honest, branded

          electricals. In close partnership with Aarti Switchgear, drawing on

          eight years of market experience, we now supply homes, hotels, factories

          and infrastructure projects across South India with Honeywell, Atomberg,

          Luker, Polycab and Skava — backed by on-floor expertise and after-sales care

          that keeps builders, electricians and homeowners coming back.

        </p>

      </div>



      <div class="ge-ap-who__stats">

        <?php foreach ($stats as $stat) : ?>

          <div class="ge-ap-stat ge-ap-stat--<?php echo esc_attr($stat['tone']); ?>">

            <?php echo ge_lucide_icon($stat['icon'], 'ge-ap-stat__watermark'); ?>

            <p class="ge-ap-stat__label"><?php echo esc_html($stat['label']); ?></p>

            <p class="ge-ap-stat__value">

              <?php echo esc_html($stat['value']); ?>

              <span class="ge-ap-stat__suffix"><?php echo esc_html($stat['suffix']); ?></span>

            </p>

            <p class="ge-ap-stat__sub"><?php echo esc_html($stat['sub']); ?></p>

          </div>

        <?php endforeach; ?>

      </div>

    </div>



    <div class="ge-ap-who__strip">

      <div class="ge-ap-who__visual">

        <?php

        ge_image('assets/images/about-shop.jpg', 'Gautham Enterprises showroom interior', array(

          'class' => 'ge-ap-who__img',

          'width' => '1024',

          'height' => '800',

        ));

        ?>

        <div class="ge-ap-who__badge" aria-hidden="true">

          <div class="ge-ap-who__badge-inner">

            <p class="ge-ap-who__badge-value">5+</p>

            <p class="ge-ap-who__badge-label">Years</p>

          </div>

        </div>

      </div>



      <div class="ge-ap-who__aside">

        <p class="ge-ap-who__aside-text">

          At Gautham Enterprises, we believe an electrical fit-out is not

          just hardware — it's the everyday experience of switching on a

          light, feeling the fan, charging a phone. We obsess over the

          small details so your space simply works, year after year.

        </p>

        <a href="<?php echo esc_url(home_url('/contact')); ?>" class="ge-ap-btn ge-ap-btn--ink">

          Get in Touch

          <span class="ge-ap-btn__icon"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>

        </a>

      </div>

    </div>

  </div>

</section>


