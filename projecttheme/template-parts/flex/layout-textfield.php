<?php
$kicker = trim((string) get_sub_field('kicker'));
$title  = trim((string) get_sub_field('title'));
$text   = trim((string) get_sub_field('text'));

if ($kicker === '' && $title === '' && $text === '') {
  return;
}
?>
<div class="textfield">
  <?php if ($kicker !== '') : ?>
    <p class="textfield__kicker"><?php echo esc_html($kicker); ?></p>
  <?php endif; ?>

  <?php if ($title !== '') : ?>
    <h2 class="textfield__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>

  <?php if ($text !== '') : ?>
    <div class="textfield__text"><?php echo wpautop(esc_html($text)); ?></div>
  <?php endif; ?>
</div>
