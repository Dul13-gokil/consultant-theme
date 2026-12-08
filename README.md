# Fresh Consultant WordPress Theme

Tema WordPress kustom dan responsif untuk katalog program pelatihan, halaman detail kurikulum, dan sistem pendaftaran PT Fresh Galang Mandiri (Fresh Consultant). Tema ini dibangun menggunakan PHP, CSS, JavaScript native, dan database MySQL bawaan WordPress tanpa plugin page builder.

## Fitur Utama

- Katalog program pelatihan Sertifikasi dan Non Sertifikasi dengan pencarian, 5 filter dropdown, pengurutan, dan paginasi AJAX tanpa reload halaman.
- Halaman detail pelatihan lengkap dengan info bar, tab navigasi lengket, kurikulum kelompok modul berbasis accordion, persyaratan, fasilitas, metode pelatihan, tabel jadwal tersedia, rekomendasi pelatihan terkait, dan form pendaftaran cepat.
- Halaman pendaftaran 3 langkah dengan progress bar, saran judul pelatihan otomatis, validasi real-time, ringkasan data, dan pengalihan otomatis ke beranda dengan pop-up notifikasi berhasil.
- Halaman pendukung untuk Tentang Kami, Artikel, Aktivitas, dan Kontak serta pop-up kontak khusus di footer.
- Animasi kemunculan elemen saat halaman digulir, transisi halus, ikon tab browser (favicon) Fresh Consultant, dan pengamanan dasar pada endpoint formulir serta header HTTP.
- Panel admin WordPress untuk mengelola program pelatihan (Custom Post Type dan Meta Box) serta melihat daftar pendaftar langsung di database MySQL.

## Cara Instalasi dari Awal hingga Selesai

### 1. Siapkan Web Server Lokal
Pastikan Anda memiliki web server lokal seperti Laragon atau XAMPP dengan PHP versi 8.0 atau lebih baru dan database MySQL. Jalankan layanan Apache (atau Nginx) dan MySQL terlebih dahulu.

### 2. Siapkan WordPress dan Database MySQL
Jika belum memiliki instalasi WordPress lokal:
1. Unduh WordPress terbaru dari wordpress.org lalu ekstrak ke folder root web server Anda, misalnya di laragon/www/fresh-consultant.
2. Buka phpMyAdmin dan buat satu database kosong di MySQL, misalnya bernama fresh_consultant.
3. Buka alamat lokal situs di browser lalu ikuti langkah instalasi standar WordPress menggunakan nama database tersebut hingga berhasil masuk ke dashboard WP Admin.

Catatan penting: Anda tidak perlu mengimpor file SQL tambahan secara manual. Tabel database pendaftar dan seluruh data dummy akan dibuat secara otomatis oleh tema saat diaktifkan.

### 3. Pasang Tema ke Folder WordPress
Buka terminal di dalam folder wp-content/themes pada instalasi WordPress Anda, lalu clone repository ini dengan perintah:

    git clone https://github.com/Dul13-gokil/consultant-theme.git fresh-consultant-theme

Jika mengunduh manual melalui tombol Download ZIP di GitHub, ekstrak file ZIP tersebut, ubah nama foldernya menjadi fresh-consultant-theme, lalu pindahkan ke dalam folder wp-content/themes/fresh-consultant-theme.

### 4. Aktifkan Tema di WP Admin
1. Masuk ke dashboard WP Admin.
2. Buka menu Appearance lalu pilih Themes.
3. Cari tema Fresh Consultant lalu klik tombol Activate.

Saat tema diaktifkan, sistem secara otomatis membuat:
- Tabel database khusus pendaftaran peserta di MySQL.
- Halaman Pendaftaran, Tentang Kami, Artikel, Aktivitas, dan Kontak.
- 18 data dummy program pelatihan lengkap (9 Sertifikasi dan 9 Non Sertifikasi) beserta kurikulum, jadwal, persyaratan, fasilitas, dan metode pelatihan.

### 5. Atur Permalink WordPress
1. Di dashboard WP Admin, buka menu Settings lalu pilih Permalinks.
2. Pilih opsi Post name.
3. Klik tombol Save Changes agar seluruh tautan halaman detail pelatihan dan pendaftaran berjalan normal.

### 6. Verifikasi Data Dummy (dan Cara Import Ulang Manual)
1. Buka menu Pelatihan lalu pilih Semua Pelatihan di WP Admin untuk memastikan 18 program pelatihan sudah terisi.
2. Jika data dummy belum muncul atau ingin dijalankan ulang secara manual, buka menu Pelatihan lalu pilih Seeder Data Dummy, kemudian klik tombol jalankan seeder.

### 7. Uji Seluruh Fitur Website
1. Buka halaman utama website di browser untuk mencoba pencarian, filter, pengurutan, dan paginasi katalog.
2. Klik salah satu kartu pelatihan untuk melihat halaman detail kurikulum, jadwal, dan form pendaftaran cepat.
3. Buka halaman Pendaftaran untuk mencoba alur formulir 3 langkah hingga diarahkan kembali ke beranda dengan pop-up notifikasi berhasil.
4. Masuk kembali ke WP Admin lalu buka menu Pelatihan dan pilih Data Pendaftar untuk melihat data pendaftaran yang tersimpan di MySQL.

## Penggunaan AI

Dalam pengerjaan proyek ini saya menggunakan AI sebagai alat bantu percepatan pada tahap awal, kemudian melakukan peninjauan, pengujian, perbaikan, dan penyesuaian sendiri agar hasil akhir sesuai dengan desain dan kebutuhan tes.

### Bagian yang Dibantu AI
- Menyusun kerangka awal struktur folder tema WordPress dan boilerplate PHP untuk Custom Post Type, taxonomy, meta box admin, pembuatan tabel database pendaftar, dan endpoint AJAX.
- Membuat struktur awal CSS dan kerangka JavaScript untuk filter katalog, accordion kurikulum, serta alur formulir multi-step.
- Membantu pengecekan awal keamanan dasar pada header HTTP, sanitasi input, dan validasi endpoint.

### Bagian yang Diperbaiki dan Disesuaikan Sendiri
- Menyesuaikan detail tampilan agar konsisten dengan desain referensi, meliputi proporsi hero dan batang aksen biru, header transparan pada beranda dan header putih pada halaman dalam, ikon jadwal serta metode pelatihan, struktur modul kurikulum per kelompok, favicon browser, hingga tata letak footer.
- Memperbaiki tampilan responsif pada perangkat mobile, termasuk posisi header terhadap admin bar WordPress, posisi copyright dan tombol media sosial di footer, serta jarak antar komponen.
- Menyempurnakan interaksi pengguna seperti tombol pencarian yang langsung mengarah ke kolom cari, penghapusan peringatan validasi form secara real-time saat kolom diisi benar, pop-up notifikasi di bagian atas saat pendaftaran atau pembuatan pelatihan berhasil, pengalihan ke beranda setelah mendaftar, serta pop-up kontak khusus di footer menggantikan dialog bawaan browser.
- Menyesuaikan data dummy sehingga tiap program Sertifikasi maupun Non Sertifikasi memiliki kelompok modul tersendiri, serta membersihkan kode dari komentar yang tidak perlu agar rapi dan mudah dipelihara.
