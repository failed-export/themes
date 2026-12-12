<!DOCTYPE HTML>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="profile" href="http://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
  <?php
  $has_home = false;
  $has_subpage_header = false;
  $is_homepage = is_front_page() || is_home();
  if (function_exists('get_field')) {
    $page_modules = get_field('page_modules', get_queried_object_id());
    if (is_array($page_modules)) {
      foreach ($page_modules as $page_module) {
        if (!is_array($page_module)) {
          continue;
        }

        $layout = $page_module['acf_fc_layout'] ?? '';
        if ($layout === 'home') {
          $has_home = true;
          break;
        }
        if ($layout === 'header_subpage' && !$is_homepage) {
          $has_subpage_header = true;
        }
      }
    }
  }
  ?>
<div id="page" class="site<?php echo $has_home ? ' home-site' : ''; ?>">
  <?php if (!$has_home && !$has_subpage_header) : ?>
  <header id="masthead" class="site-header">
    <div class="site-branding">
      <?php get_template_part( 'template-parts/components/logo' ); ?>

    </div><!-- .site-branding -->

    <nav id="site-navigation" class="main-navigation">
        <button
          class="menu-toggle"
          type="button"
          aria-controls="menu-main"
          aria-expanded="false"
          aria-label="<?php esc_attr_e( 'Menü öffnen', 'textdomaintomodify' ); ?>"
          data-close-label="<?php esc_attr_e( 'Menü schließen', 'textdomaintomodify' ); ?>"
        >
          <span class="menu-toggle-label"><?php esc_html_e( 'Menu', 'textdomaintomodify' ); ?></span>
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
            'menu_class'     => 'main-menu',
            'container_class' => 'main-menu-container',
          )
        );
        ?>
    </nav><!-- #site-navigation -->
  </header><!-- #masthead -->
  <?php endif; ?>

  <div id="content" class="site-content">
