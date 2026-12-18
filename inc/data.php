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
      'badge' => 'Luker',
      'wordmark' => 'LUKER',
      'tagline' => 'Architectural lighting',
      'headline' => array('Light That Thinks', 'in Colour'),
      'paragraph' => 'Architectural lighting that choreographs atmosphere — tunable whites, scene-syncing brilliance, and LED longevity that turns walls into canvases.',
      'dealer_label' => 'Authorised Dealer',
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
      'dealer_label' => 'Dealer',
      'poster' => 'assets/images/slide-switches.jpg',
      'video' => 'assets/videos/honeywell-home-hero.mp4',
      'brand' => 'Honeywell',
      'category' => 'Smart Switches',
      'logo' => 'assets/images/logo-honeywell.png',
    ),
    array(
      'badge' => 'Atomberg',
      'wordmark' => 'ATOMBERG',
      'tagline' => 'BLDC intelligence',
      'headline' => array('The Sound', 'of Silence'),
      'paragraph' => 'Whisper-quiet BLDC motors paired with IoT intelligence — 65% less energy, zero hum, infinite breeze. The ceiling fan, evolved.',
      'dealer_label' => 'Dealer',
      'poster' => 'assets/images/slide-fans.jpg',
      'video' => 'assets/videos/atomberg-home-hero.mp4',
      'brand' => 'Atomberg',
      'category' => 'BLDC Fans',
      'logo' => 'assets/images/logo-atomberg.svg',
    ),
    array(
      'badge' => 'Skava',
      'wordmark' => 'SKAVA',
      'tagline' => 'Luxury modular design',
      'headline' => array('Simple Luxury', 'On Every Wall'),
      'paragraph' => 'SKAVA designs luxury modular switches, switches & sockets, fan regulators and USB chargers that combine a refined look with dependable everyday use.',
      'dealer_label' => 'Dealer',
      'poster' => 'assets/images/slide-skava.jpg',
      'video' => 'assets/videos/skava-switches-hero.mp4',
      'brand' => 'Skava',
      'category' => 'Modular Switches',
      'logo' => 'assets/images/logo-skava.png',
    ),
  );
}

function ge_get_nav_brands()
{
  return array(
    array(
      'slug' => 'luker',
      'name' => 'Luker',
      'category' => 'Premium Lighting',
      'logo' => 'assets/images/logo-luker.svg',
      'sub' => array(
        array('label' => 'LED Bulbs & Tubes', 'url' => home_url('/brands/luker#bulbs')),
        array('label' => 'Outdoor Lights', 'url' => home_url('/brands/luker#outdoor')),
        array('label' => 'Industrial Lights', 'url' => home_url('/brands/luker#industrial')),
        array('label' => 'Solar & Track', 'url' => home_url('/brands/luker#solar')),
        array('label' => 'Luker Wires', 'url' => home_url('/brands/luker#wires')),
      ),
    ),
    array(
      'slug' => 'honeywell',
      'name' => 'Honeywell',
      'category' => 'Smart Switches',
      'logo' => 'assets/images/logo-honeywell.png',
      'sub' => array(
        array('label' => 'Blenze Pro', 'url' => home_url('/brands/honeywell#blenze')),
        array('label' => 'Honeywell EVO', 'url' => home_url('/brands/honeywell#evo')),
        array('label' => 'BMS Standalone Sensors', 'url' => home_url('/brands/honeywell#bms-sensors')),
        array(
          'label' => 'Cable Management',
          'url' => home_url('/brands/honeywell/cable-management'),
        ),
      ),
    ),
    array(
      'slug' => 'atomberg',
      'name' => 'Atomberg',
      'category' => 'BLDC Fans',
      'logo' => 'assets/images/logo-atomberg.svg',
      'sub' => array(
        array('label' => 'Ceiling Fans', 'url' => home_url('/brands/atomberg#ceiling')),
        array('label' => 'Exhaust Fans', 'url' => home_url('/brands/atomberg#exhaust')),
        array('label' => 'Pedestal Fans', 'url' => home_url('/brands/atomberg#pedestal')),
        array('label' => 'Table Fans', 'url' => home_url('/brands/atomberg#table')),
      ),
    ),
    array(
      'slug' => 'polycab',
      'name' => 'Polycab',
      'category' => 'Wires & Cables',
      'logo' => 'assets/images/logo-polycab.png',
      'sub' => array(
        array('label' => 'Polycab LF FR 180M', 'url' => home_url('/brands/polycab#lffr-180m')),
        array('label' => 'Polycab Wire 2.5 Sqmm FRLSh 300 mtrs', 'url' => home_url('/brands/polycab#frlsh-2-5-300')),
      ),
    ),
    array(
      'slug' => 'skava',
      'name' => 'Skava',
      'category' => 'Modular Switches',
      'logo' => 'assets/images/logo-skava.png',
      'sub' => array(
        array('label' => 'Modular Switches', 'url' => home_url('/brands/skava#modular-switches')),
        array('label' => 'Switches & Sockets', 'url' => home_url('/brands/skava#switches-and-sockets')),
        array('label' => 'Fan Regulators', 'url' => home_url('/brands/skava#fan-regulator')),
        array('label' => 'USB Chargers', 'url' => home_url('/brands/skava#usb-charger')),
      ),
    ),
  );
}

function ge_get_brands_grid()
{
  return array(
    array('name' => 'Luker', 'slug' => 'luker', 'tagline' => 'Architectural & ambient lighting', 'logo' => 'assets/images/logo-luker.svg'),
    array('name' => 'Honeywell', 'slug' => 'honeywell', 'tagline' => 'Smart switches & home automation', 'logo' => 'assets/images/logo-honeywell.png'),
    array('name' => 'Atomberg', 'slug' => 'atomberg', 'tagline' => 'Energy-efficient BLDC fans', 'logo' => 'assets/images/logo-atomberg.svg'),
    array('name' => 'Skava', 'slug' => 'skava', 'tagline' => 'Luxury modular switches & sockets', 'logo' => 'assets/images/logo-skava.png'),
  );
}

function ge_get_client_groups()
{
  return array(
    array(
      'label' => 'Healthcare',
      'icon' => 'heart-pulse',
      'tone' => 'rose',
      'clients' => array('AIG Hospitals', 'Yashoda Hospitals', 'Rise Hospitals'),
    ),
    array(
      'label' => 'Pharma',
      'icon' => 'flask-conical',
      'tone' => 'sky',
      'clients' => array('MSN Pharma', 'Dr Reddy\'s', 'Virchow Laboratories', 'SGD Pharma', 'Aurobindo', 'Hetrolabs'),
    ),
    array(
      'label' => 'Construction',
      'icon' => 'building-2',
      'tone' => 'brand',
      'clients' => array('MyHome Industries', 'Aparna Constructions', 'Aurobindo Realty', 'Jayabheri', 'Navanaami Constructions', 'Jubilee Constructions', 'AV Constructions'),
    ),
    array(
      'label' => 'Cement',
      'icon' => 'factory',
      'tone' => 'slate',
      'clients' => array('Rain Cements', 'My Home Cements', 'Ultratech Cements', 'Rajashree Cements', 'Sagar Cements', 'Penna Cements'),
    ),
    array(
      'label' => 'Interiors & Architecture',
      'icon' => 'pen-tool',
      'tone' => 'mint',
      'clients' => array('Full House Interiors', 'Prakariya Interiors', 'Naveen Associates', 'Persft Interiors', 'CMR Designs', 'SRA Build', 'Tapasya Architect'),
    ),
  );
}

function ge_get_client_marquee_items()
{
  $items = array();

  foreach (ge_get_client_groups() as $group) {
    foreach ($group['clients'] as $client) {
      $items[] = $client;
    }
  }

  return $items;
}

function ge_get_projects()
{
  return array(
    array('title' => 'Skyline Residences', 'location' => 'Banjara Hills, Hyderabad', 'scope' => '120-unit smart switch & lighting fit-out', 'tag' => 'Residential Tower', 'image' => 'assets/images/project001.jpg'),
    array('title' => 'Lumen Boutique Hotel', 'location' => 'MG Road, Bengaluru', 'scope' => 'BLDC fans + ambient lighting across 48 rooms', 'tag' => 'Hospitality', 'image' => 'assets/images/lumen-boutique-hotel.jpg'),
    array('title' => 'Hillview Villa', 'location' => 'Whitefield, Bengaluru', 'scope' => 'Full-home wiring & home-automation rollout', 'tag' => 'Luxury Villa', 'image' => 'assets/images/project-aarti-villa.jpg'),
    array('title' => 'Astra Tech Park', 'location' => 'HITEC City, Hyderabad', 'scope' => 'Office wiring, panels & emergency lighting', 'tag' => 'Commercial', 'image' => 'assets/images/project002.jpg'),
    array('title' => 'Coastal Greens Apartments', 'location' => 'Visakhapatnam', 'scope' => 'Modular switches & Polycab cabling, 86 flats', 'tag' => 'Apartments', 'image' => 'assets/images/project003.jpg'),
    array('title' => 'Meridian Factory Block', 'location' => 'Sricity SEZ', 'scope' => 'Heavy-duty industrial wiring & distribution', 'tag' => 'Industrial', 'image' => 'assets/images/project004.jpg'),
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
    array('num' => '01', 'title' => 'Multi-Brand Electrical Dealer', 'body' => 'Official supply partner for Honeywell, Luker, Atomberg, Polycab and Skava — Luker and Skava as authorised dealer, every product 100% genuine.'),
    array('num' => '02', 'title' => 'Five Premium Brands', 'body' => 'Curated range from Honeywell, Luker, Atomberg, Polycab and Skava — premium electrical products under one roof.'),
    array('num' => '03', 'title' => 'South India Supply Chain', 'body' => 'From single villas to multi-unit towers across South India — bulk orders, site deliveries and dealer drops handled end-to-end.'),
    array('num' => '04', 'title' => 'Reliable After-Sales Support', 'body' => 'Warranty-backed stock, fast replacements and a team that stays reachable after the sale.'),
  );
}

function ge_get_why_stats()
{
  return array(
    array('value' => '5+', 'label' => 'Years Of Experience'),
    array('value' => '50+', 'label' => 'Projects Supplied'),
    array('value' => '5', 'label' => 'Premium Brands'),
    array('value' => '1k', 'label' => 'Happy Clients'),
  );
}

function ge_get_contact_info_cards()
{
  $defaults = ge_default_site_options();
  $location_raw = ge_field('contact_card_location', $defaults['contact_card_location']);
  $location_lines = array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', $location_raw))));

  return array(
    array(
      'icon' => 'mail',
      'title' => 'Email',
      'type' => 'email',
      'lines' => array(ge_get_email()),
    ),
    array(
      'icon' => 'phone',
      'title' => 'Phone',
      'type' => 'phone',
      'lines' => array(ge_get_phone()),
    ),
    array(
      'icon' => 'map-pin',
      'title' => 'Location',
      'type' => 'text',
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
    array('label' => 'Years In Trade', 'value' => '5', 'suffix' => '+', 'tone' => 'ink', 'icon' => 'globe-2', 'sub' => 'Serving since 2021'),
    array('label' => 'Brands Stocked', 'value' => '20', 'suffix' => '+', 'tone' => 'mint', 'icon' => 'award', 'sub' => 'Luker authorised partner'),
    array('label' => 'Projects Supplied', 'value' => '50', 'suffix' => '+', 'tone' => 'yellow', 'icon' => 'thumbs-up', 'sub' => 'Homes • Hotels • Sites'),
    array('label' => 'Showroom Sq.Ft.', 'value' => '2.5', 'suffix' => 'K', 'tone' => 'pink', 'icon' => 'map-pin', 'sub' => 'Live product wall'),
  );
}

function ge_get_about_features()
{
  return array(
    array('n' => '01', 'title' => 'Multi-Brand Electrical Dealer', 'body' => 'Genuine inventory from Honeywell, Atomberg, Luker, Polycab and Skava — every box fully traceable.', 'tone' => 'mint'),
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
      'avatar' => '',
    ),
    array(
      'quote' => 'We specified Honeywell switches and Atomberg fans across three of our residential projects through Gautham Enterprises. Their product knowledge is sharp, quotes are transparent, and the after-sales follow-up is genuinely refreshing in this trade.',
      'name' => 'Ananya Reddy',
      'role' => 'Principal Architect, Studio Form & Light',
      'avatar' => '',
    ),
    array(
      'quote' => 'Rewired my entire home with Polycab wires and Luker lighting from Gautham Enterprises. The staff patiently walked me through every option, matched online prices, and arranged delivery the same evening. Couldn\'t ask for better service.',
      'name' => 'Vikram Shetty',
      'role' => 'Homeowner, Secunderabad',
      'avatar' => '',
    ),
  );
}

function ge_get_about_brand_logos()
{
  return array(
    'assets/images/logo-luker.svg',
    'assets/images/logo-honeywell.png',
    'assets/images/logo-atomberg.svg',
    'assets/images/logo-polycab.png',
    'assets/images/logo-skava.png',
  );
}
