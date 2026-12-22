// Mengubah <select data-cari> menjadi kotak pilihan yang bisa diketik untuk mencari.
(function () {
    var nomor = 0;

    function pasang(select) {
        if (select.dataset.terpasang) return;
        select.dataset.terpasang = '1';

        var opsi = Array.from(select.options).filter(function (o) { return o.value !== ''; })
            .map(function (o) { return { nilai: o.value, teks: o.text.trim().replace(/\s+/g, ' ') }; });

        var bungkus = document.createElement('div');
        var input = document.createElement('input');
        var daftar = document.createElement('ul');
        bungkus.className = 'cari';
        daftar.className = 'cari-daftar';
        daftar.id = 'cari-daftar-' + (++nomor);
        daftar.setAttribute('role', 'listbox');
        daftar.hidden = true;

        input.type = 'text';
        input.autocomplete = 'off';
        input.required = select.required;
        input.placeholder = select.options[0] ? select.options[0].text.trim() : '';
        input.setAttribute('role', 'combobox');
        input.setAttribute('aria-controls', daftar.id);
        input.setAttribute('aria-expanded', 'false');
        if (select.id) { input.id = select.id; select.removeAttribute('id'); }
        else { input.setAttribute('aria-label', input.placeholder); }

        // Select asli tetap dikirim bersama form, hanya disembunyikan
        select.required = false;
        select.hidden = true;
        select.parentNode.insertBefore(bungkus, select);
        bungkus.append(input, daftar, select);

        var aktif = -1;

        function setNilai(nilai) {
            select.value = nilai;
            select.dispatchEvent(new Event('change', { bubbles: true }));
            input.setCustomValidity(nilai || !input.required ? '' : 'Pilih dari daftar.');
        }
        function teksTerpilih() {
            var o = opsi.find(function (x) { return x.nilai === select.value; });
            return o ? o.teks : '';
        }
        function tutup() {
            daftar.hidden = true;
            input.setAttribute('aria-expanded', 'false');
            input.removeAttribute('aria-activedescendant');
        }
        function pilih(li) {
            setNilai(li.dataset.nilai);
            input.value = li.textContent;
            tutup();
        }
        function tampil(kata) {
            var cari = kata.toLowerCase().split(/\s+/).filter(Boolean);
            var cocok = opsi.filter(function (o) {
                return cari.every(function (k) { return o.teks.toLowerCase().indexOf(k) > -1; });
            });
            daftar.textContent = '';
            cocok.forEach(function (o, i) {
                var li = document.createElement('li');
                li.id = daftar.id + '-' + i;
                li.setAttribute('role', 'option');
                li.dataset.nilai = o.nilai;
                li.textContent = o.teks;
                daftar.appendChild(li);
            });
            if (!cocok.length) {
                var kosong = document.createElement('li');
                kosong.className = 'cari-kosong';
                kosong.textContent = 'Tidak ditemukan.';
                daftar.appendChild(kosong);
            }
            aktif = -1;
            daftar.hidden = false;
            input.setAttribute('aria-expanded', 'true');
        }
        function sorot(arah) {
            var item = daftar.querySelectorAll('[role=option]');
            if (!item.length) return;
            aktif = (aktif + arah + item.length) % item.length;
            item.forEach(function (li, i) { li.classList.toggle('aktif', i === aktif); });
            item[aktif].scrollIntoView({ block: 'nearest' });
            input.setAttribute('aria-activedescendant', item[aktif].id);
        }

        input.value = teksTerpilih();
        setNilai(select.value);

        input.addEventListener('focus', function () { input.select(); tampil(''); });
        input.addEventListener('click', function () { if (daftar.hidden) tampil(''); });
        input.addEventListener('input', function () { setNilai(''); tampil(input.value); });
        input.addEventListener('blur', function () { input.value = teksTerpilih(); tutup(); });
        input.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
                e.preventDefault();
                if (daftar.hidden) tampil('');
                sorot(e.key === 'ArrowDown' ? 1 : -1);
            } else if (e.key === 'Enter' && !daftar.hidden) {
                e.preventDefault();
                var li = daftar.querySelector('li.aktif') || daftar.querySelector('[role=option]');
                if (li) pilih(li);
            } else if (e.key === 'Escape') {
                tutup();
            }
        });
        // mousedown (bukan click) agar terpilih sebelum input kehilangan fokus
        daftar.addEventListener('mousedown', function (e) {
            e.preventDefault();
            var li = e.target.closest('[role=option]');
            if (li) pilih(li);
        });
    }

    function pasangSemua() { document.querySelectorAll('select[data-cari]').forEach(pasang); }

    pasangSemua();
    new MutationObserver(pasangSemua).observe(document.body, { childList: true, subtree: true });
})();
