<?php
$map_url = ge_get_map_url();
?>

<section class="ge-ap-story">
  <div class="ge-container ge-ap-story__inner">
    <div class="ge-ap-story__copy">
      <span class="ge-ap-kicker">
        <span class="ge-ap-kicker__mark">\</span>
        Our Story
        <span class="ge-ap-kicker__mark">\</span>
      </span>
      <h2 class="ge-ap-story__title">Built on trust, partnership and everyday detail.</h2>
      <p>
        What started in 2021 as a clear promise — genuine products, honest advice,
        reliable supply — has grown into a showroom and project desk trusted across
        Secunderabad and beyond.
      </p>
      <p>
        Founded by <strong>Siddu</strong>, with the guidance of <strong>Ramesh</strong> and <strong>Kidambi</strong>,
        Gautham Enterprises works hand in hand with <strong>Aarti Switchgear</strong>,
        bringing eight years of wholesale market experience to every counter conversation
        and site delivery. Together we supply electrical departments across residential,
        commercial and industrial projects — switches, fans, lighting and wire, specified
        correctly and delivered on time.
      </p>
      <p>
        Our 2,500 sq.ft showroom lets you compare finishes, discuss load requirements,
        and walk out with confidence — whether you are wiring one room or an entire tower.
      </p>
    </div>
    <div class="ge-ap-story__location">
      <h3>Visit us</h3>
      <p class="ge-ap-story__company">Aarti Switchgear Pvt Ltd</p>
      <address>
        Shop No-141/13, Durga Bhavan, Near Bible House,<br>
        RP Road, Rashtrapati Road,<br>
        Secunderabad-500003, Telangana
      </address>
      <?php if ($map_url) : ?>
        <a href="<?php echo esc_url($map_url); ?>" class="ge-ap-btn ge-ap-btn--ink ge-ap-story__map" target="_blank" rel="noopener noreferrer">
          Open in Maps
          <span class="ge-ap-btn__icon"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</section>
