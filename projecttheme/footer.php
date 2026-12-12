
  </div><!-- #content -->

  <?php
  $footer_data = array(
    'brand_name'           => 'GLUSHOF',
    'contact_name'         => 'Frau Körbler',
    'phone'                => array(
      'title' => '+43 3455 6236',
      'url'   => 'tel:+4334556236',
    ),
    'address_street'       => 'Maltschach 34',
    'address_postal_city'  => '8454 Maltschach',
    'navigation_links'     => array(),
  );

  if (function_exists('get_field')) {
    $page_modules = get_field('page_modules', get_queried_object_id());
    if (is_array($page_modules)) {
      foreach ($page_modules as $page_module) {
        if (is_array($page_module) && ($page_module['acf_fc_layout'] ?? '') === 'footer') {
          $footer_data = array_replace($footer_data, $page_module);
          break;
        }
      }
    }
  }

  include get_template_directory() . '/template-parts/flex/layout-footer.php';
  ?>
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
