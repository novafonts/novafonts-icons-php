<?php

declare(strict_types=1);

namespace NovaFonts;

class Icons
{
    public static function svg(
        string $name,
        int $size = 24,
        string $class = '',
        string $color = 'currentColor',
        float $strokeWidth = 2.0
    ): string {
        $safeName = basename(trim($name));
        $file = __DIR__ . '/../resources/svg/' . $safeName . '.svg';
        if (!file_exists($file)) {
            return '';
        }

        $svg = (string) file_get_contents($file);
        $classAttr = $class !== '' ? ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"' : '';

        return str_replace(
            ['width="24" height="24"', 'stroke="currentColor"', 'stroke-width="2"'],
            [
                'width="' . $size . '" height="' . $size . '"' . $classAttr,
                'stroke="' . htmlspecialchars($color, ENT_QUOTES, 'UTF-8') . '"',
                'stroke-width="' . $strokeWidth . '"',
            ],
            $svg
        );
    }
}