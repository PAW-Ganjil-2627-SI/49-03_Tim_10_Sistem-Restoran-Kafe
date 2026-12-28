# Demo restoran Kelompok 10

Jalankan perintah dari folder PAW-KEL.10 yang berisi artisan. Gunakan PHP 8.2 atau lebih baru yang sesuai dengan dependensi Composer, ekstensi pdo_mysql, dan MySQL atau MariaDB. Folder vendor dan aset frontend sudah disertakan di ZIP.

## Menjalankan aplikasi

1. Ekstrak ke folder baru. Simpan salinan database yang sudah ada. ZIP berisi kode dan konfigurasi lokal, tanpa isi database MySQL.
2. Aktifkan MySQL dan sesuaikan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD di .env. Gunakan database yang sesuai dengan proyek. Untuk demo baru, buat database kosong tersendiri dan isi DB_DATABASE dengan namanya.
3. Jalankan perintah berikut.

   ```sh
   php artisan config:clear
   php artisan route:clear
   php artisan view:clear
   php artisan migrate:status
   ```

   Jika database baru belum memiliki tabel migrasi, lanjutkan dengan `php artisan migrate`. Untuk database lama, jalankan migrasi yang tertunda hanya setelah mencocokkan tabel yang sudah ada. Bila tabel sudah ada tetapi riwayat migrasi kosong, gunakan database demo terpisah. Jangan memakai migrate:fresh pada database lama.
4. Khusus database demo kosong dengan APP_ENV=local, jalankan `php artisan db:seed` untuk membuat akun dari database/seeders/DatabaseSeeder.php. Hindari menjalankan seeder di database lama karena bisa mengatur ulang kata sandi akun contoh. Gunakan akun internal yang sudah ada jika memakai data lama.
5. Jalankan `php artisan serve`. Buka http://127.0.0.1:8000 dan pilih Halaman Login. Gunakan alamat yang ditampilkan terminal jika port berbeda.

## Membuktikan API

Masuk sebagai admin di browser. Buka alamat API di tab baru pada browser dan host yang sama. Gunakan 127.0.0.1 secara konsisten agar sesi login terbaca.

| Modul | GET | Akses |
| --- | --- | --- |
| Menu | /api/menu | Publik |
| Meja | /api/meja | Internal |
| Staff | /api/staff | Internal |
| Supplier | /api/suppliers | Internal |

Respons sukses berbentuk JSON dengan kunci `data`. Jika tabel kosong, hasilnya {"data":[]}. Tambahkan satu data lewat formulir web lalu muat ulang API. Ulangi setelah edit dan hapus. Coba juga /api/suppliers?cari=Segar untuk pencarian. GET /api/user menampilkan profil akun yang login. Setelah logout, API internal menghasilkan HTTP 401. Akun pelanggan yang login menerima 403 untuk modul internal.

API memakai sesi login web. Tidak perlu membuat token terpisah. Untuk melihat daftar rute dan middleware jalankan `php artisan route:list --path=api -v`.

## Akses web

- Tamu dan pelanggan tetap bisa membaca menu. Registrasi publik membuat akun customer.
- Akun internal mencakup admin, manager, staff dan user. Semua dapat membaca meja dan pegawai serta mengelola supplier. Modul supplier sebelumnya menampilkan kontrol CRUD tanpa pembeda peran.
- Admin dapat mengubah semua modul. Manager dapat menambah dan mengedit meja. Hanya admin dapat menghapus meja atau mengubah menu dan pegawai.
- Detail supplier memakai tabel yang sudah ada untuk menampilkan satu supplier.

## Uji otomatis

Gunakan pdo_sqlite dan konfigurasi pengujian bawaan phpunit.xml dengan SQLite :memory:. Pastikan tidak ada variabel DB_CONNECTION atau DB_DATABASE dari sistem yang mengarah ke database kerja. Jalankan `php vendor/bin/phpunit`. Tes RestaurantTest memakai RefreshDatabase dan hanya boleh berjalan di database pengujian.

## GitHub PAW

ZIP ini untuk penggunaan lokal. Jangan unggah ZIP utuh atau .env ke repository. Cabang lokal paw-api-middleware memuat perubahan proyek. Dari folder hasil ekstraksi, cek tujuan dan isi perubahan sebelum mengirim.

```sh
git status
git remote -v
git diff --stat main...HEAD
```

Jika origin sesuai dengan repository PAW kelompok dan kamu berwenang, jalankan `git push -u origin paw-api-middleware` lalu buat pull request ke cabang kelompok. Perubahan README di luar PAW-KEL.10 yang sudah ada di ZIP awal tetap terpisah.
