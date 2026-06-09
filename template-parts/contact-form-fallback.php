<form class="ge-contact__form" data-contact-form novalidate>
  <h3 class="ge-contact__form-title">Get in Touch</h3>
  <div class="ge-contact__fields">
    <div class="ge-contact__field">
      <label for="ge-name">Name</label>
      <input id="ge-name" name="name" type="text" placeholder="Your Name" autocomplete="name" required>
      <span class="ge-contact__error" data-error="name" hidden></span>
    </div>
    <div class="ge-contact__field">
      <label for="ge-email">Email</label>
      <input id="ge-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
      <span class="ge-contact__error" data-error="email" hidden></span>
    </div>
    <div class="ge-contact__field">
      <label for="ge-phone">Phone</label>
      <input id="ge-phone" name="phone" type="tel" placeholder="<?php echo esc_attr(ge_get_phone()); ?>" autocomplete="tel" required>
      <span class="ge-contact__error" data-error="phone" hidden></span>
    </div>
  </div>
  <div class="ge-contact__row" style="margin-top:1.5rem;">
    <div class="ge-contact__field">
      <label for="ge-message">Message</label>
      <input id="ge-message" name="message" type="text" placeholder="Tell us a bit about what you need…" maxlength="1000" required>
      <span class="ge-contact__error" data-error="message" hidden></span>
    </div>
    <button type="submit" class="ge-contact__submit">
      <span data-submit-label>Get a Quote</span>
      <?php echo ge_icon('search'); ?>
    </button>
  </div>
</form>

<div class="ge-contact__success" data-contact-success hidden>
  <?php echo ge_icon('check-circle'); ?>
  <h3 style="margin:0;font-size:1.5rem;font-weight:700;">Message sent!</h3>
  <p style="margin:.5rem 0 0;color:rgba(255,255,255,.7);">We'll get back to you shortly.</p>
  <button type="button" class="ge-btn-brand" style="margin-top:1.5rem;" data-contact-reset>Send another</button>
</div>
