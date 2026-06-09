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
    'phone' => '+91 90000 00000',
    'email' => 'hello@gauthamenterprises.in',
    'address' => "Gautham Enterprises Showroom,\nMain Road, Hyderabad, Telangana",
    'fluent_form_id' => '',
    'about_title' => 'Trusted Brands, Expert Advice & Honest Service.',
    'about_body' => 'For over a decade, Gautham Enterprises has powered homes, offices, and worksites with authentic electrical products from the brands India trusts — Honeywell, Luker, Atomberg, and Polycab. We pair premium inventory with on-floor guidance so every switch, light, and wire you take home is right for the job.',
    'contact_intro' => "Whether it's a single room or an entire tower — drop a line and our team will help spec the right switches, fans and lighting.",
    'sales_email' => 'sales@gauthamenterprises.in',
    'support_email' => 'support@gauthamenterprises.in',
    'phone_alt' => '+91 90000 67890',
    'contact_page_tagline' => 'Wiring stronger, safer, brighter spaces — one conversation at a time.',
    'contact_card_location' => "Hyderabad, Telangana,\nShop 12, Rd No. 04,\nBanjara Hills",
    'contact_phone_primary' => '+91 90000 12345',
    'contact_phone_secondary' => '+91 90000 67890',
    'contact_page_heading' => "Have questions or ideas to share? We're just a message away — feel free to reach out anytime.",
    'contact_page_form_blurb' => 'Tell us about your project — a quick site address and product list is enough for us to send back a transparent quote.',
    'faq_1_q' => 'Are all products supplied by Gautham Enterprises genuine and brand-authorised?',
    'faq_1_a' => 'Yes — every item we supply is sourced directly from the brand or its authorised regional distributor. We do not deal in grey-market, refurbished, or counterfeit stock.',
    'faq_2_q' => 'What warranty coverage comes with the products you supply?',
    'faq_2_a' => 'All products carry the standard manufacturer warranty — typically 1 year for switches and sockets, 2 years for fans and lighting, and up to 10 years for Polycab wiring.',
    'faq_3_q' => 'How long does delivery take for bulk or project orders?',
    'faq_3_a' => 'In-stock items are dispatched within 24–48 hours. For bulk project orders, we confirm a scheduled delivery timeline at quotation — typically 3–7 working days.',
    'faq_4_q' => 'Do you provide after-care support for products sold?',
    'faq_4_a' => 'Absolutely. Our after-care includes warranty claim processing, product replacement coordination, and technical guidance throughout the product lifetime.',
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
  return ge_field('phone', '+91 90000 00000');
}

function ge_get_email()
{
  return ge_field('email', 'hello@gauthamenterprises.in');
}

function ge_get_address_html()
{
  return nl2br(esc_html(ge_field('address', "Gautham Enterprises Showroom,\nMain Road, Hyderabad, Telangana")));
}

function ge_get_fluent_form_id()
{
  $id = ge_field('fluent_form_id', '');
  return absint($id);
}

function ge_render_contact_form()
{
  $form_id = ge_get_fluent_form_id();

  if ($form_id && shortcode_exists('fluentform')) {
    echo '<div class="ge-contact__fluent">';
    echo do_shortcode('[fluentform id="' . $form_id . '"]');
    echo '</div>';
    return;
  }

  get_template_part('template-parts/contact-form-fallback');
}

function ge_render_contact_page_form()
{
  $form_id = ge_get_fluent_form_id();

  if ($form_id && shortcode_exists('fluentform')) {
    echo '<div class="ge-cp-form__fluent">';
    echo do_shortcode('[fluentform id="' . $form_id . '"]');
    echo '</div>';
    return;
  }

  get_template_part('template-parts/contact-page-form-fallback');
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

function ge_rank_math_active()
{
  return defined('RANK_MATH_VERSION') || class_exists('RankMath');
}

function ge_fluentforms_active()
{
  return defined('FLUENTFORM') || function_exists('wpFluentForm') || shortcode_exists('fluentform');
}

function ge_acf_active()
{
  return function_exists('acf_add_local_field_group');
}
