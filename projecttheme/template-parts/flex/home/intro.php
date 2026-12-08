<?php
$kicker = get_sub_field('intro_kicker');
$title  = get_sub_field('intro_title');
$text   = get_sub_field('intro_text');
?>
<?php if ($kicker || $title || $text) : ?>
  <section class="home-intro">
    <?php if ($kicker) : ?>
      <p class="home-intro__kicker"><?php echo esc_html($kicker); ?></p>
    <?php endif; ?>

    <?php if ($title) : ?>
      <h2 class="home-intro__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($text) : ?>
      <div class="home-intro__text"><?php echo wp_kses_post($text); ?></div>
    <?php endif; ?>
  </section>
<?php endif; ?>
