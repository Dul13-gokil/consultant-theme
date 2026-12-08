<?php

if (!defined('ABSPATH')) {
    exit;
}

$fc_about_url    = fc_get_page_url_by_slug('tentang-kami');
$fc_contact_url  = fc_get_page_url_by_slug('kontak');
$fc_article_url  = fc_get_page_url_by_slug('artikel');
$fc_activity_url = fc_get_page_url_by_slug('aktivitas');
?>
<footer id="fc-footer-contact" class="fc-footer">
    <div class="fc-container">
        <div class="fc-footer-grid">
            <div class="fc-footer-brand-col">
                <a class="fc-brand" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Fresh Consultant Beranda', 'fresh-consultant'); ?>">
                    <img
                        class="fc-brand-img"
                        src="<?php echo esc_url(FC_THEME_URI . '/assets/images/logo-white.png'); ?>"
                        alt="<?php esc_attr_e('Fresh Consultant', 'fresh-consultant'); ?>"
                        width="126"
                        height="66"
                        loading="lazy"
                    >
                </a>

                <p class="fc-footer-company"><?php esc_html_e('PT FRESH GALANG MANDIRI', 'fresh-consultant'); ?></p>
                <hr class="fc-footer-divider">
                <p class="fc-footer-address">
                    <?php esc_html_e('No. 41/B1, Perum Nitikan Jaya Residence Jl. Nitikan Baru, Sorosutan, Kec. Umbulharjo, Kota Yogyakarta, Daerah Istimewa Yogyakarta 55162', 'fresh-consultant'); ?>
                </p>
                <hr class="fc-footer-divider">

                <div class="fc-footer-badges">
                    <div class="fc-footer-badge-group">
                        <span class="fc-footer-badge-label"><?php esc_html_e('Terdaftar di', 'fresh-consultant'); ?></span>
                        <img
                            class="fc-badge-alpk3-img"
                            src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-alpk3.png'); ?>"
                            alt="<?php esc_attr_e('ALPK3 Indonesia', 'fresh-consultant'); ?>"
                            width="145"
                            height="52"
                            loading="lazy"
                        >
                    </div>
                    <div class="fc-footer-badge-group">
                        <span class="fc-footer-badge-label"><?php esc_html_e('Tersertifikasi', 'fresh-consultant'); ?></span>
                        <div class="fc-iso-row">
                            <img
                                class="fc-badge-iso-img"
                                src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-9001.png'); ?>"
                                alt="<?php esc_attr_e('ISO 9001:2015', 'fresh-consultant'); ?>"
                                width="50"
                                height="50"
                                loading="lazy"
                            >
                            <img
                                class="fc-badge-iso-img"
                                src="<?php echo esc_url(FC_THEME_URI . '/assets/images/badge-iso-45001.png'); ?>"
                                alt="<?php esc_attr_e('ISO 45001:2018', 'fresh-consultant'); ?>"
                                width="50"
                                height="50"
                                loading="lazy"
                            >
                        </div>
                    </div>
                </div>
            </div>

            <div class="fc-footer-links-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Navigasi', 'fresh-consultant'); ?></h2>
                <ul class="fc-footer-list">
                    <li><a href="<?php echo esc_url(home_url('/')); ?>"><?php esc_html_e('Beranda', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_about_url); ?>"><?php esc_html_e('Tentang Kami', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_contact_url); ?>"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_article_url); ?>"><?php esc_html_e('Artikel', 'fresh-consultant'); ?></a></li>
                    <li><a href="<?php echo esc_url($fc_activity_url); ?>"><?php esc_html_e('Aktivitas', 'fresh-consultant'); ?></a></li>
                </ul>
            </div>

            <div class="fc-footer-contact-col">
                <h2 class="fc-footer-heading"><?php esc_html_e('Butuh bantuan?', 'fresh-consultant'); ?></h2>
                <ul class="fc-contact-list">
                    <li>
                        <a class="fc-contact-item" href="tel:+622744221986" data-contact-modal="phone">
                            <span class="fc-contact-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                                    <path d="M14.05 2a9 9 0 0 1 8 7.94"></path>
                                    <path d="M14.05 6A5 5 0 0 1 18 10"></path>
                                </svg>
                            </span>
                            <span>
                                <span class="fc-contact-label"><?php esc_html_e('Kontak', 'fresh-consultant'); ?></span>
                                <span class="fc-contact-value">(0274) 422-1986</span>
                            </span>
                        </a>
                    </li>
                    <li>
                        <a class="fc-contact-item" href="mailto:fresh_consultant@yahoo.com" data-contact-modal="email">
                            <span class="fc-contact-icon" aria-hidden="true">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.85" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"></path>
                                    <path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"></path>
                                </svg>
                            </span>
                            <span>
                                <span class="fc-contact-label"><?php esc_html_e('Email', 'fresh-consultant'); ?></span>
                                <span class="fc-contact-value">fresh_consultant@yahoo.com</span>
                            </span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>

        <div class="fc-footer-bottom">
            <p class="fc-copyright">
                <?php echo esc_html(sprintf(__('Copyright %s. PT FRESH GALANG MANDIRI', 'fresh-consultant'), date('Y'))); ?>
            </p>
            <div class="fc-social-row" aria-label="<?php esc_attr_e('Media Sosial', 'fresh-consultant'); ?>">
                <a class="fc-social-btn" href="https://linkedin.com" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.94 8.5H3.56V19.5H6.94V8.5ZM5.25 3.5A1.97 1.97 0 1 0 5.25 7.44A1.97 1.97 0 1 0 5.25 3.5ZM20.44 13.02C20.44 9.88 18.76 8.22 16.22 8.22C14.37 8.22 13.42 9.24 12.92 9.98V8.5H9.56C9.6 9.48 9.56 19.5 9.56 19.5H12.92V13.36C12.92 13.02 12.95 12.69 13.05 12.45C13.32 11.79 13.92 11.1 14.95 11.1C16.28 11.1 17.06 12.1 17.06 13.6V19.5H20.44V13.02Z"></path></svg>
                </a>
                <a class="fc-social-btn" href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M7.75 2H16.25C19.43 2 22 4.57 22 7.75V16.25C22 19.43 19.43 22 16.25 22H7.75C4.57 22 2 19.43 2 16.25V7.75C2 4.57 4.57 2 7.75 2ZM12 7A5 5 0 1 0 12 17A5 5 0 1 0 12 7ZM12 9A3 3 0 1 1 12 15A3 3 0 1 1 12 9ZM17.5 5.25A1.25 1.25 0 1 0 17.5 7.75A1.25 1.25 0 1 0 17.5 5.25Z"></path></svg>
                </a>
                <a class="fc-social-btn" href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M14 13.5H16.5L17.5 9.5H14V7.5C14 6.47 14 5.5 16 5.5H17.5V2.14C17.17 2.1 15.94 2 14.64 2C11.93 2 10 3.66 10 6.7V9.5H7V13.5H10V22H14V13.5Z"></path></svg>
                </a>
                <a class="fc-social-btn" href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21.58 7.19A2.51 2.51 0 0 0 19.81 5.42C18.25 5 12 5 12 5C12 5 5.75 5 4.19 5.42A2.51 2.51 0 0 0 2.42 7.19C2 8.75 2 12 2 12C2 12 2 15.25 2.42 16.81A2.51 2.51 0 0 0 4.19 18.58C5.75 19 12 19 12 19C12 19 18.25 19 19.81 18.58A2.51 2.51 0 0 0 21.58 16.81C22 15.25 22 12 22 12C22 12 22 8.75 21.58 7.19ZM10 15.02V8.98L15.23 12L10 15.02Z"></path></svg>
                </a>
                <a class="fc-social-btn" href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19.59 6.69A4.83 4.83 0 0 1 15.82 3V2H12.37V15.67A2.89 2.89 0 1 1 9.5 12.78C9.8 12.78 10.09 12.83 10.36 12.92V9.39A6.34 6.34 0 1 0 15.82 15.67V8.73A8.16 8.16 0 0 0 20.59 10.26V6.82C20.25 6.82 19.91 6.77 19.59 6.69Z"></path></svg>
                </a>
            </div>
        </div>
    </div>
</footer>
<div id="fc-toast-root" class="fc-toast-root" aria-live="polite" aria-atomic="true"></div>
<div id="fc-contact-modal" class="fc-modal-backdrop" hidden>
    <div class="fc-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="fc-contact-modal-title">
        <div class="fc-modal-header">
            <span id="fc-contact-modal-icon" class="fc-modal-icon" aria-hidden="true"></span>
            <button type="button" id="fc-contact-modal-close" class="fc-modal-close" aria-label="<?php esc_attr_e('Tutup dialog kontak', 'fresh-consultant'); ?>">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
            </button>
        </div>
        <h2 id="fc-contact-modal-title" class="fc-modal-title"><?php esc_html_e('Hubungi Fresh Consultant', 'fresh-consultant'); ?></h2>
        <p id="fc-contact-modal-desc" class="fc-modal-desc">
            <?php esc_html_e('Tim PT Fresh Galang Mandiri siap membantu informasi jadwal, sertifikasi, dan pendaftaran pelatihan.', 'fresh-consultant'); ?>
        </p>
        <div class="fc-modal-info-box">
            <span id="fc-contact-modal-label" class="fc-modal-info-label"><?php esc_html_e('Telepon Kantor', 'fresh-consultant'); ?></span>
            <p id="fc-contact-modal-value" class="fc-modal-info-value">(0274) 422-1986</p>
            <p class="fc-modal-info-meta"><?php esc_html_e('Senin - Jumat, 08.00 - 17.00 WIB', 'fresh-consultant'); ?></p>
        </div>
        <div class="fc-modal-actions">
            <button type="button" id="fc-contact-modal-copy" class="fc-btn fc-btn-primary">
                <?php esc_html_e('Salin Nomor', 'fresh-consultant'); ?>
            </button>
            <a href="<?php echo esc_url($fc_contact_url); ?>" class="fc-btn fc-btn-outline">
                <?php esc_html_e('Halaman Kontak', 'fresh-consultant'); ?>
            </a>
        </div>
        <a id="fc-contact-modal-direct" class="fc-modal-direct-link" href="tel:+622744221986">
            <?php esc_html_e('Buka langsung di aplikasi perangkat', 'fresh-consultant'); ?>
        </a>
    </div>
</div>
<script>
    (function () {
        var toggle = document.getElementById('fc-menu-toggle');
        var nav = document.getElementById('fc-primary-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                var isOpen = nav.classList.toggle('is-open');
                toggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
            });
        }

        var dropBtn = document.querySelector('.fc-nav-dropdown-btn');
        var submenu = document.getElementById('fc-pelatihan-submenu');
        if (dropBtn && submenu) {
            dropBtn.addEventListener('click', function (event) {
                event.stopPropagation();
                var willOpen = submenu.hidden;
                submenu.hidden = !willOpen;
                dropBtn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });
            document.addEventListener('click', function () {
                if (!submenu.hidden) {
                    submenu.hidden = true;
                    dropBtn.setAttribute('aria-expanded', 'false');
                }
            });
        }

        var siteHeader = document.querySelector('.fc-header');
        var anchorTabs = document.querySelector('.fc-anchor-tabs');
        var adminBar = document.getElementById('wpadminbar');
        var updateHeaderPosition = function () {
            if (!siteHeader) {
                return;
            }
            if (siteHeader.classList.contains('fc-header-overlay')) {
                siteHeader.classList.toggle('is-scrolled', window.scrollY > 36);
            }
            var topOffset = 0;
            if (adminBar) {
                var barRect = adminBar.getBoundingClientRect();
                topOffset = Math.max(0, Math.round(barRect.bottom));
            }
            siteHeader.style.top = topOffset + 'px';
            if (anchorTabs) {
                anchorTabs.style.top = (topOffset + siteHeader.offsetHeight) + 'px';
            }
        };
        if (siteHeader) {
            updateHeaderPosition();
            window.addEventListener('scroll', updateHeaderPosition, { passive: true });
            window.addEventListener('resize', updateHeaderPosition, { passive: true });
        }

        var toastRoot = document.getElementById('fc-toast-root');
        var activeToastTimer = null;

        window.fcShowToast = function (type, title, message) {
            if (!toastRoot) {
                return;
            }
            if (activeToastTimer) {
                clearTimeout(activeToastTimer);
                activeToastTimer = null;
            }

            var topSpace = 20;
            if (adminBar) {
                var barPos = adminBar.getBoundingClientRect();
                topSpace = Math.max(20, Math.round(barPos.bottom) + 14);
            }
            toastRoot.style.top = topSpace + 'px';

            var isSuccess = type === 'success';
            var iconSvg = isSuccess
                ? '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="20 6 9 17 4 12"></polyline></svg>'
                : '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>';

            toastRoot.innerHTML = '';

            var toast = document.createElement('div');
            toast.className = 'fc-toast ' + (isSuccess ? 'is-success' : 'is-error');
            toast.setAttribute('role', isSuccess ? 'status' : 'alert');

            var iconEl = document.createElement('span');
            iconEl.className = 'fc-toast-icon';
            iconEl.innerHTML = iconSvg;

            var contentEl = document.createElement('div');
            contentEl.className = 'fc-toast-content';

            var titleEl = document.createElement('p');
            titleEl.className = 'fc-toast-title';
            titleEl.textContent = title || (isSuccess ? 'Berhasil' : 'Terjadi Kesalahan');

            var msgEl = document.createElement('p');
            msgEl.className = 'fc-toast-message';
            msgEl.textContent = message || '';

            contentEl.appendChild(titleEl);
            if (message) {
                contentEl.appendChild(msgEl);
            }

            var closeBtn = document.createElement('button');
            closeBtn.type = 'button';
            closeBtn.className = 'fc-toast-close';
            closeBtn.setAttribute('aria-label', 'Tutup notifikasi');
            closeBtn.innerHTML = '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>';

            var dismissToast = function () {
                toast.classList.remove('is-visible');
                setTimeout(function () {
                    if (toast.parentNode) {
                        toast.parentNode.removeChild(toast);
                    }
                }, 260);
            };

            closeBtn.addEventListener('click', function () {
                if (activeToastTimer) {
                    clearTimeout(activeToastTimer);
                }
                dismissToast();
            });

            toast.addEventListener('mouseenter', function () {
                if (activeToastTimer) {
                    clearTimeout(activeToastTimer);
                    activeToastTimer = null;
                }
            });

            toast.addEventListener('mouseleave', function () {
                activeToastTimer = setTimeout(dismissToast, 3200);
            });

            toast.appendChild(iconEl);
            toast.appendChild(contentEl);
            toast.appendChild(closeBtn);
            toastRoot.appendChild(toast);

            requestAnimationFrame(function () {
                toast.classList.add('is-visible');
            });

            activeToastTimer = setTimeout(dismissToast, 5500);
        };

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && toastRoot && toastRoot.firstElementChild) {
                var btn = toastRoot.firstElementChild.querySelector('.fc-toast-close');
                if (btn) {
                    btn.click();
                }
            }
        });

        try {
            var pendingRaw = window.sessionStorage.getItem('fc_pending_toast');
            if (pendingRaw) {
                window.sessionStorage.removeItem('fc_pending_toast');
                var pendingToast = JSON.parse(pendingRaw);
                if (pendingToast && pendingToast.message) {
                    var pendingType = pendingToast.type === 'error' ? 'error' : 'success';
                    setTimeout(function () {
                        window.fcShowToast(pendingType, pendingToast.title || '', pendingToast.message);
                    }, 120);
                }
            }
        } catch (storageErr) {
        }

        var focusSearchCentered = function () {
            var searchField = document.getElementById('fc-filter-search');
            if (!searchField) {
                return false;
            }
            var filterSection = document.getElementById('katalog-pelatihan') || searchField;
            var headerEl = document.querySelector('.fc-header');
            var headerHeight = headerEl ? headerEl.offsetHeight : 82;
            var adminOffset = adminBar ? Math.max(0, Math.round(adminBar.getBoundingClientRect().bottom)) : 0;
            var targetTop = filterSection.getBoundingClientRect().top + window.scrollY - headerHeight - adminOffset;
            window.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });
            setTimeout(function () {
                searchField.focus({ preventScroll: true });
            }, 350);
            return true;
        };

        var headerSearchBtn = document.querySelector('.fc-header .fc-icon-btn');
        if (headerSearchBtn) {
            headerSearchBtn.addEventListener('click', function (event) {
                if (focusSearchCentered()) {
                    event.preventDefault();
                }
            });
        }

        if (window.location.hash === '#fc-filter-search') {
            setTimeout(focusSearchCentered, 180);
        }

        var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReduced && 'IntersectionObserver' in window) {
            document.documentElement.classList.add('fc-anim-ready');
            var revealTargets = Array.prototype.slice.call(document.querySelectorAll(
                '.fc-hero-content, .fc-filter-form, .fc-section-header, .fc-card, .fc-pagination-wrap, .fc-detail-hero-copy, .fc-detail-hero-media, .fc-info-bar-grid, .fc-detail-section, .fc-sidebar-card, .fc-register-shell, .fc-about-grid, .fc-pillar-card, .fc-article-card, .fc-contact-info-card, .fc-cta-strip, .fc-footer-grid'
            ));

            revealTargets.forEach(function (el) {
                el.classList.add('fc-reveal');
                if (el.classList.contains('fc-card')) {
                    var parent = el.parentElement;
                    if (parent) {
                        var siblings = Array.prototype.slice.call(parent.querySelectorAll('.fc-card'));
                        var idx = siblings.indexOf(el);
                        if (idx >= 0) {
                            el.style.transitionDelay = ((idx % 3) * 70) + 'ms';
                        }
                    }
                }
            });

            var revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (!entry.isIntersecting) {
                        return;
                    }
                    entry.target.classList.add('is-revealed');
                    observer.unobserve(entry.target);
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -32px 0px' });

            revealTargets.forEach(function (el) {
                revealObserver.observe(el);
            });
        }

        var contactModal = document.getElementById('fc-contact-modal');
        var contactModalIcon = document.getElementById('fc-contact-modal-icon');
        var contactModalTitle = document.getElementById('fc-contact-modal-title');
        var contactModalLabel = document.getElementById('fc-contact-modal-label');
        var contactModalValue = document.getElementById('fc-contact-modal-value');
        var contactModalCopy = document.getElementById('fc-contact-modal-copy');
        var contactModalDirect = document.getElementById('fc-contact-modal-direct');
        var contactModalClose = document.getElementById('fc-contact-modal-close');
        var activeContactConfig = null;
        var lastContactTrigger = null;

        var contactConfigs = {
            phone: {
                title: 'Hubungi via Telepon',
                label: 'Telepon Kantor',
                value: '(0274) 422-1986',
                copyLabel: 'Salin Nomor',
                copiedTitle: 'Nomor Telepon Disalin',
                copiedMessage: 'Nomor (0274) 422-1986 berhasil disalin ke clipboard.',
                directHref: 'tel:+622744221986',
                directText: 'Panggil langsung melalui aplikasi telepon',
                iconSvg: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path><path d="M14.05 2a9 9 0 0 1 8 7.94"></path><path d="M14.05 6A5 5 0 0 1 18 10"></path></svg>'
            },
            email: {
                title: 'Hubungi via Email',
                label: 'Alamat Email Resmi',
                value: 'fresh_consultant@yahoo.com',
                copyLabel: 'Salin Email',
                copiedTitle: 'Alamat Email Disalin',
                copiedMessage: 'Alamat fresh_consultant@yahoo.com berhasil disalin ke clipboard.',
                directHref: 'mailto:fresh_consultant@yahoo.com',
                directText: 'Tulis langsung melalui aplikasi email',
                iconSvg: '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><path d="M21.2 8.4c.5.38.8.97.8 1.6v10a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V10a2 2 0 0 1 .8-1.6l8-6a2 2 0 0 1 2.4 0l8 6Z"></path><path d="m22 10-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 10"></path></svg>'
            }
        };

        var copyTextSafe = function (text) {
            if (navigator.clipboard && typeof navigator.clipboard.writeText === 'function') {
                return navigator.clipboard.writeText(text).catch(function () {
                    var area = document.createElement('textarea');
                    area.value = text;
                    area.setAttribute('readonly', '');
                    area.style.position = 'fixed';
                    area.style.opacity = '0';
                    document.body.appendChild(area);
                    area.select();
                    try {
                        document.execCommand('copy');
                    } catch (copyErr) {
                    }
                    document.body.removeChild(area);
                });
            }
            var fallbackArea = document.createElement('textarea');
            fallbackArea.value = text;
            fallbackArea.setAttribute('readonly', '');
            fallbackArea.style.position = 'fixed';
            fallbackArea.style.opacity = '0';
            document.body.appendChild(fallbackArea);
            fallbackArea.select();
            try {
                document.execCommand('copy');
            } catch (copyErr) {
            }
            document.body.removeChild(fallbackArea);
            return Promise.resolve();
        };

        var closeContactModal = function () {
            if (!contactModal || contactModal.hidden) {
                return;
            }
            contactModal.classList.remove('is-open');
            document.body.style.overflow = '';
            setTimeout(function () {
                contactModal.hidden = true;
            }, 220);
            if (lastContactTrigger && typeof lastContactTrigger.focus === 'function') {
                lastContactTrigger.focus();
            }
        };

        var openContactModal = function (type, triggerEl) {
            var cfg = contactConfigs[type];
            if (!contactModal || !cfg) {
                return;
            }
            activeContactConfig = cfg;
            lastContactTrigger = triggerEl || null;
            if (contactModalIcon) {
                contactModalIcon.innerHTML = cfg.iconSvg;
            }
            if (contactModalTitle) {
                contactModalTitle.textContent = cfg.title;
            }
            if (contactModalLabel) {
                contactModalLabel.textContent = cfg.label;
            }
            if (contactModalValue) {
                contactModalValue.textContent = cfg.value;
            }
            if (contactModalCopy) {
                contactModalCopy.textContent = cfg.copyLabel;
            }
            if (contactModalDirect) {
                contactModalDirect.setAttribute('href', cfg.directHref);
                contactModalDirect.textContent = cfg.directText;
            }
            contactModal.hidden = false;
            document.body.style.overflow = 'hidden';
            requestAnimationFrame(function () {
                contactModal.classList.add('is-open');
                if (contactModalCopy) {
                    contactModalCopy.focus();
                }
            });
        };

        if (contactModal) {
            document.querySelectorAll('[data-contact-modal]').forEach(function (triggerEl) {
                triggerEl.addEventListener('click', function (event) {
                    event.preventDefault();
                    openContactModal(triggerEl.getAttribute('data-contact-modal'), triggerEl);
                });
            });

            if (contactModalClose) {
                contactModalClose.addEventListener('click', closeContactModal);
            }

            contactModal.addEventListener('click', function (event) {
                if (event.target === contactModal) {
                    closeContactModal();
                }
            });

            if (contactModalCopy) {
                contactModalCopy.addEventListener('click', function () {
                    if (!activeContactConfig) {
                        return;
                    }
                    var cfg = activeContactConfig;
                    copyTextSafe(cfg.value).then(function () {
                        closeContactModal();
                        if (typeof window.fcShowToast === 'function') {
                            window.fcShowToast('success', cfg.copiedTitle, cfg.copiedMessage);
                        }
                    });
                });
            }
        }

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                if (contactModal && !contactModal.hidden) {
                    closeContactModal();
                    return;
                }
                if (submenu && !submenu.hidden) {
                    submenu.hidden = true;
                    if (dropBtn) {
                        dropBtn.setAttribute('aria-expanded', 'false');
                    }
                }
                if (nav && nav.classList.contains('is-open')) {
                    nav.classList.remove('is-open');
                    if (toggle) {
                        toggle.setAttribute('aria-expanded', 'false');
                        toggle.focus();
                    }
                }
            }
        });
    })();
</script>
<?php wp_footer(); ?>
</body>
</html>
