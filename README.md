# WMPC — Development Landing Page

The official public website for **Windels Marketplace Community (WMPC)**, developed by
**Windels Innovations Limited**, Nigeria. It runs while the full marketplace platform is under development.

- Plain PHP 8.1+, HTML5, CSS3 and vanilla JavaScript. No WordPress, no database, no Composer, no Node.js on the server.
- Works on standard cPanel shared hosting (Apache or LiteSpeed) and is ready to put behind Cloudflare.
- Live domain: **https://windelslife.com** · Contact: **info@windelslife.com**
- LinkedIn: **https://www.linkedin.com/company/windels-marketplace-community**

---

## Deploy to cPanel (about 2 minutes)

1. Download **`wmpc-website.zip`** from the root of this repository.
2. Log in to cPanel and open **File Manager**.
3. Open **`public_html`**. Delete or move any old placeholder `index.html` that is already there.
4. Click **Upload** and upload `wmpc-website.zip`.
5. Right-click the ZIP and choose **Extract**, into `/public_html`.
6. Delete the ZIP after extracting. (It is blocked from public download anyway.)
7. Visit **https://windelslife.com**.

> **Hidden files:** the site uses `.htaccess` and `.user.ini`. To see them in File Manager, open
> **Settings** and tick **Show Hidden Files (dotfiles)**.

**PHP version:** in cPanel go to **MultiPHP Manager** (or **Select PHP Version**) and pick **PHP 8.1 or newer**.

**SSL:** the site sends every visitor to HTTPS. Most cPanel hosts issue a free certificate with AutoSSL.
If your domain has no certificate yet, open **SSL/TLS Status** in cPanel and run AutoSSL. You can also comment out
the "Force HTTPS" block in `.htaccess` until the certificate is active.

---

## File structure

```
public_html/
├── index.php              Home page
├── about.php              About Us
├── contact.php            Contact Us (secure PHP contact form)
├── privacy.php            Privacy Policy
├── terms.php              Terms of Use
├── 404.php                Custom "page not found" page
├── .htaccess              HTTPS, clean URLs, security, caching, compression
├── .user.ini              Hides PHP errors on PHP-FPM / CGI hosts
├── robots.txt
├── sitemap.xml
├── site.webmanifest
├── favicon.ico            Cart icon from the official logo
├── assets/
│   ├── css/style.css      Main stylesheet (custom, responsive, no framework)
│   ├── css/nojs.css       Fallback used only when JavaScript is disabled
│   ├── js/script.js       Mobile menu, animations, form validation
│   ├── fonts/             Self-hosted Inter and Sora fonts (SIL OFL)
│   └── images/            logo.png/.webp (official logo), marketplace-preview.png/.webp, og-image.jpg, icons
└── includes/              Private: blocked from web access
    ├── config.php         Site settings (domain, email, company details)
    ├── bootstrap.php      Security headers, helper functions
    ├── header.php         Shared <head>, development bar, navigation
    ├── footer.php         Shared footer
    └── icons.php          Font Awesome Free icons as inline SVG
```

Clean URLs: `/about`, `/contact`, `/privacy`, `/terms`. Requests to `/about.php` get a 301 redirect to `/about`.

---

## Editing content

| What | Where |
| --- | --- |
| Domain, email, LinkedIn URL, company details, legal "last updated" date | `includes/config.php` |
| Home page text | `index.php` |
| Navigation & development bar | `includes/header.php` |
| Footer | `includes/footer.php` |
| Colours, fonts, layout | `assets/css/style.css` (design tokens at the top; brand orange `#e67817` comes from the logo) |
| Logo | The official Windels logo (`brand/windels-logo-original.webp`) is used as `assets/images/logo.png` / `logo.webp`. Icons and favicons use the cart from the logo. Run `tools/generate-assets.js` to rebuild them from a new logo file. |

If you change the domain, also update `robots.txt` and `sitemap.xml`.
After you change CSS, JS or images, increase `ASSET_VERSION` in `config.php` so browsers download the new files.

---

## Contact form

- Messages go to `CONTACT_EMAIL` through PHP `mail()`, which is built into cPanel hosting. You do not need SMTP passwords,
  and no credentials appear anywhere in the code.
- The `From` address is `MAIL_FROM` (on your own domain, so SPF/DMARC pass). The visitor's address goes in `Reply-To`.
- Make sure the mailbox **info@windelslife.com** exists in cPanel under **Email Accounts**.

Spam and abuse protection:
- CSRF token tied to the visitor's session
- Hidden honeypot field (bots that fill it in see a fake "success" message, and nothing is sent)
- Minimum fill-in time check (stops instant bot submissions)
- Rate limits: 3 messages per session and 5 per IP address per hour
- Rejects messages with too many links
- Strict server-side validation, removal of control characters (blocks email header injection), and escaping of all output
- Post/Redirect/Get pattern, so refreshing the page cannot resend a message

---

## Security

- HTTPS redirect that works behind Cloudflare and other proxies, so it cannot cause redirect loops
- `www.` is redirected to the bare domain to match the canonical URLs
- Directory listing disabled; `includes/`, dotfiles, `.ini`, `.log`, backups and archives are blocked
- PHP errors never shown to visitors (`.user.ini`, `.htaccess` and runtime settings); `X-Powered-By` and server signature removed
- Security headers: Content-Security-Policy, HSTS (on HTTPS), X-Content-Type-Options, X-Frame-Options,
  Referrer-Policy, Permissions-Policy, Cross-Origin-Opener-Policy
- No third-party scripts, fonts or CDNs. Every asset is self-hosted.

## SEO

Each page has its own title, meta description, canonical URL, Open Graph and Twitter card tags (with a
1200×630 share image), favicon set, web manifest, `robots.txt`, XML sitemap and Organization/WebSite JSON-LD.

## Cloudflare

The site works behind Cloudflare without any code changes. Recommended settings:

- **SSL/TLS mode:** Full (strict) if your host has a valid certificate (AutoSSL). Flexible also works without redirect loops.
- **Always Use HTTPS:** On
- **Rocket Loader:** Off (not needed; scripts are already deferred, and the CSP expects normal script loading)
- **Web Analytics:** supported; the CSP already allows `static.cloudflareinsights.com`
- Caching, Brotli, HTTP/3 and Bot Fight Mode can all be turned on.

---

## Local preview (optional, for developers)

```bash
cd public_html
php -S 0.0.0.0:8080 ../tools/dev-router.php
```

`tools/dev-router.php` copies the `.htaccess` rules for PHP's built-in server. Apache does not use it.

## Rebuilding the ZIP / assets (developers)

- `tools/build-zip.sh`: rebuilds `wmpc-website.zip` from `public_html/`
- `tools/generate-assets.js`: builds the web logo, favicons, OG image and preview image from `brand/windels-logo-original.webp` (needs Node.js and `sharp`)
- `tools/build-icons.js`: regenerates `includes/icons.php` from `@fortawesome/fontawesome-free`

These tools are for development only and are not part of the uploaded website.

## Credits

- Icons: [Font Awesome Free](https://fontawesome.com) (CC BY 4.0)
- Fonts: Inter and Sora (SIL Open Font License 1.1). Licence files are in `assets/fonts/`.

© Windels Innovations Limited. All rights reserved.
