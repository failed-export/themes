<?php
$feature_cta = get_sub_field('cta');
$has_feature_cta = is_array($feature_cta)
  && !empty($feature_cta['url'])
  && trim((string) ($feature_cta['title'] ?? '')) !== '';
$has_feature = get_sub_field('image')
  || get_sub_field('kicker')
  || get_sub_field('title')
  || get_sub_field('text')
  || $has_feature_cta;
?>
<div class="home-page">
  <?php get_template_part('template-parts/flex/home/hero'); ?>
  <?php get_template_part('template-parts/flex/home/intro'); ?>

  <?php if ($has_feature) : ?>
    <section class="home-feature">
      <?php get_template_part('template-parts/flex/layout', 'reservieren-platz'); ?>
    </section>
  <?php endif; ?>

  <?php get_template_part('template-parts/flex/home/quote'); ?>
  <?php get_template_part('template-parts/flex/home/gallery'); ?>
</div>
