<?php

private array $manifest = [];

public function load(): void{
  $path = fm()->config()->get('manifest.path');

  if(empty($path) || !file_exists($path)){
    wp_die(__('Run <code>npm run build</code> in your aplication root!', 'fm'));
  }

  $this->manifest = json_decode(file_get_contents($path), true);
}



// posiblemente esto vaya en otro archivo, lo escribo aqui para probar solamente

private function resoleve():string {
  $url = '';
  if(! empty($this->manifest["resources/{$path}"])){
    $url = FM_ASSETS_URI . "/{$this->manifest["resources/{$path}"]['file']}";
  }
  return apply_filters('fm/assets/resolver/url', $url, $path);
}