<?php
/**
 * Honeywell Cable Management System — dedicated page content.
 * Reference: Honeywell CMS / FDS product overview.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_get_cable_management_page()
{
  return array(
    'slug' => 'cable-management',
    'name' => 'Honeywell Cable Management',
    'dealer_badge' => 'Dealer',
    'hero_title' => 'Cable Management',
    'breadcrumb' => 'Cable Management',
    'parent_crumb' => array(
      'label' => 'Honeywell Switches',
      'url' => home_url('/brands/honeywell'),
    ),
    'hero_tagline' => 'Dealer — Honeywell MK Cable Management System',
    'hero_video' => 'assets/videos/honeywell-cable-management-hero.mp4',
    'intro' => array(
      'kicker' => 'Honeywell MK',
      'title' => 'Pioneering cable management for modern buildings.',
      'body' => 'Honeywell\'s MK brand helped define cable management worldwide — and brought the concept to India in 1997. Today, the range spans concealed floor distribution for open-plan offices and clean wall-and-desk routing for power, data and communications — so cables stay organised, accessible and built to last.',
    ),
    'range_label' => 'Two Solution Families',
    'range_headline' => 'Floor distribution for screed-concealed routing, and wall & desk systems for surface-mounted neatness.',
    'cta_title' => 'Need a cable management BOQ for your office or commercial fit-out?',
    'categories' => array(
      array(
        'id' => 'floor-solutions',
        'name' => 'Floor Solutions',
        'desc' => 'Honeywell floor distribution manages cables concealed in screed — raceways, floor boxes, junction units and vertical access in one coordinated system.',
        'image' => 'assets/images/cm-floor-solutions.png',
      ),
      array(
        'id' => 'wall-desk-solutions',
        'name' => 'Wall & Desk Solutions',
        'desc' => 'Route power and data on walls or workstations without clutter — Premier, Prestige and pop-up systems keep every outlet within reach and every run tidy.',
        'image' => 'assets/images/cm-wall-desk.png',
      ),
    ),
    'series' => array(
      array(
        'id' => 'floor-solutions',
        'eyebrow' => 'Concealed In Screed',
        'name' => 'Floor Distribution System',
        'blurb' => 'A flexible four-part floor system for managing power and data where cables must disappear into the slab yet remain reachable for moves and upgrades.',
        'features' => array(
          'Raceways & joint sleeves (floor trunking)',
          'Access outlets — floor boxes',
          'Junction & cross-over boxes',
          'Vertical access outlets',
        ),
        'image' => 'assets/images/cm-fds-system.png',
        'bg' => 'navy',
        'tone' => 'light',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'raceways',
        'eyebrow' => 'Hot-Dip Galvanized Strength',
        'name' => 'Raceways & Joint Sleeves',
        'blurb' => 'Rectangular GI profiles with double-folded plates for rigidity and water resistance — coupled with joint sleeves for an IP42-rated continuous run through screed.',
        'features' => array(
          '275 GSM galvanization per IS-277',
          'Base/lid combinations from 1.6 mm to 2.0 mm',
          '25 mm and 38 mm height options',
          'Standard 2.5 m raceway length; 75 mm joint sleeves',
          'Multiple compartment sizes from 50 mm to 350 mm',
        ),
        'image' => 'assets/images/cm-raceways.png',
        'bg' => 'charcoal',
        'tone' => 'light',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'access-outlets',
        'eyebrow' => 'Power & Data At Floor Level',
        'name' => 'Access Outlet Boxes',
        'blurb' => 'Floor boxes built from 1.6 mm GI sheet with lid options in epoxy-coated CRCA or SS 304L — height-adjustable die-cast aluminium mechanisms and flexible cable exits for everyday utility.',
        'features' => array(
          'Carpet recess (8 mm) or stone recess (20 mm) lid options',
          'SS 304L brushed flush lids for wet mopping',
          'Power and data plates for wiring devices',
          'IEC 61084 & IS/IEC 60529 certified',
          'Sizes from 200 × 200 mm up to 350 × 350 mm',
        ),
        'image' => 'assets/images/cm-access-outlets.png',
        'bg' => 'light',
        'tone' => 'dark',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'junction-boxes',
        'eyebrow' => 'Segregate & Cross Over',
        'name' => 'Junction & Crossover Boxes',
        'blurb' => 'Junction boxes for 90° crossings and clean segregation between power and data — flyover inserts keep routes separated without sacrificing access.',
        'features' => array(
          '1.6 mm GI base; 2.5 mm lid options',
          'Flyover inserts for power/data segregation',
          'Height-adjustable aluminium mechanism',
          'Sizes from 150 × 150 mm to 400 × 400 mm',
          'Knockdown portfolio: base, insert and lid sold separately',
        ),
        'image' => 'assets/images/cm-fds-system.png',
        'bg' => 'dark',
        'tone' => 'light',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'premier',
        'eyebrow' => 'Wall Solutions',
        'name' => 'Premier System',
        'blurb' => 'An advanced integrated cable management system for general distribution — with dedicated mounting boxes, clip-on dividers and retainers for neat sub-compartmentalization.',
        'features' => array(
          'Easy access to power, data and communication services',
          'Superior chemical and thermal resistance',
          'RoHS compliant',
          'Available in 50 × 50, 100 × 50 and 100 × 100 mm',
        ),
        'image' => 'assets/images/cm-premier.png',
        'bg' => 'gold',
        'tone' => 'dark',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'prestige-3d',
        'eyebrow' => 'Hygiene Priority Spaces',
        'name' => 'Prestige 3D Antibac Blue',
        'blurb' => 'An antibacterial trunking system for hospitals, labs and food-processing areas — silver-based PVCu additive fights harmful microbes with a 99.9% kill rate, and pairs with Blenze Plus wiring devices for a complete hygienic solution.',
        'features' => array(
          'Effective against MRSA and Klebsiella pneumoniae',
          '170 mm × 57 mm profile with three compartments',
          'Wide accessory range for aesthetic, accessible outlets',
          'Non-antibacterial units also available',
        ),
        'image' => 'assets/images/cm-prestige-3d.png',
        'bg' => 'navy',
        'tone' => 'light',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'prestige-2com',
        'eyebrow' => 'Data-Ready Trunking',
        'name' => 'Prestige 2Com',
        'blurb' => 'Designed for current and future data cabling — Cat 6 compliant, with generous capacity and 50 mm radius bends so cables lie correctly and signal integrity is protected.',
        'features' => array(
          '210 mm × 60 mm profile with two pre-designed compartments',
          'Clip-on partitions for further separation',
          '50 mm corner radii to prevent cable deformation',
          'Ideal for high-density communication runs',
        ),
        'image' => 'assets/images/cm-prestige-2com.png',
        'bg' => 'light',
        'tone' => 'dark',
        'eyebrow_tone' => 'brand',
      ),
      array(
        'id' => 'popup-boxes',
        'eyebrow' => 'Desk Solutions',
        'name' => 'Pop-Up Boxes',
        'blurb' => 'Pop-up power and data modules that disappear flush into the desk until needed — the clean answer for meeting tables, workstations and collaborative spaces.',
        'features' => array(
          'Concealed when not in use',
          'Quick access to power and data at the desktop',
          'Complements wall trunking for end-to-end routing',
          'Ideal for offices, boardrooms and training rooms',
        ),
        'image' => 'assets/images/cm-popup-boxes.png',
        'bg' => 'charcoal',
        'tone' => 'light',
        'eyebrow_tone' => 'brand',
      ),
    ),
  );
}
