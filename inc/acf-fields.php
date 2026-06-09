<?php
/**
 * ACF Free field group — shown on the static homepage page.
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_register_acf_fields()
{
  if (!function_exists('acf_add_local_field_group')) {
    return;
  }

  $fields = array(
    array('key' => 'field_ge_tab_contact', 'label' => 'Contact & Footer', 'type' => 'tab'),
    array('key' => 'field_ge_phone', 'label' => 'Phone', 'name' => 'ge_phone', 'type' => 'text'),
    array('key' => 'field_ge_email', 'label' => 'Email', 'name' => 'ge_email', 'type' => 'email'),
    array('key' => 'field_ge_address', 'label' => 'Address', 'name' => 'ge_address', 'type' => 'textarea', 'rows' => 3),
    array('key' => 'field_ge_fluent_form_id', 'label' => 'Fluent Form ID', 'name' => 'ge_fluent_form_id', 'type' => 'number', 'instructions' => 'ID from Fluent Forms → All Forms.'),

    array('key' => 'field_ge_tab_about', 'label' => 'About Section', 'type' => 'tab'),
    array('key' => 'field_ge_about_title', 'label' => 'About heading', 'name' => 'ge_about_title', 'type' => 'text'),
    array('key' => 'field_ge_about_body', 'label' => 'About body', 'name' => 'ge_about_body', 'type' => 'textarea', 'rows' => 5),
    array('key' => 'field_ge_contact_intro', 'label' => 'Contact intro', 'name' => 'ge_contact_intro', 'type' => 'textarea', 'rows' => 3),
  );

  for ($i = 1; $i <= 6; $i++) {
    $fields[] = array('key' => 'field_ge_tab_faq_' . $i, 'label' => 'FAQ #' . $i, 'type' => 'tab');
    $fields[] = array('key' => 'field_ge_faq_' . $i . '_q', 'label' => 'Question', 'name' => 'ge_faq_' . $i . '_q', 'type' => 'text');
    $fields[] = array('key' => 'field_ge_faq_' . $i . '_a', 'label' => 'Answer', 'name' => 'ge_faq_' . $i . '_a', 'type' => 'textarea', 'rows' => 3);
  }

  acf_add_local_field_group(array(
    'key' => 'group_ge_homepage',
    'title' => 'Homepage Content',
    'fields' => $fields,
    'location' => array(
      array(
        array(
          'param' => 'page_type',
          'operator' => '==',
          'value' => 'front_page',
        ),
      ),
    ),
    'menu_order' => 0,
    'position' => 'normal',
    'style' => 'default',
    'label_placement' => 'top',
  ));
}
add_action('acf/init', 'ge_register_acf_fields');

function ge_acf_front_page_notice()
{
  if (!current_user_can('manage_options') || !ge_acf_active()) {
    return;
  }
  if (ge_home_page_id() > 0) {
    return;
  }
  echo '<div class="notice notice-info"><p><strong>Gautam Enterprises + ACF:</strong> Create a page (e.g. "Home"), set it as your static homepage under Settings → Reading, then edit homepage content on that page — or use <a href="' . esc_url(admin_url('options-general.php?page=ge-site-settings')) . '">Settings → Gautam Site</a>.</p></div>';
}
add_action('admin_notices', 'ge_acf_front_page_notice');
