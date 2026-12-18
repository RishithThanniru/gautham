<?php

$useful_links = array(

  array('label' => 'Home', 'href' => home_url('/')),

  array('label' => 'About Us', 'href' => home_url('/about')),

  array('label' => 'Blog', 'href' => ge_get_blog_url()),

  array('label' => 'Contact Us', 'href' => home_url('/contact')),

);

$brand_links = array(

  array('label' => 'Luker Lighting', 'href' => home_url('/brands/luker')),

  array('label' => 'Honeywell Switches', 'href' => home_url('/brands/honeywell')),

  array('label' => 'Atomberg Fans', 'href' => home_url('/brands/atomberg')),

  array('label' => 'Polycab Wires', 'href' => home_url('/brands/polycab')),

  array('label' => 'Skava Switches', 'href' => home_url('/brands/skava')),

);

?>

<footer class="ge-footer" id="footer">

  <?php ge_image('assets/images/line-art-bg.png', '', array('class' => 'ge-footer__lineart', 'loading' => 'lazy')); ?>

  <div class="ge-footer__inner ge-container">

    <div class="ge-footer__cta-label">

      <span class="ge-kicker ge-kicker--light"><?php echo ge_lucide_icon('sparkles'); ?> Let's Light Up Your Space</span>

    </div>



    <h2 class="ge-footer__wordmark" aria-label="Gautham Enterprises">

      <span class="line-1">GAUTHAM</span>

      <span class="line-2">ENTERPRISES</span>

    </h2>



    <div class="ge-footer__btns">

      <a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', ge_get_phone())); ?>" class="ge-footer__btn ge-footer__btn--brand"><?php echo ge_lucide_icon('phone'); ?> Call <?php echo esc_html(ge_get_phone()); ?></a>

      <a href="mailto:<?php echo esc_attr(ge_get_email()); ?>" class="ge-footer__btn ge-footer__btn--outline"><?php echo ge_lucide_icon('mail'); ?> Email Us</a>

      <a href="/contact" class="ge-footer__btn ge-footer__btn--white">Get a Quote <?php echo ge_lucide_icon('arrow-up-right'); ?></a>

    </div>



    <div class="ge-footer__cols">

      <div>

        <div class="ge-footer__brand-box">

          <span class="ge-footer__brand-mark">GE</span>

          Gautham Enterprises

        </div>

        <p class="ge-footer__blurb">

          Trusted electrical partner since 2021 — premium switches, lighting, BLDC fans and certified wiring for homes, hotels and factories across South India.

        </p>

        <div class="ge-footer__social">

          <a href="https://www.facebook.com/GauthamEnterprises" aria-label="Facebook" target="_blank" rel="noopener noreferrer"><?php echo ge_lucide_icon('facebook'); ?></a>

          <a href="https://www.instagram.com/gauthamenterprises/" aria-label="Instagram" target="_blank" rel="noopener noreferrer"><?php echo ge_lucide_icon('instagram'); ?></a>

          <a href="#" aria-label="LinkedIn" target="_blank" rel="noopener noreferrer"><?php echo ge_lucide_icon('linkedin'); ?></a>

          <a href="#" aria-label="YouTube" target="_blank" rel="noopener noreferrer"><?php echo ge_lucide_icon('youtube'); ?></a>

        </div>

      </div>



      <div class="ge-footer__col">

        <h3>Useful Links</h3>

        <ul>

          <?php foreach ($useful_links as $link) : ?>

            <li><a href="<?php echo esc_url($link['href']); ?>"><?php echo esc_html($link['label']); ?></a></li>

          <?php endforeach; ?>

        </ul>

      </div>



      <div class="ge-footer__col">

        <h3>Our Brands</h3>

        <ul>

          <?php foreach ($brand_links as $link) : ?>

            <li><a href="<?php echo esc_url($link['href']); ?>"><?php echo esc_html($link['label']); ?></a></li>

          <?php endforeach; ?>

        </ul>

      </div>



      <div class="ge-footer__col ge-footer__contact">

        <h3>Contact Us</h3>

        <ul>

          <li><?php echo ge_lucide_icon('map-pin'); ?><span><?php if (ge_get_map_url()) : ?><a href="<?php echo esc_url(ge_get_map_url()); ?>" target="_blank" rel="noopener noreferrer"><?php echo ge_get_address_html(); ?></a><?php else : ?><?php echo ge_get_address_html(); ?><?php endif; ?></span></li>

          <li><?php echo ge_lucide_icon('phone'); ?><a href="tel:<?php echo esc_attr(preg_replace('/\s+/', '', ge_get_phone())); ?>"><?php echo esc_html(ge_get_phone()); ?></a></li>

          <li><?php echo ge_lucide_icon('mail'); ?><a href="mailto:<?php echo esc_attr(ge_get_email()); ?>"><?php echo esc_html(ge_get_email()); ?></a></li>

        </ul>

      </div>

    </div>



    <div class="ge-footer__bar">

      <span class="ge-footer__copy">&copy; <?php echo esc_html(gmdate('Y')); ?> Gautham Enterprises. All rights reserved.</span>

      <span class="ge-footer__bar-links">

        <a href="<?php echo esc_url(home_url('/privacy-policy')); ?>">Privacy</a>

        <a href="<?php echo esc_url(home_url('/terms')); ?>">Terms</a>

        <a href="<?php echo esc_url(home_url('/warranty')); ?>">Warranty</a>

      </span>

      <p class="ge-footer__credit">

        Digital growth partner —

        <a

          href="https://www.wimira.com/"

          target="_blank"

          rel="noopener"

          title="Wimira Digital — digital growth partner for web, UX/UI, SEO, GEO, content &amp; technology"

          aria-label="Digital growth partner Wimira Digital — web design, development, UX/UI, SEO, GEO and growth services"

        >Wimira Digital</a>

      </p>

    </div>

  </div>

</footer>

