<?php
/**
 * Brand page content.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_get_valid_brand_slugs()
{
  return array('honeywell', 'atomberg', 'polycab', 'luker');
}

function ge_get_brand_page($slug)
{
  static $pages = null;

  if ($pages === null) {
    $pages = array(
      'honeywell' => ge_brand_page_honeywell(),
      'atomberg' => ge_brand_page_atomberg(),
      'polycab' => ge_brand_page_polycab(),
      'luker' => ge_brand_page_luker(),
    );
  }

  return isset($pages[$slug]) ? $pages[$slug] : null;
}

function ge_brand_series_entry($id, $eyebrow, $name, $blurb, $features, $image, $bg, $tone, $eyebrow_tone)
{
  return compact('id', 'eyebrow', 'name', 'blurb', 'features', 'image', 'bg', 'tone', 'eyebrow_tone');
}

function ge_brand_category_entry($id, $name, $desc, $image)
{
  return compact('id', 'name', 'desc', 'image');
}

function ge_brand_page_honeywell()
{
  return array(
    'slug' => 'honeywell',
    'name' => 'Honeywell',
    'dealer_badge' => 'Dealer',
    'hero_title' => 'Our Switches',
    'breadcrumb' => 'Our Switches',
    'hero_tagline' => 'Dealer — Premium Honeywell Switching Solutions',
    'hero_video' => 'assets/videos/honeywell-switches-hero-v6.mp4',
    'range_label' => 'Our Service',
    'range_headline' => 'We offer more than quality switches — we deliver trusted, future-ready spaces.',
    'cta_title' => 'Need a complete BOQ for your project?',
    'categories' => array(
      ge_brand_category_entry('blenze', 'Blenze Pro', 'Premium polycarbonate, glass and metal devices with silent operation and fast USB charging.', 'assets/images/hw-blenze.png'),
      ge_brand_category_entry('evo', 'Honeywell EVO', 'Glossy collarless modular range — the perfect blend of quality, price and performance.', 'assets/images/hw-evo.png'),
      ge_brand_category_entry('bms-sensors', 'BMS Standalone Sensors', 'Standalone building-management sensors for temperature, humidity and occupancy — ready for smart automation.', 'assets/images/hw-horizon.png'),
    ),
    'series' => array(
      ge_brand_series_entry('blenze', 'The Epitome Of Premium In Design And Performance', 'Blenze Pro', 'With a selection crafted from high-quality polycarbonates, real glass, and real metal, the Blenze Pro range of premium wiring devices offers superlative aesthetics and ultra-modern functional features, designed especially for exclusive spaces.', array('Unique Lunar Design', 'Silent & Soft Switch Operation', 'Antibacterial Range', 'Fast USB Charging', 'Bi-Material Insulated Grid Plate'), 'assets/images/hw-blenze.png', 'dark', 'light', 'brand'),
      ge_brand_series_entry('evo', 'Evolving To Better Things', 'Honeywell EVO', 'Change is the only constant. At Honeywell, we have taken change head-on to provide ever-evolving wiring device solutions — the perfect blend of quality, price and performance.', array('Premium Glossy Finish', 'Sleek Plates', 'Collarless Modular Design', 'Wide Rocker Design', 'Tested Up to 1 Lakh Operations', 'Shock Proof IP20', 'BIS Approved USB Charger'), 'assets/images/hw-evo.png', 'light', 'dark', 'brand'),
      ge_brand_series_entry('bms-sensors', 'Sense. Respond. Automate.', 'BMS Standalone Sensors', 'Honeywell standalone BMS sensors integrate cleanly into modern building-management setups — delivering reliable environmental and occupancy data for smarter, more efficient spaces.', array('Temperature & Humidity Sensing', 'Occupancy Detection Options', 'Standalone BMS Integration', 'Reliable Long-Life Performance', 'Project-Ready Specifications'), 'assets/images/hw-horizon.png', 'navy', 'light', 'brand'),
    ),
  );
}

function ge_brand_page_atomberg()
{
  return array(
    'slug' => 'atomberg',
    'name' => 'Atomberg',
    'dealer_badge' => 'Dealer',
    'hero_title' => 'Our Fans',
    'breadcrumb' => 'Our Fans',
    'hero_tagline' => 'Dealer — Atomberg BLDC Fans',
    'hero_video' => 'assets/videos/atomberg-fan-hero-v3.mp4',
    'range_label' => 'Our Range',
    'range_headline' => 'Whisper-quiet BLDC fans engineered for energy, comfort and silence.',
    'cta_title' => 'Outfitting an entire project with Atomberg fans?',
    'categories' => array(
      ge_brand_category_entry('ceiling', 'Ceiling Fans', 'BLDC ceiling fans with up to 65% energy savings, whisper-quiet motors and IoT-ready smart controls.', 'assets/images/atomberg-ceiling.jpg'),
      ge_brand_category_entry('exhaust', 'Exhaust Fans', 'High-suction exhaust fans engineered for kitchens and washrooms — silent, durable, and easy to clean.', 'assets/images/atomberg-exhaust.jpg'),
      ge_brand_category_entry('pedestal', 'Pedestal Fans', 'Portable pedestal fans with wide oscillation, low noise, and remote-controlled convenience.', 'assets/images/atomberg-pedestal.jpg'),
      ge_brand_category_entry('table', 'Table Fans', 'Powerful tabletop fans with sturdy build and a refined finish — comfort wherever you sit.', 'assets/images/atomberg-table.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('ceiling', 'Designed For A Finer Way Of Living', 'Smart Ceiling Fans', 'Atomberg smart ceiling fans pair whisper-quiet BLDC motors with integrated underlights and IoT controls — saving up to 65% energy while delivering powerful, even airflow throughout the room.', array('Silent BLDC Operation', 'Remote with Color & Intensity Mode for Underlight', 'Integrated ABS Blade Design', 'Telescopic Canopy', '12W Underlight in 3 Modes', '2 Years Warranty'), 'assets/images/atomberg-ceiling.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('exhaust', 'Stale Air, Be Gone', 'Exhaust Fans', 'Engineered for the toughest kitchens and bathrooms — Atomberg exhaust fans deliver high suction with a remarkably quiet BLDC motor and a long, rust-free life.', array('High Air Suction', 'BLDC Energy-Saving Motor', 'Silent Operation', 'Rust-Resistant Build', 'Easy to Install & Clean'), 'assets/images/atomberg-exhaust.jpg', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('pedestal', 'Comfort That Reaches Every Corner', 'Pedestal Fans', 'Lightweight, portable and easy to control with a 6-speed remote — Atomberg pedestal fans bring breezy comfort to anywhere in your home or workspace.', array('High Air Delivery', 'Low Noise — 55 dB', '6 Speed Levels', 'Adjustable Height', 'Stable Heavy Base'), 'assets/images/atomberg-pedestal.jpg', 'dark', 'light', 'brand'),
      ge_brand_series_entry('table', 'Where Simplicity Meets Superior Performance', 'Table Fans', 'A timeless form factor, reimagined. Atomberg table fans bring quiet, energy-efficient airflow to your desk, bedside or living room — wherever you need it most.', array('Compact Footprint', 'Powerful Airflow', 'Low Noise BLDC Motor', 'Premium Finish', '6 Speed Levels'), 'assets/images/atomberg-table.jpg', 'light', 'dark', 'brand'),
    ),
  );
}

function ge_brand_page_luker()
{
  return array(
    'slug' => 'luker',
    'name' => 'Luker',
    'dealer_badge' => 'Authorised Dealer',
    'hero_title' => 'Our Lighting',
    'breadcrumb' => 'Our Lighting',
    'hero_tagline' => 'Authorised Dealer — Premium Luker Lighting Solutions',
    'hero_video' => 'assets/videos/luker-lighting-hero.mp4',
    'range_label' => 'Our Range',
    'range_headline' => 'Architectural lighting that choreographs atmosphere — indoors, outdoors and everywhere between.',
    'cta_title' => 'Specifying lighting for an entire project?',
    'categories' => array(
      ge_brand_category_entry('bulbs', 'LED Bulbs & Tubes', 'Energy-efficient LED bulbs and tube lights in warm, neutral and cool whites for every room.', 'assets/images/luker-bulbs.jpg'),
      ge_brand_category_entry('outdoor', 'Outdoor Lights', 'Post-top, garden, gate, bulkhead and outdoor wall fixtures — weather-sealed and built to last.', 'assets/images/luker-outdoor.jpg'),
      ge_brand_category_entry('industrial', 'Industrial Lights', 'Street, flood, tunnel, well, canopy, wall-washer, low & high bay lights for projects of every scale.', 'assets/images/luker-industrial.jpg'),
      ge_brand_category_entry('solar', 'Solar Lights', 'Solar-powered post, street, flood, garden, gate and wall lights — clean energy, zero wiring.', 'assets/images/luker-solar.jpg'),
      ge_brand_category_entry('strips', 'Strips & Profile Lights', 'LED strips and aluminium profile channels for architectural coves, edges and accent lighting.', 'assets/images/luker-strips.jpg'),
      ge_brand_category_entry('track', 'Track Lights', 'Surface track lights and magnetic track systems with directional beams for galleries and retail.', 'assets/images/luker-track.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('bulbs', 'Light Every Corner', 'LED Bulbs & Tubes', 'From everyday bulbs to slim T5/T8 tubes, Luker LED lamps deliver high lumens per watt with stable color temperature and a long rated life — comfort lighting for homes, offices and retail.', array('High Lumen Efficiency', 'Warm / Neutral / Cool White Options', 'Surge Protection', 'Long Rated Life (25,000+ hrs)', 'BIS Certified'), 'assets/images/luker-bulbs.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('outdoor', 'Built For The Elements', 'Outdoor Lights', 'Post-top lanterns, garden bollards, gate lights, bulkheads and outdoor wall lights — engineered with IP-rated bodies and corrosion-resistant finishes to shape architecture after dark.', array('IP65 / IP66 Weather Sealing', 'Corrosion-Resistant Bodies', 'Glare-Controlled Optics', 'Architectural Form Factors'), 'assets/images/luker-outdoor.jpg', 'forest', 'light', 'brand'),
      ge_brand_series_entry('industrial', 'Power For Projects', 'Industrial Lights', 'Street, flood, tunnel, well, canopy, wall-washer, low and high bay luminaires — high-output, thermally engineered fixtures for warehouses, infrastructure and large façades.', array('Street, Flood & Tunnel Lights', 'Well, Canopy & Wall Washer Lights', 'Low Bay & High Bay Lights', 'Heavy-Duty Thermal Design'), 'assets/images/luker-industrial.jpg', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('solar', 'Powered By The Sun', 'Solar Lights', 'Solar post, street, flood, garden, gate and wall lights — integrated panels and lithium storage deliver dependable lumens with zero grid wiring and zero running cost.', array('Integrated PV + Lithium Storage', 'Dusk-to-Dawn Auto Mode', 'Zero Wiring, Zero Bills', 'IP65 Weatherproof'), 'assets/images/luker-solar.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('strips', 'Lines Of Light', 'Strips & Profile Lights', 'Flexible LED strips paired with anodised aluminium profile channels — for coves, edges, niches and architectural details that read as pure linear light.', array('Continuous Linear Light', 'Aluminium Profile Channels', 'Multiple CCT Options', 'Trimless & Recessed Variants'), 'assets/images/luker-strips.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('track', 'Aim The Light', 'Track Lights', 'Surface track lights and magnetic track systems — modular, directional, and infinitely reconfigurable. The professional choice for retail, galleries and modern homes.', array('Surface Track Lights', 'Magnetic Track System', 'Directional & Tiltable Heads', 'Modular & Reconfigurable'), 'assets/images/luker-track.jpg', 'navy', 'light', 'brand'),
    ),
  );
}

function ge_brand_page_polycab()
{
  return array(
    'slug' => 'polycab',
    'name' => 'Polycab',
    'dealer_badge' => 'Dealer',
    'hero_title' => 'Our Wires',
    'breadcrumb' => 'Polycab Wires',
    'hero_tagline' => 'Dealer — Polycab House Wires & 180M Packs',
    'hero_video' => 'assets/videos/polycab-wires-hero.mp4',
    'range_label' => 'Our Range',
    'range_headline' => 'Trusted Polycab wire packs for faster site execution and safer modern installations.',
    'cta_title' => 'Need a full Polycab wires BOQ for your project?',
    'categories' => array(
      ge_brand_category_entry('lffr-180m', 'Polycab LF FR 180M', '180-metre LF FR packs — flame-retardant, low-smoke wires designed for safer modern installations.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('frlsh-2-5-300', 'Polycab Wire 2.5 Sqmm FRLSh 300 mtrs', 'Flame-retardant, low-smoke, halogen-free house wire in a 300-metre pack — built for dependable residential wiring runs.', 'assets/images/polycab-wires.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('lffr-180m', 'Low-Smoke, Flame-Retardant', 'Polycab LF FR 180M', 'LF FR 180-metre packs combine flame-retardant, low-smoke insulation with extra-length convenience — engineered for safer, modern installations with fewer joints on site.', array('LF FR Insulation', '180 Metres Per Coil', 'Low Smoke Emission', 'High Oxygen Index', 'Project-Ready Packaging'), 'assets/images/polycab-wires.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('frlsh-2-5-300', 'Safer Runs. Fewer Joints.', 'Polycab Wire 2.5 Sqmm FRLSh 300 mtrs', 'Polycab 2.5 sqmm FRLSh wire in a 300-metre pack delivers flame-retardant, low-smoke, halogen-free performance for everyday residential and light commercial wiring.', array('2.5 Sqmm Conductor', 'FRLSh Insulation', '300 Metres Per Pack', 'Low Smoke & Halogen Free', 'Easy to Strip & Install'), 'assets/images/polycab-wires.jpg', 'light', 'dark', 'brand'),
    ),
  );
}
