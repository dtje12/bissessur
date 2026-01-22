<?php
add_action('wp_enqueue_scripts', function () {
  $theme_dir = get_template_directory();
  $theme_uri = get_template_directory_uri();
  $assets_dir = $theme_dir . '/assets';

  if (!is_dir($assets_dir)) return;

  // Pak automatisch de eerste .css en .js uit /assets
  $css_files = glob($assets_dir . '/*.css');
  $js_files  = glob($assets_dir . '/*.js');

  if (!empty($css_files)) {
    $css = basename($css_files[0]);
    wp_enqueue_style('app-css', $theme_uri . '/assets/' . $css, [], null);
  }

  if (!empty($js_files)) {
    $js = basename($js_files[0]);
    wp_enqueue_script('app-js', $theme_uri . '/assets/' . $js, [], null, true);
  }
});

// Maak het script een ES module (nodig voor Vite build)
add_filter('script_loader_tag', function ($tag, $handle, $src) {
  if ($handle === 'app-js') {
    return '<script type="module" src="' . esc_url($src) . '"></script>';
  }
  return $tag;
}, 10, 3);