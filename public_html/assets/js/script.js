/*!
 * Windels Marketplace Community (WMPC) — site script
 * Small, dependency-free progressive enhancements.
 */
(function () {
    'use strict';

    var doc = document.documentElement;
    doc.classList.add('js');

    var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function ready(fn) {
        if (document.readyState !== 'loading') {
            fn();
        } else {
            document.addEventListener('DOMContentLoaded', fn);
        }
    }

    ready(function () {
        /* ---------- Mobile navigation ---------- */
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.getElementById('site-nav');

        function closeNav() {
            if (!toggle || !nav) { return; }
            nav.classList.remove('is-open');
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
        }

        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var open = toggle.getAttribute('aria-expanded') === 'true';
                if (open) {
                    closeNav();
                } else {
                    nav.classList.add('is-open');
                    toggle.setAttribute('aria-expanded', 'true');
                    toggle.setAttribute('aria-label', 'Close menu');
                }
            });

            nav.addEventListener('click', function (event) {
                if (event.target.closest('a')) { closeNav(); }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && nav.classList.contains('is-open')) {
                    closeNav();
                    toggle.focus();
                }
            });

            document.addEventListener('click', function (event) {
                if (nav.classList.contains('is-open') && !nav.contains(event.target) && !toggle.contains(event.target)) {
                    closeNav();
                }
            });

            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1080) { closeNav(); }
            });
        }

        /* ---------- Header shadow & back-to-top ---------- */
        var header = document.querySelector('.site-header');
        var backToTop = document.querySelector('.back-to-top');
        var ticking = false;

        function onScroll() {
            var y = window.pageYOffset || doc.scrollTop;
            if (header) { header.classList.toggle('is-scrolled', y > 8); }
            if (backToTop) { backToTop.classList.toggle('is-visible', y > 700); }
            ticking = false;
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                window.requestAnimationFrame(onScroll);
                ticking = true;
            }
        }, { passive: true });
        onScroll();

        /* ---------- Scroll reveal (only for elements below the fold) ---------- */
        var revealEls = document.querySelectorAll('.reveal');
        if (!reduceMotion && 'IntersectionObserver' in window && revealEls.length) {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('reveal-pending');
                        entry.target.classList.add('reveal-in');
                        observer.unobserve(entry.target);
                    }
                });
            }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

            var viewportH = window.innerHeight || doc.clientHeight;
            revealEls.forEach(function (el) {
                if (el.getBoundingClientRect().top > viewportH) {
                    el.classList.add('reveal-pending');
                    observer.observe(el);
                }
            });

            // Stagger cards that share a grid.
            document.querySelectorAll('.cards-grid, .tech-grid, .pillars, .split__cards').forEach(function (grid) {
                Array.prototype.forEach.call(grid.children, function (child, i) {
                    child.style.animationDelay = (i % 4) * 80 + 'ms';
                });
            });
        }

        /* ---------- Active nav link for home-page sections ---------- */
        var sectionLinks = document.querySelectorAll('.site-nav__link[href^="/#"]');
        var homeLink = document.querySelector('.site-nav__link[href="/"]');
        if (document.body.classList.contains('page-home') && sectionLinks.length && 'IntersectionObserver' in window) {
            var linkFor = {};
            sectionLinks.forEach(function (link) {
                var id = link.getAttribute('href').slice(2);
                var section = document.getElementById(id);
                if (section) { linkFor[id] = { link: link, section: section }; }
            });

            var setActive = function (activeLink) {
                [homeLink].concat(Array.prototype.slice.call(sectionLinks)).forEach(function (l) {
                    if (!l) { return; }
                    var isActive = l === activeLink;
                    l.classList.toggle('is-active', isActive);
                    if (isActive) { l.setAttribute('aria-current', 'page'); } else { l.removeAttribute('aria-current'); }
                });
            };

            var sectionObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    var item = linkFor[entry.target.id];
                    if (!item) { return; }
                    if (entry.isIntersecting) {
                        setActive(item.link);
                    } else if (item.link.classList.contains('is-active') && entry.boundingClientRect.top > 0) {
                        setActive(homeLink);
                    }
                });
            }, { rootMargin: '-45% 0px -50% 0px' });

            Object.keys(linkFor).forEach(function (id) { sectionObserver.observe(linkFor[id].section); });
        }

        /* ---------- Contact form: client-side validation ---------- */
        var form = document.querySelector('form[data-validate]');
        if (form) {
            var message = form.querySelector('#message');
            var counter = form.querySelector('.char-count[data-for="message"]');

            var updateCount = function () {
                if (!message || !counter) { return; }
                var max = parseInt(message.getAttribute('maxlength'), 10) || 5000;
                counter.textContent = message.value.length.toLocaleString() + ' / ' + max.toLocaleString();
            };
            if (message) {
                message.addEventListener('input', updateCount);
                updateCount();
            }

            var messages = {
                name: 'Please enter your name (2–100 characters).',
                email: 'Please enter a valid email address.',
                subject: 'Please enter a subject (3–150 characters).',
                message: 'Please enter a message between 20 and 5,000 characters.'
            };

            var setError = function (field, text) {
                var group = field.closest('.form-group');
                if (!group) { return; }
                var existing = group.querySelector('.field-error');
                if (text) {
                    group.classList.add('has-error');
                    field.setAttribute('aria-invalid', 'true');
                    if (!existing) {
                        existing = document.createElement('p');
                        existing.className = 'field-error';
                        existing.id = field.id + '-error';
                        group.appendChild(existing);
                    }
                    existing.textContent = text;
                    field.setAttribute('aria-describedby', existing.id);
                } else {
                    group.classList.remove('has-error');
                    field.removeAttribute('aria-invalid');
                    field.removeAttribute('aria-describedby');
                    if (existing) { existing.remove(); }
                }
            };

            var validateField = function (field) {
                var value = field.value.trim();
                var min = parseInt(field.getAttribute('minlength'), 10) || 0;
                var max = parseInt(field.getAttribute('maxlength'), 10) || Infinity;
                var ok = value.length >= Math.max(min, 1) && value.length <= max;
                if (ok && field.type === 'email') {
                    ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
                }
                setError(field, ok ? '' : (messages[field.name] || 'This field is required.'));
                return ok;
            };

            var fields = form.querySelectorAll('input[required], textarea[required]');
            fields.forEach(function (field) {
                field.addEventListener('blur', function () {
                    if (field.value.trim() !== '') { validateField(field); }
                });
                field.addEventListener('input', function () {
                    if (field.closest('.form-group.has-error')) { validateField(field); }
                });
            });

            form.addEventListener('submit', function (event) {
                var firstInvalid = null;
                fields.forEach(function (field) {
                    if (!validateField(field) && !firstInvalid) { firstInvalid = field; }
                });
                if (firstInvalid) {
                    event.preventDefault();
                    firstInvalid.focus();
                    return;
                }
                var button = form.querySelector('button[type="submit"]');
                if (button) {
                    button.disabled = true;
                    button.setAttribute('aria-busy', 'true');
                }
            });
        }
    });
})();
