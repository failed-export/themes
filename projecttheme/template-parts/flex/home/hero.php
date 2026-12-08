<?php
$background_image = get_sub_field('hero_background_image');
$title            = get_sub_field('hero_title');
$portrait_image   = get_sub_field('hero_portrait_image');
$contact_name     = get_sub_field('contact_name');
$phone            = get_sub_field('phone');
$address          = get_sub_field('address');
$postal_code_city = get_sub_field('postal_code_city');
$phone_href       = is_string($phone) ? preg_replace('/[^0-9+]/', '', $phone) : '';
?>
<div class="header-home">
  <?php if ($background_image) : ?>
    <?php
    echo wp_get_attachment_image($background_image, 'full', false, [
      'class'         => 'header-home__image',
      'alt'           => '',
      'aria-hidden'   => 'true',
      'loading'       => 'eager',
      'fetchpriority' => 'high',
      'decoding'      => 'async',
    ]);
    ?>
  <?php endif; ?>

  <header class="header-home__top">
    <div class="header-home__branding">
      <?php get_template_part('template-parts/components/logo'); ?>
    </div>

    <?php if (has_nav_menu('menu-main')) : ?>
      <nav id="site-navigation" class="main-navigation header-home__navigation" aria-label="<?php esc_attr_e('Hauptnavigation', 'projecttheme'); ?>">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
          aria-label="<?php esc_attr_e('Menü öffnen', 'projecttheme'); ?>"
          data-close-label="<?php esc_attr_e('Menü schließen', 'projecttheme'); ?>"
        >
          <span class="menu-toggle-label"><?php esc_html_e('Menü', 'projecttheme'); ?></span>
          <span class="menu-toggle-icon" aria-hidden="true">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
        <?php
        wp_nav_menu(
          array(
            'theme_location' => 'menu-main',
            'menu_id'        => 'menu-main',
            'menu_class'     => 'main-menu header-home__menu',
            'container_class' => 'main-menu-container',
            'depth'          => 1,
          )
        );
        ?>
      </nav>
    <?php endif; ?>
  </header>

  <div class="header-home__main">
    <?php if ($title) : ?>
      <h1 class="header-home__title"><?php echo esc_html($title); ?></h1>
    <?php endif; ?>

    <?php if ($portrait_image) : ?>
      <div class="header-home__portrait">
        <?php
        echo wp_get_attachment_image($portrait_image, 'thumbnail', false, [
          'class'    => 'header-home__portrait-image',
          'loading'  => 'eager',
          'decoding' => 'async',
        ]);
        ?>
      </div>
    <?php endif; ?>
  </div>

  <?php if ($contact_name || $phone || $address || $postal_code_city) : ?>
    <div class="header-home__footer">
      <?php if ($contact_name || $phone) : ?>
        <div class="header-home__contact">
          <?php if ($contact_name) : ?>
            <p><?php echo esc_html($contact_name); ?></p>
          <?php endif; ?>
          <?php if ($phone) : ?>
            <?php if ($phone_href) : ?>
              <a href="<?php echo esc_url('tel:' . $phone_href); ?>"><?php echo esc_html($phone); ?></a>
            <?php else : ?>
              <p><?php echo esc_html($phone); ?></p>
            <?php endif; ?>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if ($address || $postal_code_city) : ?>
        <div class="header-home__address">
          <?php if ($address) : ?>
            <p><?php echo esc_html($address); ?></p>
          <?php endif; ?>
          <?php if ($postal_code_city) : ?>
            <p><?php echo esc_html($postal_code_city); ?></p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>
