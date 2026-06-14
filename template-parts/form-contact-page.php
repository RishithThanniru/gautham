<form class="ge-cp-form__form" data-ge-form="contact" data-contact-page-form novalidate>
  <div class="ge-cp-form__fields">
    <div class="ge-cp-form__field">
      <input name="name" type="text" placeholder="Your name*" autocomplete="name" required>
      <span class="ge-cp-form__error" data-cp-error="name" hidden></span>
    </div>
    <div class="ge-cp-form__field">
      <input name="email" type="email" placeholder="Your email*" autocomplete="email" required>
      <span class="ge-cp-form__error" data-cp-error="email" hidden></span>
    </div>
    <div class="ge-cp-form__field">
      <input name="phone" type="tel" placeholder="Phone number*" autocomplete="tel" required>
      <span class="ge-cp-form__error" data-cp-error="phone" hidden></span>
    </div>
    <?php if (ge_contact_form_has_inquiry()) : ?>
      <div class="ge-cp-form__field">
        <select name="inquiry" required>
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
    <?php endif; ?>
  </div>
  <div class="ge-cp-form__field ge-cp-form__field--full">
    <textarea name="message" rows="6" placeholder="Write your message…" maxlength="1000" required></textarea>
    <span class="ge-cp-form__error" data-cp-error="message" hidden></span>
  </div>
  <button type="submit" class="ge-cp-form__submit">
    <span data-cp-submit-label>Submit Now</span>
    <?php echo ge_lucide_icon('send'); ?>
  </button>
  <div class="ge-cp-form__success" data-contact-page-success hidden>
    <?php echo ge_lucide_icon('check-circle'); ?>
    <h3>Message sent!</h3>
    <p>Thanks for reaching out. Our team will get back to you within one business day.</p>
    <button type="button" class="ge-btn-brand" data-contact-page-reset>Send another</button>
  </div>
</form>
