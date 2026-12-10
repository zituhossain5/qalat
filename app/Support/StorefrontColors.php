<?php

namespace App\Support;

class StorefrontColors
{
    public const SETTINGS = [
        'primary_color' => ['primary', 'Primary Color', '#0b661c', ['#0d6efd', '#e8861a', '#f28c00', '#8f3023', '#3b9e2e']],
        'secodery_color' => ['secondary', 'Secondary Color', '#8b4513', ['#198754', '#56643b', '#452402']],
        'footer_color' => ['footer', 'Footer Color', '#084b15', ['#222222', '#321608', '#32221e', '#043771']],
        'copyright_color' => ['copyright', 'Copyright Color', '#053510', ['#111111', '#000000', '#281a17']],
    ];

    public static function custom(?string $value, array $previousColors): ?string
    {
        $color = strtolower(trim((string) $value));
        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/D', $color, $channels)) {
            $color = '#'.$channels[1].$channels[1].$channels[2].$channels[2].$channels[3].$channels[3];
        }

        return preg_match('/^#[0-9a-f]{6}$/D', $color) && ! in_array($color, $previousColors, true) ? $color : null;
    }
}
