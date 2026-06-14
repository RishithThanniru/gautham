<?php
/**
 * Site forms — theme HTML + Fluent Forms submissions (WordPress plugin).
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_fluentforms_active()
{
  return defined('FLUENTFORM') || function_exists('wpFluentForm') || shortcode_exists('fluentform');
}

function ge_get_fluent_form_choices()
{
  if (!ge_fluentforms_active()) {
    return array();
  }

  global $wpdb;
  $table = $wpdb->prefix . 'fluentform_forms';
  if ($wpdb->get_var($wpdb->prepare('SHOW TABLES LIKE %s', $table)) !== $table) {
    return array();
  }

  $rows = $wpdb->get_results("SELECT id, title FROM {$table} WHERE status = 'published' ORDER BY id ASC", ARRAY_A);
  if (!$rows) {
    return array();
  }

  $choices = array();
  foreach ($rows as $row) {
    $choices[(int) $row['id']] = $row['title'];
  }

  return $choices;
}

function ge_get_fluent_form_id()
{
  $id = absint(ge_field('fluent_form_id', ''));
  if ($id) {
    return $id;
  }

  $choices = ge_get_fluent_form_choices();
  if ($choices) {
    return (int) key($choices);
  }

  return 0;
}

function ge_forms_is_ready()
{
  return ge_get_fluent_form_id() > 0 && shortcode_exists('fluentform');
}

function ge_default_fluent_field_map()
{
  return array(
    'name' => 'names[first_name]',
    'email' => 'email',
    'phone' => 'phone',
    'message' => 'message',
    'inquiry' => '',
  );
}

function ge_walk_fluent_form_fields($fields, &$map)
{
  if (!is_array($fields)) {
    return;
  }

  foreach ($fields as $field) {
    if (!is_array($field)) {
      continue;
    }

    $element = isset($field['element']) ? $field['element'] : '';

    if ($element === 'container' && !empty($field['columns'])) {
      foreach ($field['columns'] as $column) {
        if (!empty($column['fields'])) {
          ge_walk_fluent_form_fields($column['fields'], $map);
        }
      }
      continue;
    }

    if ($element === 'input_name') {
      if (empty($map['name']) && !empty($field['fields']) && is_array($field['fields'])) {
        foreach ($field['fields'] as $sub_key => $sub_field) {
          $visible = !isset($sub_field['settings']['visible']) || !empty($sub_field['settings']['visible']);
          if ($visible) {
            $map['name'] = 'names[' . $sub_key . ']';
            break;
          }
        }
      }
      continue;
    }

    $name = isset($field['attributes']['name']) ? $field['attributes']['name'] : '';
    $label = strtolower((string) (isset($field['settings']['admin_field_label']) ? $field['settings']['admin_field_label'] : (isset($field['settings']['label']) ? $field['settings']['label'] : '')));
    $type = isset($field['attributes']['type']) ? $field['attributes']['type'] : '';

    if ($element === 'input_email' || $type === 'email') {
      if (empty($map['email']) && $name) {
        $map['email'] = $name;
      }
      continue;
    }

    if ($element === 'textarea') {
      if (empty($map['message']) && $name) {
        $map['message'] = $name;
      }
      continue;
    }

    if ($element === 'select' || $element === 'input_select') {
      if (empty($map['inquiry']) && $name) {
        $map['inquiry'] = $name;
      }
      continue;
    }

    if (in_array($element, array('phone', 'input_phone'), true) || strpos($label, 'phone') !== false || strpos($name, 'phone') !== false) {
      if (empty($map['phone']) && $name) {
        $map['phone'] = $name;
      }
      continue;
    }

    if ($element === 'input_number' && (strpos($label, 'phone') !== false || strpos($name, 'phone') !== false)) {
      if (empty($map['phone']) && $name) {
        $map['phone'] = $name;
      }
      continue;
    }

    if ($element === 'input_text') {
      if (empty($map['message']) && strpos($label, 'message') !== false && $name) {
        $map['message'] = $name;
        continue;
      }
      if (empty($map['name']) && (strpos($label, 'name') !== false || $name === 'name') && $name) {
        $map['name'] = $name;
        continue;
      }
      if (empty($map['phone']) && strpos($label, 'phone') !== false && $name) {
        $map['phone'] = $name;
      }
    }
  }
}

function ge_get_fluent_field_map($form_id = 0)
{
  $form_id = $form_id ? absint($form_id) : ge_get_fluent_form_id();
  $defaults = ge_default_fluent_field_map();

  if (!$form_id || !ge_fluentforms_active()) {
    return $defaults;
  }

  $cache_key = 'ge_ff_map_' . $form_id;
  $cached = get_transient($cache_key);
  if (is_array($cached)) {
    return array_merge($defaults, array_filter($cached));
  }

  global $wpdb;
  $table = $wpdb->prefix . 'fluentform_forms';
  $raw = $wpdb->get_var($wpdb->prepare("SELECT form_fields FROM {$table} WHERE id = %d", $form_id));
  if (!$raw) {
    return $defaults;
  }

  $decoded = json_decode($raw, true);
  $fields = array();
  if (is_array($decoded)) {
    if (!empty($decoded['fields'])) {
      $fields = $decoded['fields'];
    } elseif (!empty($decoded['form']['fields'])) {
      $fields = $decoded['form']['fields'];
    }
  }

  $map = array();
  ge_walk_fluent_form_fields($fields, $map);
  set_transient($cache_key, $map, DAY_IN_SECONDS);

  return array_merge($defaults, array_filter($map));
}

function ge_contact_form_has_inquiry()
{
  $map = ge_get_fluent_field_map();
  return !empty($map['inquiry']);
}

function ge_render_form_placeholder($context = 'home')
{
  $phone = ge_get_phone();
  $email = ge_get_email();
  ?>
  <div class="ge-form-placeholder<?php echo $context === 'contact' ? ' ge-form-placeholder--contact' : ''; ?>">
    <?php if (current_user_can('manage_options')) : ?>
      <div class="ge-form-placeholder__admin">
        <p><strong>Form not connected yet.</strong></p>
        <ol>
          <li>Install <strong>Fluent Forms</strong> (Plugins → Add New).</li>
          <li>Create a contact form with Name, Email, Phone, Message fields.</li>
          <li>Set email notifications to <code><?php echo esc_html($email); ?></code>.</li>
          <li>Go to <a href="<?php echo esc_url(admin_url('options-general.php?page=ge-site-settings')); ?>">Settings → Gautam Site</a> and select the form.</li>
        </ol>
      </div>
    <?php endif; ?>

    <p class="ge-form-placeholder__lead">Reach us directly while the online form is being set up:</p>
    <p class="ge-form-placeholder__links">
      <a href="<?php echo esc_url('tel:' . preg_replace('/\s+/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
      <span aria-hidden="true">·</span>
      <a href="<?php echo esc_url('mailto:' . $email); ?>"><?php echo esc_html($email); ?></a>
    </p>
  </div>
  <?php
}

function ge_render_site_form($context = 'home')
{
  if ($context === 'contact') {
    ?>
    <h2 class="ge-cp-form__title">Leave a message</h2>
    <p class="ge-cp-form__blurb">
      <?php echo esc_html(ge_field('contact_page_form_blurb', ge_default_site_options()['contact_page_form_blurb'])); ?>
    </p>
    <?php
  }

  if (!ge_forms_is_ready()) {
    ge_render_form_placeholder($context);
    return;
  }

  if ($context === 'contact') {
    get_template_part('template-parts/form-contact-page');
    return;
  }

  get_template_part('template-parts/form-contact-home');
}

function ge_render_contact_form()
{
  ge_render_site_form('home');
}

function ge_render_contact_page_form()
{
  ge_render_site_form('contact');
}

function ge_enqueue_forms_bridge()
{
  if (!ge_forms_is_ready()) {
    return;
  }

  if (!is_front_page() && !is_page('contact')) {
    return;
  }

  $form_id = ge_get_fluent_form_id();

  wp_enqueue_script(
    'ge-forms-bridge',
    get_template_directory_uri() . '/assets/js/forms-bridge.js',
    array(),
    GE_THEME_VERSION,
    true
  );

  wp_localize_script('ge-forms-bridge', 'geFormBridge', array(
    'formId' => $form_id,
    'ajaxUrl' => admin_url('admin-ajax.php'),
    'nonceKey' => '_fluentform_' . $form_id . '_fluentformnonce',
    'nonce' => wp_create_nonce('fluentform-submit-form'),
    'postId' => get_queried_object_id(),
    'fieldMap' => ge_get_fluent_field_map($form_id),
  ));
}
add_action('wp_enqueue_scripts', 'ge_enqueue_forms_bridge', 20);

function ge_flush_fluent_field_map_cache($form_id = 0)
{
  if ($form_id) {
    delete_transient('ge_ff_map_' . absint($form_id));
    return;
  }

  $choices = ge_get_fluent_form_choices();
  foreach (array_keys($choices) as $id) {
    delete_transient('ge_ff_map_' . (int) $id);
  }
}
add_action('fluentform/form_imported', 'ge_flush_fluent_field_map_cache');
add_action('fluentform/form_updated', 'ge_flush_fluent_field_map_cache');

function ge_admin_forms_setup_notice()
{
  if (!current_user_can('manage_options') || ge_forms_is_ready()) {
    return;
  }

  $screen = function_exists('get_current_screen') ? get_current_screen() : null;
  if (!$screen || !in_array($screen->base, array('dashboard', 'themes', 'settings_page_ge-site-settings', 'plugins'), true)) {
    return;
  }

  $settings_url = admin_url('options-general.php?page=ge-site-settings');
  if (!ge_fluentforms_active()) {
    $message = 'Gautam Enterprises: Install the free <strong>Fluent Forms</strong> plugin, create a contact form, then connect it under <a href="' . esc_url($settings_url) . '">Settings → Gautam Site</a>.';
  } else {
    $message = 'Gautam Enterprises: Select your Fluent Form under <a href="' . esc_url($settings_url) . '">Settings → Gautam Site → Fluent Form</a> to enable submissions on the homepage and contact page.';
  }

  echo '<div class="notice notice-warning"><p>' . wp_kses_post($message) . '</p></div>';
}
add_action('admin_notices', 'ge_admin_forms_setup_notice');
