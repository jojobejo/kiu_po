# Perbaikan Account Setting production

## Temuan dan perubahan

Pada 5 Desember 2026, login production berhasil, tetapi menu Account Setting
(`/usersetting`) menampilkan `Unable to load the requested file: content/user/bodysetting.php`.
Controller aktif meminta folder `user`, sedangkan Git dan folder pada screenshot
production menggunakan `User`. Filesystem yang membedakan huruf besar/kecil akan
menganggap keduanya sebagai path berbeda, walaupun di Windows dapat berjalan.

Referensi view pada `application/controllers/user/C_User.php` disesuaikan menjadi
`content/User` untuk body, datatables, dan bodysetting. Referensi modal pada
`application/views/content/User/body.php` juga disamakan.
Route `usersetting` tetap menuju `user/C_User/usersetting`.

## Deploy dan penggunaan

1. Cadangkan file production yang akan ditimpa.
2. Upload `application/controllers/user/C_User.php` dari hasil perbaikan ini
   ke path yang sama pada application aktif production.
3. Upload `application/views/content/User/body.php` ke path yang sama.
4. Pastikan folder production bernama tepat `application/views/content/User`
   dan berisi `bodysetting.php`, `body.php`, `datatables.php`, serta
   `modal/modalUser.php`. Tidak perlu mengganti nama folder menjadi huruf kecil.
5. Login, pilih **Account Setting**, dan pastikan `/usersetting` menampilkan
   halaman beserta informasi akun. Pengujian akses tidak perlu menekan Simpan
   atau mengubah password.
6. Untuk akun yang berhak mengelola user, periksa halaman User dan modalnya.
7. Bila masih muncul pesan lama, pastikan file ditimpa pada document root yang
   benar; bila hosting memakai OPcache yang tidak memeriksa timestamp, lakukan
   reload PHP melalui panel hosting sesuai prosedur administrator.

Untuk rollback, pulihkan dua file dari cadangan. Salinan di
`application/controllers/controllers` dan `application/controllers/views` bukan
path aktif standar dari entrypoint root dan tidak diubah dalam perbaikan ini.

## Verifikasi dan batasan

Error production direproduksi melalui browser menggunakan akun yang disediakan.
Perbaikan dilakukan di workspace; upload production belum dilakukan karena
sesi ini tidak memiliki akses deployment hosting. Validasi sintaks PHP dan
kecocokan case path dicatat pada hasil pekerjaan. Pengujian ulang production
setelah upload tetap diperlukan.

## Database

Tidak ada perubahan skema, query, atau data database. Tidak diperlukan migrasi
atau skrip SQL; dokumentasi ini berada di folder aplikasi.
