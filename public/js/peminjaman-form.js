(function () {
    var wadah = document.getElementById('items');
    var tombolTambah = document.getElementById('add-item');
    var templat = document.getElementById('item-template');
    if (!wadah || !tombolTambah || !templat) return;

    var index = wadah.querySelectorAll('.item-row').length;
    var LABEL = { baik: 'Baik', rusak_ringan: 'Rusak ringan', rusak_berat: 'Rusak berat' };

    // Stok per kondisi dari alat yang dipilih pada satu baris (null bila belum memilih alat)
    function stokAlat(baris) {
        var pilihAlat = baris.querySelector('select[name$="[id_alat]"]');
        var opsi = pilihAlat && pilihAlat.options[pilihAlat.selectedIndex];
        if (!opsi || !opsi.value) return null;
        return {
            baik: parseInt(opsi.dataset.baik, 10) || 0,
            rusak_ringan: parseInt(opsi.dataset.rusakRingan, 10) || 0,
            rusak_berat: parseInt(opsi.dataset.rusakBerat, 10) || 0
        };
    }

    // Tampilkan stok di tiap kondisi, nonaktifkan kondisi yang stoknya 0, batasi jumlah
    function perbarui(baris) {
        var stok = stokAlat(baris);
        var kondisi = baris.querySelector('select[name$="[kondisi]"]');
        var jumlah = baris.querySelector('input[name$="[jumlah]"]');

        Array.prototype.forEach.call(kondisi.options, function (o) {
            if (!o.value) return;
            o.textContent = stok ? LABEL[o.value] + ' (' + stok[o.value] + ')' : LABEL[o.value];
            o.disabled = stok ? stok[o.value] < 1 : false;
        });

        if (kondisi.value && kondisi.options[kondisi.selectedIndex].disabled) kondisi.value = '';

        if (stok && kondisi.value) jumlah.max = stok[kondisi.value];
        else jumlah.removeAttribute('max');
    }

    tombolTambah.addEventListener('click', function () {
        var html = templat.innerHTML.replace(/__INDEX__/g, String(index++));
        wadah.insertAdjacentHTML('beforeend', html);
        perbarui(wadah.lastElementChild);
    });

    wadah.addEventListener('change', function (e) {
        var baris = e.target.closest('.item-row');
        if (baris) perbarui(baris);
    });

    wadah.addEventListener('click', function (e) {
        if (!e.target.matches('[data-remove]')) return;
        var baris = e.target.closest('.item-row');
        if (wadah.querySelectorAll('.item-row').length > 1) {
            baris.remove();
        }
    });

    wadah.querySelectorAll('.item-row').forEach(perbarui);
})();
