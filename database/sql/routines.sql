-- Trigger, Stored Procedure, dan Function untuk aplikasi Peminjaman Alat.
-- Bisa dijalankan lewat migration (php artisan migrate) atau di-import langsung lewat phpMyAdmin.

DELIMITER $$

DROP TRIGGER IF EXISTS trg_peminjaman_cek_stok$$
CREATE TRIGGER trg_peminjaman_cek_stok BEFORE UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF OLD.status = 'disetujui' AND NEW.status = 'dipinjam' THEN
        IF EXISTS (
            SELECT 1 FROM detail_peminjaman d
            JOIN alat a ON a.id_alat = d.id_alat
            WHERE d.id_peminjaman = NEW.id_peminjaman AND a.stok_tersedia < d.jumlah
        ) THEN
            SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Stok alat tidak mencukupi untuk diserahkan';
        END IF;
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_peminjaman_kurangi_stok$$
CREATE TRIGGER trg_peminjaman_kurangi_stok AFTER UPDATE ON peminjaman
FOR EACH ROW
BEGIN
    IF OLD.status = 'disetujui' AND NEW.status = 'dipinjam' THEN
        UPDATE alat a
        SET a.stok_tersedia = a.stok_tersedia - (
            SELECT SUM(d.jumlah) FROM detail_peminjaman d
            WHERE d.id_peminjaman = NEW.id_peminjaman AND d.id_alat = a.id_alat
        )
        WHERE a.id_alat IN (
            SELECT id_alat FROM detail_peminjaman WHERE id_peminjaman = NEW.id_peminjaman
        );
    END IF;
END$$

DROP TRIGGER IF EXISTS trg_pengembalian_tambah_stok$$
CREATE TRIGGER trg_pengembalian_tambah_stok AFTER UPDATE ON pengembalian
FOR EACH ROW
BEGIN
    IF OLD.status = 'proses' AND NEW.status = 'selesai' THEN
        UPDATE alat a
        SET a.stok_tersedia = a.stok_tersedia + (
            SELECT SUM(dp.jumlah_dikembalikan) FROM detail_pengembalian dp
            WHERE dp.id_pengembalian = NEW.id_pengembalian
              AND dp.id_alat = a.id_alat
              AND dp.kondisi_alat IN ('baik', 'rusak_ringan')
        )
        WHERE a.id_alat IN (
            SELECT id_alat FROM detail_pengembalian
            WHERE id_pengembalian = NEW.id_pengembalian
              AND kondisi_alat IN ('baik', 'rusak_ringan')
        );
    END IF;
END$$

DROP PROCEDURE IF EXISTS sp_serahkan_alat$$
CREATE PROCEDURE sp_serahkan_alat(IN p_id_peminjaman INT, IN p_id_user INT, IN p_ip VARCHAR(45))
BEGIN
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    UPDATE peminjaman SET status = 'dipinjam'
    WHERE id_peminjaman = p_id_peminjaman AND status = 'disetujui';

    IF ROW_COUNT() = 0 THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Peminjaman tidak berstatus disetujui';
    END IF;

    INSERT INTO log_aktivitas (id_user, aktivitas, ip_address)
    VALUES (p_id_user, CONCAT('Menyerahkan alat untuk peminjaman #', p_id_peminjaman), p_ip);

    COMMIT;
END$$

DROP PROCEDURE IF EXISTS sp_selesaikan_pengembalian$$
CREATE PROCEDURE sp_selesaikan_pengembalian(IN p_id_pengembalian INT, IN p_id_petugas INT, IN p_ip VARCHAR(45))
BEGIN
    DECLARE v_id_peminjaman INT DEFAULT NULL;

    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        RESIGNAL;
    END;

    START TRANSACTION;

    SELECT id_peminjaman INTO v_id_peminjaman
    FROM pengembalian
    WHERE id_pengembalian = p_id_pengembalian AND status = 'proses'
    FOR UPDATE;

    IF v_id_peminjaman IS NULL THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pengembalian tidak ditemukan atau sudah selesai';
    END IF;

    IF NOT EXISTS (SELECT 1 FROM detail_pengembalian WHERE id_pengembalian = p_id_pengembalian) THEN
        SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Rincian pemeriksaan alat belum diisi';
    END IF;

    UPDATE pengembalian SET status = 'selesai', id_petugas = p_id_petugas
    WHERE id_pengembalian = p_id_pengembalian;

    UPDATE peminjaman SET status = 'selesai' WHERE id_peminjaman = v_id_peminjaman;

    INSERT INTO log_aktivitas (id_user, aktivitas, ip_address)
    VALUES (p_id_petugas, CONCAT('Menyelesaikan pengembalian #', p_id_pengembalian), p_ip);

    COMMIT;
END$$

DROP FUNCTION IF EXISTS fn_hitung_denda$$
CREATE FUNCTION fn_hitung_denda(p_rencana DATE, p_kembali DATE, p_tarif INT)
RETURNS INT
DETERMINISTIC
BEGIN
    IF p_kembali > p_rencana THEN
        RETURN DATEDIFF(p_kembali, p_rencana) * p_tarif;
    END IF;
    RETURN 0;
END$$

DELIMITER ;
