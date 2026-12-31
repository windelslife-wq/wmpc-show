<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title'       => 'About Us — Windels Innovations Limited & WMPC',
    'description' => 'Learn about Windels Innovations Limited, the Nigerian technology company developing Windels Marketplace Community (WMPC), a global digital commerce platform.',
    'path'        => '/about',
    'active'      => 'about',
];

$values = [
    ['icon' => 'handshake',     'title' => 'Transparency', 'text' => 'We communicate clearly about what WMPC is, what it will become and where development currently stands.'],
    ['icon' => 'user-shield',   'title' => 'Security',     'text' => 'Protecting the people and businesses who will rely on WMPC is a design requirement, not an afterthought.'],
    ['icon' => 'people-group',  'title' => 'Inclusion',    'text' => 'We want businesses of every size — from individual creators to manufacturers — to benefit from digital commerce.'],
    ['icon' => 'rocket',        'title' => 'Long-term thinking', 'text' => 'We are building durable infrastructure intended to scale responsibly over many years.'],
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero" aria-labelledby="page-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">About Us</span>
        </nav>
        <h1 class="page-hero__title" id="page-title">About WMPC</h1>
        <p class="page-hero__lead">
            Windels Marketplace Community is a global digital commerce platform under development by
            <?= e(COMPANY_NAME) ?>, a technology company based in <?= e(COMPANY_COUNTRY) ?>.
        </p>
    </div>
</section>

<section class="section" aria-labelledby="who-title">
    <div class="container split">
        <div class="split__text reveal">
            <p class="eyebrow">Who we are</p>
            <h2 class="section-title" id="who-title"><?= e(COMPANY_NAME) ?></h2>
            <p>
                <?= e(COMPANY_NAME) ?> is a <?= e(strtolower(COMPANY_BUSINESS_TYPE)) ?> company based in
                <?= e(COMPANY_COUNTRY) ?>. Our focus is building software infrastructure that helps businesses
                and individuals participate in the digital economy.
            </p>
            <p>
                Our flagship initiative is <strong><?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>)</strong> —
                a marketplace platform designed to connect buyers, vendors, manufacturers, suppliers and
                digital product creators through a single, integrated commerce ecosystem.
            </p>
        </div>
        <div class="info-card reveal">
            <h3 class="info-card__title">Company at a glance</h3>
            <dl class="info-list">
                <div><dt><?= icon('building') ?> Company</dt><dd><?= e(COMPANY_NAME) ?></dd></div>
                <div><dt><?= icon('rocket') ?> Product</dt><dd><?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>)</dd></div>
                <div><dt><?= icon('flag') ?> Country</dt><dd><?= e(COMPANY_COUNTRY) ?></dd></div>
                <div><dt><?= icon('briefcase') ?> Business Type</dt><dd><?= e(COMPANY_BUSINESS_TYPE) ?></dd></div>
                <div><dt><?= icon('clock') ?> Status</dt><dd><span class="tag tag--status"><span class="status-dot" aria-hidden="true"></span><?= e(DEVELOPMENT_STATUS) ?></span></dd></div>
                <div><dt><?= icon('envelope') ?> Email</dt><dd><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></dd></div>
                <div><dt><?= icon('globe') ?> Website</dt><dd><a href="<?= e(SITE_URL . '/') ?>"><?= e(SITE_DOMAIN) ?></a></dd></div>
                <div><dt><?= icon('linkedin-in') ?> LinkedIn</dt><dd><a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">Windels Marketplace Community<span class="visually-hidden"> (opens in a new tab)</span></a></dd></div>
            </dl>
        </div>
    </div>
</section>

<section class="section section--muted" aria-labelledby="mv-title">
    <div class="container">
        <header class="section-head reveal">
            <p class="eyebrow">Mission &amp; Vision</p>
            <h2 class="section-title" id="mv-title">Why we are building WMPC.</h2>
        </header>
        <div class="two-col">
            <article class="statement-card reveal">
                <span class="statement-card__icon"><?= icon('bullseye') ?></span>
                <h3>Our Mission</h3>
                <p>
                    To build a unified marketplace infrastructure that supports businesses and individuals in
                    selling, sourcing and distributing physical and digital products — securely, efficiently and
                    across borders.
                </p>
            </article>
            <article class="statement-card statement-card--dark reveal">
                <span class="statement-card__icon"><?= icon('eye') ?></span>
                <h3>Our Vision</h3>
                <p>
                    To develop a scalable global marketplace that makes it easier for businesses, manufacturers,
                    vendors and customers to participate in international digital commerce.
                </p>
            </article>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="building-title">
    <div class="container">
        <header class="section-head reveal">
            <p class="eyebrow">What we are building</p>
            <h2 class="section-title" id="building-title">One ecosystem for digital commerce.</h2>
            <p class="section-lead">
                WMPC is being designed as an integrated platform. The capabilities below are
                <strong>planned or in development</strong> and are not yet available as live services.
            </p>
        </header>
        <ul class="check-grid reveal">
            <li><?= icon('check') ?> Global e-commerce marketplace</li>
            <li><?= icon('check') ?> Vendor and merchant management</li>
            <li><?= icon('check') ?> Manufacturer and supplier integration</li>
            <li><?= icon('check') ?> Digital products marketplace</li>
            <li><?= icon('check') ?> Digital licensing and activation infrastructure</li>
            <li><?= icon('check') ?> Global delivery and logistics integration</li>
            <li><?= icon('check') ?> Secure payment infrastructure</li>
            <li><?= icon('check') ?> Technology and business automation</li>
        </ul>
        <p class="center reveal"><a class="link-arrow" href="/#development">View all development areas <?= icon('arrow-right') ?></a></p>
    </div>
</section>

<section class="section section--dark" aria-labelledby="values-title">
    <div class="container">
        <header class="section-head section-head--light reveal">
            <p class="eyebrow eyebrow--light">Our principles</p>
            <h2 class="section-title" id="values-title">How we work.</h2>
        </header>
        <div class="pillars pillars--four">
            <?php foreach ($values as $v): ?>
                <article class="pillar reveal">
                    <?= icon($v['icon']) ?>
                    <h3><?= e($v['title']) ?></h3>
                    <p><?= e($v['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="status-title">
    <div class="container narrow">
        <div class="status-card reveal">
            <span class="status-card__icon"><?= icon('triangle-exclamation') ?></span>
            <div>
                <h2 id="status-title">Current development status</h2>
                <p>
                    WMPC is <strong>officially under development</strong>. The marketplace is not yet open to
                    buyers or vendors, and no payments, product sales, licensing or delivery services are
                    currently provided through this website. This site exists to introduce
                    <?= e(COMPANY_NAME) ?> and the WMPC platform to the public, partners and organisations
                    reviewing our company.
                </p>
                <a class="btn btn--primary" href="/contact">Contact Our Team <?= icon('arrow-right') ?></a>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
