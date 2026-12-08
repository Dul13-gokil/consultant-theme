# PRD: Custom WordPress Theme - Fresh Consultant (PT Fresh Galang Mandiri)

## 1. Project Overview
Membangun Custom WordPress Theme yang responsif, dinamis, dan terstruktur rapi untuk website katalog dan pendaftaran pelatihan.
- **Target Path:** `wp-content/themes/fresh-consultant-theme/`
- **Database:** MySQL (WordPress Native `$wpdb`, Custom Post Types, Taxonomies, Post Meta).
- **Workflow:** Backend-First Implementation. Fokus pada arsitektur data, query, AJAX handler, validasi, dan routing terlebih dahulu sebelum slicing UI final.

## 2. Strict Coding Standards (Clean Code)
- **ZERO COMMENTS:** Dilarang keras menuliskan komentar penjelasan kode di dalam file PHP, JS, maupun CSS (`//`, `#`, `/* ... */`). Kode harus *self-documenting* menggunakan penamaan fungsi, variabel, dan class yang jelas.
- **Satu-satunya Pengecualian:** Header metadata wajib WordPress di baris paling atas `style.css` dan `Template Name:` di file template halaman.
- **Modular & Prefixed:** Pisahkan logic backend ke dalam folder `inc/`. Gunakan prefix `fc_` untuk semua fungsi, CPT, taxonomy, dan AJAX action agar tidak bentrok dengan core WordPress.
- **Security:** Wajib menggunakan `wp_nonce_field()` / `check_ajax_referer()`, sanitasi input (`sanitize_text_field`, `sanitize_email`), dan escaping output (`esc_html`, `esc_url`, `esc_attr`).

## 3. Folder & File Structure
```text
fresh-consultant-theme/
├── style.css
├── functions.php
├── index.php
├── header.php
├── footer.php
├── front-page.php
├── single-pelatihan.php
├── page-pendaftaran.php
├── README.md
├── inc/
│   ├── theme-setup.php
│   ├── enqueue.php
│   ├── post-types.php
│   ├── meta-boxes.php
│   ├── database.php
│   ├── ajax-handlers.php
│   └── seeder.php
├── template-parts/
│   ├── card-pelatihan.php
│   ├── filter-bar.php
│   └── sidebar-form.php
└── assets/
    ├── css/
    │   └── main.css
    ├── js/
    │   ├── filter.js
    │   ├── detail.js
    │   └── multistep-form.js
    └── images/
```

## 4. Phase 1: Backend Implementation Scope (Kerjakan Ini Dulu)

### A. Custom Post Type & Taxonomies (`inc/post-types.php`)
- **CPT:** `pelatihan` (supports: `title`, `editor`, `thumbnail`, `excerpt`; `has_archive => true`; slug: `pelatihan`).
- **Taxonomies:**
  - `kategori_pelatihan` (Hierarchical)
  - `metode_pelatihan` (Online / Offline / Hybrid)
  - `jenis_sertifikasi` (Sertifikasi / Non Sertifikasi)
  - `lokasi_pelatihan` (Contoh: Yogyakarta, Jakarta, Online)

### B. Custom Meta Fields (`inc/meta-boxes.php`)
Tambahkan Meta Box di WP Admin untuk CPT `pelatihan` (tanpa bergantung pada plugin eksternal seperti ACF):
- `fc_subtitle` (Text - contoh: "Sesuai Kepdirjen Binwasnaker KEMNAKER RI...")
- `fc_tanggal_mulai` (Date)
- `fc_durasi` (Text)
- `fc_modul_kurikulum` (JSON/Repeater array: Judul Kelompok Modul & Daftar Materi)
- `fc_persyaratan` (Textarea/Array per baris)
- `fc_fasilitas` (Textarea/Array per baris)
- `fc_training_method` (Textarea/Array per baris)
- `fc_jadwal_tersedia` (JSON/Repeater array: Tanggal, Waktu, Kota)

### C. Custom Database Table (`inc/database.php`)
- Buat tabel MySQL `{$wpdb->prefix}fc_registrations` otomatis saat tema diaktifkan (`after_switch_theme`).
- Kolom: `id`, `pelatihan_id`, `judul_pelatihan`, `jumlah_peserta`, `nama_lengkap`, `nama_perusahaan`, `email`, `nomor_wa`, `sumber_info`, `pesan`, `tipe_form` (`quick_sidebar` / `multistep`), `created_at`.

### D. AJAX Handlers (`inc/ajax-handlers.php`)
1. `fc_filter_pelatihan`: Menerima parameter `search`, `kategori`, `metode`, `sertifikasi`, `lokasi`, `orderby`, `paged_sertifikasi`, `paged_non_sertifikasi`. Mengembalikan HTML kartu pelatihan & paginasi untuk section **Sertifikasi** dan **Non Sertifikasi**.
2. `fc_submit_registration`: Memvalidasi input (wajib isi, format email, format angka WA/peserta), memverifikasi nonce, menyimpan ke tabel `fc_registrations`, dan mengembalikan response JSON (`success` / `error` beserta pesan validasi).

### E. Dummy Data Seeder (`inc/seeder.php`)
- Sediakan fungsi seeder (bisa dijalankan sekali saat aktivasi tema atau via tombol di WP Admin) untuk mengisi minimal 12 data dummy pelatihan (6 Sertifikasi, 6 Non Sertifikasi) lengkap dengan taxonomy dan meta fields agar halaman langsung bisa dites.

## 5. Phase 2: Frontend Templates Mapping (Integrasi UI)
- **`front-page.php` (Design 1.1):** Hero section, search bar + 5 dropdown filter (Kategori, Metode, Sertifikasi, Lokasi, Urutkan), grid 3 kolom untuk section **Sertifikasi** + paginasi, dan grid 3 kolom untuk section **Non Sertifikasi** + paginasi.
- **`single-pelatihan.php` (Design 1.2):** Header detail pelatihan, info bar (metode, jadwal, lokasi), anchor tabs (Ringkasan, Kurikulum, Persyaratan, Fasilitas, Training Method, Jadwal), accordion Modul yang Dipelajari, tabel Jadwal Pelatihan Tersedia, 3 kartu Pelatihan yang Mungkin Anda Butuhkan, serta sticky form pendaftaran cepat di sidebar kanan.
- **`page-pendaftaran.php` (Design 1.3):** Multi-step form (3 langkah) dengan progress bar, validasi tiap langkah sebelum lanjut, dan notifikasi sukses/gagal setelah submit.
