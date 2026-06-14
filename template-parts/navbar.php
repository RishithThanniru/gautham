<?php

$transparent = isset($args['transparent']) ? (bool) $args['transparent'] : true;

$nav_class = $transparent ? 'ge-nav' : 'ge-nav ge-nav--solid';

$logo_invert = $transparent ? ' is-inverted' : '';

$logo_id = get_theme_mod('custom_logo');

$logo_url = $logo_id ? wp_get_attachment_image_url($logo_id, 'full') : ge_asset_uri('assets/images/logo-ge.png');

$home = esc_url(home_url('/'));

?>



<header class="<?php echo esc_attr($nav_class); ?>">

  <div class="ge-nav__inner">

    <a class="ge-nav__logo" href="<?php echo $home; ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?> home">

      <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="<?php echo esc_attr(trim($logo_invert)); ?>">

    </a>



    <?php ge_render_primary_nav(); ?>



    <a href="<?php echo esc_url(home_url('/contact')); ?>" class="ge-btn-brand ge-nav__cta">

      Get Quote

      <span class="ge-btn-brand__icon"><?php echo ge_lucide_icon('arrow-up-right'); ?></span>

    </a>



    <button class="ge-nav__burger" type="button" aria-expanded="false" aria-controls="ge-mobile-menu" aria-label="Open menu">
      <span class="ge-nav__burger-label ge-nav__burger-label--open">Menu</span>
      <span class="ge-nav__burger-label ge-nav__burger-label--close" aria-hidden="true">Close</span>
    </button>

  </div>



  <div class="ge-nav__mobile" id="ge-mobile-menu" hidden>

    <button type="button" class="ge-nav__mobile-close" data-mobile-nav-close aria-label="Close menu">
      Close <?php echo ge_lucide_icon('x'); ?>
    </button>

    <?php ge_render_mobile_nav(); ?>

  </div>

</header>

