<?php
$clients = ge_get_client_marquee_items();
$loop = array_merge($clients, $clients, $clients);
?>

<section class="ge-marquee ge-reveal" aria-label="Our clients">
  <div class="ge-marquee__label">Some of Our Esteemed Clients</div>

  <div class="ge-marquee__wrap">
    <div class="ge-marquee__track">
      <?php foreach ($loop as $client) : ?>
        <span class="ge-marquee__item"><?php echo esc_html($client); ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
