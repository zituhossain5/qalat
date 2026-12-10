<?php

namespace App\Support;

class StorefrontColors
{
    public const RULE = 'regex:/^#(?:[0-9a-f]{3}|[0-9a-f]{6})$/iD';

    public const SETTINGS = [
        'primary_color' => ['primary', 'Primary Color', '#0b661c'],
        'secodery_color' => ['secondary', 'Secondary Color', '#8b4513'],
        'footer_color' => ['footer', 'Footer Color', '#084b15'],
        'copyright_color' => ['copyright', 'Copyright Color', '#226506'],
    ];

    public static function normalize(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $color = strtolower(trim($value));
        if (preg_match('/^#([0-9a-f])([0-9a-f])([0-9a-f])$/D', $color, $channels)) {
            $color = '#'.$channels[1].$channels[1].$channels[2].$channels[2].$channels[3].$channels[3];
        }

        return preg_match('/^#[0-9a-f]{6}$/D', $color) ? $color : null;
    }

    public static function tokens(?object $settings): array
    {
        $tokens = [];
        foreach (self::SETTINGS as $field => [$token, , $default]) {
            $color = self::normalize($settings?->{$field}) ?? $default;
            $onColor = self::luminance($color) <= 0.179 ? '#ffffff' : '#000000';
            $tokens[$token] = $color;
            $tokens['on-'.$token] = $onColor;

            if (in_array($token, ['primary', 'secondary'], true)) {
                $against = $onColor === '#ffffff' ? '#000000' : '#ffffff';
                $ink = $color;
                // Keep derived link and focus colors readable on light storefront surfaces.
                while ((self::luminance('#f1f6e9') + 0.05) / (self::luminance($ink) + 0.05) < 4.5) {
                    $ink = self::mix($ink, '#000000', 0.1);
                }
                $tokens[$token.'-ink'] = $ink;
                $tokens[$token.'-hover'] = self::mix($color, $against, 0.16);
            }
        }

        $primary = $tokens['primary'];
        $tokens['primary-rgb'] = implode(', ', self::channels($primary));
        $tokens['focus'] = $tokens['primary-ink'];
        $tokens['link-hover'] = self::mix($tokens['primary-ink'], '#000000', 0.16);
        $tokens['hover'] = $tokens['primary-hover'];
        $tokens['pressed'] = self::mix($primary, $tokens['on-primary'] === '#ffffff' ? '#000000' : '#ffffff', 0.28);
        $tokens['selected'] = self::mix($tokens['primary-ink'], '#ffffff', 0.91);
        $tokens['secondary-subtle'] = self::mix($tokens['secondary-ink'], '#ffffff', 0.91);

        return $tokens;
    }

    private static function channels(string $color): array
    {
        return array_map('hexdec', str_split(substr($color, 1), 2));
    }

    private static function mix(string $first, string $second, float $weight): string
    {
        $channels = array_map(fn ($a, $b) => (int) round($a * (1 - $weight) + $b * $weight), self::channels($first), self::channels($second));
        return sprintf('#%02x%02x%02x', ...$channels);
    }

    private static function luminance(string $color): float
    {
        [$r, $g, $b] = array_map(function ($channel) {
            $value = $channel / 255;
            return $value <= 0.04045 ? $value / 12.92 : (($value + 0.055) / 1.055) ** 2.4;
        }, self::channels($color));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }
}
