<script>
(() => {
    const form = document.getElementById('ma-draft');
    if (!form || !window.FormData || !window.XMLHttpRequest) return;
    const fields = form.elements;
    const suffix = fields.namedItem('package').accept;
    const note = fields.namedItem('notes');
    const submit = form.querySelector('button[type=submit]');
    const status = form.querySelector('[role=status]');
    const bar = form.querySelector('progress');
    const counter = document.getElementById('ma-length');
    const unknown = 'Status draf belum diketahui. Periksa riwayat setelah tersambung kembali.';
    const errors = {
        version: 'Gunakan tiga angka seperti 2.0.1 tanpa awalan atau nol berlebih.',
        release_date: 'Pilih tanggal rilis yang valid.',
        notes: 'Persingkat catatan hingga penghitung tidak melebihi 400.',
        package: 'Pilih satu berkas ' + suffix + ' maksimal 120 MiB.'
    };

    function show(key, message) {
        document.getElementById(key + '-error').textContent = message;
        fields.namedItem(key).setAttribute('aria-invalid', message ? 'true' : 'false');
    }

    function validate(key) {
        const field = fields.namedItem(key);
        let invalid = !field.validity.valid;
        if (key === 'version') {
            const parts = field.value.split('.');
            invalid = parts.length !== 3 || parts.some(s => !/^(0|[1-9][0-9]{0,9})$/.test(s) || Number(s) > 2147483647);
        }
        if (key === 'notes') invalid = note.value.length > 400;
        if (key === 'package' && field.files.length) {
            const file = field.files[0];
            invalid = !file.name.toLowerCase().endsWith(suffix) || file.size > 125829120 || !file.size;
        }
        show(key, invalid ? errors[key] : '');
        return !invalid;
    }

    for (const key of Object.keys(errors)) {
        const field = fields.namedItem(key);
        field.addEventListener('blur', () => {
            if (!validate(key)) status.textContent = errors[key];
        });
        field.addEventListener('input', () => {
            if (field.getAttribute('aria-invalid') === 'true' && validate(key)) status.textContent = '';
        });
    }
    function count() { counter.textContent = note.value.length + ' / 400'; }
    count();
    note.addEventListener('input', count);

    form.addEventListener('submit', event => {
        event.preventDefault();
        if (submit.disabled) return;
        const invalid = Object.keys(errors).filter(key => !validate(key));
        if (invalid.length) {
            status.textContent = errors[invalid[0]];
            fields.namedItem(invalid[0]).focus();
            return;
        }
        const body = new FormData(form);
        const xhr = new XMLHttpRequest();
        xhr.open('POST', form.action);
        xhr.setRequestHeader('Accept', 'application/json');
        xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
        xhr.responseType = 'json';
        const controls = [...form.querySelectorAll('input:not([type=hidden]),textarea,button')];
        controls.forEach(field => field.disabled = true);
        status.textContent = 'Menyimpan draf…';
        bar.hidden = false;
        bar.removeAttribute('value');
        xhr.upload.onprogress = e => {
            if (e.lengthComputable && e.total) {
                bar.value = Math.floor(e.loaded * 100 / e.total);
                status.textContent = 'Mengunggah berkas ' + bar.value + '%';
            }
        };
        xhr.upload.onload = () => {
            bar.removeAttribute('value');
            status.textContent = 'Memeriksa berkas dan menyimpan draf…';
        };
        xhr.onloadend = () => {
            bar.hidden = true;
            controls.forEach(field => field.disabled = false);
            const payload = xhr.response;
            if (xhr.status === 200 && payload?.redirect) {
                const target = new URL(payload.redirect, location.href);
                if (target.origin === location.origin) {
                    location.assign(target.href);
                    return;
                }
            }
            if (xhr.status === 422 && payload?.errors) {
                const keys = Object.keys(errors).filter(key => payload.errors[key]);
                keys.forEach(key => show(key, payload.errors[key][0]));
                status.textContent = 'Perbaiki isian yang ditandai, lalu simpan kembali.';
                if (keys.length) fields.namedItem(keys[0]).focus();
                return;
            }
            status.textContent = ({
                403: 'Anda tidak memiliki izin untuk menyimpan draf.',
                409: 'Draf telah berubah. Buka riwayat untuk memeriksa versi terbaru.',
                413: 'Hosting menolak ukuran unggahan. Periksa batas berkas dan POST.',
                419: 'Sesi telah berakhir. Masuk kembali sebelum mengunggah.'
            })[xhr.status] || unknown;
        };
        xhr.send(body);
    });
    form.noValidate = true;
})();
</script>
