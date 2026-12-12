<?php
$brand_name = trim((string) ($footer_data['brand_name'] ?? ''));
if ($brand_name === '') {
  $brand_name = 'GLUSHOF';
}

$contact_name = trim((string) ($footer_data['contact_name'] ?? ''));
$phone = is_array($footer_data['phone'] ?? null) ? $footer_data['phone'] : array();
$phone_title = trim((string) ($phone['title'] ?? ''));
$phone_url = trim((string) ($phone['url'] ?? ''));
$address_street = trim((string) ($footer_data['address_street'] ?? ''));
$address_postal_city = trim((string) ($footer_data['address_postal_city'] ?? ''));

$navigation_links = array();
$footer_navigation_links = $footer_data['navigation_links'] ?? array();
if (!is_array($footer_navigation_links)) {
  $footer_navigation_links = array();
}

foreach ($footer_navigation_links as $navigation_item) {
  $link = is_array($navigation_item) ? ($navigation_item['link'] ?? array()) : array();
  if (is_array($link) && !empty($link['url']) && trim((string) ($link['title'] ?? '')) !== '') {
    $navigation_links[] = $link;
  }
}

$menu_html = '';
if (empty($navigation_links) && function_exists('wp_nav_menu')) {
  $menu_html = (string) wp_nav_menu(
    array(
      'theme_location' => 'menu-footer',
      'menu_id'        => 'site-footer-menu',
      'menu_class'     => 'site-footer__links',
      'container'      => false,
      'depth'          => 1,
      'fallback_cb'    => false,
      'echo'           => false,
    )
  );
}
?>
<footer id="colophon" class="site-footer">
  <div class="site-footer__inner">
    <p class="site-footer__brand"><?php echo esc_html($brand_name); ?></p>

    <div class="site-footer__bottom">
      <?php if ($contact_name !== '' || $phone_title !== '' || $address_street !== '' || $address_postal_city !== '') : ?>
        <div class="site-footer__contact">
          <?php if ($contact_name !== '' || $phone_title !== '') : ?>
            <div class="site-footer__person">
              <?php if ($contact_name !== '') : ?>
                <p><?php echo esc_html($contact_name); ?></p>
              <?php endif; ?>
              <?php if ($phone_title !== '') : ?>
                <p>
                  <?php if ($phone_url !== '') : ?>
                    <a href="<?php echo esc_url($phone_url); ?>"><?php echo esc_html($phone_title); ?></a>
                  <?php else : ?>
                    <?php echo esc_html($phone_title); ?>
                  <?php endif; ?>
                </p>
              <?php endif; ?>
            </div>
          <?php endif; ?>

          <?php if ($address_street !== '' || $address_postal_city !== '') : ?>
            <address class="site-footer__address">
              <?php if ($address_street !== '') : ?>
                <p><?php echo esc_html($address_street); ?></p>
              <?php endif; ?>
              <?php if ($address_postal_city !== '') : ?>
                <p><?php echo esc_html($address_postal_city); ?></p>
              <?php endif; ?>
            </address>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($navigation_links) || $menu_html !== '') : ?>
        <nav class="site-footer__navigation" aria-label="<?php esc_attr_e('Footer navigation', 'textdomaintomodify'); ?>">
          <?php if (!empty($navigation_links)) : ?>
            <ul class="site-footer__links">
              <?php foreach ($navigation_links as $link) : ?>
                <?php
                $target = !empty($link['target']) ? (string) $link['target'] : '';
                $rel = $target === '_blank' ? 'noopener noreferrer' : '';
                ?>
                <li>
                  <a href="<?php echo esc_url($link['url']); ?>"<?php echo $target !== '' ? ' target="' . esc_attr($target) . '"' : ''; ?><?php echo $rel !== '' ? ' rel="' . esc_attr($rel) . '"' : ''; ?>>
                    <?php echo esc_html($link['title']); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <?php echo $menu_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    </div>
  </div>
</footer>
