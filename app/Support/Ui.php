<?php

namespace App\Support;

/**
 * Interface dictionary (Arabic source => English).
 *
 * Arabic stays in the Blade files as the source language. `lang/en/ui.php`
 * maps each Arabic phrase to its English rendering, so a phrase translated
 * once is translated on every screen that uses it. Anything not yet in the
 * catalogue falls back to the Arabic source instead of showing a raw key.
 */
class Ui
{
    /** @var array<string,string>|null */
    private static ?array $english = null;

    public static function t(string $text, array $replace = []): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        $out = app()->getLocale() === 'ar'
            ? $text
            : (self::english()[$text] ?? $text);

        foreach ($replace as $key => $value) {
            $out = str_replace(':' . $key, (string) $value, $out);
        }

        return $out;
    }

    private static function english(): array
    {
        if (self::$english === null) {
            $path = lang_path('en/ui.php');
            self::$english = is_file($path) ? require $path : [];
        }

        return self::$english;
    }
}
