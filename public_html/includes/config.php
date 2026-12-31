<?php
/**
 * WMPC website configuration.
 *
 * This is the ONLY file you normally need to edit.
 * It lives in /includes, which is blocked from public web access by .htaccess.
 */

if (!defined('WMPC_APP')) {
    http_response_code(403);
    exit;
}

// Public site address — no trailing slash. Used for canonical URLs, sitemap & Open Graph.
const SITE_URL = 'https://windelslife.com';
const SITE_DOMAIN = 'windelslife.com';

// Branding
const SITE_NAME = 'Windels Marketplace Community';
const SITE_SHORT_NAME = 'WMPC';
const COMPANY_NAME = 'Windels Innovations Limited';
const COMPANY_COUNTRY = 'Nigeria';
const COMPANY_BUSINESS_TYPE = 'Technology and Digital Commerce';
const DEVELOPMENT_STATUS = 'Under Development';

// Official business email (displayed on the site and receives contact-form messages).
const CONTACT_EMAIL = 'info@windelslife.com';

// Official social media profiles.
const LINKEDIN_URL = 'https://www.linkedin.com/company/windels-marketplace-community';

// "From" address used when the contact form sends mail.
// It should be an address on your own domain so the message passes SPF/DMARC checks.
// The visitor's address is placed in "Reply-To", so you can reply directly.
const MAIL_FROM = 'info@windelslife.com';
const MAIL_FROM_NAME = 'WMPC Website';

// Date shown on the Privacy Policy and Terms of Use pages.
const LEGAL_LAST_UPDATED = '31 December 2026';

// Increase this when you change CSS/JS/images so browsers fetch the new version.
const ASSET_VERSION = '1.2.0';

// Contact-form anti-spam limits.
const CONTACT_MIN_SECONDS = 3;       // Minimum time a human needs to fill in the form.
const CONTACT_MAX_PER_HOUR = 5;      // Maximum submissions per visitor (IP) per hour.
