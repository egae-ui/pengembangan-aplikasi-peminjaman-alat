-- Peminjam memilih kondisi unit saat mengajukan. Pilihan disimpan di detail_peminjaman
-- (ambil_baik, ambil_rusak_ringan, ambil_rusak_berat). Dijalankan oleh migration
-- (php artisan migrate), atau import SATU KALI lewat phpMyAdmin setelah stok_kondisi.sql.
-- Baris lama yang belum punya pilihan tetap diambil otomatis: baik, rusak ringan, rusak berat.

DELIMITER $$

DROP TRIGGER IF EXISTS trg_peminjaman_cek_stok$$
CREATE TRIGGER trg_peminjaman_cek_stok BEFORE UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF OLD.status = 'disetujui' AND NEW.status = 'dipinjam' THEN
        IF EXISTS (
            SELECT 1 FROM detail_peminjaman d
            JOIN alat a ON a.id_alat = d.id_alat
            WHERE d.id_peminjaman = NEW.id_peminjaman
              AND (
                    a.stok_tersedia < d.jumlah
                    OR (
                        d.ambil_baik + d.ambil_rusak_ringan + d.ambil_rusak_berat = d.jumlah
                        AND (a.stok_baik < d.ambil_baik
                             OR a.stok_rusak_ringan < d.ambil_rusak_ringan
                             OR a.stok_rusak_berat < d.ambil_rusak_berat)
                    )
              )
        ) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok alat tidak mencukupi untuk diserahkan (periksa stok per kondisi)';
        END IF;
    END IF;
END$$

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
        WHERE d.id_peminjaman = NEW.id_peminjaman
          AND d.ambil_baik + d.ambil_rusak_ringan + d.ambil_rusak_berat <> d.jumlah;

        UPDATE alat a JOIN detail_peminjaman d ON d.id_alat = a.id_alat
        SET a.stok_baik = a.stok_baik - d.ambil_baik,
            a.stok_rusak_ringan = a.stok_rusak_ringan - d.ambil_rusak_ringan,
            a.stok_rusak_berat = a.stok_rusak_berat - d.ambil_rusak_berat,
            a.stok_tersedia = a.stok_tersedia - d.jumlah
        WHERE d.id_peminjaman = NEW.id_peminjaman;
    END IF;
END$$

DELIMITER ;
