# Website Penilaian EM

Aplikasi penilaian anggota organisasi menggunakan Laravel 12, Inertia 2, Vue 3, Tailwind CSS 4, dan Vite 7.

## Menjalankan instalasi baru

Prasyarat: PHP 8.2+ dengan PDO SQLite atau MySQL, Composer, serta Node.js 20.19+ atau 22.12+.

1. Instal dependensi dengan `composer install` dan `npm ci`.
2. Salin `.env.example` ke `.env` jika belum ada, kemudian jalankan `php artisan key:generate`.
3. Atur koneksi database. SQLite cocok untuk pengembangan; buat file `database/database.sqlite` dan isi `DB_CONNECTION=sqlite`. Untuk MySQL, buat database kosong dan isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD`.
4. Untuk membuat Admin pertama, isi `SEED_ADMIN_NIM`, `SEED_ADMIN_NAME`, dan `SEED_ADMIN_PASSWORD` di lingkungan lokal. Password harus unik dengan panjang minimal 12 karakter. Seeder tidak menyediakan password bersama dan tidak mengganti akun/password yang sudah ada.
5. Jalankan `php artisan migrate --seed`.
6. Jalankan `npm run build`, lalu `php artisan serve`. Untuk pengembangan frontend, jalankan `npm run dev` di terminal lain.

Seeder selalu menyiapkan enam role. Pada lingkungan local/testing dengan tabel yang masih kosong, seeder juga menyediakan jabatan dan tiga kriteria berlabel **Contoh** untuk pengujian. Data ini bukan rubrik resmi. Lingkungan production tidak diisi jabatan/kriteria contoh. Siapkan struktur organisasi dan rubrik resmi sebelum penilaian nyata; formulir menolak penyimpanan jika belum ada kriteria.

Setelah Admin pertama dibuat, kosongkan variabel bootstrap Admin dari konfigurasi lingkungan. Mengulang seeder tidak mengubah profil/password Admin yang sudah ada, tidak mempromosikan pengguna non-Admin, dan tidak mengganti rubrik yang sudah tersedia.

## Memperbarui instalasi yang sudah berisi data

Cadangkan database terlebih dahulu. Perbarui dependensi, kemudian jalankan `php artisan migrate` dan `npm run build`. Jangan memakai `migrate:fresh` atau `migrate:reset` pada database yang ingin dipertahankan.

Migrasi baru menambahkan unique constraint untuk NIM dan kombinasi penilai–target–kriteria, dukungan remember-me, serta memperbolehkan pengguna tanpa jabatan. Jika ditemukan NIM atau nilai duplikat, migrasi berhenti tanpa menghapus data. Tinjau sumber duplikasi dan tentukan koreksi secara manual sebelum mencoba kembali. Data penilaian parsial lama juga tidak diganti otomatis.

Perbaikan migrasi historis ditujukan untuk instalasi baru. Instalasi lama menerima perubahan skema melalui migrasi tambahan. Menghapus jabatan akan melepas penempatan pengguna, bukan menghapus akun mereka. Menghapus pengguna melalui menu Admin tetap menghapus penilaian yang terkait berdasarkan foreign key; konfirmasi tindakan dengan cermat.

## Aturan akses

- Admin mengelola pengguna dan melihat hasil. Admin tidak memberikan penilaian.
- Kahim/Wakahim menilai pimpinan selain dirinya sendiri, tidak termasuk Staff dan Admin.
- Kabid menilai Kahim/Wakahim dan anggota dalam bidang yang sama.
- Kadiv menilai Kahim/Wakahim, Kabid dalam bidang yang sama, dan Staff dalam bidang serta divisi yang sama.
- Staff menilai Kahim/Wakahim, Kabid dalam bidang yang sama, dan Kadiv/Staff dalam bidang serta divisi yang sama.
- Diri sendiri, target Admin, dan target dengan role tidak dikenal selalu ditolak.
- Data organisasi kosong tidak memberikan izin berdasarkan kecocokan nilai kosong. Penempatan yang belum lengkap membatasi target yang tersedia.
- Hasil hanya dapat dilihat Admin, termasuk hasil milik pengguna sendiri. URL detail lama mengarahkan Admin ke rekap.
- Admin tidak dapat menghapus akun yang sedang digunakan atau menurunkan role Admin terakhir.

Otorisasi daftar, form, dan request penyimpanan menggunakan `EvaluationEligibility` yang sama. Password dan remember token tidak dikirim dalam props halaman.

## Penilaian dan perhitungan hasil

Satu pengiriman wajib memuat tepat seluruh ID kriteria yang tersedia, masing-masing dengan skor bilangan bulat 1–5. Satu pasangan penilai–target hanya dapat mengirim sekali. Penyimpanan menggunakan transaksi; kegagalan salah satu row membatalkan seluruh pengiriman. Row penilai dikunci pada database yang mendukung row locking, dan unique constraint menjadi perlindungan tambahan terhadap duplikasi.

Rekap menggunakan query agregasi untuk semua target. Rumus dipertahankan: rata-rata skor setiap kriteria dibulatkan dua desimal, lalu rata-rata dari kriteria yang memiliki nilai dibulatkan dua desimal. Kriteria tanpa nilai ditampilkan sebagai tanda hubung dan tidak dihitung sebagai nol. Kolom `bobot` belum digunakan, menunggu aturan perhitungan resmi. Dua kriteria bernama sama tetap terpisah karena hasil dipetakan berdasarkan ID.

## Autentikasi dan konfigurasi produksi

Login dibatasi setelah lima percobaan gagal selama 60 detik per kombinasi NIM dan IP. Login yang berhasil menghapus penghitung, mengganti session ID, dan mendukung pilihan Ingat saya. Logout membatalkan sesi dan mengganti token CSRF.

Untuk production, gunakan HTTPS, `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` yang tepat, `SESSION_SECURE_COOKIE=true`, dan cache bersama/persisten jika aplikasi berjalan di beberapa instance agar rate limiter konsisten. Arahkan document root web server ke direktori `public`, bukan root repository. Jangan masukkan `.env` atau kredensial ke Git. Setelah konfigurasi selesai, gunakan `php artisan config:cache` dan `php artisan route:cache`.

Zona waktu default adalah Asia/Jakarta dan dapat diatur melalui `APP_TIMEZONE`. Perubahan konfigurasi ini tidak mengonversi tanggal historis.

Audit dependensi pada 26 November 2026 memperbarui `symfony/http-foundation` ke 7.4.24 melalui `composer.lock`. Parser header request digunakan sebelum autentikasi; regresi CVE-2026-108082 diuji pada halaman login. Gunakan `composer install` saat deployment agar versi dari lock file dipakai.

Advisory lain masih dapat muncul dalam `composer audit` dan `npm audit`. Pada fitur saat ini tidak ditemukan penggunaan TokenGuard, Markdown/YAML dari pengguna, HTTP client server ke URL pengguna, email, atau SSR Vue; frontend juga tidak menerima konfigurasi Axios dari pengguna. Temuan yang membutuhkan jalur tersebut belum terbukti terjangkau, bukan dinyatakan bebas risiko. Vite tetap untuk development lokal: jangan membuka port dev server ke jaringan atau menjalankannya sebagai server production. Jika fitur, konfigurasi proxy, atau deployment berubah, tinjau kembali relevansi advisory.

## Pengujian

- `php artisan test`: pengujian migrasi nyata pada database sementara, seeder/factory, autentikasi, role/target, transaksi/rollback, validasi kriteria, constraint, rekap, dan pengelolaan pengguna.
- `vendor/bin/pint --test` (Windows: `.\\vendor\\bin\\pint --test`): format PHP.
- `npm run build`: kompilasi produksi dan pemisahan bundle per halaman.

Tes otomatis menggunakan database sementara terisolasi. Tidak ada alasan menjalankan reset/fresh pada database aplikasi untuk menjalankan tes. Pengujian SQLite tidak menggantikan uji beban konkurensi MySQL.

## Struktur kode

Antarmuka mengikuti prototipe campus yang disepakati: sidebar navy, tombol utama oranye pada dashboard anggota, serta font Plus Jakarta Sans dan Source Sans 3 yang disimpan lokal. Dashboard anggota menampilkan progres berdasarkan target yang benar-benar berhak dinilai. Form tidak memilih skor otomatis; semua kriteria harus terisi sebelum tahap tinjauan dan konfirmasi kirim.

Rekap Admin mendukung pencarian nama/NIM, filter role, pengurutan, dan ekspor Excel (.xlsx) sesuai hasil yang sedang ditampilkan. ExcelJS dimuat saat ekspor dijalankan di browser. NIM disimpan sebagai teks, skor sebagai angka dua desimal, dan isi teks tidak dijadikan formula. File memiliki lebar kolom, pembungkusan teks, header beku, dan filter. Pencarian pengguna dilakukan di server pada seluruh data, dengan filter dan pagination tetap tersimpan di URL. Profil pribadi dan panduan tersedia untuk Admin serta anggota. Tampilan demo, pergantian role, dan angka contoh tidak digunakan dalam aplikasi.

Tambah anggota dibuka sebagai modal di daftar pengguna, dengan tampilan penuh pada ponsel. Isian dipertahankan saat validasi gagal; penutupan formulir yang sudah diisi meminta konfirmasi. Setelah berhasil, modal menutup dan konteks pencarian/filter/halaman daftar tetap dipakai. URL tambah lama mengarahkan ke modal. Ubah pengguna tetap menggunakan halaman tersendiri; kedua formulir memakai `UserFields.vue`.

Notifikasi berhasil untuk tambah, ubah, hapus pengguna, dan perubahan password memakai komponen toast Vue sendiri. Toast tampil selama 5 detik, maksimum 3 sekaligus, dengan antrean dan tombol tutup. Durasi dijeda saat hover, fokus keyboard, atau tab berada di latar belakang. ID flash mencegah notifikasi yang sama diulang ketika kembali melalui riwayat navigasi. Validasi tetap di formulir dan pengiriman penilaian tetap memakai halaman konfirmasi.

Khusus autentikasi, seluruh pesan login/logout memakai toast: berhasil masuk, gagal masuk, isian login tidak valid, pembatasan percobaan, dan berhasil keluar. Toast kesalahan menetap sampai ditutup atau pengguna mencoba masuk lagi. Kolom yang tidak valid tetap ditandai tanpa pesan inline ganda. Tampilan login awal dipertahankan.

Jalankan `node --test tests/Unit/workspace.test.mjs tests/Unit/toasts.test.mjs` untuk memeriksa kelengkapan skor, pembacaan ulang file Excel beserta tipe data dan formatnya, antrean toast, jeda durasi, dan pencegahan pengulangan. Font beserta lisensinya berada di `resources/fonts`.

- `app/Support/EvaluationEligibility.php`: aturan target penilaian.
- `app/Support/EvaluationWorkspace.php`: daftar target dan progres pribadi tanpa query per anggota.
- `app/Support/EvaluationReport.php`: agregasi nilai, metadata anggota, dan jumlah penilai unik.
- `app/Actions/SubmitEvaluation.php`: validasi lengkap, otorisasi ulang, transaksi, dan penolakan pengiriman ganda.
- `app/Http/Controllers`: autentikasi, pengguna, formulir, serta rekap.
- `app/Http/Middleware/HandleInertiaRequests.php`: data auth dan notifikasi yang dibagikan ke halaman.
- `resources/js/Pages`: halaman Vue; `resources/js/Components`: form, dialog, dan pesan bersama.
- `resources/views/app.blade.php`: shell Inertia. Tampilan Blade sebelum migrasi ke Vue sudah dihapus.
- `resources/css/app.css` dimuat sekali melalui `@vite` di shell Blade. Jangan mengimpornya lagi dari `app.js` agar stylesheet tidak termuat ganda saat development. Sidebar tidak memiliki scroll menu, kartu panduan bawah, atau profil bawah; transisi ringkas mengikuti preferensi reduced motion.
- `database`: migrasi dan data awal; `tests`: pengujian otomatis.

## Preferensi pengerjaan

Utamakan perubahan minimal sesuai permintaan dan gunakan file/komponen yang sudah ada. Buat file baru hanya jika benar-benar dibutuhkan fitur. Jangan menambah dokumen desain, metadata, atau berkas pendukung tanpa kebutuhan jelas; hapus artefak sementara setelah selesai. Jalankan pemeriksaan yang sebanding dengan perubahan.
