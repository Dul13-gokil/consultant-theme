(function () {
    'use strict';

    var form = document.getElementById('fc-filter-form');
    if (!form || typeof fcAjax === 'undefined') {
        return;
    }

    var searchInput = document.getElementById('fc-filter-search');
    var kategoriInput = document.getElementById('fc-filter-kategori');
    var metodeInput = document.getElementById('fc-filter-metode');
    var sertifikasiInput = document.getElementById('fc-filter-sertifikasi');
    var lokasiInput = document.getElementById('fc-filter-lokasi');
    var orderbyInput = document.getElementById('fc-filter-orderby');
    var resetBtn = document.getElementById('fc-filter-reset');
    var statusEl = document.getElementById('fc-filter-status');
    var dropdowns = Array.prototype.slice.call(form.querySelectorAll('.fc-dropdown'));

    var sectionSertifikasi = document.getElementById('section-sertifikasi');
    var gridSertifikasi = document.getElementById('fc-grid-sertifikasi');
    var paginationSertifikasi = document.getElementById('fc-pagination-sertifikasi');

    var sectionNonSertifikasi = document.getElementById('section-non-sertifikasi');
    var gridNonSertifikasi = document.getElementById('fc-grid-non-sertifikasi');
    var paginationNonSertifikasi = document.getElementById('fc-pagination-non-sertifikasi');

    var state = {
        pagedSertifikasi: 1,
        pagedNonSertifikasi: 1,
        debounceTimer: null,
        controller: null
    };

    function closeAllDropdowns(exceptEl) {
        dropdowns.forEach(function (dd) {
            if (dd === exceptEl) {
                return;
            }
            var trigger = dd.querySelector('.fc-dropdown-trigger');
            var menu = dd.querySelector('.fc-dropdown-menu');
            dd.classList.remove('is-open');
            if (trigger) {
                trigger.setAttribute('aria-expanded', 'false');
            }
            if (menu) {
                menu.hidden = true;
            }
        });
    }

    function setDropdownSelection(dd, value, displayLabel) {
        var input = dd.querySelector('input[type="hidden"]');
        var labelEl = dd.querySelector('.fc-dropdown-label');
        var defaultVal = dd.getAttribute('data-default-value') || '';
        var defaultLabel = dd.getAttribute('data-default-label') || '';

        if (input) {
            input.value = value;
        }
        if (labelEl) {
            labelEl.textContent = displayLabel || defaultLabel;
        }

        dd.classList.toggle('has-value', value !== defaultVal);

        dd.querySelectorAll('.fc-dropdown-option').forEach(function (optBtn) {
            var isMatch = (optBtn.getAttribute('data-value') || '') === value;
            optBtn.classList.toggle('is-selected', isMatch);
            optBtn.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });
    }

    dropdowns.forEach(function (dd) {
        var trigger = dd.querySelector('.fc-dropdown-trigger');
        var menu = dd.querySelector('.fc-dropdown-menu');
        if (!trigger || !menu) {
            return;
        }

        trigger.addEventListener('click', function (event) {
            event.stopPropagation();
            var willOpen = menu.hidden;
            closeAllDropdowns(dd);
            menu.hidden = !willOpen;
            dd.classList.toggle('is-open', willOpen);
            trigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });

        menu.addEventListener('click', function (event) {
            var optBtn = event.target.closest('.fc-dropdown-option');
            if (!optBtn) {
                return;
            }
            var val = optBtn.getAttribute('data-value') || '';
            var lbl = optBtn.getAttribute('data-label') || '';
            setDropdownSelection(dd, val, lbl);
            closeAllDropdowns(null);
            trigger.focus();
            resetPagesAndFetch();
        });

        dd.addEventListener('keydown', function (event) {
            var opts = Array.prototype.slice.call(menu.querySelectorAll('.fc-dropdown-option'));
            if (event.key === 'Escape' && !menu.hidden) {
                closeAllDropdowns(null);
                trigger.focus();
            } else if ((event.key === 'ArrowDown' || event.key === 'ArrowUp') && !menu.hidden && opts.length > 0) {
                event.preventDefault();
                var idx = opts.indexOf(document.activeElement);
                var nextIdx = event.key === 'ArrowDown' ? (idx + 1) % opts.length : (idx - 1 + opts.length) % opts.length;
                opts[nextIdx].focus();
            }
        });
    });

    document.addEventListener('click', function () {
        closeAllDropdowns(null);
    });

    function hasActiveFilters() {
        return Boolean(
            (searchInput && searchInput.value.trim() !== '') ||
            (kategoriInput && kategoriInput.value !== '') ||
            (metodeInput && metodeInput.value !== '') ||
            (sertifikasiInput && sertifikasiInput.value !== '') ||
            (lokasiInput && lokasiInput.value !== '') ||
            (orderbyInput && orderbyInput.value !== 'terbaru')
        );
    }

    function updateResetVisibility() {
        if (resetBtn) {
            resetBtn.hidden = !hasActiveFilters();
        }
    }

    function setLoading(isLoading) {
        if (gridSertifikasi) {
            gridSertifikasi.classList.toggle('is-loading', isLoading);
        }
        if (gridNonSertifikasi) {
            gridNonSertifikasi.classList.toggle('is-loading', isLoading);
        }
        if (statusEl) {
            if (isLoading) {
                statusEl.textContent = 'Memuat program pelatihan...';
                statusEl.classList.remove('is-error');
                statusEl.hidden = false;
            } else if (!statusEl.classList.contains('is-error')) {
                statusEl.hidden = true;
            }
        }
    }

    function showError(message) {
        if (!statusEl) {
            return;
        }
        statusEl.textContent = message;
        statusEl.classList.add('is-error');
        statusEl.hidden = false;
    }

    function applySectionData(sectionEl, gridEl, paginationEl, data) {
        if (!sectionEl || !gridEl || !paginationEl || !data) {
            return;
        }
        sectionEl.hidden = !data.visible;
        if (!data.visible) {
            return;
        }
        gridEl.innerHTML = data.html;
        paginationEl.innerHTML = data.pagination;
    }

    function fetchPelatihan(scrollTarget) {
        if (state.controller) {
            state.controller.abort();
        }
        state.controller = new AbortController();

        updateResetVisibility();
        setLoading(true);

        var body = new URLSearchParams();
        body.append('action', fcAjax.filterAction);
        body.append('nonce', fcAjax.nonce);
        body.append('search', searchInput ? searchInput.value.trim() : '');
        body.append('kategori', kategoriInput ? kategoriInput.value : '');
        body.append('metode', metodeInput ? metodeInput.value : '');
        body.append('sertifikasi', sertifikasiInput ? sertifikasiInput.value : '');
        body.append('lokasi', lokasiInput ? lokasiInput.value : '');
        body.append('orderby', orderbyInput ? orderbyInput.value : 'terbaru');
        body.append('paged_sertifikasi', String(state.pagedSertifikasi));
        body.append('paged_non_sertifikasi', String(state.pagedNonSertifikasi));

        fetch(fcAjax.ajaxUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
            },
            body: body.toString(),
            signal: state.controller.signal
        })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('HTTP ' + response.status);
                }
                return response.json();
            })
            .then(function (payload) {
                if (!payload || !payload.success || !payload.data) {
                    throw new Error('Respons server tidak valid.');
                }

                applySectionData(
                    sectionSertifikasi,
                    gridSertifikasi,
                    paginationSertifikasi,
                    payload.data.sertifikasi
                );
                applySectionData(
                    sectionNonSertifikasi,
                    gridNonSertifikasi,
                    paginationNonSertifikasi,
                    payload.data.non_sertifikasi
                );

                setLoading(false);

                if (scrollTarget) {
                    scrollTarget.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            })
            .catch(function (error) {
                if (error && error.name === 'AbortError') {
                    return;
                }
                setLoading(false);
                showError('Gagal memuat data pelatihan. Silakan periksa koneksi Anda dan coba kembali.');
            });
    }

    function resetPagesAndFetch() {
        state.pagedSertifikasi = 1;
        state.pagedNonSertifikasi = 1;
        fetchPelatihan(null);
    }

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        resetPagesAndFetch();
    });

    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(state.debounceTimer);
            state.debounceTimer = setTimeout(resetPagesAndFetch, 350);
        });
    }

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            if (searchInput) {
                searchInput.value = '';
            }
            dropdowns.forEach(function (dd) {
                var defaultVal = dd.getAttribute('data-default-value') || '';
                var defaultLabel = dd.getAttribute('data-default-label') || '';
                setDropdownSelection(dd, defaultVal, defaultLabel);
            });
            resetPagesAndFetch();
        });
    }

    document.addEventListener('click', function (event) {
        var btn = event.target.closest('.fc-page-btn');
        if (!btn || btn.disabled) {
            return;
        }
        var section = btn.getAttribute('data-section');
        var page = parseInt(btn.getAttribute('data-page'), 10);
        if (!page || page < 1) {
            return;
        }

        if (section === 'sertifikasi') {
            state.pagedSertifikasi = page;
            fetchPelatihan(sectionSertifikasi);
        } else if (section === 'non-sertifikasi') {
            state.pagedNonSertifikasi = page;
            fetchPelatihan(sectionNonSertifikasi);
        }
    });

    updateResetVisibility();
})();
