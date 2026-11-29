# Matriks Hak Akses Pengguna — Sistem Pemesanan Tiket Wisata

Dibuat dari audit seluruh route, middleware, controller, dan menu aplikasi pada 29 November 2026.

## File hasil

| File | Isi |
|---|---|
| `matriks-hak-akses-peran.csv` | Matriks **peran vs modul/fitur** dengan notasi hak `C/R/U/D`. |
| `matriks-hak-akses-pengguna.csv` | Matriks **per akun pengguna yang terdaftar di database** (17 akun) terhadap 16 modul. |

Kedua file memakai pemisah `;` dan UTF-8 BOM agar langsung terbaca dengan benar di Microsoft Excel (lokal Indonesia). Jika Excel masih menggabungkan kolom, gunakan **Data → From Text/CSV → Delimiter: Semicolon → Encoding: UTF-8**.

## Legenda

### `matriks-hak-akses-peran.csv`
- `C` = Create / tambah data
- `R` = Read / lihat data
- `U` = Update / ubah atau validasi data
- `D` = Delete / hapus data
- `CRUD` = keempat hak di atas
- `-` = tidak memiliki akses
- `*` = akses terbatas (hanya data milik sendiri, atau dipanggil sistem eksternal)

Contoh: `R*` pada **Detail pesanan** berarti konsumen hanya bisa melihat pesanan miliknya sendiri.

### `matriks-hak-akses-pengguna.csv`
- `v` = memiliki akses ke modul tersebut
- `v*` = memiliki akses, tetapi hanya untuk data milik sendiri
- `-` = tidak memiliki akses

## Sumber audit

1. `routes/web.php` — seluruh route dan group middleware `role:...`.
2. `bootstrap/app.php` — alias middleware `role` → `EnsureUserHasRole`, serta `EnsureUserIsActive` yang dipasang global pada grup web.
3. `app/Http/Middleware/EnsureUserHasRole.php` — memblokir akses dengan status 403 bila `level` user tidak termasuk daftar peran yang diizinkan.
4. `app/Models/User.php` — empat peran: `admin`, `bendahara`, `direktur`, `konsumen`.
5. `app/Http/Controllers/Konsumen/PemesananController.php` — pembatasan tambahan: daftar pesanan difilter by `user_id`, dan `ensureOwner()` memberi 403 bila mengakses pesanan orang lain.
6. `resources/views/layouts/*.blade.php` dan `resources/views/dashboard.blade.php` — menu navigasi dan kartu akses cepat per peran.
7. `database/seeders/UserSeeder.php` dan tabel `users` — daftar akun untuk matriks per pengguna.

## Catatan penting

- Setiap request web melewati `EnsureUserIsActive`: akun yang dinonaktifkan admin akan otomatis logout.
- Rute publik (`home`, `paket.index`, `paket.show`) bisa diakses tamu; login dan registrasi hanya untuk *guest*.
- Webhook Midtrans (`midtrans.callback`) dipanggil oleh sistem pembayaran, bukan oleh pengguna, dan dikecualikan dari CSRF.
- Matriks per pengguna diambil dari data `users` saat file dibuat. Jika subsequently ada akun baru/perubahan level, file perlu diperbarui.
