<?php
$kicker = trim((string) get_sub_field('kicker'));
$contact_heading = trim((string) get_sub_field('contact_heading'));
$contact_details = get_sub_field('contact_details');
$opening_hours_heading = trim((string) get_sub_field('opening_hours_heading'));
$opening_hours_details = get_sub_field('opening_hours_details');

$contact_details = is_string($contact_details) ? $contact_details : '';
$opening_hours_details = is_string($opening_hours_details) ? $opening_hours_details : '';
$has_contact = $contact_heading !== '' || trim(wp_strip_all_tags($contact_details)) !== '';
$has_hours = $opening_hours_heading !== '' || trim(wp_strip_all_tags($opening_hours_details)) !== '';
$has_single_column = $has_contact !== $has_hours;
?>
<div class="info__inner">
  <?php if ($kicker !== '') : ?>
    <p class="info__kicker"><?php echo esc_html($kicker); ?></p>
  <?php endif; ?>

  <?php if ($has_contact || $has_hours) : ?>
    <div class="info__columns<?php echo $has_single_column ? ' info__columns--single' : ''; ?>">
      <?php if ($has_contact) : ?>
        <div class="info__column">
          <?php if ($contact_heading !== '') : ?>
            <h2 class="info__heading"><?php echo esc_html($contact_heading); ?></h2>
          <?php endif; ?>
          <?php if (trim(wp_strip_all_tags($contact_details)) !== '') : ?>
            <div class="info__details"><?php echo wp_kses_post($contact_details); ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($has_hours) : ?>
        <div class="info__column">
          <?php if ($opening_hours_heading !== '') : ?>
            <h2 class="info__heading"><?php echo esc_html($opening_hours_heading); ?></h2>
          <?php endif; ?>
          <?php if (trim(wp_strip_all_tags($opening_hours_details)) !== '') : ?>
            <div class="info__details"><?php echo wp_kses_post($opening_hours_details); ?></div>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
