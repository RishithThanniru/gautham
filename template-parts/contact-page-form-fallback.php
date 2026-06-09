<?php
$defaults = ge_default_site_options();
?>

<form class="ge-cp-form__form" data-contact-page-form novalidate>
  <h2 class="ge-cp-form__title">Leave a message</h2>
  <p class="ge-cp-form__blurb">
    <?php echo esc_html(ge_field('contact_page_form_blurb', $defaults['contact_page_form_blurb'])); ?>
  </p>

  <div class="ge-cp-form__fields">
    <div class="ge-cp-form__field">
      <input id="ge-cp-name" name="name" type="text" placeholder="Your name*" autocomplete="name" required>
      <span class="ge-cp-form__error" data-cp-error="name" hidden></span>
    </div>
    <div class="ge-cp-form__field">
      <input id="ge-cp-email" name="email" type="email" placeholder="Your email*" autocomplete="email" required>
      <span class="ge-cp-form__error" data-cp-error="email" hidden></span>
    </div>
    <div class="ge-cp-form__field">
      <input id="ge-cp-phone" name="phone" type="tel" placeholder="Phone number*" autocomplete="tel" required>
      <span class="ge-cp-form__error" data-cp-error="phone" hidden></span>
    </div>
    <div class="ge-cp-form__field">
      <select id="ge-cp-inquiry" name="inquiry" required>
        <option value="">Inquiry about…</option>
        <option value="switches">Switches &amp; Plates</option>
        <option value="fans">Fans</option>
        <option value="lighting">Lighting</option>
        <option value="wires">Wires &amp; Cables</option>
        <option value="project">Bulk / Project Supply</option>
        <option value="other">Other</option>
      </select>
      <span class="ge-cp-form__error" data-cp-error="inquiry" hidden></span>
    </div>
  </div>

  <div class="ge-cp-form__field ge-cp-form__field--full">
    <textarea id="ge-cp-message" name="message" rows="6" placeholder="Write your message…" maxlength="1000" required></textarea>
    <span class="ge-cp-form__error" data-cp-error="message" hidden></span>
  </div>

  <button type="submit" class="ge-cp-form__submit">
    <span data-cp-submit-label>Submit Now</span>
    <?php echo ge_lucide_icon('send'); ?>
  </button>
</form>

<div class="ge-cp-form__success" data-contact-page-success hidden>
  <?php echo ge_lucide_icon('circle-check'); ?>
  <h3>Message sent!</h3>
  <p>Thanks for reaching out. Our team will get back to you within one business day.</p>
  <button type="button" class="ge-btn-brand" data-contact-page-reset>Send another</button>
</div>
