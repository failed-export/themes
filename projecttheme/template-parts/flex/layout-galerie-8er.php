<?php
$quote_1_kicker    = trim((string) get_sub_field('quote_1_kicker'));
$quote_1           = trim((string) get_sub_field('quote_1'));
$quote_1_portrait  = (int) get_sub_field('quote_1_portrait');
$quote_2           = trim((string) get_sub_field('quote_2'));
$tiles             = [];

for ($index = 1; $index <= 8; $index++) {
  $image_id = (int) get_sub_field('image_' . $index);
  if ($image_id <= 0) {
    error_log(sprintf('8er Galerie: missing image for tile %d.', $index));
    continue;
  }

  $display_type = (string) (get_sub_field('image_' . $index . '_display') ?: 'image_only');
  if (!in_array($display_type, ['image_only', 'image_text', 'image_text_link'], true)) {
    error_log(sprintf('8er Galerie: invalid display option for image %d.', $index));
    continue;
  }

  $text = trim((string) get_sub_field('image_' . $index . '_text'));
  $link = get_sub_field('image_' . $index . '_link');
  $link = is_array($link) ? $link : [];

  if ($display_type !== 'image_only' && $text === '') {
    error_log(sprintf('8er Galerie: missing text for image %d.', $index));
    continue;
  }

  if ($display_type === 'image_text_link' && trim((string) ($link['url'] ?? '')) === '') {
    error_log(sprintf('8er Galerie: missing link URL for image %d.', $index));
    continue;
  }

  $tiles[$index] = [
    'image'        => $image_id,
    'display_type' => $display_type,
    'text'         => $text,
    'link'          => $link,
  ];
}

if (empty($tiles)) {
  return;
}

?>
<div class="galerie galerie-8er">
  <div class="galerie__grid">
    <?php foreach ($tiles as $index => $tile) : ?>
      <?php
      get_template_part(
        'template-parts/flex/layout',
        'image-link-card',
        [
          'image'     => $tile['image'],
          'text'      => $tile['text'],
          'show_icon' => $tile['display_type'] === 'image_text_link',
          'link'      => $tile['display_type'] === 'image_text_link' ? $tile['link'] : [],
        ]
      );
      ?>

      <?php if ($index === 2 && ($quote_1 !== '' || $quote_1_kicker !== '' || $quote_1_portrait > 0)) : ?>
        <blockquote class="galerie__quote galerie-8er__quote">
          <?php if ($quote_1_kicker !== '' || $quote_1_portrait > 0) : ?>
            <div class="galerie-8er__quote-meta">
              <?php if ($quote_1_kicker !== '') : ?>
                <p class="galerie__quote-kicker"><?php echo esc_html($quote_1_kicker); ?></p>
              <?php endif; ?>
              <?php if ($quote_1_portrait > 0) : ?>
                <?php
                echo wp_get_attachment_image(
                  $quote_1_portrait,
                  'thumbnail',
                  false,
                  [
                    'class'    => 'galerie-8er__portrait',
                    'loading'  => 'lazy',
                    'decoding' => 'async',
                  ]
                );
                ?>
              <?php endif; ?>
            </div>
          <?php endif; ?>
          <?php if ($quote_1 !== '') : ?>
            <p class="galerie__quote-text"><?php echo esc_html($quote_1); ?></p>
          <?php endif; ?>
        </blockquote>
      <?php endif; ?>

      <?php if ($index === 4 && $quote_2 !== '') : ?>
        <blockquote class="galerie__quote galerie-8er__quote">
          <p class="galerie__quote-text"><?php echo esc_html($quote_2); ?></p>
        </blockquote>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
</div>
