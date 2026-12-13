<?php
$kicker = trim((string) get_sub_field('kicker'));
$text   = trim((string) get_sub_field('text'));

if ($text === '') {
  return;
}
?>
<blockquote class="quote__content">
  <?php if ($kicker !== '') : ?>
    <p class="quote__kicker"><?php echo esc_html($kicker); ?></p>
  <?php endif; ?>

  <p class="quote__text">
    <span class="quote__mark" aria-hidden="true">&raquo;</span><?php echo nl2br(esc_html($text)); ?><span class="quote__mark" aria-hidden="true">&laquo;</span>
  </p>
</blockquote>
