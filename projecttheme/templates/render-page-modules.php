<?php
/**
 * Rendert die ACF Flexible-Content-Felder aus `page_modules`
 * Erwartet pro Layout ein Partial unter: /template-parts/flex/layout-*.php
 */

if (!function_exists('have_rows') || !have_rows('page_modules')) {
  return;
}

while (have_rows('page_modules')) : the_row();

  // Section-Optionen 
  $layout = get_row_layout();
  $is_global_footer = $layout === 'footer';
  $is_subpage_header = $layout === 'header_subpage';
  $opts = [
    'name'       => $layout,
    'container'  => get_sub_field('container') ?: 'container-lg',
    'padding_y'  => $layout === 'home' ? '' : (get_sub_field('padding_y') ?: 'py-5'),
    'bg'         => get_sub_field('background') ?: 'none',
    'id'         => get_sub_field('id-anchor') ?: '',
    'show_on'    => get_sub_field('show-on') ?: 'everywhere',
  ];

  // Öffne Section-Hülle nur, wenn Helper existieren – sonst simple Wrapper
  if (!$is_global_footer && !$is_subpage_header) {
    if (function_exists('section_open')) {
      section_open($opts);
    } else {
      $name = $opts['name'];
      $id   = $opts['id'] ? ' id="'.esc_attr($opts['id']).'"' : '';
      $cont = $opts['container'];
      $py   = $opts['padding_y'];
      echo '<section'.$id.' class="'.$name.' '.$py.'">';
      if ($cont !== 'none') echo '<div class="'.$cont.'">';
    }
  }

  switch (get_row_layout()) {
    case 'footer':
      // footer.php renders this layout after the page content.
      break;

    case 'header_subpage':
      if (!is_front_page() && !is_home()) {
        get_template_part('template-parts/flex/layout', 'header-subpage');
      }
      break;

    case 'hero':
      get_template_part('template-parts/flex/layout', 'hero'); break;

    case 'image_link_card':
      get_template_part('template-parts/flex/layout', 'image-link-card'); break;

    case 'kachel_web':
      get_template_part('template-parts/flex/layout', 'kachel-web'); break;

    case 'home':
      get_template_part('template-parts/flex/layout', 'home'); break;

    case 'intro':
      get_template_part('template-parts/flex/layout', 'intro'); break;

    case 'info':
      get_template_part('template-parts/flex/layout', 'info'); break;

    case 'textfield':
      get_template_part('template-parts/flex/layout', 'textfield'); break;

    case 'quote':
      get_template_part('template-parts/flex/layout', 'quote'); break;

    case 'text_1col':
      get_template_part('template-parts/flex/layout', 'text-1col'); break;

    case 'text_2col':
      get_template_part('template-parts/flex/layout', 'text-2col'); break;

    case 'text_3col':
      get_template_part('template-parts/flex/layout', 'text-3col'); break;

    case 'text_4col':
      get_template_part('template-parts/flex/layout', 'text-4col'); break;

    case 'text_left_image_right':
      get_template_part('template-parts/flex/layout', 'text-left-image-right'); break;

    case 'image_left_text_right':
      get_template_part('template-parts/flex/layout', 'image-left-text-right'); break;

    case 'image_slider':
      get_template_part('template-parts/flex/layout', 'image-slider'); break;

    case 'bildboxen':
      get_template_part('template-parts/flex/layout', 'bildboxen'); break;

    case 'galerie':
      get_template_part('template-parts/flex/layout', 'galerie'); break;

    case 'galerie_8er':
      get_template_part('template-parts/flex/layout', 'galerie-8er'); break;

    case 'galerie_4er':
      get_template_part('template-parts/flex/layout', 'galerie-4er'); break;

    case 'tabs':
      get_template_part('template-parts/flex/layout', 'tabs'); break;

    case 'akkordeon':
      get_template_part('template-parts/flex/layout', 'akkordeon'); break;

    case 'accordion':
      get_template_part('template-parts/flex/layout', 'accordion'); break;

    case 'breaker':
      get_template_part('template-parts/flex/layout', 'breaker'); break;

    case 'code_editor':
      get_template_part('template-parts/flex/layout', 'code-editor'); break;

    case 'google_map':
      get_template_part('template-parts/flex/layout', 'google-map'); break;

    case 'reservieren_platz':
      get_template_part('template-parts/flex/layout', 'reservieren-platz'); break;
  }

  if (!$is_global_footer && !$is_subpage_header) {
    if (function_exists('section_close')) {
      section_close($opts);
    } else {
      if ($opts['container'] !== 'none') echo '</div>';
      echo '</section>';
    }
  }

endwhile;