(function () {
    var tabel = document.getElementById('tabel-pemeriksaan');
    if (!tabel) return;

    var tbody = tabel.tBodies[0];
    var templat = document.getElementById('baris-templat');

    // Nomor index berikutnya = angka terbesar pada nama input + 1
    var index = 0;
    tbody.querySelectorAll('[name^="items["]').forEach(function (el) {
        var m = /^items\[(\d+)\]/.exec(el.name);
        if (m) index = Math.max(index, parseInt(m[1], 10) + 1);
    });

    // ---------- Denda mengikuti tanggal kembali ----------
    var tgl = document.getElementById('tanggal_kembali');
    var teksDenda = document.getElementById('denda-teks');

    function hitungDenda() {
        if (!tgl || !teksDenda || !tgl.value) return;
        var rencana = Date.parse(teksDenda.dataset.rencana);
        var kembali = Date.parse(tgl.value);
        var tarif = parseInt(teksDenda.dataset.tarif, 10) || 0;
        var hari = Math.max(0, Math.round((kembali - rencana) / 86400000));

        if (hari > 0) {
            teksDenda.className = 'denda';
            teksDenda.textContent = 'Terlambat ' + hari + ' hari \u00b7 Rp ' + (hari * tarif).toLocaleString('id-ID');
        } else {
            teksDenda.className = '';
            teksDenda.textContent = 'Tepat waktu, tidak ada denda';
        }
    }

    if (tgl) {
        tgl.addEventListener('input', hitungDenda);
        tgl.addEventListener('change', hitungDenda);
        hitungDenda();
    }

    // ---------- Total per alat harus sama dengan jumlah dipinjam ----------
    function barisAlat(id) { return tbody.querySelectorAll('tr[data-alat="' + id + '"]'); }
    function inputJumlah(tr) { return tr.querySelector('input[name$="[jumlah]"]'); }

    function perbaruiTotal(id) {
        var baris = barisAlat(id);
        if (!baris.length) return;

        var total = 0;
        baris.forEach(function (tr) { total += parseInt(inputJumlah(tr).value, 10) || 0; });

        var dipinjam = parseInt(baris[0].dataset.dipinjam, 10) || 0;
        var cocok = total === dipinjam;
        var teks = baris[0].querySelector('[data-terisi]');

        teks.textContent = 'terisi ' + total + (cocok ? '' : ' (harus ' + dipinjam + ')');
        teks.className = cocok ? '' : 'denda';
        inputJumlah(baris[0]).setCustomValidity(cocok ? '' : 'Total jumlah harus sama dengan jumlah dipinjam (' + dipinjam + ').');
    }

    tbody.addEventListener('input', function (e) {
        var tr = e.target.closest('tr');
        if (tr && e.target.matches('input[name$="[jumlah]"]')) perbaruiTotal(tr.dataset.alat);
    });

    tbody.addEventListener('click', function (e) {
        var tr = e.target.closest('tr');
        if (!tr) return;
        var id = tr.dataset.alat;

        if (e.target.matches('[data-pisah]')) {
            var grup = barisAlat(id);
            var klon = templat.content.cloneNode(true);
            var baru = klon.querySelector('tr');
            var i = index++;

            baru.dataset.alat = id;
            baru.dataset.dipinjam = tr.dataset.dipinjam;
            baru.querySelectorAll('[name]').forEach(function (el) { el.name = el.name.replace('__INDEX__', i); });
            baru.querySelector('input[type=hidden]').value = id;
            baru.querySelector('.nama-lanjutan').textContent = tr.querySelector('.alat-nama').textContent;
            inputJumlah(baru).max = tr.dataset.dipinjam;

            grup[grup.length - 1].after(baru);

            // Ambil 1 unit dari baris pertama supaya total tetap sama
            var pertama = inputJumlah(tr);
            if ((parseInt(pertama.value, 10) || 0) > 1) pertama.value = parseInt(pertama.value, 10) - 1;

            perbaruiTotal(id);
        } else if (e.target.matches('[data-hapus]')) {
            tr.remove();
            perbaruiTotal(id);
        }
    });

    var sudah = {};
    Array.prototype.forEach.call(tbody.rows, function (tr) {
        if (!sudah[tr.dataset.alat]) { sudah[tr.dataset.alat] = true; perbaruiTotal(tr.dataset.alat); }
    });
})();
