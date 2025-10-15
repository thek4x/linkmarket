<?php

namespace App\Support;

class AssetHelper
{
    public $styles = [];
    public $scripts = [];
    public $attr = '';

    public function __construct() {}

    public function addStyles($style, $attr = null)
    {
        $this->styles = $style;
        $attr ? $this->attr = $attr : null;
        return $this;
    }
    public function addScripts($scripts, $attr = null)
    {
        $this->scripts = $scripts;
        $attr ? $this->attr = $attr : null;
        return $this;
    }

    public function renderCSS()
    {
        $styles = collect($this->styles);
        $result = $styles->map(fn($css) => '<link rel="stylesheet" href="' . $this->public_path() . $css . '" ' . $this->attr . '/>');
        return $result->count() > 1 ? $result->implode(' ', $result) : $result->first();
    }

    public function renderJS()
    {
        $scripts = collect($this->scripts);
        $result = $scripts->map(fn($js) => '<script type="text/javascript" src="' . $this->public_path() . $js . '" ' . $this->attr . '></script>');
        return $result->count() > 1 ? $result->implode(' ', $result) : $result->first();
    }

    public function public_path()
    {
        return '/' . config('site.asset_path') . '/' ?? '/';
    }

    public function makeRouteActive($route)
    {
        $splitRoute = explode('.', $route);
        array_pop($splitRoute);
        return implode('.', $splitRoute) . '.*';
    }
}
