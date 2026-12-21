/*
 * Inisialisasi DataTables untuk semua <table class="data-table">.
 *
 * Atribut yang dibaca dari tabel:
 *   data-kosong="..."   pesan saat tabel tidak berisi data
 *   data-export         tampilkan tombol Salin / Excel / PDF / Cetak
 *   data-judul="..."    judul pada hasil ekspor (default: judul halaman)
 * Kolom dengan <th class="no-sort"> tidak bisa diurutkan, dicari, maupun diekspor.
 */
(function ($) {
    if (!$ || !$.fn || !$.fn.DataTable) return;

    // ---- Tipe urutan khusus: tanggal d/m/Y [H:i[:s]] dan rupiah "Rp 1.000" ----
    // Tanda "-" (data kosong) dianggap cocok supaya kolom tetap terdeteksi.
    var reTanggal = /^(\d{2})\/(\d{2})\/(\d{4})(?:\s+(\d{2}):(\d{2})(?::(\d{2}))?)?$/;
    var reRupiah  = /^Rp\s*[\d.]+$/;

    $.fn.dataTable.ext.type.detect.unshift(function (d) {
        d = $.trim(String(d).replace(/<[^>]*>/g, ''));
        if (d === '-' || reTanggal.test(d)) return 'tanggal-id';
        return null;
    });
    $.fn.dataTable.ext.type.detect.unshift(function (d) {
        d = $.trim(String(d).replace(/<[^>]*>/g, ''));
        if (d === '-' || reRupiah.test(d)) return 'rupiah-id';
        return null;
    });

    $.fn.dataTable.ext.type.order['tanggal-id-pre'] = function (d) {
        var m = reTanggal.exec($.trim(String(d).replace(/<[^>]*>/g, '')));
        if (!m) return 0;
        return Number(m[3] + m[2] + m[1] + (m[4] || '00') + (m[5] || '00') + (m[6] || '00'));
    };
    $.fn.dataTable.ext.type.order['rupiah-id-pre'] = function (d) {
        var angka = String(d).replace(/<[^>]*>/g, '').replace(/[^\d]/g, '');
        return angka === '' ? 0 : Number(angka);
    };

    var bahasa = {
        lengthMenu: 'Tampilkan _MENU_ data',
        search: 'Cari:',
        searchPlaceholder: 'Ketik untuk mencari...',
        info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
        infoEmpty: 'Tidak ada data',
        infoFiltered: '(disaring dari _MAX_ data)',
        zeroRecords: 'Data tidak ditemukan.',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya ›', previous: '‹ Sebelumnya' }
    };

    $('table.data-table').each(function () {
        var $tabel = $(this);
        var judul = $tabel.data('judul') || $.trim($('.topbar-title').first().text());
        var bisaEkspor = $tabel.is('[data-export]') && $.fn.dataTable.Buttons;
        var kolomEkspor = { columns: ':not(.no-sort)' };

        var opsi = {
            autoWidth: false,
            order: [],                       // pertahankan urutan dari server
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'Semua']],
            columnDefs: [{ targets: 'no-sort', orderable: false, searchable: false }],
            language: $.extend({}, bahasa, { emptyTable: $tabel.data('kosong') || 'Belum ada data.' }),
            dom: '<"dt-top"<"dt-left"l' + (bisaEkspor ? 'B' : '') + '><"dt-right"f>>'
               + '<"tabel-scroll"t><"dt-bottom"ip>'
        };

        if (bisaEkspor) {
            opsi.buttons = [
                { extend: 'copy',  text: 'Salin',  exportOptions: kolomEkspor },
                { extend: 'excel', text: 'Excel',  title: judul, exportOptions: kolomEkspor },
                { extend: 'pdf',   text: 'PDF',    title: judul, exportOptions: kolomEkspor,
                  orientation: 'landscape', pageSize: 'A4' },
                { extend: 'print', text: 'Cetak',  title: judul, exportOptions: kolomEkspor }
            ];
        }

        $tabel.DataTable(opsi);
    });
})(window.jQuery);
