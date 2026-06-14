<form class="ge-contact__form" data-ge-form="home" data-contact-form novalidate>
  <h3 class="ge-contact__form-title">Get in Touch</h3>
  <div class="ge-contact__fields">
    <div class="ge-contact__field">
      <label for="ge-home-name">Name</label>
      <input id="ge-home-name" name="name" type="text" placeholder="Your Name" autocomplete="name" required>
      <span class="ge-contact__error" data-error="name" hidden></span>
    </div>
    <div class="ge-contact__field">
      <label for="ge-home-email">Email</label>
      <input id="ge-home-email" name="email" type="email" placeholder="you@example.com" autocomplete="email" required>
      <span class="ge-contact__error" data-error="email" hidden></span>
    </div>
    <div class="ge-contact__field">
      <label for="ge-home-phone">Phone</label>
      <input id="ge-home-phone" name="phone" type="tel" placeholder="<?php echo esc_attr(ge_get_phone()); ?>" autocomplete="tel" required>
      <span class="ge-contact__error" data-error="phone" hidden></span>
    </div>
  </div>
  <div class="ge-contact__row">
    <div class="ge-contact__field">
      <label for="ge-home-message">Message</label>
      <input id="ge-home-message" name="message" type="text" placeholder="Tell us a bit about what you need…" maxlength="1000" required>
      <span class="ge-contact__error" data-error="message" hidden></span>
    </div>
    <button type="submit" class="ge-contact__submit">
      <span data-submit-label>Get a Quote</span>
      <?php echo ge_lucide_icon('arrow-up-right'); ?>
    </button>
  </div>
  <div class="ge-contact__success" data-contact-success hidden>
    <?php echo ge_lucide_icon('check-circle', 'ge-icon'); ?>
    <h3>Message sent!</h3>
    <p>We'll get back to you shortly.</p>
    <button type="button" class="ge-btn-brand" data-contact-reset>Send another</button>
  </div>
</form>
