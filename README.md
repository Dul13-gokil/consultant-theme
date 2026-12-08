# Fresh Consultant WordPress Theme

Tema WordPress kustom dan responsif untuk katalog program pelatihan, halaman detail kurikulum, dan formulir pendaftaran PT Fresh Galang Mandiri (Fresh Consultant). Dibangun menggunakan PHP, CSS, JavaScript native, dan tabel database MySQL bawaan WordPress tanpa ketergantungan plugin page builder.

## Fitur Utama

- Katalog program pelatihan Sertifikasi dan Non Sertifikasi dengan pencarian, 5 filter dropdown, pengurutan, dan paginasi AJAX tanpa reload halaman.
- Halaman detail pelatihan lengkap dengan informasi ringkas, tab navigasi lengket, kurikulum kelompok modul berbasis accordion, persyaratan, fasilitas, metode pelatihan, tabel jadwal tersedia, rekomendasi pelatihan terkait, dan form pendaftaran cepat.
- Halaman pendaftaran 3 langkah dengan indikator progres, saran judul pelatihan otomatis, validasi real-time, ringkasan data, dan pengalihan otomatis ke beranda dengan pop-up notifikasi berhasil.
- Halaman pendukung untuk Tentang Kami, Artikel, Aktivitas, dan Kontak serta pop-up kontak khusus di footer.
- Animasi kemunculan elemen saat halaman digulir, transisi halus, dan keamanan dasar untuk endpoint formulir serta header HTTP.
- Panel admin WordPress untuk mengelola program pelatihan (Custom Post Type dan Meta Box) serta melihat daftar pendaftar yang tersimpan di database.

## Cara Instalasi dan Import Data Dummy

1. Pastikan WordPress sudah berjalan di lingkungan lokal (misalnya Laragon atau XAMPP) dengan PHP 8 dan MySQL.
2. Clone repository ini atau salin folder tema ke direktori wp-content/themes/fresh-consultant-theme di dalam folder WordPress Anda.
3. Masuk ke dashboard WP Admin, buka menu Appearance lalu pilih Themes, kemudian aktifkan tema Fresh Consultant.
4. Buka menu Settings lalu pilih Permalinks, ubah struktur tautan ke Post name, lalu simpan perubahan.
5. Saat tema diaktifkan, sistem akan otomatis membuat tabel database pendaftar, halaman Pendaftaran, Tentang Kami, Artikel, Aktivitas, Kontak, serta mengisi 18 data dummy program pelatihan (9 Sertifikasi dan 9 Non Sertifikasi).
6. Jika data dummy perlu dijalankan ulang secara manual, buka menu Pelatihan lalu pilih Seeder Data Dummy di WP Admin dan jalankan proses seeder dari sana.
7. Buka halaman utama website untuk mencoba katalog, filter, halaman detail, dan pendaftaran.

## Penggunaan AI

Dalam pengerjaan proyek ini saya menggunakan bantuan AI sebagai alat bantu percepatan, kemudian memeriksa, menguji, dan menyesuaikan sendiri hasil akhirnya agar sesuai desain dan berjalan stabil.

### Bagian yang Dibantu AI

- Menyusun struktur awal folder tema WordPress beserta boilerplate PHP untuk Custom Post Type, taxonomy, meta box admin, pembuatan tabel database pendaftar, dan handler AJAX.
- Membuat kerangka dasar styling CSS dan struktur awal JavaScript untuk filter katalog, accordion kurikulum, dan alur form multi-step.
- Membantu pemeriksaan awal keamanan kode (security headers, validasi input server-side, dan proteksi spam dasar).

### Bagian yang Diperbaiki dan Disesuaikan Sendiri

- Menyamakan detail tampilan website dengan desain referensi satu per satu, termasuk proporsi hero dan aksen garis biru, gaya header transparan pada beranda dan header putih pada halaman dalam, ikon jadwal dan metode pelatihan, struktur modul kurikulum per kelompok, serta tata letak footer.
- Memperbaiki tampilan responsif pada perangkat mobile, termasuk posisi header terhadap admin bar WordPress, posisi copyright dan tombol media sosial di footer, serta jarak antar elemen.
- Menyempurnakan pengalaman pengguna, seperti tombol pencarian yang langsung mengarahkan ke area pencarian, peringatan validasi form yang otomatis hilang saat kolom diisi dengan benar, notifikasi pop-up di bagian atas saat pendaftaran atau penyimpanan pelatihan berhasil, pengalihan ke beranda setelah mendaftar, serta pop-up kontak khusus di footer menggantikan dialog bawaan browser.
- Menyesuaikan data dummy dan kurikulum agar setiap program Sertifikasi maupun Non Sertifikasi memiliki kelompok modul tersendiri, serta membersihkan kode dari komentar yang tidak diperlukan agar lebih rapi dan mudah dibaca.
