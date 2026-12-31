<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title'       => 'Privacy Policy — Windels Marketplace Community (WMPC)',
    'description' => 'Privacy Policy for the Windels Marketplace Community (WMPC) website operated by Windels Innovations Limited. How we collect, use and protect your information.',
    'path'        => '/privacy',
    'active'      => '',
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact" aria-labelledby="page-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Privacy Policy</span>
        </nav>
        <h1 class="page-hero__title" id="page-title">Privacy Policy</h1>
        <p class="page-hero__lead">Last updated: <?= e(LEGAL_LAST_UPDATED) ?></p>
    </div>
</section>

<section class="section">
    <div class="container legal-layout">
        <nav class="legal-toc" aria-label="On this page">
            <p class="legal-toc__title">On this page</p>
            <ol>
                <li><a href="#who-we-are">Who we are</a></li>
                <li><a href="#information">Information we collect</a></li>
                <li><a href="#use">How we use information</a></li>
                <li><a href="#legal-basis">Legal basis</a></li>
                <li><a href="#cookies">Cookies</a></li>
                <li><a href="#sharing">Sharing of information</a></li>
                <li><a href="#retention">Data retention</a></li>
                <li><a href="#security">Security</a></li>
                <li><a href="#rights">Your rights</a></li>
                <li><a href="#children">Children</a></li>
                <li><a href="#changes">Changes to this policy</a></li>
                <li><a href="#contact">Contact us</a></li>
            </ol>
        </nav>

        <article class="legal-content">
            <p class="legal-intro">
                This Privacy Policy explains how <?= e(COMPANY_NAME) ?> (“we”, “us”, “our”) collects, uses and
                protects personal information when you visit <?= e(SITE_DOMAIN) ?> (the “Website”), the
                informational website for <?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>).
            </p>

            <h2 id="who-we-are">1. Who we are</h2>
            <p>
                The Website is operated by <?= e(COMPANY_NAME) ?>, a technology and digital commerce company based
                in <?= e(COMPANY_COUNTRY) ?>. WMPC is currently under development; the Website provides information
                about the company and the platform and does not offer marketplace, payment or account services.
            </p>

            <h2 id="information">2. Information we collect</h2>
            <p>We collect only limited information:</p>
            <ul>
                <li><strong>Information you provide:</strong> when you use our contact form or email us, we receive your name, email address, subject, message and any other details you choose to share.</li>
                <li><strong>Technical information:</strong> like most websites, our hosting and security infrastructure automatically records standard server log data such as IP address, browser type, pages requested, referring page and date and time of access.</li>
            </ul>
            <p>We do not knowingly collect sensitive personal data, and we do not collect payment information through this Website.</p>

            <h2 id="use">3. How we use information</h2>
            <ul>
                <li>To respond to your enquiries and communicate with you.</li>
                <li>To operate, maintain, secure and improve the Website.</li>
                <li>To detect and prevent spam, abuse and security threats.</li>
                <li>To comply with applicable legal obligations.</li>
            </ul>
            <p>We do not sell your personal information, and we do not use it for automated decision-making.</p>

            <h2 id="legal-basis">4. Legal basis</h2>
            <p>
                We process personal data in line with applicable data protection laws, including the Nigeria Data
                Protection Act 2023. Our lawful bases are your consent (for example, when you contact us), our
                legitimate interests in operating and securing the Website, and compliance with legal obligations.
            </p>

            <h2 id="cookies">5. Cookies</h2>
            <p>
                The Website does not use advertising or third-party tracking cookies. The contact page sets a
                single, strictly necessary session cookie used to protect the contact form against spam and
                forged submissions; it expires when you close your browser. Our infrastructure providers may set
                strictly necessary security cookies to protect the Website from malicious traffic.
            </p>

            <h2 id="sharing">6. Sharing of information</h2>
            <p>We share information only where necessary:</p>
            <ul>
                <li>With service providers that host, deliver, secure or support the Website and our email, acting on our behalf.</li>
                <li>Where required by law, regulation, legal process or a lawful request from a public authority.</li>
                <li>To protect the rights, safety and security of our company, users or the public.</li>
            </ul>
            <p>Where information is processed outside Nigeria by service providers, we take reasonable steps to ensure it remains appropriately protected.</p>

            <h2 id="retention">7. Data retention</h2>
            <p>
                We keep contact enquiries only as long as needed to respond and for reasonable record-keeping, after
                which they are deleted. Server logs are retained for a limited period for security and operational
                purposes.
            </p>

            <h2 id="security">8. Security</h2>
            <p>
                We use reasonable technical and organisational measures to protect personal information, including
                encrypted HTTPS connections and protections against spam and unauthorised access. No method of
                transmission or storage is completely secure, but we work to protect your information.
            </p>

            <h2 id="rights">9. Your rights</h2>
            <p>Subject to applicable law, you may have the right to:</p>
            <ul>
                <li>Request access to the personal data we hold about you.</li>
                <li>Request correction of inaccurate or incomplete data.</li>
                <li>Request deletion of your data.</li>
                <li>Object to or restrict certain processing, or withdraw consent.</li>
                <li>Lodge a complaint with the Nigeria Data Protection Commission.</li>
            </ul>
            <p>To exercise these rights, email <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a>.</p>

            <h2 id="children">10. Children</h2>
            <p>The Website is not directed at children under 18, and we do not knowingly collect their personal information.</p>

            <h2 id="changes">11. Changes to this policy</h2>
            <p>
                We may update this Privacy Policy as the Website and WMPC develop. Changes will be posted on this
                page with an updated “Last updated” date. A separate privacy policy will apply to the WMPC platform
                when it launches.
            </p>

            <h2 id="contact">12. Contact us</h2>
            <address class="legal-address">
                <strong><?= e(COMPANY_NAME) ?></strong><br>
                <?= e(COMPANY_COUNTRY) ?><br>
                Email: <a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a><br>
                Website: <a href="<?= e(SITE_URL . '/') ?>"><?= e(SITE_DOMAIN) ?></a><br>
                LinkedIn: <a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">Windels Marketplace Community<span class="visually-hidden"> (opens in a new tab)</span></a>
            </address>
        </article>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
