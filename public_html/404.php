<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

http_response_code(404);

$page = [
    'title'       => 'Page Not Found — Windels Marketplace Community (WMPC)',
    'description' => 'The page you are looking for could not be found on the Windels Marketplace Community website.',
    'path'        => '/',
    'active'      => '',
    'robots'      => 'noindex, follow',
    'canonical'   => false,
];

require __DIR__ . '/includes/header.php';
?>

<section class="error-page" aria-labelledby="page-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container error-page__inner">
        <p class="error-page__code" aria-hidden="true">404</p>
        <h1 id="page-title">Page not found</h1>
        <p>The page you requested does not exist or is not available. It may have been moved, or the address may be incorrect.</p>
        <div class="hero__actions hero__actions--center">
            <a class="btn btn--primary" href="/"><?= icon('house') ?> Back to Home</a>
            <a class="btn btn--ghost" href="/contact">Contact Us</a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
