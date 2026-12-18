<?php
$hero_slides = array(
  array(
    'brand' => 'Honeywell',
    'category' => 'Smart Switching',
    'title' => "Stay Connected With Your Home,<br>From Anywhere",
    'description' => 'Premium smart switching and automation systems for villas, hospitality and premium interiors.',
    'cta_primary' => 'Explore Honeywell',
    'cta_secondary' => 'View Catalog',
    'card_title' => 'Honeywell',
    'card_subtitle' => 'Premium Switches',
    'mood' => 'is-red',
    'image' => get_template_directory_uri() . '/assets/images/gm-placeholders/gm-ref-02.jpg',
    'alt' => 'Premium modular switch placeholder',
  ),
  array(
    'brand' => 'Luker',
    'category' => 'Architectural Lighting',
    'title' => 'Living Made Bright',
    'description' => 'Premium lighting systems for villas, hospitality, commercial interiors and premium spaces.',
        'cta_primary' => 'Explore LED Lights',
    'cta_secondary' => 'View Products',
    'card_title' => 'Luker',
    'card_subtitle' => 'Architectural Lighting',
    'mood' => 'is-amber',
    'image' => get_template_directory_uri() . '/assets/images/gm-placeholders/all/gm-all-023.png',
    'alt' => 'Architectural spotlight placeholder',
  ),
  array(
    'brand' => 'Atomberg',
    'category' => 'Smart Cooling',
    'title' => 'Delivering Good Air',
    'description' => 'Energy-efficient premium fan systems built for comfort, design and silent performance.',
    'cta_primary' => 'Explore Atomberg',
    'cta_secondary' => 'View Collection',
    'card_title' => 'Atomberg',
    'card_subtitle' => 'Premium Fans',
    'mood' => 'is-blue',
    'image' => get_template_directory_uri() . '/assets/images/gm-placeholders/all/gm-all-025.png',
    'alt' => 'Premium fan placeholder',
  ),
  array(
    'brand' => 'Polycab',
    'category' => 'Electrical Safety',
    'title' => "Protection That Runs<br>Through The Walls",
    'description' => 'Reliable premium wiring and electrical infrastructure for homes and commercial projects.',
    'cta_primary' => 'Explore Polycab',
    'cta_secondary' => 'View Products',
    'card_title' => 'Polycab',
    'card_subtitle' => 'Premium Wiring',
    'mood' => 'is-orange',
    'image' => get_template_directory_uri() . '/assets/images/gm-placeholders/all/gm-all-026.png',
    'alt' => 'Electrical infrastructure placeholder',
  ),
  array(
    'brand' => 'Skava',
    'category' => 'Modular Switches',
    'title' => "Simple Luxury<br>On Every Wall",
    'description' => 'SKAVA designs luxury modular switches, switches & sockets, fan regulators and USB chargers that combine a refined look with dependable everyday use.',
    'cta_primary' => 'Explore Skava',
    'cta_secondary' => 'View Products',
    'card_title' => 'Skava',
    'card_subtitle' => 'Luxury Switches',
    'mood' => 'is-red',
    'image' => get_template_directory_uri() . '/assets/images/slide-skava.jpg',
    'alt' => 'Skava luxury modular switches',
  ),
);
?>

<section class="ge-hero" id="brands" aria-label="Featured brands">
  <div class="swiper ge-hero-swiper" data-autoplay="7000">
    <div class="swiper-wrapper">
      <?php foreach ($hero_slides as $index => $slide) : ?>
        <article class="swiper-slide ge-hero-slide <?php echo esc_attr($slide['mood']); ?>" data-slide-index="<?php echo esc_attr($index); ?>">
          <div class="ge-slide-backdrop" aria-hidden="true"></div>

          <div class="ge-slide-inner">
            <div class="ge-copy-block">
              <p class="ge-kicker"><?php echo esc_html($slide['category']); ?></p>
              <h1 class="ge-title"><?php echo wp_kses_post($slide['title']); ?></h1>
              <p class="ge-description"><?php echo esc_html($slide['description']); ?></p>

              <div class="ge-actions">
                <a href="#" class="ge-btn ge-btn-primary js-magnetic"><?php echo esc_html($slide['cta_primary']); ?></a>
                <a href="#" class="ge-btn ge-btn-secondary"><?php echo esc_html($slide['cta_secondary']); ?></a>
              </div>

              <p class="ge-trust">
                Trusted partner for premium villas, apartments, hospitality and commercial interiors.
              </p>
            </div>

            <div class="ge-product-stage">
              <div class="ge-product-glow" aria-hidden="true"></div>
              <img class="ge-product-image ge-product-image-<?php echo esc_attr($slide['mood']); ?>" src="<?php echo esc_url($slide['image']); ?>" alt="<?php echo esc_attr($slide['alt']); ?>">

              <div class="ge-slide-art ge-art-light" aria-hidden="true">
                <span class="ge-art-light-beam"></span>
                <span class="ge-art-topline"></span>
              </div>

              <div class="ge-slide-art ge-art-air" aria-hidden="true">
                <span class="ge-art-air-ring ring-1"></span>
                <span class="ge-art-air-ring ring-2"></span>
                <span class="ge-art-air-ring ring-3"></span>
                <span class="ge-art-bottomline"></span>
              </div>

              <div class="ge-fx ge-fx-switch" aria-hidden="true">
                <span class="ge-switch-pulse"></span>
                <svg viewBox="0 0 320 160" fill="none">
                  <path d="M10 80 H120 C150 80 150 40 180 40 H310" />
                  <path d="M20 120 H140 C175 120 175 150 210 150 H300" />
                </svg>
              </div>

              <div class="ge-fx ge-fx-light" aria-hidden="true">
                <span class="ge-light-beam"></span>
              </div>

              <div class="ge-fx ge-fx-air" aria-hidden="true">
                <span class="ge-air-ring"></span>
                <span class="ge-air-ring"></span>
                <span class="ge-air-ring"></span>
              </div>

              <div class="ge-fx ge-fx-current" aria-hidden="true">
                <svg viewBox="0 0 500 120" fill="none">
                  <path d="M8 60 H140 C190 60 210 20 260 20 H492" />
                </svg>
                <span class="ge-current-dot"></span>
              </div>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="ge-slide-cards" aria-label="Select brand slide">
    <?php foreach ($hero_slides as $index => $slide) : ?>
      <button class="ge-slide-card" data-slide-target="<?php echo esc_attr($index); ?>" type="button">
        <span class="ge-slide-card-brand"><?php echo esc_html($slide['card_title']); ?></span>
        <span class="ge-slide-card-label"><?php echo esc_html($slide['card_subtitle']); ?></span>
        <span class="ge-slide-progress" aria-hidden="true"></span>
      </button>
    <?php endforeach; ?>
  </div>
</section>
