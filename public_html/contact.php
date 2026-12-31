<?php
define('WMPC_APP', true);
require __DIR__ . '/includes/bootstrap.php';

start_secure_session();

/* ---------------------------------------------------------------------
 * Helpers (contact form only)
 * ------------------------------------------------------------------- */

function text_length(string $value): int
{
    return function_exists('mb_strlen') ? mb_strlen($value, 'UTF-8') : strlen($value);
}

/** Single-line field: trims, removes control characters and line breaks (prevents header injection). */
function clean_line(mixed $value): string
{
    $value = is_string($value) ? $value : '';
    $value = preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $value) ?? '';
    $value = preg_replace('/\s{2,}/u', ' ', $value) ?? '';

    return trim($value);
}

/** Multi-line field: keeps line breaks, removes other control characters. */
function clean_text(mixed $value): string
{
    $value = is_string($value) ? $value : '';
    $value = str_replace(["\r\n", "\r"], "\n", $value);
    $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

    return trim($value);
}

function encode_header(string $value): string
{
    return '=?UTF-8?B?' . base64_encode($value) . '?=';
}

/**
 * File-based rate limit per visitor IP (no database required).
 * Returns true if the visitor is still allowed to submit.
 */
function rate_limit_allows(string $ip, bool $record): bool
{
    $file = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR
        . 'wmpc_rl_' . hash('sha256', $ip . '|' . SITE_URL) . '.json';
    $now = time();

    $handle = @fopen($file, 'c+');
    if ($handle === false) {
        return true; // Fail open: session-based limits still apply.
    }

    flock($handle, LOCK_EX);
    $raw = stream_get_contents($handle);
    $hits = json_decode($raw ?: '[]', true);
    $hits = is_array($hits) ? array_values(array_filter($hits, static fn ($t) => is_int($t) && $t > $now - 3600)) : [];

    $allowed = count($hits) < CONTACT_MAX_PER_HOUR;
    if ($allowed && $record) {
        $hits[] = $now;
    }

    ftruncate($handle, 0);
    rewind($handle);
    fwrite($handle, json_encode($hits));
    fflush($handle);
    flock($handle, LOCK_UN);
    fclose($handle);

    return $allowed;
}

/* ---------------------------------------------------------------------
 * Request handling
 * ------------------------------------------------------------------- */

$fields = ['name' => '', 'email' => '', 'subject' => '', 'message' => ''];
$errors = [];
$formError = '';
$success = false;

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $fields['name'] = clean_line($_POST['name'] ?? '');
    $fields['email'] = clean_line($_POST['email'] ?? '');
    $fields['subject'] = clean_line($_POST['subject'] ?? '');
    $fields['message'] = clean_text($_POST['message'] ?? '');

    $token = is_string($_POST['csrf_token'] ?? null) ? $_POST['csrf_token'] : '';
    $honeypot = is_string($_POST['website'] ?? null) ? trim($_POST['website']) : 'x';
    $startedAt = (int) ($_SESSION['form_started_at'] ?? 0);
    $elapsed = time() - $startedAt;

    if (!hash_equals((string) $_SESSION['csrf_token'], $token)) {
        $formError = 'Your session has expired. Please submit the form again.';
    } elseif ($honeypot !== '') {
        // Bot filled the hidden field: pretend success, send nothing.
        $_SESSION['contact_flash'] = 'success';
        header('Location: /contact', true, 303);
        exit;
    } elseif ($startedAt === 0 || $elapsed < CONTACT_MIN_SECONDS || $elapsed > 7200) {
        $formError = 'We could not verify your submission. Please wait a moment and try again.';
    } elseif (((int) ($_SESSION['contact_sent_count'] ?? 0)) >= 3 || !rate_limit_allows(client_ip(), false)) {
        $formError = 'You have sent several messages recently. Please try again later or email us directly at ' . CONTACT_EMAIL . '.';
    } else {
        // Field validation
        $nameLength = text_length($fields['name']);
        if ($nameLength < 2 || $nameLength > 100) {
            $errors['name'] = 'Please enter your name (2–100 characters).';
        } elseif (preg_match('~(https?://|www\.|<|>)~i', $fields['name'])) {
            $errors['name'] = 'Your name must not contain links or special characters.';
        }

        if ($fields['email'] === '' || strlen($fields['email']) > 254 || !filter_var($fields['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Please enter a valid email address.';
        }

        $subjectLength = text_length($fields['subject']);
        if ($subjectLength < 3 || $subjectLength > 150) {
            $errors['subject'] = 'Please enter a subject (3–150 characters).';
        }

        $messageLength = text_length($fields['message']);
        if ($messageLength < 20 || $messageLength > 5000) {
            $errors['message'] = 'Please enter a message between 20 and 5,000 characters.';
        } elseif (preg_match_all('~(https?://|www\.)~i', $fields['message']) > 3 || preg_match('~(\[url=|<a\s+href)~i', $fields['message'])) {
            $errors['message'] = 'Your message contains too many links. Please remove some and try again.';
        }

        if (!$errors) {
            $body = "New message from the WMPC website contact form\n"
                . str_repeat('=', 48) . "\n\n"
                . 'Name:    ' . $fields['name'] . "\n"
                . 'Email:   ' . $fields['email'] . "\n"
                . 'Subject: ' . $fields['subject'] . "\n"
                . 'Date:    ' . gmdate('Y-m-d H:i:s') . " UTC\n"
                . 'IP:      ' . client_ip() . "\n\n"
                . "Message:\n" . str_repeat('-', 48) . "\n"
                . $fields['message'] . "\n";

            $headers = [
                'From'                      => encode_header(MAIL_FROM_NAME) . ' <' . MAIL_FROM . '>',
                'Reply-To'                  => $fields['email'],
                'MIME-Version'              => '1.0',
                'Content-Type'              => 'text/plain; charset=UTF-8',
                'Content-Transfer-Encoding' => '8bit',
                'X-Auto-Response-Suppress'  => 'All',
            ];

            $sent = false;
            if (function_exists('mail')) {
                $params = filter_var(MAIL_FROM, FILTER_VALIDATE_EMAIL) ? '-f' . MAIL_FROM : '';
                $sent = @mail(
                    CONTACT_EMAIL,
                    encode_header('[WMPC Website] ' . $fields['subject']),
                    $body,
                    $headers,
                    $params
                );
            }

            if ($sent) {
                rate_limit_allows(client_ip(), true);
                $_SESSION['contact_sent_count'] = ((int) ($_SESSION['contact_sent_count'] ?? 0)) + 1;
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $_SESSION['contact_flash'] = 'success';
                header('Location: /contact', true, 303);
                exit;
            }

            error_log('WMPC contact form: mail() failed to send message.');
            $formError = 'Sorry, your message could not be sent at this time. Please email us directly at ' . CONTACT_EMAIL . '.';
        } else {
            $formError = 'Please correct the highlighted fields and try again.';
        }
    }
}

if (($_SESSION['contact_flash'] ?? '') === 'success') {
    $success = true;
    unset($_SESSION['contact_flash']);
}

// Start the timer used by the anti-spam time check.
$_SESSION['form_started_at'] = time();

$page = [
    'title'       => 'Contact Us — Windels Marketplace Community (WMPC)',
    'description' => 'Contact Windels Innovations Limited about Windels Marketplace Community (WMPC). Business enquiries, partnerships and company verification requests.',
    'path'        => '/contact',
    'active'      => 'contact',
];

header('Cache-Control: no-store, max-age=0');

require __DIR__ . '/includes/header.php';

/** Renders the error message + aria attributes for a field. */
$fieldError = static function (string $field) use ($errors): string {
    if (!isset($errors[$field])) {
        return '';
    }
    return '<p class="field-error" id="' . e($field) . '-error">' . icon('triangle-exclamation') . e($errors[$field]) . '</p>';
};
$fieldAttrs = static function (string $field) use ($errors): string {
    return isset($errors[$field]) ? ' aria-invalid="true" aria-describedby="' . e($field) . '-error"' : '';
};
?>

<section class="page-hero" aria-labelledby="page-title">
    <div class="hero__bg" aria-hidden="true"></div>
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="/">Home</a><span aria-hidden="true">/</span><span aria-current="page">Contact Us</span>
        </nav>
        <h1 class="page-hero__title" id="page-title">Contact Us</h1>
        <p class="page-hero__lead">
            Have a question about WMPC, a business enquiry or a verification request? Send us a message and
            our team will respond as soon as possible.
        </p>
    </div>
</section>

<section class="section" aria-label="Contact details and form">
    <div class="container contact-grid">
        <aside class="contact-info reveal" aria-labelledby="contact-info-title">
            <h2 id="contact-info-title">Get in touch</h2>
            <p>Reach <?= e(COMPANY_NAME) ?> directly by email or use the form.</p>

            <ul class="contact-list">
                <li>
                    <span class="contact-list__icon"><?= icon('building') ?></span>
                    <div><span class="contact-list__label">Company</span><strong><?= e(COMPANY_NAME) ?></strong></div>
                </li>
                <li>
                    <span class="contact-list__icon"><?= icon('envelope') ?></span>
                    <div><span class="contact-list__label">Business email</span><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></div>
                </li>
                <li>
                    <span class="contact-list__icon"><?= icon('globe') ?></span>
                    <div><span class="contact-list__label">Website</span><a href="<?= e(SITE_URL . '/') ?>"><?= e(SITE_DOMAIN) ?></a></div>
                </li>
                <li>
                    <span class="contact-list__icon"><?= icon('linkedin-in') ?></span>
                    <div><span class="contact-list__label">LinkedIn</span><a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">Windels Marketplace Community<span class="visually-hidden"> (opens in a new tab)</span></a></div>
                </li>
                <li>
                    <span class="contact-list__icon"><?= icon('location-dot') ?></span>
                    <div><span class="contact-list__label">Country</span><strong><?= e(COMPANY_COUNTRY) ?></strong></div>
                </li>
            </ul>

            <div class="contact-note">
                <?= icon('circle-info') ?>
                <p>WMPC is under development. We are not yet accepting vendor registrations, orders or payments.</p>
            </div>
        </aside>

        <div class="form-card reveal" id="contact-form">
            <?php if ($success): ?>
                <div class="alert alert--success" role="status">
                    <?= icon('circle-check') ?>
                    <div>
                        <strong>Thank you — your message has been sent.</strong>
                        <p>We have received your enquiry and will reply to the email address you provided.</p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if ($formError !== ''): ?>
                <div class="alert alert--error" role="alert">
                    <?= icon('triangle-exclamation') ?>
                    <div><strong><?= e($formError) ?></strong></div>
                </div>
            <?php endif; ?>

            <h2 class="form-card__title">Send a message</h2>
            <p class="form-card__lead">All fields are required.</p>

            <form class="contact-form" method="post" action="/contact#contact-form" novalidate data-validate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <div class="hp-field" aria-hidden="true">
                    <label for="website">Leave this field empty</label>
                    <input type="text" id="website" name="website" value="" tabindex="-1" autocomplete="off">
                </div>

                <div class="form-row">
                    <div class="form-group<?= isset($errors['name']) ? ' has-error' : '' ?>">
                        <label for="name">Full name</label>
                        <input type="text" id="name" name="name" value="<?= e($fields['name']) ?>"
                               required minlength="2" maxlength="100" autocomplete="name"<?= $fieldAttrs('name') ?>>
                        <?= $fieldError('name') ?>
                    </div>
                    <div class="form-group<?= isset($errors['email']) ? ' has-error' : '' ?>">
                        <label for="email">Email address</label>
                        <input type="email" id="email" name="email" value="<?= e($fields['email']) ?>"
                               required maxlength="254" autocomplete="email" inputmode="email"<?= $fieldAttrs('email') ?>>
                        <?= $fieldError('email') ?>
                    </div>
                </div>

                <div class="form-group<?= isset($errors['subject']) ? ' has-error' : '' ?>">
                    <label for="subject">Subject</label>
                    <input type="text" id="subject" name="subject" value="<?= e($fields['subject']) ?>"
                           required minlength="3" maxlength="150"<?= $fieldAttrs('subject') ?>>
                    <?= $fieldError('subject') ?>
                </div>

                <div class="form-group<?= isset($errors['message']) ? ' has-error' : '' ?>">
                    <label for="message">Message</label>
                    <textarea id="message" name="message" rows="7" required minlength="20" maxlength="5000"<?= $fieldAttrs('message') ?>><?= e($fields['message']) ?></textarea>
                    <div class="field-meta"><span class="char-count" data-for="message" aria-live="polite"></span></div>
                    <?= $fieldError('message') ?>
                </div>

                <p class="form-privacy">
                    <?= icon('lock') ?>
                    <span>Your details are used only to respond to your enquiry. See our <a href="/privacy">Privacy Policy</a>.</span>
                </p>

                <button class="btn btn--primary btn--block" type="submit">
                    Send Message <?= icon('paper-plane') ?>
                </button>
            </form>
        </div>
    </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
