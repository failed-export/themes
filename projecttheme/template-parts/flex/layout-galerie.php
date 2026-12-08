<?php
$title         = trim((string) get_sub_field('title'));
$quote         = trim((string) get_sub_field('quote'));
$tiles         = get_sub_field('tiles');
$has_tiles     = is_array($tiles) && !empty($tiles) && function_exists('have_rows') && have_rows('tiles');
$images        = get_sub_field('images');
$ids           = is_array($images) ? array_values(array_filter($images)) : [];
$show_captions = (bool) get_sub_field('show_captions');
?>
<?php if ($has_tiles) : ?>
<div class="galerie">
  <div class="galerie__grid">
    <?php $tile_index = 0; ?>
    <?php while (have_rows('tiles')) : the_row(); ?>
      <?php get_template_part('template-parts/flex/layout', 'image-link-card'); ?>
      <?php $tile_index++; ?>
      <?php if ($tile_index === 2 && $quote !== '') : ?>
        <blockquote class="galerie__quote">
          <?php if ($title !== '') : ?>
            <p class="galerie__quote-kicker"><?php echo esc_html($title); ?></p>
          <?php endif; ?>
          <p class="galerie__quote-text"><?php echo esc_html($quote); ?></p>
        </blockquote>
      <?php endif; ?>
    <?php endwhile; ?>
  </div>
</div>
<?php elseif (!empty($ids)) : ?>
<div class="galerie">
  <?php if ($title !== '') : ?>
    <h2 class="galerie__title"><?php echo esc_html($title); ?></h2>
  <?php endif; ?>
  <div class="galerie__grid">
    <?php foreach ($ids as $img_id) :
      $caption = $show_captions ? trim((string) wp_get_attachment_caption($img_id)) : '';
      $item_class = $caption !== ''
        ? 'galerie__item galerie__item--captioned'
        : 'galerie__item';
    ?>
      <figure class="<?php echo esc_attr($item_class); ?>">
        <div class="galerie__media">
          <?php
          echo wp_get_attachment_image(
            $img_id,
            'large',
            false,
            [
              'class'    => 'galerie__image',
              'loading'  => 'lazy',
              'decoding' => 'async',
              'sizes'    => '(max-width: 575.98px) 100vw, 50vw',
            ]
          );
          ?>
        </div>
        <?php if ($caption !== '') : ?>
          <figcaption class="galerie__caption"><?php echo esc_html($caption); ?></figcaption>
        <?php endif; ?>
      </figure>
    <?php endforeach; ?>
  </div>
</div>
<?php endif; ?>
