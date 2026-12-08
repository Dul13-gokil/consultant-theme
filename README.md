# Fresh Consultant WordPress Theme

Tema WordPress kustom dan responsif untuk katalog program pelatihan, halaman detail kurikulum, dan sistem pendaftaran PT Fresh Galang Mandiri (Fresh Consultant). Tema ini dibangun menggunakan PHP, CSS, JavaScript native, dan database MySQL bawaan WordPress tanpa plugin page builder.

Repository GitHub: https://github.com/Dul13-gokil/consultant-theme

## Fitur Utama

- Katalog program pelatihan Sertifikasi dan Non Sertifikasi dengan pencarian, 5 filter dropdown, pengurutan, dan paginasi AJAX tanpa reload halaman.
- Halaman detail pelatihan lengkap dengan info bar, tab navigasi lengket, kurikulum kelompok modul berbasis accordion, persyaratan, fasilitas, metode pelatihan, tabel jadwal tersedia, rekomendasi pelatihan terkait, dan form pendaftaran cepat.
- Halaman pendaftaran 3 langkah dengan progress bar, saran judul pelatihan otomatis, validasi real-time, ringkasan data, dan pengalihan otomatis ke beranda dengan pop-up notifikasi berhasil.
- Halaman pendukung untuk Tentang Kami, Artikel, Aktivitas, dan Kontak serta pop-up kontak khusus di footer.
- Animasi kemunculan elemen saat halaman digulir, transisi halus, ikon tab browser (favicon) Fresh Consultant, dan pengamanan dasar pada endpoint formulir serta header HTTP.
- Panel admin WordPress untuk mengelola program pelatihan (Custom Post Type dan Meta Box) serta melihat daftar pendaftar langsung di database MySQL.

## Cara Instalasi dari Awal hingga Selesai

Panduan berikut disusun urut dari nol agar mudah diikuti di komputer lokal Windows (Laragon maupun XAMPP). Sesuaikan nama drive (C atau D) dan nama folder proyek dengan komputer Anda.

### 1. Siapkan Web Server Lokal (Laragon atau XAMPP)
1. Jika belum punya server lokal, unduh Laragon di https://laragon.org/download/ atau XAMPP di https://www.apachefriends.org/download.html lalu install seperti biasa.
2. Pastikan menggunakan PHP versi 8.0 atau lebih baru.
3. Buka aplikasi Laragon lalu klik Start All (atau buka XAMPP Control Panel lalu klik Start pada Apache dan MySQL).

### 2. Install WordPress dan Buat Database Kosong di MySQL
Jika belum memiliki proyek WordPress lokal:
1. Unduh file WordPress terbaru di https://wordpress.org/download/ lalu ekstrak ke folder root web server Anda:
   - Contoh jika Laragon berada di Drive D: D:/Laragon/www/fresh-consultant (atau D:/Laragon/laragon/www/fresh-consultant)
   - Contoh jika Laragon berada di Drive C: C:/laragon/www/fresh-consultant
   - Contoh jika memakai XAMPP di Drive C: C:/xampp/htdocs/fresh-consultant
2. Buka phpMyAdmin di browser melalui alamat http://localhost/phpmyadmin lalu buka tab Databases dan buat satu database kosong baru, misalnya bernama fresh_consultant.
3. Buka alamat proyek lokal Anda di browser untuk menjalankan instalasi standar WordPress:
   - Contoh di Laragon (Virtual Host otomatis): http://fresh-consultant.test
   - Contoh di XAMPP atau localhost biasa: http://localhost/fresh-consultant
4. Ikuti langkah instalasi WordPress (isi Database Name dengan fresh_consultant, Username dengan root, Password kosong untuk default lokal) dan buat akun Administrator hingga selesai.

Catatan penting: Anda tidak perlu mengimpor file SQL tambahan secara manual. Tabel database pendaftar dan seluruh data dummy akan dibuat otomatis oleh tema saat diaktifkan.

### 3. Pasang Tema ke Folder Themes WordPress
Pilih salah satu cara di bawah ini sesuai kenyamanan Anda.

Cara A: Menggunakan Git Clone (Disarankan)
1. Buka terminal (CMD, PowerShell, atau Git Bash) lalu masuk ke folder wp-content/themes milik WordPress Anda:
   - Contoh jika proyek berada di Drive D (Laragon):

         cd D:/Laragon/www/fresh-consultant/wp-content/themes

   - Contoh jika proyek berada di Drive C (XAMPP):

         cd C:/xampp/htdocs/fresh-consultant/wp-content/themes

2. Jalankan perintah berikut untuk mengambil tema dari GitHub:

       git clone https://github.com/Dul13-gokil/consultant-theme.git fresh-consultant-theme

Cara B: Menggunakan Download ZIP (Tanpa Terminal)
1. Buka halaman repository di https://github.com/Dul13-gokil/consultant-theme
2. Klik tombol hijau Code lalu pilih Download ZIP.
3. Ekstrak file ZIP tersebut lalu ubah nama foldernya menjadi fresh-consultant-theme.
4. Pindahkan folder tersebut ke dalam direktori wp-content/themes WordPress Anda:
   - Contoh di Drive D (Laragon): D:/Laragon/www/fresh-consultant/wp-content/themes/fresh-consultant-theme
   - Contoh di Drive C (XAMPP): C:/xampp/htdocs/fresh-consultant/wp-content/themes/fresh-consultant-theme
5. Pastikan file style.css berada langsung di dalam folder tema (contoh: D:/Laragon/www/fresh-consultant/wp-content/themes/fresh-consultant-theme/style.css) dan bukan di dalam folder ganda.

### 4. Login WP Admin dan Aktifkan Tema
1. Buka alamat /wp-admin pada situs WordPress lokal Anda (contoh: http://fresh-consultant.test/wp-admin atau http://localhost/fresh-consultant/wp-admin).
2. Login menggunakan akun Administrator yang Anda buat pada langkah 2.
3. Pada menu sebelah kiri, buka Appearance lalu pilih Themes.
4. Cari tema Fresh Consultant lalu klik tombol Activate.

Saat tombol Activate diklik, sistem secara otomatis membuat:
- Tabel database khusus pendaftaran peserta (wp_fc_registrations) di MySQL.
- 5 halaman utama: Pendaftaran, Tentang Kami, Artikel, Aktivitas, dan Kontak.
- 18 data dummy program pelatihan lengkap (9 Sertifikasi dan 9 Non Sertifikasi) beserta kurikulum, jadwal, persyaratan, fasilitas, dan metode pelatihan.

### 5. Atur Permalink WordPress (Wajib)
1. Di dashboard WP Admin, buka menu Settings lalu pilih Permalinks (contoh alamat: http://fresh-consultant.test/wp-admin/options-permalink.php).
2. Pilih opsi Post name.
3. Klik tombol Save Changes agar seluruh tautan halaman detail pelatihan dan pendaftaran dapat diakses normal tanpa error 404.

### 6. Verifikasi Data Dummy dan Cara Import Ulang Manual
1. Di WP Admin, buka menu Pelatihan lalu pilih Semua Pelatihan untuk memastikan 18 program pelatihan sudah terisi.
2. Jika daftar masih kosong atau ingin menjalankan ulang pengisian data dummy secara manual, buka menu Pelatihan lalu pilih Seeder Data Dummy, kemudian klik tombol jalankan seeder.

### 7. Buka dan Uji Website di Browser
Setelah instalasi selesai, silakan uji setiap halaman melalui browser (ganti fresh-consultant.test dengan localhost/fresh-consultant jika memakai XAMPP):
- Beranda (katalog, pencarian, dan 5 filter AJAX): http://fresh-consultant.test/
- Detail Pelatihan: klik salah satu kartu program di halaman Beranda untuk melihat kurikulum accordion, jadwal, dan form cepat.
- Pendaftaran 3 Langkah: http://fresh-consultant.test/pendaftaran/
- Tentang Kami: http://fresh-consultant.test/tentang-kami/
- Artikel: http://fresh-consultant.test/artikel/
- Aktivitas: http://fresh-consultant.test/aktivitas/
- Kontak: http://fresh-consultant.test/kontak/
- Cek Data Pendaftar: masuk ke WP Admin lalu buka menu Pelatihan dan pilih Data Pendaftar untuk melihat peserta yang tersimpan di MySQL.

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
