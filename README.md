# Fresh Consultant Theme (PT Fresh Galang Mandiri)

Custom WordPress Theme untuk katalog program pelatihan (Sertifikasi & Non Sertifikasi), detail kurikulum, dan sistem pendaftaran pelatihan berbasis MySQL native (`$wpdb`).

- **Repository:** https://github.com/Dul13-gokil/consultant-theme
- **Target Path:** `wp-content/themes/fresh-consultant-theme/`

## Arsitektur Utama

### Backend (`inc/`)
- `inc/theme-setup.php` — Theme supports, registrasi menu, custom image sizes, format tanggal Indonesia, dan hook aktivasi (`after_switch_theme`).
- `inc/enqueue.php` — Conditional enqueue untuk `main.css`, `filter.js`, `detail.js`, `multistep-form.js`, dan `wp_localize_script` (`fcAjax`).
- `inc/post-types.php` — Custom Post Type `pelatihan` dan 4 taxonomy hierarchical (`kategori_pelatihan`, `metode_pelatihan`, `jenis_sertifikasi`, `lokasi_pelatihan`).
- `inc/meta-boxes.php` — Meta Box native WP Admin tanpa plugin eksternal (`fc_subtitle`, `fc_tanggal_mulai`, `fc_durasi`, `fc_modul_kurikulum`, `fc_persyaratan`, `fc_fasilitas`, `fc_training_method`, `fc_jadwal_tersedia`).
- `inc/database.php` — Pembuatan otomatis tabel `{$wpdb->prefix}fc_registrations`, helper CRUD, serta halaman admin **Pelatihan > Data Pendaftar**.
- `inc/ajax-handlers.php` — Endpoint AJAX `fc_filter_pelatihan` dan `fc_submit_registration` dengan verifikasi nonce, validasi, dan sanitasi.
- `inc/seeder.php` — Seeder idempoten untuk 18 data dummy pelatihan (9 Sertifikasi, 9 Non Sertifikasi) otomatis saat aktivasi tema atau manual via **Pelatihan > Seeder Data Dummy**.

### Frontend Templates & Assets
- `front-page.php` — Katalog pelatihan dengan hero section, search + 5 filter dropdown, grid 3 kolom **Sertifikasi** & **Non Sertifikasi**, dan paginasi AJAX.
- `single-pelatihan.php` — Detail pelatihan dengan info bar, anchor tabs, accordion kurikulum, persyaratan, fasilitas, training method, tabel jadwal tersedia, 3 pelatihan terkait, dan sticky form pendaftaran cepat.
- `page-pendaftaran.php` — Halaman pendaftaran multi-step (3 langkah) dengan progress bar, validasi tiap langkah, ringkasan data, dan submit AJAX.
- `template-parts/` — `card-pelatihan.php`, `filter-bar.php`, `sidebar-form.php`.
- `assets/` — `css/main.css`, `js/filter.js`, `js/detail.js`, `js/multistep-form.js`, dan aset SVG lokal di `images/`.

## Instalasi Lokal (Laragon)
1. Letakkan folder tema di `wp-content/themes/fresh-consultant-theme/`.
2. Aktifkan tema melalui **WP Admin > Appearance > Themes**.
3. Pastikan **Settings > Permalinks** disetel ke **Post name** (`/%postname%/`).
4. Cek **Pelatihan > Semua Pelatihan** untuk memastikan 18 data dummy sudah terisi, lalu kunjungi halaman utama situs Anda.
