<?php

namespace Hitsteps\SilverstripeAnalytics;

/** Small, dependency-free helpers for validating settings and rendering the tag. */
final class Loader
{
    /** Accept the dashboard snippet, 32-hex code, or 37-character site code. */
    public static function normalize(mixed $value): ?string
    {
        if (!is_scalar($value)) {
            return null;
        }

        $value = trim((string) $value);
        if ($value === '') {
            return null;
        }

        if (preg_match('/[?&](?:amp;)?code=([A-Za-z0-9]+)/', $value, $matches)) {
            $value = $matches[1];
        }

        if (!preg_match('/^([A-Fa-f0-9]{32})[A-Za-z0-9]{0,5}$/', $value, $matches)) {
            return null;
        }

        return strtolower($matches[1]);
    }

    public static function scriptTag(string $code): string
    {
        return '<script src="https://edgecdnplus.com/code?code=' . $code . '" async></script>';
    }

    public static function supportsContentType(?string $contentType): bool
    {
        $type = strtolower(trim(explode(';', (string) $contentType)[0]));
        return $type === '' || $type === 'text/html' || $type === 'application/xhtml+xml';
    }
}
