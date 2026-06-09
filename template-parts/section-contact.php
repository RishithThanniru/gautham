<section class="ge-contact ge-section-light ge-reveal" id="contact" data-marker="contact">

  <div class="ge-contact__glow" aria-hidden="true"></div>

  <div class="ge-container" style="position:relative;">

    <div class="ge-contact__banner">

      <div>

        <span class="ge-kicker ge-kicker--dark"><?php echo ge_lucide_icon('mail'); ?> Get in touch</span>

        <h2 class="ge-contact__headline">

          Switch on.<br>

          Light up.<br>

          <span class="ge-contact__headline-muted">Let's talk.</span>

        </h2>

        <p class="ge-contact__intro">
          <?php echo esc_html(ge_field('contact_intro', ge_default_site_options()['contact_intro'])); ?>
        </p>

      </div>

      <div class="ge-contact__visual">

        <div class="ge-contact__bulb-glow" data-contact-glow aria-hidden="true"></div>

        <?php ge_image('assets/images/brands-spotlight.png', 'Smart switch panel and pendant lamp', array('class' => 'ge-contact__img', 'width' => '1024', 'height' => '1024')); ?>

      </div>

    </div>



    <div class="ge-contact__form-wrap" data-contact-form-wrap>

      <?php ge_render_contact_form(); ?>

    </div>

  </div>

</section>

