<?php
/**
 * Site header: <head> metadata, announcement bar and main navigation.
 *
 * Expects $page = [
 *   'title' => string, 'description' => string, 'path' => string,
 *   'active' => string, 'robots' => string (optional), 'body_class' => string (optional)
 * ]
 */

if (!defined('WMPC_APP')) {
    http_response_code(403);
    exit;
}

$page = $page ?? [];
$pageTitle = $page['title'] ?? SITE_NAME;
$pageDescription = $page['description'] ?? '';
$pagePath = $page['path'] ?? '/';
$activeNav = $page['active'] ?? '';
$robots = $page['robots'] ?? 'index, follow, max-image-preview:large';
$canonical = ($page['canonical'] ?? true) ? site_url($pagePath) : '';
$ogImage = site_url('assets/images/og-image.jpg');
$bodyClass = $page['body_class'] ?? '';

send_security_headers();

$structuredData = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'        => 'Organization',
            '@id'          => SITE_URL . '/#organization',
            'name'         => COMPANY_NAME,
            'url'          => SITE_URL . '/',
            'logo'         => site_url('assets/images/logo.png'),
            'email'        => CONTACT_EMAIL,
            'sameAs'       => [LINKEDIN_URL],
            'address'      => ['@type' => 'PostalAddress', 'addressCountry' => 'NG'],
            'contactPoint' => [
                '@type'       => 'ContactPoint',
                'contactType' => 'customer support',
                'email'       => CONTACT_EMAIL,
            ],
        ],
        [
            '@type'     => 'WebSite',
            '@id'       => SITE_URL . '/#website',
            'name'      => SITE_NAME,
            'url'       => SITE_URL . '/',
            'publisher' => ['@id' => SITE_URL . '/#organization'],
        ],
    ],
];
?><!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($robots) ?>">
    <meta name="author" content="<?= e(COMPANY_NAME) ?>">
    <?php if ($canonical !== ''): ?>
    <link rel="canonical" href="<?= e($canonical) ?>">
    <?php endif; ?>

    <!-- Open Graph -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:url" content="<?= e($canonical !== '' ? $canonical : site_url('/')) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="<?= e(SITE_NAME . ' — platform under development by ' . COMPANY_NAME) ?>">
    <meta property="og:locale" content="en_GB">

    <!-- Twitter / X -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($pageTitle) ?>">
    <meta name="twitter:description" content="<?= e($pageDescription) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <!-- Icons -->
    <link rel="icon" href="/favicon.ico" sizes="16x16 32x32 48x48">
    <link rel="icon" href="<?= e(asset('images/favicon-32.png')) ?>" type="image/png" sizes="32x32">
    <link rel="apple-touch-icon" href="<?= e(asset('images/apple-touch-icon.png')) ?>">
    <link rel="manifest" href="/site.webmanifest">
    <meta name="theme-color" content="#e67817">

    <!-- Self-hosted fonts & styles (no external requests) -->
    <link rel="preload" href="/assets/fonts/inter-latin-400-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="/assets/fonts/sora-latin-700-normal.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
    <noscript><link rel="stylesheet" href="<?= e(asset('css/nojs.css')) ?>"></noscript>
    <script src="<?= e(asset('js/script.js')) ?>" defer></script>

    <script type="application/ld+json"><?= json_encode($structuredData, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?></script>
</head>
<body class="<?= e($bodyClass) ?>">
<a class="skip-link" href="#main">Skip to main content</a>

<div class="dev-bar" role="note">
    <div class="container dev-bar__inner">
        <span class="status-dot" aria-hidden="true"></span>
        <span><strong>WMPC is officially under development.</strong> <span class="dev-bar__more">Capabilities described on this website are planned and not yet available as live services.</span></span>
    </div>
</div>

<header class="site-header" id="top">
    <div class="container site-header__inner">
        <a class="brand" href="/">
            <picture>
                <source srcset="<?= e(asset('images/logo.webp')) ?>" type="image/webp">
                <img class="brand__logo" src="<?= e(asset('images/logo.png')) ?>" width="640" height="148"
                     alt="<?= e(SITE_NAME) ?> — home">
            </picture>
        </a>

        <button class="nav-toggle" type="button" aria-controls="site-nav" aria-expanded="false" aria-label="Open menu">
            <?= icon('bars', 'nav-toggle__open') ?>
            <?= icon('xmark', 'nav-toggle__close') ?>
        </button>

        <nav class="site-nav" id="site-nav" aria-label="Main navigation">
            <ul class="site-nav__list">
                <?php foreach (nav_items() as $item): ?>
                    <li>
                        <a class="site-nav__link<?= $activeNav === $item['key'] ? ' is-active' : '' ?>"
                           href="<?= e($item['href']) ?>"<?= $activeNav === $item['key'] ? ' aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <span class="status-pill" title="Development status">
                <span class="status-dot" aria-hidden="true"></span>
                Platform Under Development
            </span>
        </nav>
    </div>
</header>

<main id="main">
