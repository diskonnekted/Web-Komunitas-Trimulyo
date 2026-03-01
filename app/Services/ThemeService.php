<?php

namespace App\Services;

class ThemeService
{
    // Map the 5 color families to the index in css.txt blocks
    // css.txt blocks have 5 colors.
    // Order in css.txt:
    // 1. Olive Leaf -> Verdigris (index 0)
    // 2. Black Forest -> Charcoal Blue (index 1)
    // 3. Cornsilk -> Tuscan Sun (index 2)
    // 4. Sunlit Clay -> Sandy Brown (index 3)
    // 5. Copperwood -> Burnt Peach (index 4)
    
    // So mapping is:
    // 'verdigris' => 0
    // 'charcoal-blue' => 1
    // 'tuscan-sun' => 2
    // 'sandy-brown' => 3
    // 'burnt-peach' => 4

    protected static $themes = [
        'default' => ['#606c38', '#283618', '#fefae0', '#dda15e', '#bc6c25'],
        'molten-lava' => ['#780000', '#c1121f', '#fdf0d5', '#003049', '#669bbc'], // Wait, css.txt has 5 colors?
        // Let's re-read css.txt carefully.
        // Group 1: 5 colors.
        // Group 2: 5 colors.
        // ...
    ];

    public static function getThemes() {
        return [
            'default' => 'Olive Leaf (Default)',
            'molten-lava' => 'Molten Lava',
            'thistle' => 'Thistle',
            'tea-green' => 'Tea Green',
            'sky-blue' => 'Sky Blue',
            'eggshell' => 'Eggshell',
            'strawberry-red' => 'Strawberry Red',
            'dark-cyan' => 'Dark Cyan',
            'deep-space-blue' => 'Deep Space Blue',
            'honey-bronze' => 'Honey Bronze',
        ];
    }

    public static function getThemeColors($theme) {
        $palettes = [
            'default' => ['#606c38', '#283618', '#fefae0', '#dda15e', '#bc6c25'],
            'molten-lava' => ['#780000', '#c1121f', '#fdf0d5', '#003049', '#669bbc'],
            'thistle' => ['#cdb4db', '#ffc8dd', '#ffafcc', '#bde0fe', '#a2d2ff'],
            'tea-green' => ['#ccd5ae', '#e9edc9', '#fefae0', '#faedcd', '#d4a373'],
            'sky-blue' => ['#8ecae6', '#219ebc', '#023047', '#ffb703', '#fb8500'],
            'eggshell' => ['#f4f1de', '#e07a5f', '#3d405b', '#81b29a', '#f2cc8f'],
            'strawberry-red' => ['#f94144', '#f3722c', '#f8961e', '#f9844a', '#f9c74f'], // 5 colors
            'dark-cyan' => ['#90be6d', '#43aa8b', '#4d908e', '#577590', '#000000'], // Wait, last is black?
            'deep-space-blue' => ['#14213d', '#fca311', '#e5e5e5', '#ffffff', '#277da1'],
            'honey-bronze' => ['#003049', '#d62828', '#f77f00', '#fcbf49', '#eae2b7'],
        ];

        return $palettes[$theme] ?? $palettes['default'];
    }

    public static function getCssVariables($theme)
    {
        $colors = self::getThemeColors($theme);
        
        // Mapping based on observation of default theme
        // Default: 
        // 0: #606c38 (Verdigris)
        // 1: #283618 (Charcoal Blue)
        // 2: #fefae0 (Tuscan Sun)
        // 3: #dda15e (Sandy Brown)
        // 4: #bc6c25 (Burnt Peach)

        $families = [
            'verdigris' => $colors[0],
            'charcoal-blue' => $colors[1],
            'tuscan-sun' => $colors[2],
            'sandy-brown' => $colors[3],
            'burnt-peach' => $colors[4],
        ];

        $css = [];

        foreach ($families as $name => $hex) {
            $shades = self::generateShades($hex);
            foreach ($shades as $shade => $value) {
                $css[] = "--color-{$name}-{$shade}: {$value};";
            }
        }

        return implode("\n", $css);
    }

    private static function generateShades($hex)
    {
        // Simple lightening/darkening
        // 500 is the base color
        return [
            50 => self::adjustBrightness($hex, 0.9),
            100 => self::adjustBrightness($hex, 0.8),
            200 => self::adjustBrightness($hex, 0.6),
            300 => self::adjustBrightness($hex, 0.4),
            400 => self::adjustBrightness($hex, 0.2),
            500 => $hex,
            600 => self::adjustBrightness($hex, -0.1),
            700 => self::adjustBrightness($hex, -0.2),
            800 => self::adjustBrightness($hex, -0.3),
            900 => self::adjustBrightness($hex, -0.4),
            950 => self::adjustBrightness($hex, -0.5),
        ];
    }

    private static function adjustBrightness($hex, $steps)
    {
        // Steps > 0 means lighter (towards white)
        // Steps < 0 means darker (towards black)
        
        $hex = ltrim($hex, '#');
        if (strlen($hex) == 8) $hex = substr($hex, 0, 6); // Ignore alpha for calculation
        
        $r = hexdec(substr($hex, 0, 2));
        $g = hexdec(substr($hex, 2, 2));
        $b = hexdec(substr($hex, 4, 2));

        if ($steps > 0) {
            // Mix with white
            $r = $r + (255 - $r) * $steps;
            $g = $g + (255 - $g) * $steps;
            $b = $b + (255 - $b) * $steps;
        } else {
            // Mix with black
            $steps = abs($steps);
            $r = $r - ($r * $steps);
            $g = $g - ($g * $steps);
            $b = $b - ($b * $steps);
        }

        return sprintf("#%02x%02x%02x", $r, $g, $b);
    }
}
