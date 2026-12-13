<?php
$component_args = isset($args) && is_array($args) ? $args : [];
$image_id = $component_args['image'] ?? get_sub_field('image');
$text     = trim((string) ($component_args['text'] ?? get_sub_field('text')));
$show_icon = (bool) ($component_args['show_icon'] ?? get_sub_field('show_icon'));
$link      = $component_args['link'] ?? get_sub_field('link');
$link      = is_array($link) ? $link : [];
$url       = trim((string) ($link['url'] ?? ''));
$target    = (string) ($link['target'] ?? '_self');
$link_title = trim((string) ($link['title'] ?? ''));

$has_content = $text !== '' || $show_icon;
$is_link     = $url !== '' && $has_content;
$aria_label  = $text === '' && $show_icon
  ? ($link_title ?: __('Link öffnen', 'projecttheme'))
  : '';
$content_class = 'image-link-card__content';

if ($text === '' && $show_icon) {
  $content_class .= ' image-link-card__content--icon-only';
}
?>
<?php if ($is_link) : ?>
  <a
    class="image-link-card"
    href="<?php echo esc_url($url); ?>"
    target="<?php echo esc_attr($target); ?>"
    <?php if ($target === '_blank') : ?>rel="noopener noreferrer"<?php endif; ?>
    <?php if ($aria_label) : ?>aria-label="<?php echo esc_attr($aria_label); ?>"<?php endif; ?>
  >
<?php else : ?>
  <div class="image-link-card">
<?php endif; ?>
  <?php if ($image_id) : ?>
    <?php
    echo wp_get_attachment_image($image_id, 'large', false, [
      'class'       => 'image-link-card__image',
      'alt'         => '',
      'aria-hidden' => 'true',
      'loading'     => 'lazy',
      'decoding'    => 'async',
    ]);
    ?>
  <?php endif; ?>

  <?php if ($has_content) : ?>
    <div class="<?php echo esc_attr($content_class); ?>">
      <?php if ($text !== '') : ?>
        <span class="image-link-card__text"><?php echo esc_html($text); ?></span>
      <?php endif; ?>

      <?php if ($show_icon) : ?>
        <svg
          class="image-link-card__icon"
          viewBox="0 0 24 24"
          fill="none"
          aria-hidden="true"
          focusable="false"
        >
          <path
            d="m9 5 7 7-7 7"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          />
        </svg>
      <?php endif; ?>
    </div>
  <?php endif; ?>
<?php if ($is_link) : ?>
  </a>
<?php else : ?>
  </div>
<?php endif; ?>
