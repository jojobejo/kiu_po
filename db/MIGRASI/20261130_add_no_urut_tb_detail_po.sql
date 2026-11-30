-- =============================================================================
-- MIGRASI DATABASE: Penambahan Kolom `no_urut` pada Tabel `tb_detail_po`
-- Tanggal: 2026-11-30
-- Deskripsi:
--   1. Menambahkan kolom `no_urut` (INT(11) NOT NULL DEFAULT 0) setelah `id_det_po`
--      pada tabel `tb_detail_po` untuk menyimpan urutan item barang PO.
--   2. Mengisi (backfill) nilai `no_urut` secara berurutan (1, 2, 3, ...) per `kd_po`
--      untuk data PO lama yang masih bernilai 0.
-- =============================================================================

-- 1. Tambah kolom `no_urut` (Aman dijalankan di MySQL / MariaDB via phpMyAdmin)
ALTER TABLE `tb_detail_po`
ADD COLUMN `no_urut` INT(11) NOT NULL DEFAULT 0 AFTER `id_det_po`;

-- 2. Backfill data lama: isi `no_urut` berurutan per `kd_po` berdasarkan `id_det_po`
SET @prev_kd_po := '';
SET @row_num := 0;

UPDATE `tb_detail_po` d
JOIN (
    SELECT
        `id_det_po`,
        (@row_num := IF(@prev_kd_po = `kd_po`, @row_num + 1, 1)) AS `urut_baru`,
        (@prev_kd_po := `kd_po`) AS `dummy_kd_po`
    FROM `tb_detail_po`
    ORDER BY `kd_po` ASC, `id_det_po` ASC
) r ON d.`id_det_po` = r.`id_det_po`
SET d.`no_urut` = r.`urut_baru`
WHERE d.`no_urut` = 0;
