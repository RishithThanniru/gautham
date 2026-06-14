<?php
/**
 * Settings → Gautam Site (works without ACF).
 */

if (!defined('ABSPATH')) {
  exit;
}

function ge_register_settings_page()
{
  add_options_page(
    __('Gautam Site Content', 'gautam-enterprises'),
    __('Gautam Site', 'gautam-enterprises'),
    'manage_options',
    'ge-site-settings',
    'ge_render_settings_page'
  );
}
add_action('admin_menu', 'ge_register_settings_page');

function ge_register_settings()
{
  register_setting('ge_site_settings', 'ge_site_options', array(
    'type' => 'array',
    'sanitize_callback' => 'ge_sanitize_site_options',
    'default' => ge_default_site_options(),
  ));
}
add_action('admin_init', 'ge_register_settings');

function ge_sanitize_site_options($input)
{
  $defaults = ge_default_site_options();
  $clean = array();

  foreach ($defaults as $key => $default) {
    if (!isset($input[$key])) {
      continue;
    }
    if ($key === 'fluent_form_id') {
      $clean[$key] = absint($input[$key]);
      ge_flush_fluent_field_map_cache();
      continue;
    }
    if (strpos($key, '_a') !== false || in_array($key, array('about_body', 'address', 'contact_intro'), true)) {
      $clean[$key] = sanitize_textarea_field($input[$key]);
      continue;
    }
    if ($key === 'email') {
      $clean[$key] = sanitize_email($input[$key]);
      continue;
    }
    $clean[$key] = sanitize_text_field($input[$key]);
  }

  return array_merge($defaults, $clean);
}

function ge_render_settings_page()
{
  if (!current_user_can('manage_options')) {
    return;
  }

  $options = ge_site_options();
  ?>
  <div class="wrap">
    <h1><?php esc_html_e('Gautam Site Content', 'gautam-enterprises'); ?></h1>
    <p><?php esc_html_e('Edit homepage contact details, about copy, and FAQs. Install ACF Free to also edit these on your static homepage page.', 'gautam-enterprises'); ?></p>

    <?php if (!ge_rank_math_active()) : ?>
      <div class="notice notice-info"><p><?php esc_html_e('Install Rank Math SEO (free) for meta titles, sitemaps, and schema.', 'gautam-enterprises'); ?></p></div>
    <?php endif; ?>
    <?php if (!ge_fluentforms_active()) : ?>
      <div class="notice notice-info"><p><?php esc_html_e('Install Fluent Forms (free), create a contact form, then enter its ID below.', 'gautam-enterprises'); ?></p></div>
    <?php endif; ?>

    <form method="post" action="options.php">
      <?php settings_fields('ge_site_settings'); ?>

      <h2><?php esc_html_e('Contact & Footer', 'gautam-enterprises'); ?></h2>
      <table class="form-table" role="presentation">
        <tr>
          <th scope="row"><label for="ge_phone"><?php esc_html_e('Phone', 'gautam-enterprises'); ?></label></th>
          <td><input name="ge_site_options[phone]" id="ge_phone" type="text" class="regular-text" value="<?php echo esc_attr($options['phone']); ?>"></td>
        </tr>
        <tr>
          <th scope="row"><label for="ge_email"><?php esc_html_e('Email', 'gautam-enterprises'); ?></label></th>
          <td><input name="ge_site_options[email]" id="ge_email" type="email" class="regular-text" value="<?php echo esc_attr($options['email']); ?>"></td>
        </tr>
        <tr>
          <th scope="row"><label for="ge_address"><?php esc_html_e('Address', 'gautam-enterprises'); ?></label></th>
          <td><textarea name="ge_site_options[address]" id="ge_address" class="large-text" rows="3"><?php echo esc_textarea($options['address']); ?></textarea></td>
        </tr>
        <tr>
          <th scope="row"><label for="ge_fluent_form_id"><?php esc_html_e('Contact Form (Fluent Forms)', 'gautam-enterprises'); ?></label></th>
          <td>
            <?php
            $choices = ge_get_fluent_form_choices();
            if ($choices) :
              ?>
              <select name="ge_site_options[fluent_form_id]" id="ge_fluent_form_id">
                <option value="0"><?php esc_html_e('— Select a form —', 'gautam-enterprises'); ?></option>
                <?php foreach ($choices as $id => $title) : ?>
                  <option value="<?php echo esc_attr($id); ?>"<?php selected((int) $options['fluent_form_id'], (int) $id); ?>>
                    <?php echo esc_html($title . ' (ID ' . $id . ')'); ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <p class="description">
                <?php esc_html_e('Used on the homepage contact section and the Contact page. Create or edit forms under Fluent Forms → All Forms.', 'gautam-enterprises'); ?>
                <a href="<?php echo esc_url(admin_url('admin.php?page=fluent_forms')); ?>"><?php esc_html_e('Open Fluent Forms', 'gautam-enterprises'); ?></a>
              </p>
            <?php else : ?>
              <input name="ge_site_options[fluent_form_id]" id="ge_fluent_form_id" type="number" min="0" class="small-text" value="<?php echo esc_attr($options['fluent_form_id']); ?>">
              <p class="description">
                <?php esc_html_e('Install Fluent Forms, create a contact form, then refresh this page to pick it from a dropdown.', 'gautam-enterprises'); ?>
              </p>
            <?php endif; ?>
          </td>
        </tr>
      </table>

      <h2><?php esc_html_e('About Section', 'gautam-enterprises'); ?></h2>
      <table class="form-table" role="presentation">
        <tr>
          <th scope="row"><label for="ge_about_title"><?php esc_html_e('Heading', 'gautam-enterprises'); ?></label></th>
          <td><input name="ge_site_options[about_title]" id="ge_about_title" type="text" class="large-text" value="<?php echo esc_attr($options['about_title']); ?>"></td>
        </tr>
        <tr>
          <th scope="row"><label for="ge_about_body"><?php esc_html_e('Body', 'gautam-enterprises'); ?></label></th>
          <td><textarea name="ge_site_options[about_body]" id="ge_about_body" class="large-text" rows="5"><?php echo esc_textarea($options['about_body']); ?></textarea></td>
        </tr>
        <tr>
          <th scope="row"><label for="ge_contact_intro"><?php esc_html_e('Contact intro', 'gautam-enterprises'); ?></label></th>
          <td><textarea name="ge_site_options[contact_intro]" id="ge_contact_intro" class="large-text" rows="3"><?php echo esc_textarea($options['contact_intro']); ?></textarea></td>
        </tr>
      </table>

      <h2><?php esc_html_e('FAQ (6 items)', 'gautam-enterprises'); ?></h2>
      <?php for ($i = 1; $i <= 6; $i++) : ?>
        <h3><?php printf(esc_html__('FAQ #%d', 'gautam-enterprises'), $i); ?></h3>
        <table class="form-table" role="presentation">
          <tr>
            <th scope="row"><label for="ge_faq_<?php echo $i; ?>_q"><?php esc_html_e('Question', 'gautam-enterprises'); ?></label></th>
            <td><input name="ge_site_options[faq_<?php echo $i; ?>_q]" id="ge_faq_<?php echo $i; ?>_q" type="text" class="large-text" value="<?php echo esc_attr($options['faq_' . $i . '_q']); ?>"></td>
          </tr>
          <tr>
            <th scope="row"><label for="ge_faq_<?php echo $i; ?>_a"><?php esc_html_e('Answer', 'gautam-enterprises'); ?></label></th>
            <td><textarea name="ge_site_options[faq_<?php echo $i; ?>_a]" id="ge_faq_<?php echo $i; ?>_a" class="large-text" rows="3"><?php echo esc_textarea($options['faq_' . $i . '_a']); ?></textarea></td>
          </tr>
        </table>
      <?php endfor; ?>

      <?php submit_button(); ?>
    </form>
  </div>
  <?php
}

function ge_admin_setup_notice()
{
  if (!current_user_can('manage_options')) {
    return;
  }
  $screen = function_exists('get_current_screen') ? get_current_screen() : null;
  if ($screen && $screen->id === 'themes') {
    $missing = array();
    if (!ge_rank_math_active()) {
      $missing[] = 'Rank Math SEO';
    }
    if (!ge_fluentforms_active()) {
      $missing[] = 'Fluent Forms';
    }
    if (!ge_acf_active()) {
      $missing[] = 'Advanced Custom Fields';
    }
    if ($missing) {
      echo '<div class="notice notice-warning"><p><strong>Gautam Enterprises:</strong> Install free plugins: ' . esc_html(implode(', ', $missing)) . '. Then open <a href="' . esc_url(admin_url('options-general.php?page=ge-site-settings')) . '">Settings → Gautam Site</a> and assign a menu under Appearance → Menus.</p></div>';
    }
  }
}
add_action('admin_notices', 'ge_admin_setup_notice');
