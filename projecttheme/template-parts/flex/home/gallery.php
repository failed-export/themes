<?php
$images = get_sub_field('gallery_images');
$images = is_array($images) ? $images : [];
?>
<?php if ($images) : ?>
  <section class="home-gallery" aria-label="<?php esc_attr_e('Bildergalerie', 'projecttheme'); ?>">
    <div class="home-gallery__grid">
      <?php foreach ($images as $image_id) : ?>
        <?php if ($image_id) : ?>
          <figure class="home-gallery__item">
            <div class="home-gallery__media">
              <?php
              echo wp_get_attachment_image($image_id, 'large', false, [
                'class'    => 'home-gallery__image',
                'loading'  => 'lazy',
                'decoding' => 'async',
              ]);
              ?>
            </div>
          </figure>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
