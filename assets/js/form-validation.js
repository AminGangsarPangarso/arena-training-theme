/**
 * Validasi form pendaftaran dengan pesan error di bawah setiap kolom.
 * Dipakai oleh panel pendaftaran di halaman detail dan form tiga langkah.
 * Validasi yang sama juga dijalankan di server (functions.php), jadi bagian
 * ini hanya untuk respons yang lebih cepat dan jelas bagi pengunjung.
 */
(() => {
    // Format No. HP Indonesia: 08..., 628..., atau +628..., 10–15 digit. Spasi dan tanda "-" diabaikan.
    const PHONE_PATTERN = /^(\+62|62|0)8\d{7,12}$/;

    function labelText(field) {
        const label = field.labels && field.labels[0];
        const text = label ? label.textContent : field.name;
        return text.replace(/\*|\(opsional\)/g, '').trim();
    }

    function errorMessage(field) {
        const { validity } = field;
        const label = labelText(field);

        if (validity.valueMissing) {
            return `${label} wajib diisi.`;
        }
        if (field.type === 'email' && validity.typeMismatch) {
            return 'Format email belum benar. Contoh: nama@perusahaan.com';
        }
        if (field.type === 'number' && (validity.badInput || validity.stepMismatch)) {
            return `${label} harus berupa angka bulat.`;
        }
        if (validity.rangeUnderflow) {
            return `${label} minimal ${field.min}.`;
        }
        if (validity.customError) {
            return field.validationMessage;
        }

        return field.validationMessage;
    }

    function errorElement(field) {
        const id = `${field.id || field.name}-error`;
        let element = document.getElementById(id);

        if (!element) {
            element = document.createElement('span');
            element.id = id;
            element.className = 'field-error';
            element.setAttribute('aria-live', 'polite');
            field.insertAdjacentElement('afterend', element);
            field.setAttribute('aria-describedby', id);
        }

        return element;
    }

    function validateField(field) {
        if (field.type === 'tel') {
            const phone = field.value.replace(/[\s-]/g, '');
            field.setCustomValidity(phone && !PHONE_PATTERN.test(phone)
                ? 'Nomor HP tidak valid. Gunakan format 08xxxxxxxxxx atau +628xxxxxxxxxx.'
                : '');
        }

        const valid = field.checkValidity();
        const error = errorElement(field);

        field.toggleAttribute('aria-invalid', !valid);
        field.classList.toggle('is-invalid', !valid);
        error.textContent = valid ? '' : errorMessage(field);

        return valid;
    }

    function fieldsIn(container) {
        return [...container.querySelectorAll('input:not([type="hidden"]), textarea, select')]
            .filter((field) => !field.disabled && !field.readOnly);
    }

    /** Validasi semua kolom di dalam container. Fokus ke kolom pertama yang salah. */
    function validateFields(container) {
        const invalid = fieldsIn(container).filter((field) => !validateField(field));

        if (invalid.length) {
            invalid[0].focus();
        }

        return invalid.length === 0;
    }

    /** Tampilkan status "Mengirim…" dan cegah form terkirim dua kali. */
    function setLoading(form) {
        const button = form.querySelector('[type="submit"]');

        if (!button) {
            return;
        }

        button.dataset.originalHtml = button.innerHTML;
        button.disabled = true;
        button.classList.add('is-loading');
        button.setAttribute('aria-busy', 'true');
        button.textContent = 'Mengirim…';
    }

    function resetLoading(form) {
        const button = form.querySelector('[type="submit"].is-loading');

        if (!button) {
            return;
        }

        button.disabled = false;
        button.classList.remove('is-loading');
        button.removeAttribute('aria-busy');
        button.innerHTML = button.dataset.originalHtml;
    }

    function bind(form) {
        form.noValidate = true;

        // Validasi ulang saat pengunjung memperbaiki isian atau keluar dari kolom.
        form.addEventListener('input', (event) => {
            if (event.target.classList.contains('is-invalid')) {
                validateField(event.target);
            }
        });
        form.addEventListener('focusout', (event) => {
            if (event.target.matches('input, textarea, select') && event.target.value !== '') {
                validateField(event.target);
            }
        });

        // Tombol kembali di browser bisa memulihkan halaman dari cache dengan tombol masih "Mengirim…".
        window.addEventListener('pageshow', () => resetLoading(form));
    }

    window.ArenaForm = { validateField, validateFields, setLoading, bind };

    // Form sederhana (panel pendaftaran di halaman detail) cukup diberi atribut data-validate.
    document.querySelectorAll('form[data-validate]').forEach((form) => {
        bind(form);
        form.addEventListener('submit', (event) => {
            if (!validateFields(form)) {
                event.preventDefault();
                return;
            }
            setLoading(form);
        });
    });
})();