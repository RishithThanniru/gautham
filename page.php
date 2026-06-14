<?php
/**
 * Default page template (About, Contact, etc.)
 */
get_header();
?>

<main id="primary" class="ge-page">
  <?php get_template_part('template-parts/navbar', null, array('transparent' => false)); ?>
  <div class="ge-container" style="padding-top: 8rem; padding-bottom: 4rem;">
    <?php
    while (have_posts()) :
      the_post();
      ?>
      <article <?php post_class(); ?>>
        <h1 class="ge-section-title ge-section-title--lg"><?php the_title(); ?></h1>
        <div class="ge-page-content" style="margin-top:2rem;line-height:1.7;color:var(--muted);">
          <?php the_content(); ?>
        </div>
      </article>
      <?php
    endwhile;
    ?>
  </div>
  <?php get_template_part('template-parts/site-footer'); ?>
</main>

<?php
get_footer();
