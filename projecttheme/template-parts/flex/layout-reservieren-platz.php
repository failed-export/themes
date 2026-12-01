<?php
/**
 * Reservieren Platz
 * Felder: kicker, title, text, image, cta
 */

$kicker  = get_sub_field('kicker');
$title   = get_sub_field('title');
$body    = get_sub_field('text');
$img_id  = get_sub_field('image');
$cta     = get_sub_field('cta');
$cta_url = is_array($cta) ? ($cta['url'] ?? '') : '';
$cta_title = is_array($cta) ? ($cta['title'] ?? '') : '';
$cta_target = is_array($cta) ? ($cta['target'] ?? '_self') : '_self';
$cta_rel = $cta_target === '_blank' ? 'noopener noreferrer' : '';
?>

<div class="reservieren-platz">
  <?php if ($img_id): ?>
    <div class="reservieren-platz__media">
      <?php
      echo wp_get_attachment_image($img_id, 'large', false, [
        'class'    => 'reservieren-platz__image',
        'loading'  => 'lazy',
        'decoding' => 'async',
      ]);
      ?>
    </div>
  <?php endif; ?>

  <div class="reservieren-platz__content">
    <?php if ($kicker): ?>
      <p class="reservieren-platz__kicker"><?php echo esc_html($kicker); ?></p>
    <?php endif; ?>

    <?php if ($title): ?>
      <h2 class="reservieren-platz__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($body): ?>
      <div class="reservieren-platz__text rte"><?php echo wp_kses_post($body); ?></div>
    <?php endif; ?>

    <?php if ($cta_url): ?>
      <a class="btn btn-primary reservieren-platz__cta"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         rel="<?php echo esc_attr($cta_rel); ?>">
        <?php echo esc_html($cta_title ?: __('Platz reservieren', 'projecttheme')); ?>
      </a>
    <?php endif; ?>
  </div>
</div>
