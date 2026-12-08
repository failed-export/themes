<?php
$items = get_sub_field('items');
$items = is_array($items) ? array_values(array_filter($items, static function ($item) {
  return is_array($item)
    && (trim((string) ($item['item_title'] ?? '')) !== '' || trim((string) ($item['item_content'] ?? '')) !== '');
})) : [];

if (empty($items)) {
  return;
}

$first_open = (bool) get_sub_field('first_open');
$accordion_id = wp_unique_id('accordion-');
?>
<div class="accordion-module">
  <div class="accordion" id="<?php echo esc_attr($accordion_id); ?>">
    <?php foreach ($items as $index => $item) :
      $title = trim((string) ($item['item_title'] ?? ''));
      $content = (string) ($item['item_content'] ?? '');
      $heading_id = $accordion_id . '-heading-' . $index;
      $panel_id = $accordion_id . '-panel-' . $index;
      $is_open = $first_open && $index === 0;
      if ($title === '') {
        $title = sprintf(__('Eintrag %d', 'projecttheme'), $index + 1);
      }
    ?>
      <div class="accordion-item">
        <h2 class="accordion-header" id="<?php echo esc_attr($heading_id); ?>">
          <button
            class="accordion-button <?php echo $is_open ? '' : 'collapsed'; ?>"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#<?php echo esc_attr($panel_id); ?>"
            aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
            aria-controls="<?php echo esc_attr($panel_id); ?>"
          >
            <span><?php echo esc_html($title); ?></span>
            <svg
              class="accordion-module__icon"
              viewBox="0 0 24 24"
              fill="none"
              aria-hidden="true"
              focusable="false"
            >
              <path
                d="m9 5 7 7-7 7"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
              />
            </svg>
          </button>
        </h2>
        <div
          id="<?php echo esc_attr($panel_id); ?>"
          class="accordion-collapse collapse <?php echo $is_open ? 'show' : ''; ?>"
          aria-labelledby="<?php echo esc_attr($heading_id); ?>"
          role="region"
          data-bs-parent="#<?php echo esc_attr($accordion_id); ?>"
        >
          <div class="accordion-body">
            <div class="rte"><?php echo wp_kses_post($content); ?></div>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</div>
