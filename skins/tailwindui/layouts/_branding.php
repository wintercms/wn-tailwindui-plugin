<?php

use Backend\Models\BrandSetting;
use Mexitek\PHPColors\Color;

$primary = BrandSetting::get('primary_color', BrandSetting::PRIMARY_COLOR);
$secondary = BrandSetting::get('secondary_color', BrandSetting::SECONDARY_COLOR);

$getVariations = function ($colorString) {
    return Cache::remember("backend.brand.color.variations.{$colorString}", now()->addMonths(1), function () use ($colorString) {
        $color = new Color($colorString);
        $luminance = $color->getHsl()['L'] * 100;
        // darken() and lighten() take an int; passing the fractional amounts directly truncated them anyway, but
        // implicit float to int conversion is deprecated (PHP 8.1+)
        return [
            'dark' => $color->darken((int) ($luminance / 4)),
            'darker' => $color->darken((int) (($luminance / 4) * 2)),
            'darkest' => $color->darken((int) (($luminance / 4) * 3)),
            'light' => $color->lighten((int) ((100 - $luminance) / 4)),
            'lighter' => $color->lighten((int) ((100 - $luminance) / 4 * 2)),
            'lightest' => $color->lighten((int) ((100 - $luminance) / 4 * 3)),
        ];
    });
};

$colorVariations = [
    'primary' => [
        'value' => $primary,
        'variations' => $getVariations($primary),
    ],
    'secondary' => [
        'value' => $secondary,
        'variations' => $getVariations($secondary),
    ],
];
?>
<style>
    :root {
        <?php
            foreach ($colorVariations as $colorName => $config) {
                echo "--{$colorName}: {$config['value']};\n";
                foreach ($config['variations'] as $variation => $value) {
                    echo "--{$colorName}-{$variation}: #{$value};\n";
                }
            }
        ?>
    }
</style>