(function () {
    'use strict';

    var triggers = document.querySelectorAll('.fc-accordion-trigger');
    triggers.forEach(function (trigger) {
        trigger.addEventListener('click', function () {
            var item = trigger.closest('.fc-accordion-item');
            var panelId = trigger.getAttribute('aria-controls');
            var panel = panelId ? document.getElementById(panelId) : null;
            if (!item || !panel) {
                return;
            }
            var isExpanded = trigger.getAttribute('aria-expanded') === 'true';
            trigger.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
            item.classList.toggle('is-open', !isExpanded);
            panel.hidden = isExpanded;
        });
    });

    var tabLinks = Array.prototype.slice.call(document.querySelectorAll('.fc-tab-link'));
    if (tabLinks.length > 0) {
        tabLinks.forEach(function (link) {
            link.addEventListener('click', function () {
                tabLinks.forEach(function (el) {
                    el.classList.remove('is-active');
                });
                link.classList.add('is-active');
            });
        });

        var sections = tabLinks
            .map(function (link) {
                var href = link.getAttribute('href');
                return href && href.charAt(0) === '#' ? document.querySelector(href) : null;
            })
            .filter(Boolean);

        if ('IntersectionObserver' in window && sections.length > 0) {
            var observer = new IntersectionObserver(
                function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        var targetId = '#' + entry.target.id;
                        tabLinks.forEach(function (link) {
                            link.classList.toggle('is-active', link.getAttribute('href') === targetId);
                        });
                    });
                },
                { rootMargin: '-25% 0px -65% 0px', threshold: 0 }
            );

            sections.forEach(function (section) {
                observer.observe(section);
            });
        }
    }

    var quickForm = document.getElementById('fc-quick-register-form');
    var alertBox = document.getElementById('fc-sidebar-alert');
    var submitBtn = document.getElementById('fc-qs-submit-btn');

    if (!quickForm || typeof fcAjax === 'undefined') {
        return;
    }

    function clearErrors() {
        var errorEls = quickForm.querySelectorAll('.fc-field-error');
        errorEls.forEach(function (el) {
            el.textContent = '';
        });
        var inputs = quickForm.querySelectorAll('.fc-input');
        inputs.forEach(function (input) {
            input.classList.remove('is-invalid');
        });
    }

    function clearFieldError(fieldName) {
        var errorEl = quickForm.querySelector('[data-error-for="' + fieldName + '"]');
        var inputEl = quickForm.querySelector('[name="' + fieldName + '"]');
        if (errorEl) {
            errorEl.textContent = '';
        }
        if (inputEl) {
            inputEl.classList.remove('is-invalid');
        }
    }

    function setFieldError(fieldName, message) {
        var errorEl = quickForm.querySelector('[data-error-for="' + fieldName + '"]');
        var inputEl = quickForm.querySelector('[name="' + fieldName + '"]');
        if (errorEl) {
            errorEl.textContent = message;
        }
        if (inputEl) {
            inputEl.classList.add('is-invalid');
        }
    }

    function isQuickFieldValid(fieldName, rawValue) {
        var val = (rawValue || '').trim();
        if (fieldName === 'email') {
            return val !== '' && /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val);
        }
        if (fieldName === 'nomor_wa') {
            var digits = val.replace(/\D+/g, '');
            return val !== '' && digits.length >= 9 && digits.length <= 15;
        }
        if (
            fieldName === 'nama_lengkap' ||
            fieldName === 'nama_perusahaan' ||
            fieldName === 'judul_pelatihan' ||
            fieldName === 'pesan'
        ) {
            return val !== '';
        }
        return true;
    }

    function handleQuickFieldInput(event) {
        var target = event.target;
        if (!target || !target.name || !target.classList.contains('is-invalid')) {
            return;
        }
        if (isQuickFieldValid(target.name, target.value)) {
            clearFieldError(target.name);
        }
    }

    quickForm.addEventListener('input', handleQuickFieldInput);
    quickForm.addEventListener('change', handleQuickFieldInput);

    function showAlert(type, message) {
        if (typeof window.fcShowToast === 'function') {
            var isContact = quickForm.elements.sumber_info && quickForm.elements.sumber_info.value === 'Halaman Kontak';
            var title = type === 'success'
                ? (isContact ? 'Pesan Berhasil Dikirim' : 'Pendaftaran Berhasil')
                : 'Periksa Kembali Data Anda';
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

    function validateQuickForm() {
        var isValid = true;
        var nama = quickForm.elements.nama_lengkap.value.trim();
        var perusahaan = quickForm.elements.nama_perusahaan.value.trim();
        var email = quickForm.elements.email.value.trim();
        var wa = quickForm.elements.nomor_wa.value.trim();
        var judul = quickForm.elements.judul_pelatihan.value.trim();
        var pesan = quickForm.elements.pesan.value.trim();

        if (!nama) {
            setFieldError('nama_lengkap', 'Nama lengkap wajib diisi.');
            isValid = false;
        }
        if (!perusahaan) {
            setFieldError('nama_perusahaan', 'Nama perusahaan wajib diisi.');
            isValid = false;
        }
        if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
            setFieldError('email', 'Masukkan alamat email yang valid.');
            isValid = false;
        }
        var digits = wa.replace(/\D+/g, '');
        if (!wa || digits.length < 9 || digits.length > 15) {
            setFieldError('nomor_wa', 'Nomor HP harus 9 hingga 15 digit angka.');
            isValid = false;
        }
        if (!judul) {
            setFieldError('judul_pelatihan', 'Judul pelatihan wajib diisi.');
            isValid = false;
        }
        if (!pesan) {
            setFieldError('pesan', 'Pesan wajib diisi.');
            isValid = false;
        }

        return isValid;
    }

    quickForm.addEventListener('submit', function (event) {
        event.preventDefault();
        clearErrors();
        if (alertBox) {
            alertBox.hidden = true;
        }

        if (!validateQuickForm()) {
            showAlert('error', 'Mohon lengkapi kolom wajib yang ditandai.');
            return;
        }

        var originalText = submitBtn ? submitBtn.textContent : '';
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim pendaftaran...';
        }

        var formData = new FormData(quickForm);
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
                    showAlert('success', payload.data && payload.data.message ? payload.data.message : 'Pendaftaran berhasil dikirim.');
                    quickForm.reset();
                } else {
                    var msg = payload && payload.data && payload.data.message ? payload.data.message : 'Gagal mengirim pendaftaran.';
                    showAlert('error', msg);
                    if (payload && payload.data && payload.data.errors) {
                        Object.keys(payload.data.errors).forEach(function (key) {
                            setFieldError(key, payload.data.errors[key]);
                        });
                    }
                }
            })
            .catch(function () {
                showAlert('error', 'Terjadi gangguan jaringan. Silakan coba lagi.');
            })
            .finally(function () {
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.textContent = originalText;
                }
            });
    });
})();
