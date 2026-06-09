<?php
$defaults = ge_default_site_options();
?>

<section class="ge-cp-form ge-reveal">
  <div class="ge-container">
    <div class="ge-cp-form__grid">
      <div class="ge-cp-form__main" data-contact-page-wrap>
        <?php ge_render_contact_page_form(); ?>
      </div>

      <div class="ge-cp-form__map">
        <iframe
          title="Gautham Enterprises location"
          src="https://www.openstreetmap.org/export/embed.html?bbox=78.430%2C17.405%2C78.460%2C17.430&amp;layer=mapnik&amp;marker=17.4175%2C78.4450"
          loading="lazy"
          referrerpolicy="no-referrer-when-downgrade"
        ></iframe>
      </div>
    </div>
  </div>
</section>
