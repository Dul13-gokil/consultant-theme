(function () {
    'use strict';

    var form = document.getElementById('fc-multistep-form');
    if (!form || typeof fcAjax === 'undefined') {
        return;
    }

    var panels = Array.prototype.slice.call(form.querySelectorAll('.fc-step-panel'));
    var segments = Array.prototype.slice.call(document.querySelectorAll('.fc-progress-segment'));
    var progressBar = document.getElementById('fc-progress-bar');
    var stepCounter = document.getElementById('fc-step-counter');
    var stepLabel = document.getElementById('fc-step-label');
    var alertBox = document.getElementById('fc-ms-alert');
    var submitBtn = document.getElementById('fc-ms-submit-btn');

    var summaryJudul = document.getElementById('fc-summary-judul');
    var summaryPeserta = document.getElementById('fc-summary-peserta');
    var summaryPerusahaan = document.getElementById('fc-summary-perusahaan');
    var summaryKontak = document.getElementById('fc-summary-kontak');
    var summaryScheduleRow = document.getElementById('fc-summary-schedule-row');
    var summaryJadwal = document.getElementById('fc-summary-jadwal');
    var summaryModeRow = document.getElementById('fc-summary-mode-row');
    var summaryMode = document.getElementById('fc-summary-mode');

    var pelatihanIdInput = document.getElementById('fc_ms_pelatihan_id');
    var previewCard = document.getElementById('fc-ms-training-preview');
    var previewToggle = document.getElementById('fc-ms-preview-toggle');
    var previewDetails = document.getElementById('fc-ms-preview-details');
    var catalogScript = document.getElementById('fc-training-catalog-data');
    var catalogByTitle = {};
    var activeTraining = null;

    if (catalogScript) {
        try {
            var parsedCatalog = JSON.parse(catalogScript.textContent || '[]');
            if (Array.isArray(parsedCatalog)) {
                parsedCatalog.forEach(function (item) {
                    if (item && item.title) {
                        catalogByTitle[item.title.trim().toLowerCase()] = item;
                    }
                });
            }
        } catch (catalogErr) {
        }
    }

    function fillPreviewList(ulEl, items) {
        if (!ulEl) {
            return;
        }
        ulEl.innerHTML = '';
        var list = Array.isArray(items) ? items : [];
        if (!list.length) {
            var emptyLi = document.createElement('li');
            emptyLi.className = 'is-empty';
            emptyLi.textContent = '-';
            ulEl.appendChild(emptyLi);
            return;
        }
        list.forEach(function (text) {
            var li = document.createElement('li');
            li.textContent = text;
            ulEl.appendChild(li);
        });
    }

    function renderTrainingPreview(item) {
        activeTraining = item || null;
        if (pelatihanIdInput) {
            pelatihanIdInput.value = item ? String(item.id || 0) : '0';
        }
        if (!previewCard) {
            return;
        }
        if (!item) {
            previewCard.hidden = true;
            return;
        }

        var badgesEl = document.getElementById('fc-ms-pv-badges');
        var titleEl = document.getElementById('fc-ms-pv-title');
        var subEl = document.getElementById('fc-ms-pv-subtitle');
        var jadwalEl = document.getElementById('fc-ms-pv-jadwal');
        var metodeEl = document.getElementById('fc-ms-pv-metode');
        var lokasiEl = document.getElementById('fc-ms-pv-lokasi');
        var linkEl = document.getElementById('fc-ms-pv-link');
        var tentangEl = document.getElementById('fc-ms-pv-tentang');
        var modulsEl = document.getElementById('fc-ms-pv-moduls');
        var tableWrap = document.getElementById('fc-ms-pv-jadwal-table');

        if (badgesEl) {
            badgesEl.innerHTML = '';
            [item.sertifikasi, item.kategori, item.metode, item.durasi].filter(Boolean).forEach(function (label) {
                var badge = document.createElement('span');
                badge.className = 'fc-ms-pv-badge';
                badge.textContent = label;
                badgesEl.appendChild(badge);
            });
        }
        if (titleEl) {
            titleEl.textContent = item.title || '';
        }
        if (subEl) {
            subEl.textContent = item.subtitle || '';
            subEl.hidden = !item.subtitle;
        }
        if (jadwalEl) {
            jadwalEl.textContent = item.jadwal_utama || '-';
        }
        if (metodeEl) {
            metodeEl.textContent = item.metode_label || '-';
        }
        if (lokasiEl) {
            lokasiEl.textContent = item.lokasi || '-';
        }
        if (linkEl && item.url) {
            linkEl.setAttribute('href', item.url);
        }
        if (tentangEl) {
            tentangEl.textContent = item.tentang || '-';
        }

        if (modulsEl) {
            modulsEl.innerHTML = '';
            var mods = Array.isArray(item.modul) ? item.modul : [];
            mods.forEach(function (mod) {
                var groupEl = document.createElement('div');
                groupEl.className = 'fc-ms-pv-modul';
                var headEl = document.createElement('p');
                headEl.className = 'fc-ms-pv-modul-title';
                headEl.textContent = mod.judul || '';
                groupEl.appendChild(headEl);
                var ul = document.createElement('ul');
                ul.className = 'fc-ms-pv-list';
                fillPreviewList(ul, mod.materi);
                groupEl.appendChild(ul);
                modulsEl.appendChild(groupEl);
            });
        }

        fillPreviewList(document.getElementById('fc-ms-pv-persyaratan'), item.persyaratan);
        fillPreviewList(document.getElementById('fc-ms-pv-fasilitas'), item.fasilitas);
        fillPreviewList(document.getElementById('fc-ms-pv-method'), item.training_method);

        if (tableWrap) {
            tableWrap.innerHTML = '';
            var rows = Array.isArray(item.jadwal_tersedia) ? item.jadwal_tersedia : [];
            if (!rows.length) {
                var emptyP = document.createElement('p');
                emptyP.textContent = 'Jadwal terbaru menyesuaikan batch.';
                tableWrap.appendChild(emptyP);
            } else {
                var tbl = document.createElement('table');
                tbl.className = 'fc-ms-pv-table';
                var thead = document.createElement('thead');
                var htr = document.createElement('tr');
                ['Tanggal', 'Waktu', 'Kota'].forEach(function (c) {
                    var th = document.createElement('th');
                    th.textContent = c;
                    htr.appendChild(th);
                });
                thead.appendChild(htr);
                tbl.appendChild(thead);

                var tbody = document.createElement('tbody');
                rows.forEach(function (r) {
                    var tr = document.createElement('tr');
                    [r.tanggal, r.waktu, r.kota].forEach(function (val) {
                        var td = document.createElement('td');
                        td.textContent = val || '-';
                        tr.appendChild(td);
                    });
                    tbody.appendChild(tr);
                });
                tbl.appendChild(tbody);
                tableWrap.appendChild(tbl);
            }
        }

        previewCard.hidden = false;
    }

    function syncTrainingPreviewFromInput() {
        if (!judulInput) {
            return;
        }
        var key = judulInput.value.trim().toLowerCase();
        renderTrainingPreview(catalogByTitle[key] || null);
    }

    if (previewToggle && previewDetails) {
        previewToggle.addEventListener('click', function () {
            var willOpen = previewDetails.hidden;
            previewDetails.hidden = !willOpen;
            previewToggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            previewToggle.classList.toggle('is-open', willOpen);
            var labelSpan = previewToggle.querySelector('span');
            if (labelSpan) {
                labelSpan.textContent = willOpen ? 'Sembunyikan Detail' : 'Lihat Detail Kurikulum & Jadwal';
            }
        });
    }

    var stepNames = {
        1: 'Kebutuhan Pelatihan',
        2: 'Data Penanggung Jawab',
        3: 'Konfirmasi Pendaftaran'
    };

    var currentStep = 1;

    var judulInput = document.getElementById('fc_ms_judul_pelatihan');
    var judulMenu = document.getElementById('fc-judul-suggestions');
    if (judulInput && judulMenu) {
        var judulOptions = Array.prototype.slice.call(judulMenu.querySelectorAll('.fc-autocomplete-option'));

        var closeJudulMenu = function () {
            judulMenu.hidden = true;
            judulInput.setAttribute('aria-expanded', 'false');
        };

        var filterJudulMenu = function () {
            var q = judulInput.value.trim().toLowerCase();
            var visibleCount = 0;
            judulOptions.forEach(function (optBtn) {
                var val = (optBtn.getAttribute('data-value') || '').toLowerCase();
                var matches = q === '' || val.indexOf(q) !== -1;
                optBtn.parentElement.hidden = !matches;
                if (matches) {
                    visibleCount++;
                }
            });
            var shouldOpen = visibleCount > 0;
            judulMenu.hidden = !shouldOpen;
            judulInput.setAttribute('aria-expanded', shouldOpen ? 'true' : 'false');
        };

        judulInput.addEventListener('focus', filterJudulMenu);
        judulInput.addEventListener('input', function () {
            filterJudulMenu();
            syncTrainingPreviewFromInput();
        });

        judulMenu.addEventListener('mousedown', function (event) {
            event.preventDefault();
        });

        judulMenu.addEventListener('click', function (event) {
            var optBtn = event.target.closest('.fc-autocomplete-option');
            if (!optBtn) {
                return;
            }
            judulInput.value = optBtn.getAttribute('data-value') || '';
            clearFieldError('judul_pelatihan');
            syncTrainingPreviewFromInput();
            closeJudulMenu();
            judulInput.focus();
        });

        judulInput.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeJudulMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (!event.target.closest('.fc-autocomplete-wrap')) {
                closeJudulMenu();
            }
        });
    }

    var sumberDropdown = document.getElementById('fc-ms-sumber-dropdown');
    if (sumberDropdown) {
        var sumberTrigger = sumberDropdown.querySelector('.fc-dropdown-trigger');
        var sumberMenu = sumberDropdown.querySelector('.fc-dropdown-menu');
        var sumberInput = document.getElementById('fc_ms_sumber_info');
        var sumberLabel = sumberDropdown.querySelector('.fc-dropdown-label');

        if (sumberTrigger && sumberMenu) {
            var closeSumber = function () {
                sumberMenu.hidden = true;
                sumberDropdown.classList.remove('is-open');
                sumberTrigger.setAttribute('aria-expanded', 'false');
            };

            sumberTrigger.addEventListener('click', function (event) {
                event.stopPropagation();
                var willOpen = sumberMenu.hidden;
                sumberMenu.hidden = !willOpen;
                sumberDropdown.classList.toggle('is-open', willOpen);
                sumberTrigger.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
            });

            sumberMenu.addEventListener('click', function (event) {
                var optBtn = event.target.closest('.fc-dropdown-option');
                if (!optBtn) {
                    return;
                }
                var val = optBtn.getAttribute('data-value') || '';
                var lbl = optBtn.getAttribute('data-label') || '';
                if (sumberInput) {
                    sumberInput.value = val;
                }
                if (sumberLabel) {
                    sumberLabel.textContent = lbl;
                }
                sumberDropdown.classList.toggle('has-value', val !== '');
                sumberMenu.querySelectorAll('.fc-dropdown-option').forEach(function (el) {
                    var isMatch = el === optBtn;
                    el.classList.toggle('is-selected', isMatch);
                    el.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                });
                closeSumber();
                sumberTrigger.focus();
            });

            document.addEventListener('click', closeSumber);
            sumberDropdown.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    closeSumber();
                    sumberTrigger.focus();
                }
            });
        }
    }

    function clearErrors(scope) {
        var root = scope || form;
        root.querySelectorAll('.fc-field-error').forEach(function (el) {
            el.textContent = '';
        });
        root.querySelectorAll('.fc-input').forEach(function (el) {
            el.classList.remove('is-invalid');
        });
    }

    function clearFieldError(fieldName) {
        var errorEl = form.querySelector('[data-error-for="' + fieldName + '"]');
        var inputEl = form.querySelector('[name="' + fieldName + '"]');
        if (errorEl) {
            errorEl.textContent = '';
        }
        if (inputEl) {
            inputEl.classList.remove('is-invalid');
        }
    }

    function setFieldError(fieldName, message) {
        var errorEl = form.querySelector('[data-error-for="' + fieldName + '"]');
        var inputEl = form.querySelector('[name="' + fieldName + '"]');
        if (errorEl) {
            errorEl.textContent = message;
        }
        if (inputEl) {
            inputEl.classList.add('is-invalid');
        }
    }

    function isStepFieldValid(fieldName, rawValue) {
        var val = (rawValue || '').trim();
        if (fieldName === 'jumlah_peserta') {
            return /^\d+$/.test(val) && parseInt(val, 10) >= 1 && parseInt(val, 10) <= 10000;
        }
        if (fieldName === 'email') {
            return val !== '' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        }
        if (fieldName === 'nomor_wa') {
            var digits = val.replace(/\D+/g, '');
            return val !== '' && digits.length >= 9 && digits.length <= 15;
        }
        if (
            fieldName === 'judul_pelatihan' ||
            fieldName === 'nama_perusahaan' ||
            fieldName === 'nama_lengkap'
        ) {
            return val !== '';
        }
        return true;
    }

    function handleStepFieldInput(event) {
        var target = event.target;
        if (!target || !target.name || !target.classList.contains('is-invalid')) {
            return;
        }
        if (isStepFieldValid(target.name, target.value)) {
            clearFieldError(target.name);
        }
    }

    form.addEventListener('input', handleStepFieldInput);
    form.addEventListener('change', handleStepFieldInput);

    function showAlert(type, message) {
        if (typeof window.fcShowToast === 'function') {
            var title = type === 'success' ? 'Pendaftaran Berhasil' : 'Periksa Kembali Data Anda';
            window.fcShowToast(type, title, message);
            return;
        }
        if (!alertBox) {
            return;
        }
        alertBox.textContent = message;
        alertBox.className = 'fc-form-alert ' + (type === 'success' ? 'is-success' : 'is-error');
        alertBox.hidden = false;
    }

    function hideAlert() {
        if (alertBox) {
            alertBox.hidden = true;
        }
    }

    function updateSummary() {
        if (summaryJudul) {
            summaryJudul.textContent = form.elements.judul_pelatihan.value.trim() || '-';
        }
        if (summaryPeserta) {
            var count = form.elements.jumlah_peserta.value.trim();
            summaryPeserta.textContent = count ? count + ' Peserta' : '-';
        }
        if (summaryPerusahaan) {
            summaryPerusahaan.textContent = form.elements.nama_perusahaan.value.trim() || '-';
        }
        if (summaryKontak) {
            var nama = form.elements.nama_lengkap.value.trim();
            var wa = form.elements.nomor_wa.value.trim();
            summaryKontak.textContent = nama && wa ? nama + ' (' + wa + ')' : (nama || wa || '-');
        }
        if (summaryScheduleRow && summaryJadwal) {
            if (activeTraining && activeTraining.jadwal_utama) {
                summaryJadwal.textContent = activeTraining.jadwal_utama;
                summaryScheduleRow.hidden = false;
            } else {
                summaryScheduleRow.hidden = true;
            }
        }
        if (summaryModeRow && summaryMode) {
            if (activeTraining) {
                summaryMode.textContent = (activeTraining.metode_label || '-') + ' | ' + (activeTraining.lokasi || '-');
                summaryModeRow.hidden = false;
            } else {
                summaryModeRow.hidden = true;
            }
        }
    }

    function goToStep(stepNumber) {
        currentStep = stepNumber;

        panels.forEach(function (panel) {
            var panelStep = parseInt(panel.getAttribute('data-step'), 10);
            var isMatch = panelStep === currentStep;
            panel.hidden = !isMatch;
            panel.classList.toggle('is-active', isMatch);
        });

        segments.forEach(function (segment) {
            var barStep = parseInt(segment.getAttribute('data-step-bar'), 10);
            segment.classList.toggle('is-active', barStep === currentStep);
            segment.classList.toggle('is-complete', barStep < currentStep);
        });

        if (progressBar) {
            progressBar.setAttribute('aria-valuenow', String(currentStep));
        }
        if (stepCounter) {
            stepCounter.textContent = 'Langkah ' + currentStep + ' dari 3';
        }
        if (stepLabel) {
            stepLabel.textContent = stepNames[currentStep] || '';
        }
        if (currentStep === 3) {
            updateSummary();
        }
    }

    function validateStep(stepNumber) {
        var panel = form.querySelector('.fc-step-panel[data-step="' + stepNumber + '"]');
        clearErrors(panel);
        hideAlert();

        var isValid = true;

        if (stepNumber === 1) {
            var judul = form.elements.judul_pelatihan.value.trim();
            var peserta = form.elements.jumlah_peserta.value.trim();
            var perusahaan = form.elements.nama_perusahaan.value.trim();

            if (!judul) {
                setFieldError('judul_pelatihan', 'Judul pelatihan wajib diisi.');
                isValid = false;
            }
            if (!peserta || !/^\d+$/.test(peserta) || parseInt(peserta, 10) < 1 || parseInt(peserta, 10) > 10000) {
                setFieldError('jumlah_peserta', 'Jumlah peserta harus berupa angka 1 hingga 10000.');
                isValid = false;
            }
            if (!perusahaan) {
                setFieldError('nama_perusahaan', 'Nama perusahaan wajib diisi.');
                isValid = false;
            }
        }

        if (stepNumber === 2) {
            var nama = form.elements.nama_lengkap.value.trim();
            var email = form.elements.email.value.trim();
            var wa = form.elements.nomor_wa.value.trim();

            if (!nama) {
                setFieldError('nama_lengkap', 'Nama lengkap wajib diisi.');
                isValid = false;
            }
            if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                setFieldError('email', 'Format alamat email tidak valid.');
                isValid = false;
            }
            var digits = wa.replace(/\D+/g, '');
            if (!wa || digits.length < 9 || digits.length > 15) {
                setFieldError('nomor_wa', 'Nomor WhatsApp harus 9 hingga 15 digit angka.');
                isValid = false;
            }
        }

        if (!isValid && panel) {
            var firstInvalid = panel.querySelector('.is-invalid');
            if (firstInvalid) {
                firstInvalid.focus();
            }
        }

        return isValid;
    }

    function findStepForField(fieldName) {
        var inputEl = form.querySelector('[name="' + fieldName + '"]');
        if (!inputEl) {
            return currentStep;
        }
        var panel = inputEl.closest('.fc-step-panel');
        return panel ? parseInt(panel.getAttribute('data-step'), 10) : currentStep;
    }

    form.addEventListener('click', function (event) {
        if (event.target.closest('.fc-next-step')) {
            if (validateStep(currentStep) && currentStep < 3) {
                goToStep(currentStep + 1);
            }
        }

        if (event.target.closest('.fc-prev-step')) {
            hideAlert();
            if (currentStep > 1) {
                goToStep(currentStep - 1);
            }
        }
    });

    form.addEventListener('submit', function (event) {
        event.preventDefault();
        hideAlert();

        if (!validateStep(1)) {
            goToStep(1);
            return;
        }
        if (!validateStep(2)) {
            goToStep(2);
            return;
        }

        var originalText = submitBtn ? submitBtn.textContent : '';
        var isRedirecting = false;
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim pendaftaran...';
        }

        var formData = new FormData(form);
        formData.append('action', fcAjax.registerAction);
        formData.set('nonce', fcAjax.nonce);

        fetch(fcAjax.ajaxUrl, {
            method: 'POST',
            body: formData
        })
            .then(function (response) {
                return response.json();
            })
            .then(function (payload) {
                if (payload && payload.success) {
                    var successMsg = payload.data && payload.data.message
                        ? payload.data.message
                        : 'Pendaftaran berhasil dikirim. Tim Fresh Consultant akan segera menghubungi Anda.';
                    try {
                        window.sessionStorage.setItem('fc_pending_toast', JSON.stringify({
                            type: 'success',
                            title: 'Pendaftaran Berhasil',
                            message: successMsg
                        }));
                    } catch (storageErr) {
                    }
                    if (fcAjax.homeUrl) {
                        isRedirecting = true;
                        window.location.href = fcAjax.homeUrl;
                        return;
                    }
                    showAlert('success', successMsg);
                    form.reset();
                    goToStep(1);
                } else {
                    var msg = payload && payload.data && payload.data.message ? payload.data.message : 'Mohon periksa kembali data pendaftaran Anda.';
                    showAlert('error', msg);
                    if (payload && payload.data && payload.data.errors) {
                        var keys = Object.keys(payload.data.errors);
                        var earliestStep = 3;
                        keys.forEach(function (key) {
                            setFieldError(key, payload.data.errors[key]);
                            var stepForKey = findStepForField(key);
                            if (stepForKey < earliestStep) {
                                earliestStep = stepForKey;
                            }
                        });
                        goToStep(earliestStep);
                    }
                }
            })
            .catch(function () {
                showAlert('error', 'Terjadi gangguan jaringan. Silakan coba lagi.');
            })
            .finally(function () {
                if (!isRedirecting && submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            });
    });

    syncTrainingPreviewFromInput();
    goToStep(1);
})();
