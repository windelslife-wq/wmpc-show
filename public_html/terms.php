<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

$page = [
    'title'       => 'Terms of Use — Windels Marketplace Community (WMPC)',
    'description' => 'Terms of Use for the Windels Marketplace Community (WMPC) website operated by Windels Innovations Limited, Nigeria.',
    'path'        => '/terms',
    'active'      => '',
];

require __DIR__ . '/includes/header.php';
?>

<section class="page-hero page-hero--compact" aria-labelledby="page-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Terms of Use</span>
        </nav>
        <h1 class="page-hero__title" id="page-title">Terms of Use</h1>
        <p class="page-hero__lead">Last updated: <?= e(LEGAL_LAST_UPDATED) ?></p>
    </div>
</section>

<section class="section">
    <div class="container legal-layout">
        <nav class="legal-toc" aria-label="On this page">
            <p class="legal-toc__title">On this page</p>
            <ol>
                <li><a href="#acceptance">Acceptance of terms</a></li>
                <li><a href="#status">Development status</a></li>
                <li><a href="#use">Use of the Website</a></li>
                <li><a href="#ip">Intellectual property</a></li>
                <li><a href="#communications">Communications</a></li>
                <li><a href="#third-party">Third-party links</a></li>
                <li><a href="#disclaimer">Disclaimer</a></li>
                <li><a href="#liability">Limitation of liability</a></li>
                <li><a href="#indemnity">Indemnity</a></li>
                <li><a href="#law">Governing law</a></li>
                <li><a href="#changes">Changes to these terms</a></li>
                <li><a href="#contact">Contact us</a></li>
            </ol>
        </nav>

        <article class="legal-content">
            <p class="legal-intro">
                These Terms of Use govern your access to and use of <?= e(SITE_DOMAIN) ?> (the “Website”),
                operated by <?= e(COMPANY_NAME) ?> (“we”, “us”, “our”). Please read them carefully.
            </p>

            <h2 id="acceptance">1. Acceptance of terms</h2>
            <p>By accessing or using the Website, you agree to these Terms of Use and our <a href="/privacy">Privacy Policy</a>. If you do not agree, please do not use the Website.</p>

            <h2 id="status">2. Development status</h2>
            <p>
                <?= e(SITE_NAME) ?> (<?= e(SITE_SHORT_NAME) ?>) is <strong>currently under development</strong>.
                The Website is informational only. No marketplace, vendor accounts, product sales, payments,
                digital licensing, logistics or other commercial services are currently offered through it.
                Features described on the Website are planned or developing capabilities; their scope, design and
                availability may change, and nothing on the Website is a commitment to deliver any feature by a
                particular date.
            </p>
            <p>Separate terms will apply to the WMPC platform when it becomes available.</p>

            <h2 id="use">3. Use of the Website</h2>
            <p>You agree to use the Website lawfully and not to:</p>
            <ul>
                <li>Attempt to gain unauthorised access to the Website, its servers or related systems.</li>
                <li>Interfere with or disrupt the Website, including by introducing malware or excessive automated traffic.</li>
                <li>Use the contact form to send spam, unlawful, abusive or misleading content.</li>
                <li>Impersonate any person or misrepresent your affiliation with any person or organisation.</li>
                <li>Copy, scrape or reuse Website content in breach of these Terms.</li>
            </ul>

            <h2 id="ip">4. Intellectual property</h2>
            <p>
                The Website and its content — including text, graphics, logos, the names “Windels”, “Windels
                Marketplace Community” and “WMPC”, and the design of the Website — are owned by or licensed to
                <?= e(COMPANY_NAME) ?>. You may view and share links to the Website for personal or informational
                purposes. Any other use requires our prior written permission.
            </p>

            <h2 id="communications">5. Communications</h2>
            <p>
                Information you send us through the contact form or by email is handled in accordance with our
                <a href="/privacy">Privacy Policy</a>. Please do not send confidential or sensitive information
                unless we have agreed a secure method for doing so.
            </p>

            <h2 id="third-party">6. Third-party links</h2>
            <p>The Website may contain links to third-party websites. We do not control and are not responsible for their content, policies or practices.</p>

            <h2 id="disclaimer">7. Disclaimer</h2>
            <p>
                The Website is provided on an “as is” and “as available” basis. While we aim to keep information
                accurate and current, we make no warranties, express or implied, about the completeness, accuracy,
                reliability or availability of the Website or its content.
            </p>

            <h2 id="liability">8. Limitation of liability</h2>
            <p>
                To the fullest extent permitted by law, <?= e(COMPANY_NAME) ?> shall not be liable for any indirect,
                incidental, special or consequential loss or damage arising from your use of, or inability to use,
                the Website or reliance on its content.
            </p>

            <h2 id="indemnity">9. Indemnity</h2>
            <p>You agree to indemnify <?= e(COMPANY_NAME) ?> against claims, losses and expenses arising from your breach of these Terms or misuse of the Website.</p>

            <h2 id="law">10. Governing law</h2>
            <p>These Terms are governed by the laws of the Federal Republic of Nigeria. Any dispute shall be subject to the jurisdiction of the courts of Nigeria.</p>

            <h2 id="changes">11. Changes to these terms</h2>
            <p>We may update these Terms from time to time. Changes take effect when posted on this page with an updated “Last updated” date.</p>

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
