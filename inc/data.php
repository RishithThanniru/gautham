<?php
/**
 * Static homepage content (CMS-ready later via ACF).
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_get_hero_slides()
{
  return array(
    array(
      'badge' => 'Atomberg',
      'wordmark' => 'ATOMBERG',
      'tagline' => 'BLDC intelligence',
      'headline' => array('The Sound', 'of Silence'),
      'paragraph' => 'Whisper-quiet BLDC motors paired with IoT intelligence — 65% less energy, zero hum, infinite breeze. The ceiling fan, evolved.',
      'dealer_label' => 'Dealer for Atomberg',
      'poster' => 'assets/images/slide-fans.jpg',
      'video' => 'assets/videos/atomberg-fan-hero-v3.mp4',
      'brand' => 'Atomberg',
      'category' => 'BLDC Fans',
      'logo' => 'assets/images/logo-atomberg.svg',
    ),
    array(
      'badge' => 'Polycab',
      'wordmark' => 'POLYCAB',
      'tagline' => 'Zero-failure engineering',
      'headline' => array('The Invisible', 'Backbone of India'),
      'paragraph' => 'Flame-retardant, oxygen-free copper cabling that carries the pulse of skyscrapers, smart factories, and homes — built for generations.',
      'dealer_label' => 'Dealer for Polycab',
      'poster' => 'assets/images/slide-wires.jpg',
      'video' => 'assets/videos/polycab-wires-hero.mp4',
      'brand' => 'Polycab',
      'category' => 'Wires & Cables',
      'logo' => 'assets/images/logo-polycab.png',
    ),
    array(
      'badge' => 'Luker',
      'wordmark' => 'LUKER',
      'tagline' => 'Architectural lighting',
      'headline' => array('Light That Thinks', 'in Colour'),
      'paragraph' => 'Architectural lighting that choreographs atmosphere — tunable whites, scene-syncing brilliance, and LED longevity that turns walls into canvases.',
      'dealer_label' => 'Authorised Dealer for Luker',
      'poster' => 'assets/images/slide-lighting.jpg',
      'video' => 'assets/videos/luker-lighting-hero.mp4',
      'brand' => 'Luker',
      'category' => 'Premium Lighting',
      'logo' => 'assets/images/logo-luker.svg',
    ),
    array(
      'badge' => 'Honeywell',
      'wordmark' => 'HONEYWELL',
      'tagline' => 'Aerospace-grade precision',
      'headline' => array('Touch the Future', 'of Living'),
      'paragraph' => 'Touch-smart switches engineered with aerospace-grade precision — one tap dims the mood, another secures the home. Where automation meets elegance.',
      'dealer_label' => 'Dealer for Honeywell',
      'poster' => 'assets/images/slide-switches.jpg',
      'video' => 'assets/videos/honeywell-switches-hero-v6.mp4',
      'brand' => 'Honeywell',
      'category' => 'Smart Switches',
      'logo' => 'assets/images/logo-honeywell.png',
    ),
  );
}

function ge_get_nav_brands()
{
  return array(
    array(
      'slug' => 'atomberg',
      'name' => 'Atomberg',
      'category' => 'BLDC Fans',
      'logo' => 'assets/images/logo-atomberg.svg',
      'sub' => array('Ceiling Fans', 'Smart IoT Fans', 'Pedestal & TPW', 'Accessories'),
    ),
    array(
      'slug' => 'polycab',
      'name' => 'Polycab',
      'category' => 'Wires & Cables',
      'logo' => 'assets/images/logo-polycab.png',
      'sub' => array('House Wires', 'Power Cables', 'Industrial Cables', 'Conduits'),
    ),
    array(
      'slug' => 'luker',
      'name' => 'Luker',
      'category' => 'Premium Lighting',
      'logo' => 'assets/images/logo-luker.svg',
      'sub' => array('Architectural', 'Indoor LED', 'Outdoor & Facade', 'Smart Tunable'),
    ),
    array(
      'slug' => 'honeywell',
      'name' => 'Honeywell',
      'category' => 'Smart Switches',
      'logo' => 'assets/images/logo-honeywell.png',
      'sub' => array('Sublime Touch', 'Orna', 'Blenze Pro', 'Horizon', 'Honeywell EVO'),
    ),
  );
}

function ge_get_brands_grid()
{
  return array(
    array('name' => 'Polycab', 'tagline' => 'Zero-failure wires & cables', 'logo' => 'assets/images/logo-polycab.png'),
    array('name' => 'Luker', 'tagline' => 'Architectural & ambient lighting', 'logo' => 'assets/images/logo-luker.svg'),
    array('name' => 'Honeywell', 'tagline' => 'Smart switches & home automation', 'logo' => 'assets/images/logo-honeywell.png'),
    array('name' => 'Atomberg', 'tagline' => 'Energy-efficient BLDC fans', 'logo' => 'assets/images/logo-atomberg.svg'),
  );
}

function ge_get_projects()
{
  return array(
    array('title' => 'Skyline Residences', 'location' => 'Banjara Hills, Hyderabad', 'scope' => '120-unit smart switch & lighting fit-out', 'tag' => 'Residential Tower', 'image' => 'assets/images/about-light.jpg'),
    array('title' => 'Lumen Boutique Hotel', 'location' => 'MG Road, Bengaluru', 'scope' => 'BLDC fans + ambient lighting across 48 rooms', 'tag' => 'Hospitality', 'image' => 'assets/images/slide-fans.jpg'),
    array('title' => 'Hillview Villa', 'location' => 'Whitefield, Bengaluru', 'scope' => 'Full-home wiring & home-automation rollout', 'tag' => 'Luxury Villa', 'image' => 'assets/images/hero-villa.jpg'),
    array('title' => 'Astra Tech Park', 'location' => 'HITEC City, Hyderabad', 'scope' => 'Office wiring, panels & emergency lighting', 'tag' => 'Commercial', 'image' => 'assets/images/about-shop.jpg'),
    array('title' => 'Coastal Greens Apartments', 'location' => 'Visakhapatnam', 'scope' => 'Modular switches & Polycab cabling, 86 flats', 'tag' => 'Apartments', 'image' => 'assets/images/slide-switches.jpg'),
    array('title' => 'Meridian Factory Block', 'location' => 'Sricity SEZ', 'scope' => 'Heavy-duty industrial wiring & distribution', 'tag' => 'Industrial', 'image' => 'assets/images/slide-wires.jpg'),
  );
}

function ge_get_spaces()
{
  return array(
    array('name' => 'Homes & Villas', 'count' => 'Smart living', 'icon' => 'home'),
    array('name' => 'Apartments', 'count' => 'Modern essentials', 'icon' => 'building-2'),
    array('name' => 'Hotels & Resorts', 'count' => 'Ambient hospitality', 'icon' => 'hotel'),
    array('name' => 'Offices', 'count' => 'Productive workspaces', 'icon' => 'store'),
    array('name' => 'Factories', 'count' => 'Industrial-grade', 'icon' => 'factory'),
    array('name' => 'Institutions', 'count' => 'Schools & campuses', 'icon' => 'graduation-cap'),
  );
}

function ge_get_why_values()
{
  return array(
    array('num' => '01', 'title' => 'Authorised Brand Distributor', 'body' => 'Official supply partner for Honeywell, Luker, Atomberg, Polycab and Anchor — every product 100% genuine.'),
    array('num' => '02', 'title' => 'Four Premium Brands', 'body' => 'Curated range from Honeywell, Luker, Atomberg and Polycab — premium electrical products under one roof.'),
    array('num' => '03', 'title' => 'Pan-India Supply Chain', 'body' => 'From single villas to 100+ unit towers — bulk orders, site deliveries and dealer drops handled end-to-end.'),
    array('num' => '04', 'title' => 'Lifetime Product Support', 'body' => 'Warranty-backed stock, fast replacements and dedicated after-sales service you can count on.'),
  );
}

function ge_get_why_stats()
{
  return array(
    array('value' => '15+', 'label' => 'Years Of Experience'),
    array('value' => '850+', 'label' => 'Projects Supplied'),
    array('value' => '4', 'label' => 'Premium Brands'),
    array('value' => '1k', 'label' => 'Happy Clients'),
  );
}

function ge_get_contact_info_cards()
{
  $defaults = ge_default_site_options();
  $location_raw = ge_field(
    'contact_card_location',
    "Hyderabad, Telangana,\nShop 12, Rd No. 04,\nBanjara Hills"
  );
  $location_lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $location_raw))));

  return array(
    array(
      'icon' => 'mail',
      'title' => 'Email',
      'lines' => array(
        ge_field('sales_email', $defaults['sales_email']),
        ge_field('support_email', $defaults['support_email']),
      ),
    ),
    array(
      'icon' => 'phone',
      'title' => 'Phone',
      'lines' => array(
        ge_field('contact_phone_primary', '+91 90000 12345'),
        ge_field('contact_phone_secondary', '+91 90000 67890'),
      ),
    ),
    array(
      'icon' => 'map-pin',
      'title' => 'Location',
      'lines' => $location_lines,
    ),
  );
}

function ge_get_faqs()
{
  $faqs = array();
  for ($i = 1; $i <= 6; $i++) {
    $defaults = ge_default_site_options();
    $q = ge_field('faq_' . $i . '_q', $defaults['faq_' . $i . '_q']);
    $a = ge_field('faq_' . $i . '_a', $defaults['faq_' . $i . '_a']);
    if ($q) {
      $faqs[] = array('q' => $q, 'a' => $a);
    }
  }
  return $faqs;
}

function ge_get_about_stats()
{
  return array(
    array('label' => 'Years In Trade', 'value' => '15', 'suffix' => '+', 'tone' => 'ink', 'icon' => 'globe-2', 'sub' => 'Serving since 2008'),
    array('label' => 'Brands Stocked', 'value' => '20', 'suffix' => '+', 'tone' => 'mint', 'icon' => 'award', 'sub' => 'Authorised partner'),
    array('label' => 'Projects Wired', 'value' => '850', 'suffix' => '+', 'tone' => 'yellow', 'icon' => 'thumbs-up', 'sub' => 'Homes • Hotels • Sites'),
    array('label' => 'Showroom Sq.Ft.', 'value' => '4.2', 'suffix' => 'K', 'tone' => 'pink', 'icon' => 'map-pin', 'sub' => 'Live product wall'),
  );
}

function ge_get_about_features()
{
  return array(
    array('n' => '01', 'title' => 'Authorised Multi-Brand Dealer', 'body' => 'Genuine inventory from Honeywell, Atomberg, Luker and Polycab — every box, every batch, fully traceable.', 'tone' => 'mint'),
    array('n' => '02', 'title' => 'End-to-End Project Support', 'body' => 'From BOQ and site walk-through to delivery, replacement and after-sales — one team, one accountable point.', 'tone' => 'dark'),
    array('n' => '03', 'title' => 'Client-First Counter', 'body' => 'Walk in, talk to a real expert. We match products to your space, budget and load — never push the shelf.', 'tone' => 'white'),
    array('n' => '04', 'title' => 'Bulk & Project Pricing', 'body' => 'Builders, contractors and interior firms get transparent slab pricing, GST invoices and on-time supply.', 'tone' => 'gold'),
  );
}

function ge_get_about_commitments()
{
  return array(
    array('n' => '#01.', 'title' => 'Genuine Products, Always', 'body' => 'Every switch, fan, light and wire we sell is sourced directly from the brand or its authorised distributor — with full warranty and replacement support.'),
    array('n' => '#02.', 'title' => 'Honest, On-Floor Advice', 'body' => 'Our team explains specs, ratings and use-cases in plain language so you choose the right product the first time, not the most expensive one.'),
    array('n' => '#03.', 'title' => 'Reliable Project Supply', 'body' => 'Live stock, scheduled deliveries and quick-turnaround replacements keep your site moving — no waiting, no excuses.'),
    array('n' => '#04.', 'title' => 'Service After The Sale', 'body' => 'From installation guidance to warranty claims, our after-sales desk stays with you long after the invoice is closed.'),
  );
}

function ge_get_about_testimonials()
{
  return array(
    array(
      'quote' => 'Working with Gautham Enterprises was seamless from start to finish. Their team helped us spec the entire switching, lighting and BLDC fan package for our 42-flat project — and the supply landed on time, every time. Honest pricing, real service.',
      'name' => 'Rajesh Kumar',
      'role' => 'Project Director, Nirmaan Builders',
      'avatar' => 'assets/images/testimonial-1.jpg',
    ),
    array(
      'quote' => 'We specified Honeywell switches and Atomberg fans across three of our residential projects through Gautham Enterprises. Their product knowledge is sharp, quotes are transparent, and the after-sales follow-up is genuinely refreshing in this trade.',
      'name' => 'Ananya Reddy',
      'role' => 'Principal Architect, Studio Form & Light',
      'avatar' => 'assets/images/testimonial-2.jpg',
    ),
    array(
      'quote' => 'Rewired my entire home with Polycab wires and Luker lighting from Gautham Enterprises. The staff patiently walked me through every option, matched online prices, and arranged delivery the same evening. Couldn\'t ask for better service.',
      'name' => 'Vikram Shetty',
      'role' => 'Homeowner, Banjara Hills',
      'avatar' => 'assets/images/testimonial-3.jpg',
    ),
  );
}

function ge_get_about_brand_logos()
{
  return array(
    'assets/images/logo-honeywell.png',
    'assets/images/logo-atomberg.svg',
    'assets/images/logo-luker.svg',
    'assets/images/logo-polycab.png',
  );
}
