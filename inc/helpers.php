<?php
/**
 * Theme helpers.
 */

if (!defined('ABSPATH')) {
  exit;
}

/**
 * Resolve a theme asset URI. Place files under assets/images or assets/videos.
 * Falls back to Lovable dev CDN URL from *.asset.json when binary is missing.
 */
function ge_asset_uri($path)
{
  $relative = ltrim($path, '/');
  if (ge_asset_exists($relative)) {
    return trailingslashit(get_template_directory_uri()) . $relative;
  }

  $json_relative = ge_asset_json_path($relative);
  if ($json_relative && ge_theme_file_exists($json_relative)) {
    $raw = file_get_contents(trailingslashit(get_template_directory()) . $json_relative);
    $data = json_decode($raw, true);
    if (!empty($data['url'])) {
      return ge_resolve_lovable_url($data['url']);
    }
  }

  return trailingslashit(get_template_directory_uri()) . $relative;
}

function ge_asset_json_path($path)
{
  $dir = dirname($path);
  $base = basename($path);
  $json_name = $base . '.asset.json';
  $json_path = ($dir && $dir !== '.') ? $dir . '/' . $json_name : $json_name;

  if (ge_theme_file_exists($json_path)) {
    return $json_path;
  }

  if (ge_theme_file_exists($path . '.asset.json')) {
    return $path . '.asset.json';
  }

  $images_json = 'assets/images/' . $json_name;
  if (ge_theme_file_exists($images_json)) {
    return $images_json;
  }

  return null;
}

function ge_resolve_lovable_url($url)
{
  if (strpos($url, 'http') === 0) {
    return $url;
  }

  $base = apply_filters('ge_lovable_dev_base', 'http://localhost:8080');
  return rtrim($base, '/') . $url;
}

/**
 * Check whether a theme asset file exists on disk.
 */
function ge_theme_file_exists($path)
{
  return file_exists(trailingslashit(get_template_directory()) . ltrim($path, '/'));
}

function ge_asset_exists($path)
{
  if (!ge_theme_file_exists($path)) {
    return false;
  }
  return !preg_match('/\.asset\.json$/i', $path);
}

/**
 * Output an image when the asset exists, otherwise a neutral placeholder block.
 */
function ge_image($path, $alt = '', $attrs = array())
{
  $defaults = array(
    'class' => '',
    'loading' => 'lazy',
    'width' => '',
    'height' => '',
  );
  $attrs = wp_parse_args($attrs, $defaults);
  $uri = ge_asset_uri($path);

  if (!ge_asset_exists($path)) {
    $class = trim('ge-img-placeholder ' . $attrs['class']);
    if (strpos($class, 'ge-hero-avatars__img') !== false) {
      $class .= ' ge-img-placeholder--avatar';
    }
    echo '<div class="' . esc_attr($class) . '" role="img" aria-label="' . esc_attr($alt) . '"></div>';
    return;
  }

  $html = '<img src="' . esc_url($uri) . '" alt="' . esc_attr($alt) . '"';
  if ($attrs['class']) {
    $html .= ' class="' . esc_attr($attrs['class']) . '"';
  }
  if ($attrs['loading']) {
    $html .= ' loading="' . esc_attr($attrs['loading']) . '"';
  }
  if ($attrs['width']) {
    $html .= ' width="' . esc_attr($attrs['width']) . '"';
  }
  if ($attrs['height']) {
    $html .= ' height="' . esc_attr($attrs['height']) . '"';
  }
  $html .= '>';
  echo $html;
}

/**
 * Inline SVG icon helper.
 */
function ge_icon($name, $class = 'ge-icon')
{
  $icons = array(
    'arrow-up-right' => '<path d="M7 17L17 7M17 7H9M17 7v8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>',
    'star' => '<path d="M12 2l2.9 6.26L22 9.27l-5 4.87L18.18 22 12 18.27 5.82 22 7 14.14l-5-4.87 6.1-.01L12 2z" fill="currentColor"/>',
    'chevron-down' => '<path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
    'mail' => '<path d="M4 6h16v12H4z" stroke="currentColor" stroke-width="2" fill="none"/><path d="M4 7l8 6 8-6" stroke="currentColor" stroke-width="2" fill="none"/>',
    'phone' => '<path d="M6.5 4h3l1.5 4-2 1.5a11 11 0 005 5L17 12.5 21 14v3a2 2 0 01-2 2A15 15 0 014 6.5 2 2 0 016.5 4z" stroke="currentColor" stroke-width="2" fill="none"/>',
    'map-pin' => '<path d="M12 21s7-4.5 7-11a7 7 0 10-14 0c0 6.5 7 11 7 11z" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="10" r="2.5" fill="currentColor"/>',
    'sparkles' => '<path d="M12 3l1.2 3.8L17 8l-3.8 1.2L12 13l-1.2-3.8L7 8l3.8-1.2L12 3zM5 14l.8 2.5L8 17l-2.2.7L5 20l-.8-2.3L2 17l2.2-.5L5 14z" fill="currentColor"/>',
    'check' => '<path d="M5 12l4 4 10-10" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
    'play' => '<path d="M9 7l8 5-8 5V7z" fill="currentColor"/>',
    'plus' => '<path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
    'minus' => '<path d="M5 12h14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
    'zap' => '<path d="M13 2L4 14h7l-1 8 10-14H13l-1-6z" fill="currentColor"/>',
    'help' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" fill="none"/><path d="M9.5 9a2.5 2.5 0 014.8 1c0 2-3 2-3 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/><circle cx="12" cy="17" r="1" fill="currentColor"/>',
    'shield' => '<path d="M12 3l8 3v6c0 5-3.5 8.5-8 9-4.5-.5-8-4-8-9V6l8-3z" stroke="currentColor" stroke-width="2" fill="none"/>',
    'headphones' => '<path d="M4 14v-2a8 8 0 0116 0v2" stroke="currentColor" stroke-width="2" fill="none"/><rect x="3" y="14" width="4" height="6" rx="2" fill="currentColor"/><rect x="17" y="14" width="4" height="6" rx="2" fill="currentColor"/>',
    'chevron-left' => '<path d="M15 18l-6-6 6-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
    'chevron-right' => '<path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
    'search' => '<circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2" fill="none"/><path d="M20 20l-3-3" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
    'check-circle' => '<circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" fill="none"/><path d="M8 12l3 3 5-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none"/>',
    'cable' => '<path d="M7 7a5 5 0 0010 0M7 17a5 5 0 0010 0" stroke="currentColor" stroke-width="2" fill="none"/>',
    'home' => '<path d="M4 11l8-7 8 7v9H4V11z" stroke="currentColor" stroke-width="2" fill="none"/>',
    'building' => '<rect x="5" y="3" width="14" height="18" rx="1" stroke="currentColor" stroke-width="2" fill="none"/><path d="M9 8h2M13 8h2M9 12h2M13 12h2M9 16h2M13 16h2" stroke="currentColor" stroke-width="2"/>',
    'hotel' => '<path d="M4 20V6l8-3 8 3v14" stroke="currentColor" stroke-width="2" fill="none"/><path d="M9 12h6M9 16h6" stroke="currentColor" stroke-width="2"/>',
    'factory' => '<path d="M3 20V10l5 3V10l5 3V6l8 4v10H3z" stroke="currentColor" stroke-width="2" fill="none"/>',
    'store' => '<path d="M4 10l2-6h12l2 6v10H4V10z" stroke="currentColor" stroke-width="2" fill="none"/><path d="M4 10h16" stroke="currentColor" stroke-width="2"/>',
    'graduation' => '<path d="M12 3L2 9l10 6 10-6-10-6zM6 12v4c0 2 3 4 6 4s6-2 6-4v-4" stroke="currentColor" stroke-width="2" fill="none"/>',
    'badge-check' => '<path d="M9 12l2 2 4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" fill="none"/>',
    'bar-chart' => '<path d="M6 20V10M12 20V4M18 20v-8" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
    'facebook' => '<path d="M14 8h3V4h-3c-2.8 0-5 2.2-5 5v2H6v4h3v8h4v-8h3l1-4h-4V9c0-.6.4-1 1-1z" fill="currentColor"/>',
    'instagram' => '<rect x="4" y="4" width="16" height="16" rx="5" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="2" fill="none"/><circle cx="17" cy="7" r="1" fill="currentColor"/>',
    'linkedin' => '<path d="M6 10v10M6 6v.01M10 20v-6c0-2 1.5-3.5 3.5-3.5S17 12 17 14v6M10 10h7" stroke="currentColor" stroke-width="2" stroke-linecap="round" fill="none"/>',
    'youtube' => '<rect x="3" y="7" width="18" height="10" rx="3" stroke="currentColor" stroke-width="2" fill="none"/><path d="M11 10l5 2-5 2v-4z" fill="currentColor"/>',
    'x' => '<path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>',
  );

  if (!isset($icons[$name])) {
    return '';
  }

  return '<svg class="' . esc_attr($class) . '" viewBox="0 0 24 24" aria-hidden="true">' . $icons[$name] . '</svg>';
}

/**
 * Lucide icon placeholder — replaced with SVG by lucide.createIcons() in main.js.
 */
function ge_lucide_icon($name, $class = '')
{
  $class = trim('ge-lucide ' . $class);
  return '<i data-lucide="' . esc_attr($name) . '" class="' . esc_attr($class) . '" aria-hidden="true"></i>';
}

/**
 * Pass brand / catalogue page data into template parts (arrays cannot use WP query vars).
 */
function ge_set_brand_template_data($data)
{
  if (!is_array($data)) {
    return;
  }

  $GLOBALS['ge_brand_template_data'] = $data;
}

function ge_get_brand_template_data()
{
  if (!empty($GLOBALS['ge_brand_template_data']) && is_array($GLOBALS['ge_brand_template_data'])) {
    return $GLOBALS['ge_brand_template_data'];
  }

  return null;
}

function ge_create_policy_pages()
{
  $pages = array(
    array(
      'post_name'  => 'privacy-policy',
      'post_title' => 'Privacy Policy',
      'post_content' => '<p><em>Last Updated: June 2026</em></p>
<p>Gautham Enterprises ("we", "our", "us") respects your privacy and is committed to protecting any personal information you share with us through this website.</p>
<h2>Information We Collect</h2>
<p>When you submit an enquiry, request a quotation, or contact us through our website, we may collect:</p>
<ul><li>Name</li><li>Phone number</li><li>Email address</li><li>Company name (if provided)</li><li>Project details or enquiry information</li></ul>
<p>We may also collect basic website analytics information such as browser type, device information, and pages visited.</p>
<h2>How We Use Your Information</h2>
<p>We use the information you provide to:</p>
<ul><li>Respond to enquiries and quotation requests</li><li>Provide product information and support</li><li>Improve our website and customer experience</li><li>Communicate regarding orders, deliveries, warranties, and services</li></ul>
<h2>Information Sharing</h2>
<p>We do not sell, rent, or trade your personal information to third parties.</p>
<p>Your information may be shared only when necessary with:</p>
<ul><li>Brand partners or suppliers involved in fulfilling your request</li><li>Service providers supporting website operations</li><li>Government authorities where required by law</li></ul>
<h2>Data Security</h2>
<p>We take reasonable measures to protect your information against unauthorized access, misuse, or disclosure.</p>
<h2>Third-Party Links</h2>
<p>Our website may contain links to third-party websites. We are not responsible for the privacy practices or content of those websites.</p>
<h2>Your Rights</h2>
<p>You may contact us at any time to:</p>
<ul><li>Request access to your information</li><li>Correct inaccurate information</li><li>Request deletion of your information where applicable</li></ul>
<h2>Contact Us</h2>
<p>Gautham Enterprises<br>5-149, Hyderabad - Ramagundam Rd, Hyder Basti, Hyderbasthi, Ranigunj, Secunderabad, Telangana 500003<br>Phone: +91 9493216954<br>Email: gautamentp55@gmail.com</p>
<p>By using this website, you agree to this Privacy Policy.</p>',
    ),
    array(
      'post_name'  => 'terms',
      'post_title' => 'Terms &amp; Conditions',
      'post_content' => '<p><em>Last Updated: June 2026</em></p>
<p>Welcome to Gautham Enterprises. By accessing and using this website, you agree to the following terms and conditions.</p>
<h2>Website Usage</h2>
<p>The content on this website is provided for general information purposes only. We reserve the right to modify, update, or remove content without prior notice.</p>
<h2>Product Information</h2>
<p>We strive to keep all product descriptions, specifications, images, and pricing accurate. However:</p>
<ul><li>Product availability may change without notice.</li><li>Images may be for illustrative purposes only.</li><li>Specifications may vary based on manufacturer updates.</li><li>Pricing is subject to change without prior notice.</li></ul>
<h2>Quotations</h2>
<p>Any quotation provided through the website, email, WhatsApp, or phone is subject to product availability and final confirmation.</p>
<h2>Intellectual Property</h2>
<p>All website content including text, graphics, logos, images, and design elements are the property of Gautham Enterprises or their respective owners and may not be copied or reproduced without permission.</p>
<h2>Third-Party Brands</h2>
<p>All trademarks, logos, and product names including Honeywell, Luker, Atomberg, Polycab, and Skava belong to their respective owners. Their appearance on this website does not imply ownership by Gautham Enterprises.</p>
<h2>Limitation of Liability</h2>
<p>Gautham Enterprises shall not be liable for any direct, indirect, incidental, or consequential damages arising from the use of this website or reliance on its content.</p>
<h2>Governing Law</h2>
<p>These terms shall be governed by and interpreted in accordance with the laws of India.</p>
<h2>Contact Information</h2>
<p>Gautham Enterprises<br>Phone: +91 9493216954<br>Email: gautamentp55@gmail.com</p>',
    ),
    array(
      'post_name'  => 'warranty',
      'post_title' => 'Warranty Policy',
      'post_content' => '<p><em>Last Updated: June 2026</em></p>
<p>At Gautham Enterprises, we supply genuine products sourced directly from brands and authorised distributors.</p>
<h2>Manufacturer Warranty</h2>
<p>All products sold by Gautham Enterprises are covered by the warranty terms provided by their respective manufacturers.</p>
<p>Warranty periods, coverage, and conditions vary by brand and product category.</p>
<h2>Warranty Support</h2>
<p>Our team will assist customers with:</p>
<ul><li>Warranty claim guidance</li><li>Product verification</li><li>Replacement coordination (subject to manufacturer approval)</li><li>Service center information</li></ul>
<h2>Warranty Exclusions</h2>
<p>Warranty may not apply in cases involving:</p>
<ul><li>Physical damage</li><li>Improper installation</li><li>Misuse or negligence</li><li>Unauthorized repairs or modifications</li><li>Damage caused by electrical faults, water ingress, fire, or natural disasters</li></ul>
<h2>Damaged or Incorrect Products</h2>
<p>If you receive a damaged, defective, or incorrect product, please contact us within 48 hours of delivery with supporting photographs and purchase details.</p>
<h2>Claim Process</h2>
<p>To initiate a warranty claim:</p>
<ol><li>Contact our support team.</li><li>Provide invoice or proof of purchase.</li><li>Share product details and issue description.</li><li>Follow the instructions provided by our team or the manufacturer.</li></ol>
<h2>Support Contact</h2>
<p>Gautham Enterprises<br>Phone: +91 9493216954<br>Email: gautamentp55@gmail.com</p>
<p>We are committed to helping customers obtain prompt support under applicable manufacturer warranty programs.</p>',
    ),
  );

  foreach ($pages as $page) {
    $existing = get_page_by_path($page['post_name']);
    if ($existing) {
      wp_update_post(array(
        'ID'           => $existing->ID,
        'post_content' => $page['post_content'],
        'post_title'   => $page['post_title'],
      ));
      continue;
    }

    wp_insert_post(array(
      'post_title'     => $page['post_title'],
      'post_name'      => $page['post_name'],
      'post_content'   => $page['post_content'],
      'post_status'    => 'publish',
      'post_type'      => 'page',
      'comment_status' => 'closed',
      'ping_status'    => 'closed',
    ));
  }
}
