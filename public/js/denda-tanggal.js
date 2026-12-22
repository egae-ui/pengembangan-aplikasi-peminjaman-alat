// Menghitung denda keterlambatan langsung saat tanggal kembali diubah.
// Butuh #tanggal_kembali (input date) dan #denda-teks (data-rencana="YYYY-MM-DD", data-tarif="rupiah per hari").
(function () {
    var tgl = document.getElementById('tanggal_kembali');
    var teks = document.getElementById('denda-teks');
    if (!tgl || !teks) return;

    function hitung() {
        if (!tgl.value) return;
        var rencana = Date.parse(teks.dataset.rencana);
        var kembali = Date.parse(tgl.value);
        var tarif = parseInt(teks.dataset.tarif, 10) || 0;
        var hari = Math.max(0, Math.round((kembali - rencana) / 86400000));

        if (hari > 0) {
            teks.className = 'denda';
            teks.textContent = 'Terlambat ' + hari + ' hari \u00b7 Rp ' + (hari * tarif).toLocaleString('id-ID');
        } else {
            teks.className = '';
            teks.textContent = 'Tepat waktu, tidak ada denda';
        }
    }

    tgl.addEventListener('input', hitung);
    tgl.addEventListener('change', hitung);
    hitung();
})();
