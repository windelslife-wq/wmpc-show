<?php
/**
 * Site footer.
 */

if (!defined('WMPC_APP')) {
    http_response_code(403);
    exit;
}
?>
</main>

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <a class="brand brand--footer" href="/" aria-label="<?= e(SITE_NAME) ?> — home">
                    <img class="brand__logo" src="<?= e(asset('images/logo.png')) ?>" width="44" height="44" alt="" loading="lazy">
                    <span class="brand__text">
                        <span class="brand__name"><?= e(SITE_NAME) ?></span>
                        <span class="brand__sub">by <?= e(COMPANY_NAME) ?></span>
                    </span>
                </a>
                <p class="footer-about">
                    <?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>) is a global digital commerce platform
                    currently under development by <?= e(COMPANY_NAME) ?>, <?= e(COMPANY_COUNTRY) ?>.
                </p>
                <span class="status-pill status-pill--footer">
                    <span class="status-dot" aria-hidden="true"></span>
                    Platform Under Development
                </span>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Explore</h2>
                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/about">About WMPC</a></li>
                    <li><a href="/#vision">Our Vision</a></li>
                    <li><a href="/#development">Development Areas</a></li>
                    <li><a href="/#technology">Technology</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Company</h2>
                <ul class="footer-links">
                    <li><a href="/about">About Us</a></li>
                    <li><a href="/contact">Contact Us</a></li>
                    <li><a href="/privacy">Privacy Policy</a></li>
                    <li><a href="/terms">Terms of Use</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Contact</h2>
                <ul class="footer-contact">
                    <li><?= icon('building') ?><span><?= e(COMPANY_NAME) ?></span></li>
                    <li><?= icon('envelope') ?><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></li>
                    <li><?= icon('globe') ?><a href="<?= e(SITE_URL . '/') ?>"><?= e(SITE_DOMAIN) ?></a></li>
                    <li><?= icon('location-dot') ?><span><?= e(COMPANY_COUNTRY) ?></span></li>
                </ul>
            </div>
        </div>

        <div class="footer-bottom">
            <p>&copy; <?= e(date('Y')) ?> <?= e(COMPANY_NAME) ?>. All rights reserved.</p>
            <p class="footer-note">WMPC is under development. Features described are planned capabilities and are not yet operational services.</p>
        </div>
    </div>
</footer>

<a class="back-to-top" href="#top" aria-label="Back to top"><?= icon('arrow-up') ?></a>
</body>
</html>
