<?php
/**
 * Local development router for PHP's built-in server (NOT used on cPanel —
 * Apache/LiteSpeed use public_html/.htaccess instead). It mimics the
 * .htaccess clean-URL and protection rules.
 *
 * Usage (from public_html):  php -S 0.0.0.0:8080 ../tools/dev-router.php
 */

$root = realpath(__DIR__ . '/../public_html');

// Allow the local preview to be displayed inside an iframe (development only).
header_register_callback(static function (): void {
    header_remove('X-Frame-Options');
    foreach (headers_list() as $h) {
        if (stripos($h, 'Content-Security-Policy:') === 0) {
            header(str_replace("frame-ancestors 'self'", 'frame-ancestors *', $h));
        }
    }
});
$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/');

// Block hidden files and private includes.
if (preg_match('~(^|/)\.(?!well-known)~', $path) || preg_match('~^/includes(/|$)~', $path)
    || preg_match('~\.(ini|log|md|zip|bak|sql|env)$~i', $path)) {
    require $root . '/404.php';
    return true;
}

// /index.php, /index -> /
if (preg_match('~^/index(\.php)?$~', $path)) {
    header('Location: /', true, 301);
    return true;
}

// /about.php -> /about
if ($_SERVER['REQUEST_METHOD'] === 'GET' && preg_match('~^/([a-z0-9-]+)\.php$~i', $path, $m)) {
    header('Location: /' . $m[1], true, 301);
    return true;
}

// Trailing slash -> none
if ($path !== '/' && str_ends_with($path, '/') && !is_dir($root . $path)) {
    header('Location: ' . rtrim($path, '/'), true, 301);
    return true;
}

if ($path === '/') {
    $_SERVER['SCRIPT_NAME'] = '/index.php';
    require $root . '/index.php';
    return true;
}

// Static files
if (is_file($root . $path)) {
    return false;
}

// Clean URL -> page.php
if (preg_match('~^/([a-z0-9-]+)$~', $path, $m) && is_file($root . '/' . $m[1] . '.php')) {
    $_SERVER['SCRIPT_NAME'] = '/' . $m[1] . '.php';
    require $root . '/' . $m[1] . '.php';
    return true;
}

require $root . '/404.php';
return true;
