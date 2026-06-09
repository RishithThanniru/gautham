<?php
/**
 * Brand page content — mirrors src/routes/brands.$brand.tsx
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
    'hero_title' => 'Our Switches',
    'breadcrumb' => 'Our Switches',
    'hero_tagline' => 'Authorised Dealer — Premium Honeywell Switching Solutions',
    'hero_video' => 'assets/videos/honeywell-switches-hero-v6.mp4',
    'range_label' => 'Our Service',
    'range_headline' => 'We offer more than quality switches — we deliver trusted, future-ready spaces.',
    'cta_title' => 'Need a complete BOQ for your project?',
    'categories' => array(
      ge_brand_category_entry('sublime', 'Sublime', 'Touch & remote control switches with scratch-resistant finishes for exclusive spaces.', 'assets/images/hw-sublime.png'),
      ge_brand_category_entry('orna', 'Orna', 'Flat modular wiring devices with patented push-on mechanism and LED indicator streak.', 'assets/images/hw-orna.png'),
      ge_brand_category_entry('blenze', 'Blenze Pro', 'Premium polycarbonate, glass and metal devices with silent operation and fast USB charging.', 'assets/images/hw-blenze.png'),
      ge_brand_category_entry('horizon', 'Honeywell Horizon', 'Slim-profile modular range with soft-touch rockers, front loading and 30W USB-A+C charger.', 'assets/images/hw-horizon.png'),
      ge_brand_category_entry('evo', 'Honeywell EVO', 'Glossy collarless modular range — the perfect blend of quality, price and performance.', 'assets/images/hw-evo.png'),
    ),
    'series' => array(
      ge_brand_series_entry('sublime', 'More Than An Ordinary Switch', 'Honeywell Sublime', 'Sublime Touch Switches enhance exclusive spaces and the user experiences they offer, with finishes and form factors that make an unparalleled style statement, and the convenience of touch and remote control.', array('LED Status Indicating', 'Touch & Remote Control', 'Scratch Resistant Surfaces', 'Slim Profile Front Plates', 'Tested Over 10,000 Operations'), 'assets/images/hw-sublime.png', 'navy', 'light', 'muted-light'),
      ge_brand_series_entry('orna', 'Crafted For Attention', 'Orna', 'You don\'t have to be loud to stand out. Unique does not shout in your face. True magic lies in subtlety — in winning admiration out of fleeting glances. Premium craves no attention. It simply waits for the artful eye to find it and treasure it.', array('Flat Modular Wiring Devices Range', 'Patented Push to On / Push to Off Mechanism', 'LED Indicator Streak', 'Scratch Resistant Front Plate', 'Color Options in Front Plate'), 'assets/images/hw-orna.png', 'gold', 'dark', 'brand'),
      ge_brand_series_entry('blenze', 'The Epitome Of Premium In Design And Performance', 'Blenze Pro', 'With a selection crafted from high-quality polycarbonates, real glass, and real metal, the Blenze Pro range of premium wiring devices offers superlative aesthetics and ultra-modern functional features, designed especially for exclusive spaces.', array('Unique Lunar Design', 'Silent & Soft Switch Operation', 'Antibacterial Range', 'Fast USB Charging', 'Bi-Material Insulated Grid Plate'), 'assets/images/hw-blenze.png', 'dark', 'light', 'brand'),
      ge_brand_series_entry('horizon', 'Stylish Wiring Devices With A Slim Plate Profile', 'Horizon', 'Horizon wiring devices feature stunning modern aesthetics, soft touch operations, double rocker switch construction, pencil-free socket operations, module rotation for added flexibility and the ability to be installed on varied surfaces — including marble, tiles, wood and partitions.', array('Honeycomb Design PC Grid Plate', '6mm Wall Protrusion', 'Front Loading & Removal', 'Tested for 100K Operations', '30W USB Type A+C Charger', 'RoHS Compliant'), 'assets/images/hw-horizon.png', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('evo', 'Evolving To Better Things', 'Honeywell EVO', 'Change is the only constant. At Honeywell, we have taken change head-on to become the masters to provide ever-evolving wiring device solutions — the perfect blend of quality, price and performance.', array('Premium Glossy Finish', 'Sleek Plates', 'Collarless Modular Design', 'Wide Rocker Design', 'Tested Up to 1 Lakh Operations', 'Shock Proof IP20', 'BIS Approved USB Charger'), 'assets/images/hw-evo.png', 'light', 'dark', 'brand'),
    ),
  );
}

function ge_brand_page_atomberg()
{
  return array(
    'slug' => 'atomberg',
    'name' => 'Atomberg',
    'hero_title' => 'Our Fans',
    'breadcrumb' => 'Our Fans',
    'hero_tagline' => 'Dealer — Atomberg BLDC Fans & Smart Accessories',
    'hero_video' => 'assets/videos/atomberg-fan-hero-v3.mp4',
    'range_label' => 'Our Range',
    'range_headline' => 'Whisper-quiet BLDC fans engineered for energy, comfort and silence.',
    'cta_title' => 'Outfitting an entire project with Atomberg fans?',
    'categories' => array(
      ge_brand_category_entry('ceiling', 'Ceiling Fans', 'BLDC ceiling fans with up to 65% energy savings, whisper-quiet motors and IoT-ready smart controls.', 'assets/images/atomberg-ceiling.jpg'),
      ge_brand_category_entry('exhaust', 'Exhaust Fans', 'High-suction exhaust fans engineered for kitchens and washrooms — silent, durable, and easy to clean.', 'assets/images/atomberg-exhaust.jpg'),
      ge_brand_category_entry('wall', 'Wall Fans', 'Compact wall-mounted fans with high air delivery and 6-speed remote control for every room.', 'assets/images/atomberg-wall.jpg'),
      ge_brand_category_entry('pedestal', 'Pedestal Fans', 'Portable pedestal fans with wide oscillation, low noise, and remote-controlled convenience.', 'assets/images/atomberg-pedestal.jpg'),
      ge_brand_category_entry('table', 'Table Fans', 'Powerful tabletop fans with sturdy build and a refined finish — comfort wherever you sit.', 'assets/images/atomberg-table.jpg'),
      ge_brand_category_entry('accessories', 'Accessories', 'Smart remotes, regulators and IoT modules to upgrade and personalise your Atomberg experience.', 'assets/images/atomberg-accessories.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('ceiling', 'Designed For A Finer Way Of Living', 'Smart Ceiling Fans', 'Atomberg smart ceiling fans pair whisper-quiet BLDC motors with integrated underlights and IoT controls — saving up to 65% energy while delivering powerful, even airflow throughout the room.', array('Silent BLDC Operation', 'Remote with Color & Intensity Mode for Underlight', 'Integrated ABS Blade Design', 'Telescopic Canopy', '12W Underlight in 3 Modes', '3+2* Years Warranty'), 'assets/images/atomberg-ceiling.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('exhaust', 'Stale Air, Be Gone', 'Exhaust Fans', 'Engineered for the toughest kitchens and bathrooms — Atomberg exhaust fans deliver high suction with a remarkably quiet BLDC motor and a long, rust-free life.', array('High Air Suction', 'BLDC Energy-Saving Motor', 'Silent Operation', 'Rust-Resistant Build', 'Easy to Install & Clean'), 'assets/images/atomberg-exhaust.jpg', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('wall', 'Breezy Comfort, Remote-Controlled', 'Wall Fans', 'From study room to bedroom to balcony — Atomberg wall fans are the perfect fit. High air delivery, wide coverage, and a 6-speed remote for ultimate convenience.', array('High Air Delivery', 'Low Noise — 55 dB', '6 Speed Levels', 'Remote Controlled', 'Wide Oscillation'), 'assets/images/atomberg-wall.jpg', 'yellow', 'dark', 'muted-dark'),
      ge_brand_series_entry('pedestal', 'Comfort That Reaches Every Corner', 'Pedestal Fans', 'Lightweight, portable and easy to control with a 6-speed remote — Atomberg pedestal fans bring breezy comfort to anywhere in your home or workspace.', array('High Air Delivery', 'Low Noise — 55 dB', '6 Speed Levels', 'Adjustable Height', 'Stable Heavy Base'), 'assets/images/atomberg-pedestal.jpg', 'dark', 'light', 'brand'),
      ge_brand_series_entry('table', 'Where Simplicity Meets Superior Performance', 'Table Fans', 'A timeless form factor, reimagined. Atomberg table fans bring quiet, energy-efficient airflow to your desk, bedside or living room — wherever you need it most.', array('Compact Footprint', 'Powerful Airflow', 'Low Noise BLDC Motor', 'Premium Finish', '6 Speed Levels'), 'assets/images/atomberg-table.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('accessories', 'Smarter Together', 'Accessories', 'Smart remotes, IoT modules, regulators and spare parts — everything you need to extend and personalise your Atomberg experience, all from an authorised dealer.', array('Smart Remotes', 'IoT Modules — Alexa & Google Home', 'Regulators & Controllers', 'Genuine Spare Parts'), 'assets/images/atomberg-accessories.jpg', 'navy', 'light', 'brand'),
    ),
  );
}

function ge_brand_page_luker()
{
  return array(
    'slug' => 'luker',
    'name' => 'Luker',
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
      ge_brand_category_entry('decorative', 'Decorative Lights', 'Chandeliers, indoor hanging lights, wall lights, mirror, COB and panel lights for elevated interiors.', 'assets/images/luker-decorative.jpg'),
      ge_brand_category_entry('industrial', 'Industrial Lights', 'Street, flood, tunnel, well, canopy, wall-washer, low & high bay lights for projects of every scale.', 'assets/images/luker-industrial.jpg'),
      ge_brand_category_entry('solar', 'Solar Lights', 'Solar-powered post, street, flood, garden, gate and wall lights — clean energy, zero wiring.', 'assets/images/luker-solar.jpg'),
      ge_brand_category_entry('strips', 'Strips & Profile Lights', 'LED strips and aluminium profile channels for architectural coves, edges and accent lighting.', 'assets/images/luker-strips.jpg'),
      ge_brand_category_entry('track', 'Track Lights', 'Surface track lights and magnetic track systems with directional beams for galleries and retail.', 'assets/images/luker-track.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('bulbs', 'Light Every Corner', 'LED Bulbs & Tubes', 'From everyday bulbs to slim T5/T8 tubes, Luker LED lamps deliver high lumens per watt with stable color temperature and a long rated life — comfort lighting for homes, offices and retail.', array('High Lumen Efficiency', 'Warm / Neutral / Cool White Options', 'Surge Protection', 'Long Rated Life (25,000+ hrs)', 'BIS Certified'), 'assets/images/luker-bulbs.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('outdoor', 'Built For The Elements', 'Outdoor Lights', 'Post-top lanterns, garden bollards, gate lights, bulkheads and outdoor wall lights — engineered with IP-rated bodies and corrosion-resistant finishes to shape architecture after dark.', array('IP65 / IP66 Weather Sealing', 'Corrosion-Resistant Bodies', 'Glare-Controlled Optics', 'Architectural Form Factors'), 'assets/images/luker-outdoor.jpg', 'forest', 'light', 'brand'),
      ge_brand_series_entry('decorative', 'Atmosphere, Choreographed', 'Decorative Lights', 'Chandeliers, indoor hanging lights and fixtures, wall lights, mirror lights, COB and panel lights — a full vocabulary to compose the mood of every interior.', array('Curated Chandelier Collection', 'Indoor Hanging Lights & Fixtures', 'Indoor Wall Lights & Fixtures', 'Mirror, COB & Panel Lights'), 'assets/images/luker-decorative.jpg', 'gold', 'dark', 'muted-dark'),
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
    'hero_title' => 'Our Wires',
    'breadcrumb' => 'Polycab Wires',
    'hero_tagline' => 'Authorised Dealer — Polycab House Wires & 180M Packs',
    'hero_video' => 'assets/videos/polycab-wires-hero.mp4',
    'range_label' => 'Our Range',
    'range_headline' => 'One trusted wire range — Green Wire+, Suprema E-Beam, Optima+, Primma and 180-metre packs.',
    'cta_title' => 'Need a full Polycab wires BOQ for your project?',
    'categories' => array(
      ge_brand_category_entry('green-wire-plus', 'Polycab Green Wire+', 'Eco-friendly, low-smoke, halogen-free house wires with superior conductivity and long-life insulation.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('suprema-ebeam', 'Suprema E-Beam Wire', 'Electron-beam cross-linked insulation for high heat resistance, extra safety and longer service life.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('optima-plus', 'Polycab Optima+', 'Premium FRLS house wires engineered for low smoke, low toxicity and reliable everyday performance.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('primma', 'Polycab Primma', 'Value-grade FR house wires offering dependable safety and conductivity for residential wiring projects.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('greenwire-180m', 'Greenwire 180M', '180-metre Greenwire packs — extra length, fewer joints and faster site execution for builders.', 'assets/images/polycab-wires.jpg'),
      ge_brand_category_entry('lffr-180m', 'Polycab LF FR 180M', '180-metre LF FR packs — flame-retardant, low-smoke wires designed for safer modern installations.', 'assets/images/polycab-wires.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('green-wire-plus', 'Greener. Safer. Smarter.', 'Polycab Green Wire+', 'Polycab\'s flagship eco-friendly house wire — low smoke, halogen-free insulation paired with oxygen-free copper conductors for safer, longer-lasting home wiring.', array('Low Smoke, Halogen-Free Insulation', 'Oxygen-Free Copper Conductor', 'Superior Conductivity', 'Long Service Life', 'FRLS Protection'), 'assets/images/polycab-wires.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('suprema-ebeam', 'Electron-Beam Engineered', 'Suprema E-Beam Wire', 'Suprema E-Beam cross-linked insulation withstands higher temperatures and overloads, delivering extra safety margin for modern, appliance-heavy homes.', array('E-Beam Cross-Linked Insulation', 'High Heat & Short-Circuit Resistance', 'Excellent Mechanical Strength', 'Low Smoke & Toxicity', 'Extended Operating Life'), 'assets/images/polycab-wires.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('optima-plus', 'Premium FRLS House Wire', 'Polycab Optima+', 'Optima+ delivers premium FRLS performance with low smoke, low toxicity and outstanding insulation — built for safer, dependable residential wiring.', array('FRLS Insulation', 'Low Smoke & Low Toxicity', 'High Purity Copper', 'Stable Voltage Performance', 'Long-Term Reliability'), 'assets/images/polycab-wires.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('primma', 'Dependable Everyday Wiring', 'Polycab Primma', 'Primma FR house wires offer trusted Polycab quality at the right value — safe, durable and ready for everyday residential installations.', array('FR Insulation', 'Bright Annealed Copper', 'Consistent Conductivity', 'Easy to Strip & Install', 'Trusted Polycab Quality'), 'assets/images/polycab-wires.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('greenwire-180m', '180 Metres. Fewer Joints.', 'Greenwire 180M', 'Greenwire 180-metre packs give site teams extra length per coil — fewer joints, faster execution and the same trusted Greenwire performance.', array('180 Metres Per Coil', 'Fewer Joints, Cleaner Runs', 'Faster Site Execution', 'Greenwire-Grade Safety', 'Builder & Project Friendly'), 'assets/images/polycab-wires.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('lffr-180m', 'Low-Smoke, Flame-Retardant', 'Polycab LF FR 180M', 'LF FR 180-metre packs combine flame-retardant, low-smoke insulation with extra-length convenience — engineered for safer, modern installations.', array('LF FR Insulation', '180 Metres Per Coil', 'Low Smoke Emission', 'High Oxygen Index', 'Project-Ready Packaging'), 'assets/images/polycab-wires.jpg', 'light', 'dark', 'brand'),
    ),
  );
}
