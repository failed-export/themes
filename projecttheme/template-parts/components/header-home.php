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
