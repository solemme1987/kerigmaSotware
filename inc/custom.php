<?php
// ADD ICONS TO THE CMS FOR ADVANCE CUSTOME FIELD
add_filter('acf/load_field/name=icon', function ($field) {

  $json_path = get_template_directory() . '/src/data/icons/material-symbols.json';

  if (!file_exists($json_path)) {
    return $field;
  }

  $icons = json_decode(file_get_contents($json_path), true);

  $choices = [];

  foreach ($icons as $icon) {
    $name = $icon['name'];

    $choices[$name] = '
      <span style="display:flex;align-items:center;gap:8px;">
        <span class="material-symbols-rounded" style="font-size:14px;">' . $name . '</span>
        <span>' . $name . '</span>
      </span>
    ';
  }

  $field['choices'] = $choices;
  $field['layout'] = 'horizontal';
  $field['allow_null'] = 1;

  return $field;
});

add_filter('acf/prepare_field/name=icon', function ($field) {
  add_filter('acf/escape_html', '__return_false');
  return $field;
});

add_action('admin_enqueue_scripts', function () {
  wp_enqueue_style(
    'material-symbols-rounded',
    'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@24,400,0,0'
  );
});
//  END
