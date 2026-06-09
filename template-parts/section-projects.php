<?php $projects = ge_get_projects(); ?>
<section class="ge-projects ge-section-light ge-reveal" id="projects" data-marker="projects">
  <div class="ge-container">
    <div class="ge-projects__top">
      <div class="ge-projects__spotlight-wrap">
        <div class="ge-projects__halo" aria-hidden="true"></div>
        <?php ge_image('assets/images/projects-spotlight.png', '', array('class' => 'ge-projects__spotlight', 'loading' => 'lazy')); ?>
      </div>
      <div>
        <span class="ge-kicker ge-kicker--dark" style="letter-spacing:.28em;"><?php echo ge_icon('zap'); ?> Our Recent Projects</span>
        <h2 class="ge-section-title ge-section-title--hero" style="margin-top:1.25rem;text-transform:uppercase;line-height:.95;">
          Powerful. Reliable. Enduring.
        </h2>
        <p style="margin-top:1.5rem;max-width:28rem;line-height:1.6;color:rgba(26,31,46,.7);font-size:.9375rem;">
          From luxury villas to industrial blocks — a glimpse at the homes, hotels and workplaces wired by Gautham Enterprises.
        </p>
      </div>
    </div>

    <div class="ge-projects__header">
      <span style="font-size:.6875rem;font-weight:700;letter-spacing:.32em;text-transform:uppercase;color:rgba(26,31,46,.6);">Featured Work</span>
      <div class="ge-projects__nav">
        <button type="button" aria-label="Previous projects" data-projects-prev><?php echo ge_icon('chevron-left'); ?></button>
        <button type="button" aria-label="Next projects" data-projects-next><?php echo ge_icon('chevron-right'); ?></button>
      </div>
    </div>

    <div class="ge-projects__track" data-projects-track>
      <?php foreach ($projects as $project) : ?>
        <article class="ge-projects__card">
          <div class="ge-projects__card-top">
            <div>
              <p class="ge-projects__tag"><?php echo esc_html($project['tag']); ?></p>
              <h3><?php echo esc_html($project['title']); ?></h3>
              <p class="ge-projects__loc"><?php echo ge_icon('map-pin'); ?> <?php echo esc_html($project['location']); ?></p>
            </div>
            <a href="#contact" class="ge-projects__card-link" aria-label="<?php echo esc_attr('View ' . $project['title']); ?>">
              <?php echo ge_icon('arrow-up-right'); ?>
            </a>
          </div>
          <div class="ge-projects__card-img">
            <?php ge_image($project['image'], $project['title'], array('loading' => 'lazy')); ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
