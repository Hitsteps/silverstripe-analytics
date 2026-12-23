<?php

/**
 * Dependency-free unit test for Hitsteps\SilverstripeAnalytics\Loader.
 *
 * Run with: php tests/LoaderTest.php
 * (The package has no phpunit dependency on purpose; exit code 0 = pass.)
 */

declare(strict_types=1);

require __DIR__ . '/../src/Loader.php';

use Hitsteps\SilverstripeAnalytics\Loader;

$failures = 0;
function check(bool $ok, string $label): void
{
    global $failures;
    if ($ok) {
        echo "ok   - {$label}\n";
    } else {
        echo "FAIL - {$label}\n";
        $failures++;
    }
}

$code = '0123456789abcdef0123456789abcdef';

// scriptTag(): exact tag, opt-out attribute before src (Rocket Loader rule).
$tag = Loader::scriptTag($code);
$expected = '<script data-cfasync="false" src="https://edgecdnplus.com/code?code=' . $code . '" async></script>';
check($tag === $expected, 'scriptTag() renders the exact opted-out tag');

$attrAt = strpos($tag, 'data-cfasync="false"');
$srcAt = strpos($tag, 'src=');
check($attrAt !== false && $srcAt !== false && $attrAt < $srcAt, 'data-cfasync renders before src');
check(substr_count($tag, 'data-cfasync') === 1, 'exactly one data-cfasync attribute');

// normalize() feeds scriptTag(): dashboard snippet, 32-hex and 37-char codes.
check(Loader::normalize($code) === $code, 'normalize passes a 32-hex code');
check(
    Loader::normalize('https://edgecdnplus.com/code?code=' . $code) === $code,
    'normalize extracts the code from a snippet URL',
);
check(Loader::normalize(strtoupper($code)) === $code, 'normalize lowercases hex');
check(Loader::normalize('YOUR_SITE_CODE') === null, 'normalize rejects a placeholder');
check(
    Loader::scriptTag((string) Loader::normalize($code)) === $expected,
    'scriptTag(normalize(snippet)) still renders the opted-out tag',
);

// supportsContentType(): unchanged behaviour.
check(Loader::supportsContentType('text/html') === true, 'text/html supported');
check(Loader::supportsContentType(null) === true, 'missing content type supported');
check(Loader::supportsContentType('application/json') === false, 'json not supported');

exit($failures === 0 ? 0 : 1);