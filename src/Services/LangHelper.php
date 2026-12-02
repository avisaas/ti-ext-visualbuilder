<?php

declare(strict_types=1);

namespace RossiniPaolo\VisualBuilder\Services;

class LangHelper
{
    public const NS = 'rossinipaolo.visualbuilder::default.';

    public static function t(string $key, array $replace = []): string
    {
        $fullKey = self::NS.$key;
        $translated = __($fullKey, $replace);

        if (is_string($translated) && $translated !== $fullKey) {
            return $translated;
        }

        $fallback = __($fullKey, $replace, 'en');

        return is_string($fallback) ? $fallback : $key;
    }

    public static function array(string $key): array
    {
        $fullKey = self::NS.$key;
        $val = trans($fullKey);
        if (is_array($val)) {
            return $val;
        }

        $fallback = trans($fullKey, [], 'en');

        return is_array($fallback) ? $fallback : [];
    }

    public static function resolveUiLocale(?string $requested = null): string
    {
        $supported = self::supportedUiLocales();
        if ($requested && isset($supported[$requested])) {
            return $requested;
        }

        $cookie = request()->cookie('vb_ui_lang');
        if (is_string($cookie) && isset($supported[$cookie])) {
            return $cookie;
        }

        $appLocale = substr((string) app()->getLocale(), 0, 2);
        if (isset($supported[$appLocale])) {
            return $appLocale;
        }

        return 'en';
    }

    public static function supportedUiLocales(): array
    {
        return [
            'en' => 'English',
            'it' => 'Italiano',
        ];
    }
}
