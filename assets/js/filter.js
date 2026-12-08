(function () {
    'use strict';

    var form = document.getElementById('fc-filter-form');
    if (!form || typeof fcAjax === 'undefined') {
        return;
    }

    var searchInput = document.getElementById('fc-filter-search');
    var kategoriSelect = document.getElementById('fc-filter-kategori');
    var metodeSelect = document.getElementById('fc-filter-metode');
    var sertifikasiSelect = document.getElementById('fc-filter-sertifikasi');
    var lokasiSelect = document.getElementById('fc-filter-lokasi');
    var orderbySelect = document.getElementById('fc-filter-orderby');
    var resetBtn = document.getElementById('fc-filter-reset');
    var statusEl = document.getElementById('fc-filter-status');

    var sectionSertifikasi = document.getElementById('section-sertifikasi');
    var gridSertifikasi = document.getElementById('fc-grid-sertifikasi');
    var paginationSertifikasi = document.getElementById('fc-pagination-sertifikasi');
    var countSertifikasi = document.getElementById('fc-count-sertifikasi');

    var sectionNonSertifikasi = document.getElementById('section-non-sertifikasi');
    var gridNonSertifikasi = document.getElementById('fc-grid-non-sertifikasi');
    var paginationNonSertifikasi = document.getElementById('fc-pagination-non-sertifikasi');
    var countNonSertifikasi = document.getElementById('fc-count-non-sertifikasi');

    var state = {
        pagedSertifikasi: 1,
        pagedNonSertifikasi: 1,
        debounceTimer: null,
        controller: null
    };

    function hasActiveFilters() {
        return Boolean(
            (searchInput && searchInput.value.trim() !== '') ||
            (kategoriSelect && kategoriSelect.value !== '') ||
            (metodeSelect && metodeSelect.value !== '') ||
            (sertifikasiSelect && sertifikasiSelect.value !== '') ||
            (lokasiSelect && lokasiSelect.value !== '') ||
            (orderbySelect && orderbySelect.value !== 'terbaru')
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

    function applySectionData(sectionEl, gridEl, paginationEl, countEl, data) {
        if (!sectionEl || !gridEl || !paginationEl || !data) {
            return;
        }
        sectionEl.hidden = !data.visible;
        if (!data.visible) {
            return;
        }
        gridEl.innerHTML = data.html;
        paginationEl.innerHTML = data.pagination;
        if (countEl) {
            countEl.textContent = String(data.found_posts) + ' Program';
        }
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
        body.append('kategori', kategoriSelect ? kategoriSelect.value : '');
        body.append('metode', metodeSelect ? metodeSelect.value : '');
        body.append('sertifikasi', sertifikasiSelect ? sertifikasiSelect.value : '');
        body.append('lokasi', lokasiSelect ? lokasiSelect.value : '');
        body.append('orderby', orderbySelect ? orderbySelect.value : 'terbaru');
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
                    countSertifikasi,
                    payload.data.sertifikasi
                );
                applySectionData(
                    sectionNonSertifikasi,
                    gridNonSertifikasi,
                    paginationNonSertifikasi,
                    countNonSertifikasi,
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

    [kategoriSelect, metodeSelect, sertifikasiSelect, lokasiSelect, orderbySelect].forEach(function (selectEl) {
        if (!selectEl) {
            return;
        }
        var wrap = selectEl.closest('.fc-select-wrap');

        selectEl.addEventListener('mousedown', function () {
            if (wrap) {
                wrap.classList.toggle('is-open');
            }
        });

        selectEl.addEventListener('keydown', function (event) {
            if (!wrap) {
                return;
            }
            if (event.key === ' ' || event.key === 'Enter' || event.key === 'ArrowDown' || event.key === 'ArrowUp') {
                wrap.classList.add('is-open');
            } else if (event.key === 'Escape') {
                wrap.classList.remove('is-open');
            }
        });

        selectEl.addEventListener('blur', function () {
            if (wrap) {
                wrap.classList.remove('is-open');
            }
        });

        selectEl.addEventListener('change', function () {
            if (wrap) {
                wrap.classList.remove('is-open');
            }
            resetPagesAndFetch();
        });
    });

    if (resetBtn) {
        resetBtn.addEventListener('click', function () {
            form.reset();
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
