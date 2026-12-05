# Reset password akun lokal

Tanggal: 5 Desember 2026 (Asia/Bangkok).

Database: `kiucoid_po` pada localhost. Tabel: `tb_user`.
Seluruh 36 akun berhasil diubah passwordnya menjadi `1234`.
Hanya kolom `password` yang diubah; tidak ada perubahan skema database.
Password di-hash per akun menggunakan PHP `password_hash(..., PASSWORD_DEFAULT)` sesuai mekanisme aplikasi.
Eksekusi menggunakan transaksi InnoDB dan prepared statement berdasarkan `id_user`.
Verifikasi sebelum commit: 36 dari 36 hash lolos `password_verify` untuk password yang diminta.

Backup pasangan id_user dan hash sebelumnya tersimpan di luar direktori web:
`C:/Users/bram/AppData/Local/Codex/database-backups/poerp/tb_user-passwords-20261205-031919.json`.
Backup memuat informasi autentikasi; simpan untuk pemulihan lokal.
