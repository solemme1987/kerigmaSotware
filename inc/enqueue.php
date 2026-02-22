<?php


function kerigma_enqueue_vite_assets()
{
  $vite_dev_server = 'http://localhost:5173';
  $manifest_path = get_template_directory() . '/dist/.vite/manifest.json';

  // Detectar si Vite está corriendo (DEV)
  $is_dev = false;
  $response = @file_get_contents($vite_dev_server . '/@vite/client');

  if ($response !== false) {
    $is_dev = true;
  }

  /**
   * =========================
   *        DEV MODE
   * =========================
   */
  if ($is_dev) {

    // Cliente HMR de Vite (IMPORTANTE)
    wp_enqueue_script(
      'vite-client',
      $vite_dev_server . '/@vite/client',
      [],
      null,
      false
    );

    // Tu entry principal
    wp_enqueue_script(
      'kerigma-main',
      $vite_dev_server . '/src/js/main.js',
      [],
      null,
      true
    );

    // 🔥 CLAVE: convertir scripts en ES Modules
    add_filter('script_loader_tag', function ($tag, $handle) {
      if (in_array($handle, ['vite-client', 'kerigma-main'])) {
        return str_replace('<script ', '<script type="module" ', $tag);
      }
      return $tag;
    }, 10, 2);

    return;
  }

  /**
   * =========================
   *      PRODUCTION MODE
   * =========================
   */
  if (!file_exists($manifest_path)) {
    return;
  }

  $manifest = json_decode(file_get_contents($manifest_path), true);
  $main_key = 'src/js/main.js';

  if (!isset($manifest[$main_key])) {
    return;
  }

  $main = $manifest[$main_key];

  // JS producción
  if (!empty($main['file'])) {
    wp_enqueue_script(
      'kerigma-main',
      get_template_directory_uri() . '/dist/' . $main['file'],
      [],
      null,
      true
    );
  }

  // CSS producción
  if (!empty($main['css'])) {
    foreach ($main['css'] as $css) {
      wp_enqueue_style(
        'kerigma-style',
        get_template_directory_uri() . '/dist/' . $css,
        [],
        null
      );
    }
  }
}

add_action('wp_enqueue_scripts', 'kerigma_enqueue_vite_assets');
