<?php
/**
 * Shared bootstrap: error handling, security headers and helper functions.
 * Included at the top of every public page.
 */

if (!defined('WMPC_APP')) {
    http_response_code(403);
    exit;
}

// Never show PHP errors to visitors; log them privately instead.
@ini_set('display_errors', '0');
@ini_set('display_startup_errors', '0');
@ini_set('log_errors', '1');
@ini_set('default_charset', 'UTF-8');
error_reporting(E_ALL);

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/icons.php';

if (function_exists('header_remove')) {
    header_remove('X-Powered-By');
}

/**
 * Escape a value for safe output in HTML text or attributes.
 */
function e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE | ENT_HTML5, 'UTF-8');
}

/**
 * Detects HTTPS, including when the site runs behind Cloudflare or another proxy.
 */
function is_https(): bool
{
    if (!empty($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) !== 'off') {
        return true;
    }
    if (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443) {
        return true;
    }
    if (strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '')) === 'https') {
        return true;
    }
    if (str_contains(strtolower((string) ($_SERVER['HTTP_CF_VISITOR'] ?? '')), 'https')) {
        return true;
    }
    return false;
}

/**
 * Absolute public URL for a site path (used for canonical / Open Graph tags).
 */
function site_url(string $path = '/'): string
{
    return SITE_URL . '/' . ltrim($path, '/');
}

/**
 * Root-relative URL for a static asset, with a cache-busting version.
 */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/') . '?v=' . rawurlencode(ASSET_VERSION);
}

/**
 * Inline SVG icon (Font Awesome Free). Decorative by default.
 */
function icon(string $name, string $class = ''): string
{
    if (!isset(WMPC_ICONS[$name])) {
        return '';
    }
    [$viewBox, $path] = WMPC_ICONS[$name];
    $classes = trim('icon ' . $class);

    return '<svg class="' . e($classes) . '" viewBox="' . e($viewBox) . '" aria-hidden="true" focusable="false">'
        . '<path fill="currentColor" d="' . e($path) . '"/></svg>';
}

/**
 * Sends HTTP security headers for HTML pages.
 */
function send_security_headers(): void
{
    if (headers_sent()) {
        return;
    }

    $csp = [
        "default-src 'self'",
        // static.cloudflareinsights.com is allowed so Cloudflare Web Analytics works if enabled.
        "script-src 'self' https://static.cloudflareinsights.com",
        "style-src 'self'",
        "img-src 'self' data:",
        "font-src 'self'",
        "connect-src 'self' https://cloudflareinsights.com",
        "form-action 'self'",
        "frame-ancestors 'self'",
        "base-uri 'self'",
        "object-src 'none'",
        "manifest-src 'self'",
    ];

    if (is_https()) {
        $csp[] = 'upgrade-insecure-requests';
        header('Strict-Transport-Security: max-age=31536000');
    }

    header('Content-Type: text/html; charset=UTF-8');
    header('Content-Security-Policy: ' . implode('; ', $csp));
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: SAMEORIGIN');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=(), payment=(), usb=()');
    header('Cross-Origin-Opener-Policy: same-origin');
}

/**
 * Starts a hardened PHP session (only used where needed, e.g. the contact form).
 */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    @ini_set('session.use_strict_mode', '1');
    @ini_set('session.use_only_cookies', '1');
    @ini_set('session.cookie_httponly', '1');

    session_name('wmpc_session');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => is_https(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/**
 * Returns the visitor IP (Cloudflare-aware) for rate limiting only.
 */
function client_ip(): string
{
    $ip = (string) ($_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');

    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '0.0.0.0';
}

/**
 * Shared navigation definition.
 *
 * @return array<int, array{key: string, label: string, href: string}>
 */
function nav_items(): array
{
    return [
        ['key' => 'home',       'label' => 'Home',       'href' => '/'],
        ['key' => 'about',      'label' => 'About WMPC', 'href' => '/about'],
        ['key' => 'vision',     'label' => 'Our Vision', 'href' => '/#vision'],
        ['key' => 'technology', 'label' => 'Technology', 'href' => '/#technology'],
        ['key' => 'contact',    'label' => 'Contact',    'href' => '/contact'],
    ];
}
