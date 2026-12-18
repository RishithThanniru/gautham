<?php
/**
 * Brand page content.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_get_valid_brand_slugs()
{
  return array('honeywell', 'atomberg', 'polycab', 'luker', 'skava');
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
      'skava' => ge_brand_page_skava(),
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

function ge_brand_faq_entry($q, $a)
{
  return compact('q', 'a');
}

function ge_brand_seo_feature($label, $text, $icon = 'badge-check')
{
  return compact('label', 'text', 'icon');
}

function ge_brand_page_honeywell()
{
  return array(
    'slug' => 'honeywell',
    'name' => 'Honeywell',
    'dealer_badge' => 'Authorized Dealer',
    'hero_title' => 'Our Switches',
    'breadcrumb' => 'Our Switches',
    'hero_tagline' => 'Authorized Dealer — Premium Honeywell Switching Solutions',
    'hero_video' => 'assets/videos/honeywell-switches-hero-v6.mp4',
    'range_label' => 'Our Service',
    'range_headline' => '',
    'cta_title' => 'Need genuine Honeywell switches at the best prices?',
    'seo' => array(
      'kicker' => 'Honeywell Switches',
      'title' => 'Honeywell Switches Authorized Dealer – Gautham Enterprises',
      'paragraphs' => array(
        'Gautham Enterprises is a trusted Honeywell Switches authorized dealer, serving residential, commercial, and industrial customers with genuine, high-quality electrical switching solutions. As an established name in the electrical products industry, we bring you the complete Honeywell switches range, backed by authenticity, warranty support, and expert guidance.',
        'Being a certified Honeywell Switches authorized dealer means every product you purchase from us is 100% genuine, sourced directly through official channels — so you get reliable performance, modern design, and long-term durability for your home or business spaces.',
        'Whether you\'re setting up a new residential project, upgrading a commercial space, or sourcing switches for industrial installations, our team helps you choose the right Honeywell switch models to match your requirements and budget.',
      ),
      'sections' => array(
        array(
          'title' => 'Why Choose Gautham Enterprises as Your Honeywell Switches Authorized Dealer',
          'items' => array(
            ge_brand_seo_feature('100% genuine', 'Honeywell products', 'shield-check'),
            ge_brand_seo_feature('Wide range', 'for residential, commercial & industrial use', 'home'),
            ge_brand_seo_feature('Competitive pricing', 'with dealer-level support', 'tag'),
            ge_brand_seo_feature('Reliable after-sales', 'service and warranty assistance', 'headphones'),
            ge_brand_seo_feature('Timely delivery', 'and installation guidance', 'truck'),
          ),
        ),
      ),
      'closing' => 'Get in touch with Gautham Enterprises today for genuine Honeywell switches at the best prices.',
    ),
    'faqs' => array(
      ge_brand_faq_entry(
        'Is Gautham Enterprises a genuine Honeywell Switches authorized dealer?',
        'Yes, Gautham Enterprises is an official Honeywell Switches authorized dealer, offering 100% genuine products sourced directly through authorized channels with full warranty support.'
      ),
      ge_brand_faq_entry(
        'What types of Honeywell switches are available through your dealership?',
        'As an authorized Honeywell switches dealer, we offer a wide range of modular switches, sockets, and switchboard accessories suitable for residential, commercial, and industrial applications.'
      ),
      ge_brand_faq_entry(
        'Do you offer bulk supply for commercial or industrial projects?',
        'Yes, being a Honeywell Switches authorized dealer, we cater to bulk orders for builders, contractors, and businesses at competitive dealer pricing with timely delivery.'
      ),
      ge_brand_faq_entry(
        'How can I verify that the Honeywell switches I buy are genuine?',
        'All products purchased from Gautham Enterprises, an authorized Honeywell Switches dealer, come with proper invoices, warranty cards, and authenticity assurance directly from Honeywell.'
      ),
      ge_brand_faq_entry(
        'Do you provide installation support or guidance after purchase?',
        'Yes, our team assists customers with product selection and installation guidance to ensure your Honeywell switches perform reliably in your home or business setup.'
      ),
    ),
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
    'dealer_badge' => 'Authorized Dealer',
    'hero_title' => 'Our Fans',
    'breadcrumb' => 'Our Fans',
    'hero_tagline' => 'Authorized Dealer — Atomberg BLDC Fans',
    'hero_video' => 'assets/videos/atomberg-fan-hero-v3.mp4',
    'range_label' => 'Our Range',
    'range_headline' => '',
    'cta_title' => 'Ready to buy genuine Atomberg BLDC Fans?',
    'seo' => array(
      'kicker' => 'Atomberg BLDC Fans',
      'title' => 'Atomberg BLDC Fans – Authorized Dealer | Gautham Enterprises',
      'paragraphs' => array(
        'Gautham Enterprises is a certified Atomberg Authorized Dealer, bringing you India\'s most energy-efficient Atomberg BLDC Fans for residential, commercial, and industrial spaces. As an official Atomberg Authorized Dealer, we ensure every fan you purchase is 100% genuine, backed by manufacturer warranty and after-sales support.',
        'Atomberg BLDC Fans are known for their superior energy savings, whisper-quiet performance, and smart remote-control features — making them a preferred choice for modern homes and offices looking to cut electricity costs without compromising on airflow. Being a trusted Atomberg BLDC Fans dealer, we stock the complete range so you can choose the model that best fits your space and budget.',
      ),
      'sections' => array(
        array(
          'title' => 'Why Choose Gautham Enterprises as Your Atomberg Authorized Dealer',
          'items' => array(
            ge_brand_seo_feature('100% genuine', 'Atomberg BLDC Fans', 'shield-check'),
            ge_brand_seo_feature('Up to 65% energy savings', 'compared to conventional fans', 'zap'),
            ge_brand_seo_feature('Remote/app-controlled', 'smart models available', 'smartphone'),
            ge_brand_seo_feature('Suitable for residential,', 'commercial & industrial use', 'home'),
            ge_brand_seo_feature('Genuine warranty and', 'reliable after-sales support', 'badge-check'),
            ge_brand_seo_feature('Competitive dealer pricing', 'with fast delivery', 'truck'),
          ),
        ),
      ),
      'closing' => 'Get in touch with Gautham Enterprises today to buy genuine Atomberg BLDC Fans at the best prices.',
    ),
    'faqs' => array(
      ge_brand_faq_entry(
        'Is Gautham Enterprises an authorized Atomberg dealer?',
        'Yes, Gautham Enterprises is a certified Atomberg Authorized Dealer, offering 100% genuine Atomberg BLDC Fans with full manufacturer warranty and support.'
      ),
      ge_brand_faq_entry(
        'What makes Atomberg BLDC Fans different from regular ceiling fans?',
        'Atomberg BLDC Fans use brushless DC motor technology, offering up to 65% energy savings, quieter operation, and smart remote/app control compared to conventional fans.'
      ),
      ge_brand_faq_entry(
        'Do you supply Atomberg BLDC Fans for bulk or commercial projects?',
        'Yes, as an Atomberg Authorized Dealer, we cater to bulk orders for builders, offices, and businesses at competitive dealer pricing with timely delivery.'
      ),
      ge_brand_faq_entry(
        'Are the Atomberg BLDC Fans you sell genuine with warranty?',
        'Absolutely. All Atomberg BLDC Fans purchased from Gautham Enterprises, an authorized Atomberg dealer, come with proper invoices and full manufacturer warranty.'
      ),
      ge_brand_faq_entry(
        'Which Atomberg BLDC Fan models are available through your dealership?',
        'We stock a wide range of Atomberg BLDC Fans, including smart, remote-controlled, and energy-saving models suitable for homes, offices, and industrial spaces.'
      ),
    ),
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
    'dealer_badge' => 'Authorized Dealer',
    'hero_title' => 'Our Lighting',
    'breadcrumb' => 'Our Lighting',
    'hero_tagline' => 'Authorized Dealer — Premium Luker Lighting Solutions',
    'hero_video' => 'assets/videos/luker-lighting-hero.mp4',
    'range_label' => 'Our Range',
    'range_headline' => '',
    'cta_title' => 'Specifying lighting for an entire project?',
    'seo' => array(
      'kicker' => 'Luker Authorized Dealer',
      'title' => 'Luker Authorized Dealer – Gautham Enterprises',
      'paragraphs' => array(
        'Looking for a genuine Luker Authorized Dealer you can rely on? Gautham Enterprises is an officially authorized dealer of Luker electrical products, bringing you a complete range of LED lights, fans, switches, and wiring accessories for residential, commercial, and industrial projects. Every product we sell is 100% authentic, energy-efficient, and backed by full manufacturer warranty and quality assurance.',
      ),
      'sections' => array(
        array(
          'title' => 'Why Buy From an Authorized Luker Dealer?',
          'intro' => 'Purchasing from an authorized Luker dealer in Hyderabad like Gautham Enterprises ensures:',
          'items' => array(
            ge_brand_seo_feature('100% Genuine Products', 'Sourced directly from Luker, never duplicates', 'shield-check'),
            ge_brand_seo_feature('Manufacturer Warranty', 'Full coverage and after-sales support', 'badge-check'),
            ge_brand_seo_feature('Energy-Efficient Range', 'Modern, sustainable electrical solutions', 'leaf'),
            ge_brand_seo_feature('Bulk & Project Pricing', 'Competitive rates for large orders', 'tag'),
            ge_brand_seo_feature('Reliable Service', 'Expert guidance for the right product and setup', 'handshake'),
          ),
        ),
        array(
          'icon' => 'building-2',
          'title' => 'About Gautham Enterprises',
          'paragraphs' => array(
            'Gautham Enterprises has built a reputation as a dependable Luker Authorized Dealer, serving homeowners, contractors, electricians, and businesses. Our experienced team understands electrical requirements across different project types — from single-home renovations to large-scale commercial and industrial installations — and helps you choose products that deliver both performance and value.',
          ),
        ),
        array(
          'icon' => 'package',
          'title' => 'Our Range of Luker Products',
          'intro' => 'As your authorized Luker dealer, we stock:',
          'items' => array(
            ge_brand_seo_feature('LED Lights & Fixtures', 'Indoor and outdoor lighting solutions', 'lightbulb'),
            ge_brand_seo_feature('Ceiling, Wall & Exhaust Fans', 'Durable, energy-efficient designs', 'fan'),
            ge_brand_seo_feature('Modular Switches & Sockets', 'Sleek, safe, modern designs', 'toggle-left'),
            ge_brand_seo_feature('Wiring Accessories & Electrical Fittings', 'Complete installation support', 'cable'),
          ),
        ),
        array(
          'icon' => 'users',
          'title' => 'Who We Serve',
          'items' => array(
            'Homeowners renovating or building new homes',
            'Architects & Interior Designers sourcing quality fittings',
            'Electricians & Contractors needing reliable bulk supply',
            'Businesses & Builders managing commercial or industrial projects',
          ),
        ),
        array(
          'icon' => 'award',
          'title' => 'Why Choose Gautham Enterprises as Your Luker Authorized Dealer',
          'table' => array(
            'headers' => array('Feature', 'Benefit'),
            'rows' => array(
              array('Authorized Dealership', 'Guaranteed genuine Luker products', 'shield-check'),
              array('Experienced Team', 'Right product guidance every time', 'users'),
              array('Competitive Pricing', 'Best value for residential & bulk orders', 'tag'),
              array('Reliable Supply', 'Timely delivery for project deadlines', 'truck'),
              array('After-Sales Support', 'Warranty assistance & service', 'headphones'),
            ),
          ),
        ),
      ),
      'closing' => 'Get in touch with Gautham Enterprises today for genuine Luker products at the best prices.',
    ),
    'categories' => array(
      ge_brand_category_entry('bulbs', 'LED Bulbs & Tubes', 'Energy-efficient LED bulbs and tube lights in warm, neutral and cool whites for every room.', 'assets/images/luker-bulbs.jpg'),
      ge_brand_category_entry('outdoor', 'Outdoor Lights', 'Post-top, garden, gate, bulkhead and outdoor wall fixtures — weather-sealed and built to last.', 'assets/images/luker-outdoor.jpg'),
      ge_brand_category_entry('industrial', 'Industrial Lights', 'Street, flood, tunnel, well, canopy, wall-washer, low & high bay lights for projects of every scale.', 'assets/images/luker-industrial.jpg'),
      ge_brand_category_entry('solar', 'Solar Lights', 'Solar-powered post, street, flood, garden, gate and wall lights — clean energy, zero wiring.', 'assets/images/luker-solar.jpg'),
      ge_brand_category_entry('strips', 'Strips & Profile Lights', 'LED strips and aluminium profile channels for architectural coves, edges and accent lighting.', 'assets/images/luker-strips.jpg'),
      ge_brand_category_entry('track', 'Track Lights', 'Surface track lights and magnetic track systems with directional beams for galleries and retail.', 'assets/images/luker-track.jpg'),
      ge_brand_category_entry('wires', 'Luker Wires', 'Fire Zero (FR-LF) and Eco Green (HR-FR-LSH-LF) flexible copper home wires engineered for residential safety.', 'assets/images/luker-wires.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('bulbs', 'Light Every Corner', 'LED Bulbs & Tubes', 'From everyday bulbs to slim T5/T8 tubes, Luker LED lamps deliver high lumens per watt with stable color temperature and a long rated life — comfort lighting for homes, offices and retail.', array('High Lumen Efficiency', 'Warm / Neutral / Cool White Options', 'Surge Protection', 'Long Rated Life (25,000+ hrs)', 'BIS Certified'), 'assets/images/luker-bulbs.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('outdoor', 'Built For The Elements', 'Outdoor Lights', 'Post-top lanterns, garden bollards, gate lights, bulkheads and outdoor wall lights — engineered with IP-rated bodies and corrosion-resistant finishes to shape architecture after dark.', array('IP65 / IP66 Weather Sealing', 'Corrosion-Resistant Bodies', 'Glare-Controlled Optics', 'Architectural Form Factors'), 'assets/images/luker-outdoor.jpg', 'forest', 'light', 'brand'),
      ge_brand_series_entry('industrial', 'Power For Projects', 'Industrial Lights', 'Street, flood, tunnel, well, canopy, wall-washer, low and high bay luminaires — high-output, thermally engineered fixtures for warehouses, infrastructure and large façades.', array('Street, Flood & Tunnel Lights', 'Well, Canopy & Wall Washer Lights', 'Low Bay & High Bay Lights', 'Heavy-Duty Thermal Design'), 'assets/images/luker-industrial.jpg', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('solar', 'Powered By The Sun', 'Solar Lights', 'Solar post, street, flood, garden, gate and wall lights — integrated panels and lithium storage deliver dependable lumens with zero grid wiring and zero running cost.', array('Integrated PV + Lithium Storage', 'Dusk-to-Dawn Auto Mode', 'Zero Wiring, Zero Bills', 'IP65 Weatherproof'), 'assets/images/luker-solar.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('strips', 'Lines Of Light', 'Strips & Profile Lights', 'Flexible LED strips paired with anodised aluminium profile channels — for coves, edges, niches and architectural details that read as pure linear light.', array('Continuous Linear Light', 'Aluminium Profile Channels', 'Multiple CCT Options', 'Trimless & Recessed Variants'), 'assets/images/luker-strips.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('track', 'Aim The Light', 'Track Lights', 'Surface track lights and magnetic track systems — modular, directional, and infinitely reconfigurable. The professional choice for retail, galleries and modern homes.', array('Surface Track Lights', 'Magnetic Track System', 'Directional & Tiltable Heads', 'Modular & Reconfigurable'), 'assets/images/luker-track.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('wires', 'Safer Home Wiring', 'Luker Wires', 'Luker Fire Zero (FR-LF) and Eco Green (HR-FR-LSH-LF) home wires pair high-purity electrolytic copper with flame-retardant, low-smoke, lead-free insulation — built for residential circuits and easy conduit routing.', array('Fire Zero (FR-LF) & Eco Green (HR-FR-LSH-LF)', 'High-Purity Copper Class 5 Flexibility', 'Low-Smoke & Flame-Retardant Insulation', 'Available in 45M, 90M & 180M Coils'), 'assets/images/luker-wires.jpg', 'forest', 'light', 'brand'),
    ),
  );
}

function ge_brand_page_polycab()
{
  return array(
    'slug' => 'polycab',
    'name' => 'Polycab',
    'dealer_badge' => 'Authorized Dealer',
    'hero_title' => 'Our Wires',
    'breadcrumb' => 'Polycab Wires',
    'hero_tagline' => 'Authorized Dealer — Polycab Wires and Cables',
    'hero_video' => 'assets/videos/polycab-wires-hero.mp4',
    'range_label' => 'Our Range',
    'range_headline' => '',
    'cta_title' => 'Need genuine Polycab wires and cables for your project?',
    'seo' => array(
      'kicker' => 'Polycab Wires and Cables',
      'title' => 'Polycab Wires and Cables – Authorized Dealer | Gautham Enterprises',
      'paragraphs' => array(
        'Gautham Enterprises is a trusted Polycab authorized dealer, offering a complete range of Polycab wires and cables for residential, commercial, and industrial projects. As a certified Polycab authorized dealer, we ensure every product is 100% genuine, sourced directly through official channels, with full manufacturer warranty and support.',
        'Polycab wires and cables are known across India for their safety standards, durability, and fire-retardant technology — making them a preferred choice for homes, offices, and industrial installations that demand reliable electrical wiring. Being an established Polycab wires and cables supplier, we stock the complete range, from house wiring cables to industrial-grade power cables, so you always get the right product for your project.',
      ),
      'sections' => array(
        array(
          'title' => 'Why Choose Gautham Enterprises as Your Polycab Authorized Dealer',
          'items' => array(
            ge_brand_seo_feature('100% genuine', 'Polycab wires and cables', 'shield-check'),
            ge_brand_seo_feature('FR/FRLS technology', 'for enhanced electrical safety', 'zap'),
            ge_brand_seo_feature('Wide range for', 'residential, commercial & industrial use', 'home'),
            ge_brand_seo_feature('Competitive dealer', 'pricing with bulk order support', 'indian-rupee'),
            ge_brand_seo_feature('Genuine warranty and', 'reliable after-sales service', 'badge-check'),
            ge_brand_seo_feature('Timely delivery across', 'projects of any scale', 'truck'),
          ),
        ),
      ),
      'closing' => 'Get in touch with Gautham Enterprises today for genuine Polycab wires and cables at the best prices.',
    ),
    'faqs' => array(
      ge_brand_faq_entry(
        'Is Gautham Enterprises an authorized Polycab dealer?',
        'Yes, Gautham Enterprises is a certified Polycab Authorized Dealer, offering 100% genuine Polycab wires and cables with full manufacturer warranty.'
      ),
      ge_brand_faq_entry(
        'What range of Polycab wires and cables do you supply?',
        'As a Polycab Authorized Dealer, we stock house wiring cables, flexible cables, and industrial-grade power cables suitable for residential, commercial, and industrial projects.'
      ),
      ge_brand_faq_entry(
        'Are Polycab wires and cables safe for home wiring?',
        'Yes, Polycab wires and cables use FR/FRLS (Fire Retardant Low Smoke) technology, ensuring enhanced safety and durability for home and office electrical wiring.'
      ),
      ge_brand_faq_entry(
        'Do you supply Polycab wires and cables for bulk or industrial projects?',
        'Yes, as an authorized Polycab dealer, we cater to bulk orders for builders, electricians, and industries at competitive dealer pricing with timely delivery.'
      ),
      ge_brand_faq_entry(
        'How do I know the Polycab wires and cables I buy are genuine?',
        'All products purchased from Gautham Enterprises, an authorized Polycab dealer, come with proper invoices and manufacturer warranty assurance directly from Polycab.'
      ),
    ),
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

function ge_brand_page_skava()
{
  return array(
    'slug' => 'skava',
    'name' => 'Skava',
    'dealer_badge' => 'Authorized Dealer',
    'hero_title' => 'Our Switches',
    'breadcrumb' => 'Skava Switches',
    'hero_tagline' => 'Authorized Dealer — Skava Luxury Modular Switches',
    'hero_video' => 'assets/videos/skava-switches-hero.mp4',
    'meta_title' => 'Skava Authorized Dealer | Gautham Enterprises',
    'meta_description' => 'Looking for a Skava authorized dealer in Secunderabad? Gautham Enterprises stocks Skava modular switches, switches & sockets, fan regulators and USB chargers for homes and offices.',
    'focus_keyword' => 'Skava Authorized Dealer',
    'range_label' => 'Our Range',
    'range_headline' => '',
    'cta_title' => 'Need genuine Skava modular switches, sockets, fan regulators or USB chargers?',
    'seo' => array(
      'kicker' => 'Skava Luxury Modular Switches',
      'title' => 'Skava Authorized Dealer | Gautham Enterprises',
      'paragraphs' => array(
        'Switches and sockets are the parts of a room you touch every day, and they are noticed more than most people expect. SKAVA designs luxury modular switches, switches & sockets, fan regulators and USB chargers that combine a refined look with dependable everyday use. As a Skava authorized dealer, Gautham Enterprises brings this range to homeowners, builders, architects and interior designers in Secunderabad and across Hyderabad and South India.',
        'Buying from an authorized dealer means you get genuine SKAVA products, correct product guidance and proper after-sales support. You also avoid the risk of imitation products, which can be a real safety concern with electrical fittings. Our team helps you choose the right modules, plates and finishes for your project.',
        'SKAVA modular switches and sockets are designed for people who want their interiors to look complete down to the smallest detail — with premium design, clean lines, advanced safety and durable build quality for contemporary homes, villas, apartments and offices. Complete every switchboard with matching SKAVA fan regulators for smooth fan speed control and SKAVA modular USB chargers for clutter-free wall charging without bulky adapters.',
        'If you are building or renovating, Gautham Enterprises can prepare a room-by-room list and a consolidated quotation covering modular switches, switches & sockets, fan regulators and USB chargers. Along with Skava, we stock Luker LED lighting, Honeywell switches, Polycab wires and cables, and Atomberg fans, so you can source your electrical needs from one place. We also supply builders, contractors, architects, hotels, offices and retail stores in volume.',
      ),
      'sections' => array(
        array(
          'title' => 'Why Buy From a Skava Authorized Dealer',
          'items' => array(
            ge_brand_seo_feature('Premium design', 'Clean, modern finishes across switches, sockets, regulators and USB chargers', 'sparkles'),
            ge_brand_seo_feature('Advanced safety', 'Built with electrical safety in mind for homes and offices', 'shield-check'),
            ge_brand_seo_feature('Durable quality', 'Made for long-term, everyday use', 'badge-check'),
            ge_brand_seo_feature('Modern elegance', 'Coordinated plates and modules that raise the finish of any room', 'layers'),
            ge_brand_seo_feature('Bulk and project supply', 'Consolidated quotations for builders, contractors and offices', 'truck'),
            ge_brand_seo_feature('Showroom in Secunderabad', 'See the SKAVA range in person and feel the finish before you decide', 'map-pin'),
          ),
        ),
      ),
      'closing' => 'See the SKAVA range in person and feel the finish before you decide. Visit Gautham Enterprises in Secunderabad, or call us for product guidance and a quotation.',
    ),
    'faqs' => array(
      ge_brand_faq_entry(
        'Is Gautham Enterprises an authorized Skava dealer?',
        'Yes, Gautham Enterprises is a Skava authorized dealer in Secunderabad, bringing genuine SKAVA products, correct product guidance and proper after-sales support to homeowners, builders, architects and interior designers.'
      ),
      ge_brand_faq_entry(
        'What range of Skava products do you supply?',
        'We stock SKAVA modular switches, switches & sockets, fan regulators and modular USB chargers, along with coordinated plates and finishes for homes, offices and commercial projects.'
      ),
      ge_brand_faq_entry(
        'Are Skava switches and sockets suitable for homes and offices?',
        'Yes, SKAVA modular switches, sockets, fan regulators and USB chargers combine premium design and modern elegance with advanced safety and durable build quality — suited for bedrooms, living rooms, kitchens, workstations, reception areas, offices and showrooms.'
      ),
      ge_brand_faq_entry(
        'Do you supply Skava products for bulk or project orders?',
        'Yes, we supply builders, contractors, architects, hotels, offices and retail stores with SKAVA products in volume, and can prepare a room-by-room list and consolidated quotation.'
      ),
      ge_brand_faq_entry(
        'How do I confirm the Skava products I buy are genuine?',
        'Buying from an authorized dealer means you get genuine SKAVA products and avoid the risk of imitation electrical fittings. You can also visit our showroom in Secunderabad to see the SKAVA range in person.'
      ),
    ),
    'categories' => array(
      ge_brand_category_entry('modular-switches', 'Modular Switches', 'Skava modular switches combine premium design, advanced safety and durable build quality for homes, offices and commercial spaces.', 'assets/images/skava-modular-switches.jpg'),
      ge_brand_category_entry('switches-and-sockets', 'Switches & Sockets', 'Skava switches and sockets combine premium design with dependable build quality and safety for everyday household and office use.', 'assets/images/skava-switches-sockets.jpg'),
      ge_brand_category_entry('fan-regulator', 'Fan Regulators', 'A modular unit that fits into your switchboard alongside Skava switches and sockets for smooth, easy fan speed control.', 'assets/images/skava-fan-regulator.jpg'),
      ge_brand_category_entry('usb-charger', 'USB Chargers', 'A modular wall unit that fits into your switchboard for clutter-free device charging without bulky adapters.', 'assets/images/skava-usb-charger.jpg'),
    ),
    'series' => array(
      ge_brand_series_entry('modular-switches', 'Simple, Modern Elegance', 'Modular Switches', 'Skava modular switches combine premium design, advanced safety and durable build quality. They suit homes and offices where switches are meant to be seen and used every day, bringing simple, modern elegance across living rooms, bedrooms, kitchens, offices, showrooms, clinics and hospitality spaces.', array('Premium Design & Modern Finishes', 'Advanced Electrical Safety', 'Durable Everyday Build Quality', 'Coordinated Plates & Finishes', 'Residential & Commercial Fit-Outs'), 'assets/images/skava-modular-switches.jpg', 'navy', 'light', 'brand'),
      ge_brand_series_entry('switches-and-sockets', 'Simple Luxury, Everyday Power', 'Switches & Sockets', 'Switches and sockets are the parts of your electrical setup you touch every day. Skava switches and sockets combine premium design with dependable build quality for homes, apartments, offices, showrooms and commercial projects — pairing safety and durability with matching switch plates.', array('Premium Design for Modern Interiors', 'Advanced Safety for Household & Office Use', 'Durable, Trouble-Free Service', 'Room-by-Room Layout Planning', 'Bulk Orders & Consolidated Quotations'), 'assets/images/skava-switches-sockets.jpg', 'light', 'dark', 'brand'),
      ge_brand_series_entry('fan-regulator', 'Smooth, Easy Control', 'Fan Regulators', 'A Skava fan regulator is a modular unit that fits into your switchboard and lets you adjust the speed of your ceiling or wall fan. It sits alongside your Skava switches and sockets on the same plate so the whole board looks consistent and clean across bedrooms, living rooms, offices and hotels.', array('Luxury Modular Switchboard Finish', 'Smooth, Easy Speed Control', 'Made for Daily Use', 'Matches Skava Switches & Plates', 'Homes, Offices, Hotels & Showrooms'), 'assets/images/skava-fan-regulator.jpg', 'charcoal', 'light', 'brand'),
      ge_brand_series_entry('usb-charger', 'Clutter-Free Charging', 'USB Chargers', 'A Skava USB charger is a modular wall unit that fits into your switchboard alongside your regular switches and sockets. It gives you a ready USB port next to your bed, desk, sofa or reception counter — plug in a cable and charge phones or tablets straight from the wall with no bulky adapter needed.', array('Luxury Modular Design', 'Clutter-Free Wall Charging', 'Built for Everyday Use', 'Fits a Complete Skava Setup', 'Bedrooms, Workstations, Hotels & Offices'), 'assets/images/skava-usb-charger.jpg', 'light', 'dark', 'brand'),
    ),
  );
}
