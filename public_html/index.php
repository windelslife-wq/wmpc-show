<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title'       => 'Windels Marketplace Community (WMPC) — Building the Future of Global Digital Commerce',
    'description' => 'WMPC is a global marketplace platform under development by Windels Innovations Limited, Nigeria — connecting buyers, vendors, manufacturers, suppliers and digital product creators.',
    'path'        => '/',
    'active'      => 'home',
    'body_class'  => 'page-home',
];

$developmentAreas = [
    ['icon' => 'store',            'title' => 'Global E-commerce Marketplace',              'text' => 'A unified marketplace where buyers can discover and purchase products from verified sellers across multiple regions.'],
    ['icon' => 'users-gear',       'title' => 'Vendor and Merchant Management',             'text' => 'Tools for vendors and merchants to onboard, manage storefronts, list products and track orders from one dashboard.'],
    ['icon' => 'industry',         'title' => 'Manufacturer and Supplier Integration',      'text' => 'Direct channels that connect manufacturers and suppliers with vendors and businesses to simplify sourcing.'],
    ['icon' => 'cloud-arrow-down', 'title' => 'Digital Products Marketplace',               'text' => 'A dedicated space for creators to distribute software, digital content and other downloadable products.'],
    ['icon' => 'key',              'title' => 'Digital Licensing and Activation Infrastructure', 'text' => 'Infrastructure for issuing, managing and validating licences and activation keys for digital products.'],
    ['icon' => 'truck-fast',       'title' => 'Global Delivery and Logistics Integration',  'text' => 'Planned integrations with delivery and logistics providers to support fulfilment and shipment tracking.'],
    ['icon' => 'shield-halved',    'title' => 'Secure Payment Infrastructure',              'text' => 'A payment layer designed around secure, reliable transaction processing through established payment providers.'],
    ['icon' => 'gears',            'title' => 'Technology and Business Automation',         'text' => 'Automation of routine marketplace and business workflows to help participants operate more efficiently.'],
];

$techPillars = [
    ['icon' => 'layer-group',  'title' => 'Scalable Infrastructure',  'text' => 'An architecture planned to grow with demand, supporting increasing numbers of users, vendors and transactions.'],
    ['icon' => 'user-shield',  'title' => 'Application Security',     'text' => 'Security considered from the start — secure coding practices, access control and protection of user data.'],
    ['icon' => 'globe',        'title' => 'Global Accessibility',     'text' => 'Designed to be usable across regions, devices and network conditions, including mobile-first experiences.'],
    ['icon' => 'gauge-high',   'title' => 'Performance Optimisation', 'text' => 'Fast page loads and responsive interfaces through efficient code, caching and content delivery.'],
    ['icon' => 'lock',         'title' => 'Secure Transactions',      'text' => 'Encrypted connections and careful handling of transaction data throughout the purchase journey.'],
    ['icon' => 'plug',         'title' => 'Modern API Integrations',  'text' => 'An API-driven approach that allows the platform to connect with payment, logistics and business services.'],
];

$audiences = [
    ['icon' => 'cart-shopping', 'label' => 'Buyers'],
    ['icon' => 'store',         'label' => 'Vendors'],
    ['icon' => 'industry',      'label' => 'Manufacturers'],
    ['icon' => 'boxes-stacked', 'label' => 'Suppliers'],
    ['icon' => 'lightbulb',     'label' => 'Digital Creators'],
];

require __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero" aria-labelledby="hero-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container hero__grid">
        <div class="hero__content">
            <p class="badge badge--status reveal">
                <span class="status-dot" aria-hidden="true"></span>
                Officially Under Development
            </p>
            <h1 class="hero__title reveal" id="hero-title">
                Building the future of <span class="text-gradient">global digital commerce.</span>
            </h1>
            <p class="hero__lead reveal">
                Windels Marketplace Community (WMPC) is an ambitious global marketplace platform being
                developed by Windels Innovations Limited to connect buyers, vendors, manufacturers,
                suppliers and digital product creators through an integrated digital commerce ecosystem.
            </p>
            <div class="hero__actions reveal">
                <a class="btn btn--primary" href="#development">Explore the Platform <?= icon('arrow-right') ?></a>
                <a class="btn btn--ghost" href="/contact">Contact Us</a>
            </div>
            <dl class="hero__facts reveal">
                <div><dt>Company</dt><dd><?= e(COMPANY_NAME) ?></dd></div>
                <div><dt>Country</dt><dd><?= e(COMPANY_COUNTRY) ?></dd></div>
                <div><dt>Status</dt><dd class="text-amber"><?= e(DEVELOPMENT_STATUS) ?></dd></div>
            </dl>
        </div>

        <figure class="hero__visual reveal">
            <div class="device">
                <div class="device__bar" aria-hidden="true"><span></span><span></span><span></span><em><?= e(SITE_DOMAIN) ?></em></div>
                <picture>
                    <source srcset="<?= e(asset('images/marketplace-preview.webp')) ?>" type="image/webp">
                    <img src="<?= e(asset('images/marketplace-preview.png')) ?>" width="1200" height="800"
                         alt="Concept design of the WMPC marketplace interface, currently under development"
                         fetchpriority="high">
                </picture>
            </div>
            <figcaption>Concept interface — for illustration only. The platform is under development.</figcaption>
        </figure>
    </div>
</section>

<!-- WHO IT CONNECTS -->
<section class="audience" aria-label="Who WMPC is being built for">
    <div class="container">
        <p class="audience__label">Being built to connect</p>
        <ul class="audience__list">
            <?php foreach ($audiences as $a): ?>
                <li><?= icon($a['icon']) ?><span><?= e($a['label']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>

<!-- ABOUT -->
<section class="section" id="about" aria-labelledby="about-title">
    <div class="container split">
        <div class="split__text reveal">
            <p class="eyebrow">About WMPC</p>
            <h2 class="section-title" id="about-title">A technology-driven marketplace initiative for global commerce.</h2>
            <p>
                Windels Marketplace Community is a technology-driven marketplace initiative focused on
                building an integrated platform for global commerce.
            </p>
            <p>
                The platform is being developed to support businesses and individuals through a unified
                marketplace infrastructure — bringing commerce, digital products, logistics and payments
                together in one ecosystem.
            </p>
            <a class="link-arrow" href="/about">Learn more about WMPC <?= icon('arrow-right') ?></a>
        </div>
        <div class="split__cards">
            <article class="mini-card reveal">
                <span class="mini-card__icon"><?= icon('people-group') ?></span>
                <h3>Community-focused</h3>
                <p>Designed for businesses and individuals of every size to participate in digital trade.</p>
            </article>
            <article class="mini-card reveal">
                <span class="mini-card__icon"><?= icon('diagram-project') ?></span>
                <h3>Integrated ecosystem</h3>
                <p>One infrastructure connecting marketplace, vendors, suppliers and digital products.</p>
            </article>
            <article class="mini-card reveal">
                <span class="mini-card__icon"><?= icon('globe') ?></span>
                <h3>Global ambition</h3>
                <p>Developed in Nigeria with the goal of serving participants internationally.</p>
            </article>
            <article class="mini-card reveal">
                <span class="mini-card__icon"><?= icon('handshake') ?></span>
                <h3>Built on trust</h3>
                <p>Transparency about our progress and a strong focus on security and reliability.</p>
            </article>
        </div>
    </div>
</section>

<!-- VISION -->
<section class="section section--dark" id="vision" aria-labelledby="vision-title">
    <div class="container">
        <div class="vision reveal">
            <span class="vision__icon"><?= icon('eye') ?></span>
            <p class="eyebrow eyebrow--light">Our Vision</p>
            <h2 class="vision__statement" id="vision-title">
                To develop a scalable global marketplace that makes it easier for businesses,
                manufacturers, vendors and customers to participate in international digital commerce.
            </h2>
        </div>
        <div class="pillars">
            <article class="pillar reveal">
                <?= icon('compass') ?>
                <h3>Accessible</h3>
                <p>Lowering the barriers for businesses and individuals to reach new markets.</p>
            </article>
            <article class="pillar reveal">
                <?= icon('chart-line') ?>
                <h3>Scalable</h3>
                <p>Engineered to grow from early adopters to a global participant base.</p>
            </article>
            <article class="pillar reveal">
                <?= icon('fingerprint') ?>
                <h3>Trustworthy</h3>
                <p>Security, transparency and reliability at the core of every capability.</p>
            </article>
        </div>
    </div>
</section>

<!-- DEVELOPMENT AREAS -->
<section class="section section--muted" id="development" aria-labelledby="development-title">
    <div class="container">
        <header class="section-head reveal">
            <p class="eyebrow">Platform Development Areas</p>
            <h2 class="section-title" id="development-title">What we are building.</h2>
            <p class="section-lead">
                The following capabilities are <strong>planned or currently in development</strong>.
                They are not yet operational services and are presented to explain the scope of the WMPC platform.
            </p>
        </header>

        <div class="cards-grid">
            <?php foreach ($developmentAreas as $i => $area): ?>
                <article class="feature-card reveal">
                    <div class="feature-card__top">
                        <span class="feature-card__icon"><?= icon($area['icon']) ?></span>
                        <span class="tag tag--planned"><?= icon('clock') ?> Planned</span>
                    </div>
                    <span class="feature-card__num"><?= e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)) ?></span>
                    <h3><?= e($area['title']) ?></h3>
                    <p><?= e($area['text']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="notice reveal">
            <?= icon('circle-info') ?>
            <span>All development areas listed above are planned or developing capabilities of WMPC. No marketplace,
            payment, licensing or logistics services are currently offered to the public.</span>
        </p>
    </div>
</section>

<!-- TECHNOLOGY -->
<section class="section" id="technology" aria-labelledby="technology-title">
    <div class="container">
        <header class="section-head reveal">
            <p class="eyebrow">Technology Infrastructure</p>
            <h2 class="section-title" id="technology-title">Engineered for scale, security and speed.</h2>
            <p class="section-lead">
                WMPC is being developed with an emphasis on the engineering principles below. They guide our
                architecture and development decisions as the platform takes shape.
            </p>
        </header>

        <div class="tech-grid">
            <?php foreach ($techPillars as $pillar): ?>
                <article class="tech-card reveal">
                    <span class="tech-card__icon"><?= icon($pillar['icon']) ?></span>
                    <div>
                        <h3><?= e($pillar['title']) ?></h3>
                        <p><?= e($pillar['text']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <p class="fine-print reveal">
            These are development principles, not claims of certification. WMPC does not currently claim any
            third-party certifications, partnerships or completed integrations.
        </p>
    </div>
</section>

<!-- COMPANY INFORMATION -->
<section class="section section--muted" id="company" aria-labelledby="company-title">
    <div class="container split split--center">
        <div class="split__text reveal">
            <p class="eyebrow">Company Information</p>
            <h2 class="section-title" id="company-title">The company behind WMPC.</h2>
            <p>
                WMPC is developed and owned by <?= e(COMPANY_NAME) ?>, a technology and digital commerce
                company based in <?= e(COMPANY_COUNTRY) ?>. This website is the official public presence for
                the company and the WMPC platform while development is in progress.
            </p>
            <a class="btn btn--primary" href="/contact">Get in Touch <?= icon('paper-plane') ?></a>
        </div>
        <div class="info-card reveal">
            <dl class="info-list">
                <div><dt><?= icon('building') ?> Company</dt><dd><?= e(COMPANY_NAME) ?></dd></div>
                <div><dt><?= icon('rocket') ?> Product</dt><dd><?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>)</dd></div>
                <div><dt><?= icon('flag') ?> Country</dt><dd><?= e(COMPANY_COUNTRY) ?></dd></div>
                <div><dt><?= icon('briefcase') ?> Business Type</dt><dd><?= e(COMPANY_BUSINESS_TYPE) ?></dd></div>
                <div><dt><?= icon('clock') ?> Development Status</dt><dd><span class="tag tag--status"><span class="status-dot" aria-hidden="true"></span><?= e(DEVELOPMENT_STATUS) ?></span></dd></div>
                <div><dt><?= icon('envelope') ?> Email</dt><dd><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></dd></div>
                <div><dt><?= icon('globe') ?> Website</dt><dd><a href="<?= e(SITE_URL . '/') ?>"><?= e(SITE_DOMAIN) ?></a></dd></div>
                <div><dt><?= icon('linkedin-in') ?> LinkedIn</dt><dd><a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">Windels Marketplace Community<span class="visually-hidden"> (opens in a new tab)</span></a></dd></div>
            </dl>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta" aria-labelledby="cta-title">
    <div class="container cta__inner reveal">
        <div>
            <h2 id="cta-title">Interested in WMPC?</h2>
            <p>For business enquiries, partnership discussions or verification requests, contact our team.</p>
        </div>
        <div class="cta__actions">
            <a class="btn btn--light" href="/contact">Contact Us <?= icon('arrow-right') ?></a>
            <a class="btn btn--outline-light" href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= icon('envelope') ?> <?= e(CONTACT_EMAIL) ?></a>
            <a class="btn btn--outline-light" href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer"><?= icon('linkedin-in') ?> Follow on LinkedIn<span class="visually-hidden"> (opens in a new tab)</span></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
