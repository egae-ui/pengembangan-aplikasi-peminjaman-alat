-- Rincian stok per kondisi. Dijalankan oleh migration (php artisan migrate),
-- atau import SATU KALI lewat phpMyAdmin. Cadangkan database dulu.

DELIMITER $$

ALTER TABLE alat
    ADD stok_baik INT NOT NULL DEFAULT 0,
    ADD stok_rusak_ringan INT NOT NULL DEFAULT 0,
    ADD stok_rusak_berat INT NOT NULL DEFAULT 0$$

ALTER TABLE detail_peminjaman
    ADD ambil_baik INT NOT NULL DEFAULT 0,
    ADD ambil_rusak_ringan INT NOT NULL DEFAULT 0,
    ADD ambil_rusak_berat INT NOT NULL DEFAULT 0$$

-- Semua kondisi kini dihitung sebagai stok, termasuk rusak berat
UPDATE alat a SET a.stok_tersedia = GREATEST(a.jumlah_total - (
    SELECT COALESCE(SUM(d.jumlah), 0) FROM detail_peminjaman d
    JOIN peminjaman p ON p.id_peminjaman = d.id_peminjaman
    WHERE d.id_alat = a.id_alat AND p.status = 'dipinjam'), 0)
WHERE a.kondisi = 'rusak_berat'$$

UPDATE alat SET
    stok_baik         = IF(kondisi = 'baik', stok_tersedia, 0),
    stok_rusak_ringan = IF(kondisi = 'rusak_ringan', stok_tersedia, 0),
    stok_rusak_berat  = IF(kondisi = 'rusak_berat', stok_tersedia, 0)$$

-- Saat alat diserahkan: ambil dari Baik, lalu Rusak Ringan, lalu Rusak Berat
DROP TRIGGER IF EXISTS trg_peminjaman_kurangi_stok$$
CREATE TRIGGER trg_peminjaman_kurangi_stok AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF OLD.status = 'disetujui' AND NEW.status = 'dipinjam' THEN
        UPDATE detail_peminjaman d JOIN alat a ON a.id_alat = d.id_alat
        SET d.ambil_baik = LEAST(d.jumlah, a.stok_baik),
            d.ambil_rusak_ringan = LEAST(d.jumlah - LEAST(d.jumlah, a.stok_baik), a.stok_rusak_ringan),
            d.ambil_rusak_berat = d.jumlah - LEAST(d.jumlah, a.stok_baik)
                - LEAST(d.jumlah - LEAST(d.jumlah, a.stok_baik), a.stok_rusak_ringan)
        WHERE d.id_peminjaman = NEW.id_peminjaman;

        UPDATE alat a JOIN detail_peminjaman d ON d.id_alat = a.id_alat
        SET a.stok_baik = a.stok_baik - d.ambil_baik,
            a.stok_rusak_ringan = a.stok_rusak_ringan - d.ambil_rusak_ringan,
            a.stok_rusak_berat = a.stok_rusak_berat - d.ambil_rusak_berat,
            a.stok_tersedia = a.stok_tersedia - d.jumlah
        WHERE d.id_peminjaman = NEW.id_peminjaman;
    END IF;
END$$

-- Saat pengembalian selesai: tambah stok sesuai kondisi, unit hilang mengurangi total
DROP TRIGGER IF EXISTS trg_pengembalian_tambah_stok$$
CREATE TRIGGER trg_pengembalian_tambah_stok AFTER UPDATE ON pengembalian
FOR EACH ROW
BEGIN
    IF OLD.status = 'proses' AND NEW.status = 'selesai' THEN
        UPDATE alat a JOIN (
            SELECT id_alat,
                SUM(IF(kondisi_alat = 'baik', jumlah_dikembalikan, 0)) AS b,
                SUM(IF(kondisi_alat = 'rusak_ringan', jumlah_dikembalikan, 0)) AS rr,
                SUM(IF(kondisi_alat = 'rusak_berat', jumlah_dikembalikan, 0)) AS rb,
                SUM(IF(kondisi_alat = 'hilang', jumlah_dikembalikan, 0)) AS h
            FROM detail_pengembalian WHERE id_pengembalian = NEW.id_pengembalian
            GROUP BY id_alat
        ) x ON x.id_alat = a.id_alat
        SET a.stok_baik = a.stok_baik + x.b,
            a.stok_rusak_ringan = a.stok_rusak_ringan + x.rr,
            a.stok_rusak_berat = a.stok_rusak_berat + x.rb,
            a.stok_tersedia = a.stok_tersedia + x.b + x.rr + x.rb,
            a.jumlah_total = a.jumlah_total - x.h;
    END IF;
END$$

DELIMITER ;
