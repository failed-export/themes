<?php
$background_image = get_sub_field('background_image');
?>
<div class="header-home header-subpage">
  <?php if ($background_image) : ?>
    <?php
    echo wp_get_attachment_image(
      $background_image,
      'full',
      false,
      array(
        'class'         => 'header-home__image',
        'alt'           => '',
        'aria-hidden'   => 'true',
        'loading'       => 'eager',
        'fetchpriority' => 'high',
        'decoding'      => 'async',
      )
    );
    ?>
  <?php else : ?>
    <img
      class="header-home__image"
      src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/header-subpage-hero.jpg'); ?>"
      alt=""
      aria-hidden="true"
      loading="eager"
      fetchpriority="high"
      decoding="async"
    >
  <?php endif; ?>

  <?php get_template_part('template-parts/components/header-home'); ?>
</div>
