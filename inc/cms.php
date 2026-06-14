<?php
/**
 * CMS helpers — ACF front page → theme settings → static defaults.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_home_page_id()
{
  $id = (int) get_option('page_on_front');
  return $id > 0 ? $id : 0;
}

function ge_site_options()
{
  $defaults = ge_default_site_options();
  $saved = get_option('ge_site_options', array());
  if (!is_array($saved)) {
    $saved = array();
  }
  return array_merge($defaults, $saved);
}

function ge_default_site_options()
{
  return array(
    'phone' => '+91 9493216954',
    'email' => 'gautamentp55@gmail.com',
    'address' => "Aarti Switchgear Pvt Ltd\nShop No-141/13, Durga Bhavan, Near Bible House, RP Road, Rashtrapati Road, Secunderabad-500003, Telangana",
    'address_map_url' => 'https://jsdl.in/DT-28BAG2CE',
    'fluent_form_id' => '',
    'about_title' => 'Trusted Brands, Expert Advice & Honest Service.',
    'about_body' => 'Since 2021, Gautham Enterprises has powered homes, offices, and worksites across South India with authentic electrical products from the brands India trusts — Honeywell, Luker, Atomberg, and Polycab. We pair premium inventory with on-floor guidance so every switch, light, and wire you take home is right for the job.',
    'contact_intro' => "Whether it's a single room or an entire tower — drop a line and our team will help spec the right switches, fans and lighting.",
    'sales_email' => 'gautamentp55@gmail.com',
    'support_email' => 'gautamentp55@gmail.com',
    'phone_alt' => '',
    'contact_page_tagline' => 'Wiring stronger, safer, brighter spaces — one conversation at a time.',
    'contact_card_location' => "Aarti Switchgear Pvt Ltd\nShop No-141/13, Durga Bhavan, Near Bible House, RP Road, Rashtrapati Road, Secunderabad-500003, Telangana",
    'contact_phone_primary' => '+91 9493216954',
    'contact_phone_secondary' => '',
    'contact_page_heading' => "Have questions or ideas to share? We're just a message away — feel free to reach out anytime.",
    'contact_page_form_blurb' => 'Tell us about your project — a quick site address and product list is enough for us to send back a transparent quote.',
    'faq_1_q' => 'Are all products supplied by Gautham Enterprises genuine and brand-authorised?',
    'faq_1_a' => 'Yes — every item we supply is sourced directly from the brand or its authorised regional distributor. We do not deal in grey-market, refurbished, or counterfeit stock.',
    'faq_2_q' => 'What warranty coverage comes with the products you supply?',
    'faq_2_a' => 'Honeywell switches carry up to 10 years manufacturer warranty. Fans and lighting typically carry 2 years. Polycab wires are supplied without manufacturer warranty through our counter — please confirm coverage at the time of purchase.',
    'faq_3_q' => 'How long does delivery take for bulk or project orders?',
    'faq_3_a' => 'In-stock items are dispatched within 24–48 hours. For bulk project orders, we confirm a scheduled delivery timeline at quotation — typically 3–7 working days.',
    'faq_4_q' => 'Do you provide after-care support for products sold?',
    'faq_4_a' => 'Yes. Our team helps with warranty claim processing, product replacement coordination, and technical guidance for eligible products.',
    'faq_5_q' => 'Can I return or exchange a product if it is damaged or incorrect?',
    'faq_5_a' => 'Reported within 7 days of delivery, we arrange immediate replacement for transit damage or wrong-item dispatch at no extra cost.',
    'faq_6_q' => 'Do you supply only products, or do you also provide installation services?',
    'faq_6_a' => 'Gautham Enterprises is a product supply and distribution company only. We can recommend certified electricians and supply the complete material list they need.',
  );
}

/**
 * Read editable content: ACF (front page) → Settings → default.
 */
function ge_field($key, $default = '')
{
  $acf_key = 'ge_' . $key;
  $home_id = ge_home_page_id();

  if ($home_id && function_exists('get_field')) {
    $acf_val = get_field($acf_key, $home_id);
    if ($acf_val !== null && $acf_val !== '' && $acf_val !== false) {
      return $acf_val;
    }
  }

  $options = ge_site_options();
  if (isset($options[$key]) && $options[$key] !== '') {
    return $options[$key];
  }

  return $default !== '' ? $default : (isset($options[$key]) ? $options[$key] : '');
}

function ge_get_phone()
{
  return ge_field('phone', '+91 9493216954');
}

function ge_get_email()
{
  return ge_field('email', 'gautamentp55@gmail.com');
}

function ge_get_address_html()
{
  return nl2br(esc_html(ge_field('address', "Aarti Switchgear Pvt Ltd\nShop No-141/13, Durga Bhavan, Near Bible House, RP Road, Rashtrapati Road, Secunderabad-500003, Telangana")));
}

function ge_get_map_url()
{
  return ge_field('address_map_url', 'https://jsdl.in/DT-28BAG2CE');
}

function ge_seed_site_options()
{
  $current = get_option('ge_site_options', null);
  if (!is_array($current)) {
    update_option('ge_site_options', ge_default_site_options(), false);
    return;
  }
  update_option('ge_site_options', array_merge(ge_default_site_options(), $current), false);
}

add_action('after_switch_theme', 'ge_seed_site_options');

function ge_maybe_refresh_contact_defaults()
{
  if (get_option('ge_contact_defaults_v26') === '1') {
    return;
  }

  $saved = get_option('ge_site_options', array());
  if (!is_array($saved)) {
    $saved = array();
  }

  $defaults = ge_default_site_options();
  $keys = array(
    'phone',
    'email',
    'address',
    'address_map_url',
    'sales_email',
    'support_email',
    'phone_alt',
    'contact_phone_primary',
    'contact_phone_secondary',
    'contact_card_location',
    'about_body',
    'faq_2_a',
    'faq_4_a',
  );

  foreach ($keys as $key) {
    if (isset($defaults[$key])) {
      $saved[$key] = $defaults[$key];
    }
  }

  update_option('ge_site_options', $saved, false);
  update_option('ge_contact_defaults_v26', '1');
}
add_action('init', 'ge_maybe_refresh_contact_defaults', 20);

function ge_rank_math_active()
{
  return defined('RANK_MATH_VERSION') || class_exists('RankMath');
}

function ge_acf_active()
{
  return function_exists('acf_add_local_field_group');
}
