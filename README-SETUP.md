# Aplikasi Peminjaman Alat (Laravel)

## Cara memasang
0. Pasang paket ikon (logo): `composer require codeat3/blade-fluentui-system-icons`
1. Salin isi folder ini ke project Laravel (timpa file yang sama: `routes/web.php`, `DatabaseSeeder.php`, dst).
2. Di `.env` pakai `SESSION_DRIVER=file` (atau buat tabel sessions), lalu `php artisan config:clear`.
3. Reset database dan isi data awal:
   `php artisan migrate:fresh --seed`
   (migration terakhir otomatis membuat trigger, stored procedure, dan function dari `database/sql/routines.sql`).
4. Jalankan `php artisan serve`, buka http://127.0.0.1:8000/login

## Akun uji (password: password123)
| Username | Role |
|---|---|
| admin | Admin |
| petugas | Petugas |
| peminjam | Peminjam |

## Objek database
| Nama | Jenis | Fungsi |
|---|---|---|
| trg_peminjaman_cek_stok | Trigger (BEFORE UPDATE peminjaman) | Menolak penyerahan jika stok kurang |
| trg_peminjaman_kurangi_stok | Trigger (AFTER UPDATE peminjaman) | Kurangi stok saat status disetujui -> dipinjam |
| trg_pengembalian_tambah_stok | Trigger (AFTER UPDATE pengembalian) | Tambah stok untuk alat baik / rusak ringan saat pengembalian selesai |
| sp_serahkan_alat | Stored procedure | Penyerahan alat, START TRANSACTION / COMMIT / ROLLBACK |
| sp_selesaikan_pengembalian | Stored procedure | Menyelesaikan pengembalian, START TRANSACTION / COMMIT / ROLLBACK |
| fn_hitung_denda | Function | Denda = hari terlambat x tarif (Rp 5.000/hari, `Pengembalian::TARIF_DENDA`) |

## Membuat file .sql untuk dikumpulkan
Setelah `migrate:fresh --seed`, buka phpMyAdmin, pilih database, Export (format SQL, centang "Add CREATE PROCEDURE / FUNCTION / EVENT" dan "Add CREATE TRIGGER").

## Tabel data (DataTables)
Semua halaman daftar memakai DataTables (pencarian, urut kolom, jumlah baris per halaman, navigasi halaman).
Halaman Alat, Peminjaman, Pengembalian, Log Aktivitas (Admin) dan Laporan (Petugas) punya tombol ekspor Salin / Excel / PDF / Cetak.
- Pustaka ada di `public/vendor/datatables/`, pengaturan di `public/js/datatable-init.js`, tampilan di `public/css/datatable.css`.
- Controller mengambil maksimal 1000 baris (`->limit(1000)->get()`); pencarian dan pengurutan berjalan di browser.
- Untuk memakai di tabel baru: beri `class="data-table"` pada `<table>`, beri `class="no-sort"` pada `<th>` kolom aksi,
  lalu tambahkan `@include('partials.datatable', ['export' => false])` sebelum `@endsection`.
  Atribut opsional: `data-export` (tombol ekspor), `data-kosong="pesan"` (teks saat data kosong).
