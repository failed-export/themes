<?php
/**
 * Reservieren Platz
 * Felder: kicker, title, text, image, cta
 */

$kicker   = trim((string) get_sub_field('kicker'));
$title    = trim((string) get_sub_field('title'));
$body     = get_sub_field('text');
$img_id   = get_sub_field('image');
$cta      = get_sub_field('cta');
$cta_url  = is_array($cta) && is_string($cta['url'] ?? null) ? trim($cta['url']) : '';
$cta_title = is_array($cta) && is_string($cta['title'] ?? null) ? trim($cta['title']) : '';
$cta_target = is_array($cta) && is_string($cta['target'] ?? null) ? $cta['target'] : '_self';
$cta_rel  = $cta_target === '_blank' ? 'noopener noreferrer' : '';
$has_body = is_string($body) && trim(wp_strip_all_tags($body)) !== '';
$has_cta = $cta_url !== '' && $cta_title !== '';
$has_content = $kicker !== '' || $title !== '' || $has_body || $has_cta;
$classes = ['reservieren-platz'];

if (!$img_id) {
  $classes[] = 'reservieren-platz--no-image';
}
if (!$has_content) {
  $classes[] = 'reservieren-platz--no-content';
}
?>

<?php if ($img_id || $has_content) : ?>
<div class="<?php echo esc_attr(implode(' ', $classes)); ?>">
  <?php if ($img_id) : ?>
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

  <?php if ($has_content) : ?>
  <div class="reservieren-platz__content">
    <?php if ($kicker !== '') : ?>
      <p class="reservieren-platz__kicker"><?php echo esc_html($kicker); ?></p>
    <?php endif; ?>

    <?php if ($title !== '') : ?>
      <h2 class="reservieren-platz__title"><?php echo esc_html($title); ?></h2>
    <?php endif; ?>

    <?php if ($has_body) : ?>
      <div class="reservieren-platz__text rte"><?php echo wp_kses_post($body); ?></div>
    <?php endif; ?>

    <?php if ($has_cta) : ?>
      <a class="btn btn-secondary reservieren-platz__cta"
         href="<?php echo esc_url($cta_url); ?>"
         target="<?php echo esc_attr($cta_target); ?>"
         <?php if ($cta_rel !== '') : ?>rel="<?php echo esc_attr($cta_rel); ?>"<?php endif; ?>>
        <svg
          class="reservieren-platz__cta-icon"
          viewBox="0 0 24 24"
          fill="none"
          aria-hidden="true"
          focusable="false"
        >
          <path
            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6A19.79 19.79 0 0 1 2.12 4.2 2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.96.35 1.9.69 2.79a2 2 0 0 1-.45 2.11L8.08 9.89a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.89.34 1.83.57 2.79.69A2 2 0 0 1 22 16.92Z"
            stroke="currentColor"
            stroke-width="1.6"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
        <?php echo esc_html($cta_title); ?>
      </a>
    <?php endif; ?>
  </div>
  <?php endif; ?>
</div>
<?php endif; ?>
