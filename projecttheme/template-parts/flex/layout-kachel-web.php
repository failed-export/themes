<?php
$has_tiles = function_exists('have_rows') && have_rows('tiles');
?>
<?php if ($has_tiles) : ?>
  <div class="kachel-web">
    <?php while (have_rows('tiles')) : the_row(); ?>
      <?php get_template_part('template-parts/flex/layout', 'image-link-card'); ?>
    <?php endwhile; ?>
  </div>
<?php endif; ?>
