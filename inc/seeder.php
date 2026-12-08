<?php

if (!defined('ABSPATH')) {
    exit;
}

function fc_seed_taxonomy_terms(): void {
    $terms_map = [
        'kategori_pelatihan' => [
            'k3-safety'           => 'K3 & Safety',
            'manajemen-mutu'      => 'Manajemen Mutu',
            'lingkungan'          => 'Lingkungan',
            'hr-leadership'       => 'HR & Leadership',
            'konstruksi'          => 'Konstruksi',
            'sertifikasi-profesi' => 'Sertifikasi Profesi',
        ],
        'metode_pelatihan' => [
            'online'  => 'Online',
            'offline' => 'Offline',
            'hybrid'  => 'Hybrid',
        ],
        'jenis_sertifikasi' => [
            'sertifikasi'     => 'Sertifikasi',
            'non-sertifikasi' => 'Non Sertifikasi',
        ],
        'lokasi_pelatihan' => [
            'yogyakarta' => 'Yogyakarta',
            'jakarta'    => 'Jakarta',
            'surabaya'   => 'Surabaya',
            'bandung'    => 'Bandung',
            'online'     => 'Online',
        ],
    ];

    foreach ($terms_map as $taxonomy => $terms) {
        if (!taxonomy_exists($taxonomy)) {
            continue;
        }

        foreach ($terms as $slug => $name) {
            if (!term_exists($slug, $taxonomy)) {
                wp_insert_term($name, $taxonomy, ['slug' => $slug]);
            }
        }
    }
}

function fc_get_dummy_pelatihan_dataset(): array {
    $default_persyaratan = implode("\n", [
        'Pendidikan minimal SMA/SMK sederajat atau D3/S1 sesuai ketentuan program',
        'Surat keterangan sehat dari dokter',
        'Fotokopi KTP dan ijazah terakhir',
        'Pas foto latar belakang merah ukuran 3x4 dan 4x6',
    ]);

    $default_fasilitas = implode("\n", [
        'Training Kit & Modul Pelatihan Lengkap',
        'Sertifikat Resmi & Lisensi (untuk program sertifikasi)',
        'Coffee Break & Makan Siang (kelas offline)',
        'Instruktur Praktisi & Asesor Berpengalaman',
        'Konsultasi Pasca Pelatihan',
    ]);

    $default_method = implode("\n", [
        'Pre Test',
        'Presentation',
        'Discussion',
        'Case Study',
        'Post Test',
        'Evaluation',
    ]);

    return [
        [
            'slug'          => 'pembinaan-sertifikasi-tkbt-tingkat-2-kemnaker-ri',
            'title'         => 'Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 by KEMNAKER RI',
            'excerpt'       => 'Program pembinaan resmi KEMNAKER RI untuk tenaga kerja bangunan tinggi dengan fokus keselamatan kerja di ketinggian.',
            'content'       => 'Pelatihan Pembinaan dan Sertifikasi Tenaga Kerja Bangunan Tinggi (TKBT) Tingkat 2 dirancang untuk membekali peserta dengan kompetensi teknis, pemahaman regulasi K3, serta kemampuan identifikasi bahaya saat bekerja di ketinggian menggunakan perangkat pelindung jatuh.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Termasuk Sertifikat Kompetensi KEMNAKER RI (Lulus Ujian Evaluasi)',
            'tanggal_mulai' => '2026-09-02',
            'durasi'        => '3 Hari (24 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Peraturan Perundang-Undangan K3 dalam Pekerjaan Pada Ketinggian (2JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Karakteristik Lantai Kerja Tetap dan Lantai Kerja Sementara (1JP)',
                        'Alat Pencegahan dan Penahan Jatuh Kolektif serta Alat Pembatas Gerak (1JP)',
                        'Prinsip Penerapan Faktor Jatuh (1JP)',
                        'Teori dan Praktek Bergerak Horizontal atau Vertikal Menggunakan Struktur Bangunan (4JP)',
                        'Teori dan Praktek Teknik Bekerja Aman pada Struktur Bangunan dan Posisi Miring (1JP)',
                        'Teori dan Praktek Teknik Menaikkan dan Menurunkan Barang dengan Sistem Katrol (1JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Teori dan Praktek Upaya Penyelamatan dalam Keadaan Darurat (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '2 - 4 September 2026', 'waktu' => '08.00 - 16.00 WIB', 'kota' => 'Yogyakarta'],
                ['tanggal' => '10 - 12 Oktober 2026', 'waktu' => '08.00 - 16.00 WIB', 'kota' => 'Jakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-ahli-k3-umum-sertifikasi-kemnaker-ri',
            'title'         => 'Pelatihan Ahli K3 Umum Sertifikasi KEMNAKER RI',
            'excerpt'       => 'Pembinaan calon Ahli K3 Umum bersertifikat resmi KEMNAKER RI untuk pengawasan norma K3 di tempat kerja.',
            'content'       => 'Program pelatihan komprehensif bagi calon Ahli Keselamatan dan Kesehatan Kerja Umum agar mampu mengawasi pelaksanaan peraturan K3, menyusun laporan P2K3, dan mendorong budaya keselamatan perusahaan.',
            'kategori'      => 'k3-safety',
            'metode'        => 'online',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Berdasarkan Permenaker RI No. PER.02/MEN/1992',
            'tanggal_mulai' => '2026-09-15',
            'durasi'        => '12 Hari (120 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Kebijakan K3 Nasional dan UU No. 1 Tahun 1970 (4JP)',
                        'Dasar-Dasar K3 dan Kelembagaan P2K3 (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Pengawasan Norma K3 Pesawat Uap, Bejana Tekan, dan Mekanik (12JP)',
                        'Pengawasan Norma K3 Listrik dan Penanggulangan Kebakaran (10JP)',
                        'Pengawasan Norma Kesehatan Kerja dan Lingkungan Kerja (8JP)',
                        'Sistem Manajemen K3 (SMK3) dan Audit SMK3 (8JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Praktek Kerja Lapangan (PKL) dan Penyusunan Laporan K3 (12JP)',
                        'Seminar Hasil PKL dan Evaluasi Akhir KEMNAKER RI (6JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '15 - 27 September 2026', 'waktu' => '08.00 - 17.00 WIB', 'kota' => 'Online'],
                ['tanggal' => '05 - 17 Oktober 2026', 'waktu' => '08.00 - 17.00 WIB', 'kota' => 'Yogyakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-auditor-smk3-kemnaker-ri',
            'title'         => 'Pembinaan dan Sertifikasi Auditor SMK3 KEMNAKER RI',
            'excerpt'       => 'Membekali peserta kemampuan merencanakan, melaksanakan, dan melaporkan audit SMK3 berbasis PP No. 50 Tahun 2012.',
            'content'       => 'Pelatihan Auditor SMK3 ini melatih peserta dalam memahami kriteria audit 166 elemen PP No. 50 Tahun 2012 serta teknik wawancara, observasi lapangan, dan penyusunan temuan ketidaksesuaian.',
            'kategori'      => 'k3-safety',
            'metode'        => 'hybrid',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'jakarta',
            'subtitle'      => 'Mengacu pada PP No. 50 Tahun 2012 tentang Penerapan SMK3',
            'tanggal_mulai' => '2026-09-20',
            'durasi'        => '4 Hari (36 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Peraturan Perundangan SMK3 dan PP No. 50 Tahun 2012 (4JP)',
                        'Konsep Dasar dan Prinsip Audit SMK3 (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Interpretasi 12 Elemen dan 166 Kriteria Audit SMK3 (10JP)',
                        'Perencanaan Audit dan Penyusunan Daftar Periksa (6JP)',
                        'Teknik Wawancara dan Verifikasi Bukti Objektif (6JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Simulasi Audit Lapangan dan Penulisan Laporan Ketidaksesuaian (4JP)',
                        'Evaluasi Tertulis dan Uji Kompetensi Auditor SMK3 (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '20 - 23 September 2026', 'waktu' => '08.30 - 16.30 WIB', 'kota' => 'Jakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-petugas-p3k-di-tempat-kerja',
            'title'         => 'Pembinaan dan Sertifikasi Petugas P3K di Tempat Kerja',
            'excerpt'       => 'Sertifikasi petugas Pertolongan Pertama Pada Kecelakaan kerja sesuai standar KEMNAKER RI.',
            'content'       => 'Pelatihan ini mempersiapkan petugas P3K yang sigap menangani kondisi darurat medis di area kerja, mulai dari resusitasi jantung paru hingga evakuasi korban kecelakaan kerja.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Sesuai Permenakertrans No. PER.15/MEN/VIII/2008',
            'tanggal_mulai' => '2026-09-25',
            'durasi'        => '3 Hari (30 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Dasar-Dasar Kesehatan Kerja dan Peraturan P3K di Tempat Kerja (3JP)',
                        'Anatomi dan Fisiologi Dasar Tubuh Manusia (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Penilaian Korban dan Bantuan Hidup Dasar / RJP (6JP)',
                        'Penanganan Perdarahan, Syok, Luka Bakar, dan Patah Tulang (6JP)',
                        'Penanganan Keracunan, Sengatan Listrik, dan Kondisi Khusus (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Praktek Pembidaian, Pembalutan, dan Evakuasi Korban (6JP)',
                        'Evaluasi Teori dan Praktek Sertifikasi Petugas P3K (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '25 - 27 September 2026', 'waktu' => '08.00 - 16.00 WIB', 'kota' => 'Yogyakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-ahli-k3-konstruksi-muda',
            'title'         => 'Pembinaan dan Sertifikasi Ahli K3 Konstruksi Muda',
            'excerpt'       => 'Sertifikasi kompetensi K3 konstruksi untuk pengawasan keselamatan proyek bangunan dan infrastruktur.',
            'content'       => 'Dirancang bagi engineer dan pengawas proyek untuk menerapkan sistem manajemen keselamatan konstruksi, analisis risiko pekerjaan berat, serta inspeksi perancah dan alat angkat.',
            'kategori'      => 'konstruksi',
            'metode'        => 'hybrid',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'surabaya',
            'subtitle'      => 'Standar Kompetensi K3 Konstruksi KEMNAKER RI',
            'tanggal_mulai' => '2026-10-02',
            'durasi'        => '5 Hari (50 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Kebijakan dan Peraturan K3 Bidang Konstruksi (4JP)',
                        'Pengetahuan Dasar Konstruksi Bangunan dan Infrastruktur (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Penyusunan Rencana Keselamatan Konstruksi / RKK (8JP)',
                        'Pengendalian Risiko Pekerjaan Galian, Perancah, dan Bekisting (8JP)',
                        'K3 Pekerjaan Mekanikal, Elektrikal, dan Pesawat Angkat Proyek (8JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Observasi Lapangan dan Penyusunan Laporan Inspeksi Proyek (6JP)',
                        'Ujian Teori dan Evaluasi Kompetensi K3 Konstruksi (4JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '2 - 6 Oktober 2026', 'waktu' => '08.00 - 16.30 WIB', 'kota' => 'Surabaya'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-operator-forklift-kelas-2',
            'title'         => 'Pembinaan dan Sertifikasi Operator Forklift Kelas 2',
            'excerpt'       => 'Sertifikasi SIO Operator Forklift resmi KEMNAKER RI untuk keselamatan operasional gudang dan logistik.',
            'content'       => 'Membekali operator forklift dengan pengetahuan stabilitas beban, inspeksi harian unit, teknik manuver aman di area gudang, serta kepatuhan terhadap regulasi pesawat angkat dan angkut.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'jakarta',
            'subtitle'      => 'Sesuai Permenaker No. 8 Tahun 2020 tentang K3 Pesawat Angkat dan Angkut',
            'tanggal_mulai' => '2026-10-08',
            'durasi'        => '3 Hari (30 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Peraturan Perundangan K3 Pesawat Angkat dan Angkut (3JP)',
                        'Jenis, Klasifikasi, dan Komponen Utama Forklift (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Segitiga Stabilitas dan Perhitungan Kapasitas Beban Aman (6JP)',
                        'Pemeriksaan Harian Pra-Operasi dan Pemeliharaan Dasar Unit (4JP)',
                        'Prosedur Pengoperasian Aman dan Penanganan Kondisi Darurat (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Praktek Manuver, Pengangkatan, dan Penumpukan Beban di Lapangan (8JP)',
                        'Ujian Teori dan Praktek Lisensi SIO Operator Forklift (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '8 - 10 Oktober 2026', 'waktu' => '08.00 - 16.00 WIB', 'kota' => 'Jakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-bnsp-human-capital-supervisor',
            'title'         => 'Sertifikasi BNSP Human Capital Supervisor',
            'excerpt'       => 'Uji kompetensi dan sertifikasi profesi BNSP untuk pengelolaan sumber daya manusia tingkat supervisor.',
            'content'       => 'Program pembekalan dan uji kompetensi BNSP untuk praktisi HR dalam menyusun perencanaan SDM, rekrutmen berbasis kompetensi, evaluasi kinerja, serta hubungan industrial.',
            'kategori'      => 'sertifikasi-profesi',
            'metode'        => 'online',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'online',
            'subtitle'      => 'Skema Sertifikasi Okupasi Nasional BNSP Bidang Manajemen SDM',
            'tanggal_mulai' => '2026-10-14',
            'durasi'        => '3 Hari (24 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Pemetaan SKKNI dan Skema Okupasi Human Capital Supervisor (3JP)',
                        'Peraturan Ketenagakerjaan dan Hubungan Industrial Dasar (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Menyusun Uraian Jabatan dan Standar Kompetensi Kerja (5JP)',
                        'Melaksanakan Proses Rekrutmen dan Seleksi Berbasis Kompetensi (5JP)',
                        'Mengelola Penilaian Kinerja dan Program Pengembangan Karyawan (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Penyusunan Portofolio dan Simulasi Asesmen Mandiri APL-01/02 (2JP)',
                        'Uji Kompetensi Resmi Bersama Asesor LSP Berlisensi BNSP (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '14 - 16 Oktober 2026', 'waktu' => '09.00 - 16.00 WIB', 'kota' => 'Online'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-penanggung-jawab-pengendalian-pencemaran-air',
            'title'         => 'Sertifikasi BNSP Penanggung Jawab Pengendalian Pencemaran Air (PPPA)',
            'excerpt'       => 'Sertifikasi kompetensi lingkungan hidup bidang pengendalian pencemaran air industri.',
            'content'       => 'Pelatihan dan sertifikasi BNSP bagi personel pengelolaan IPAL industri agar mampu mengidentifikasi sumber pencemar, mengoperasikan instalasi pengolahan air limbah, dan menyusun pelaporan baku mutu.',
            'kategori'      => 'lingkungan',
            'metode'        => 'hybrid',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'bandung',
            'subtitle'      => 'Sesuai Permen LHK No. P.5/MENLHK/SETJEN/KUM.1/2/2018',
            'tanggal_mulai' => '2026-10-20',
            'durasi'        => '4 Hari (32 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Regulasi Perlindungan Mutu Air dan Persetujuan Teknis IPAL (4JP)',
                        'Identifikasi Sumber dan Karakteristik Air Limbah Industri (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Penentuan Karakteristik dan Perhitungan Beban Pencemaran Air (6JP)',
                        'Operasional IPAL, Daur Ulang Air Limbah, dan Pemantauan Baku Mutu (8JP)',
                        'Pengendalian K3 dan Tanggap Darurat Pencemaran Air (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Studi Kasus Penyusunan Laporan SIMPEL KLHK dan Portofolio (3JP)',
                        'Uji Kompetensi Asesor BNSP Skema PPPA (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '20 - 23 Oktober 2026', 'waktu' => '08.30 - 16.30 WIB', 'kota' => 'Bandung'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'sertifikasi-ahli-k3-listrik-kemnaker-ri',
            'title'         => 'Pembinaan dan Sertifikasi Ahli K3 Listrik KEMNAKER RI',
            'excerpt'       => 'Sertifikasi ahli keselamatan kerja instalasi listrik industri sesuai regulasi KEMNAKER RI.',
            'content'       => 'Program pembinaan intensif untuk meningkatkan keahlian pemeriksaan, pengujian, dan pengawasan keselamatan instalasi listrik tegangan rendah hingga tinggi di lingkungan industri.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Sesuai Permenaker No. 12 Tahun 2015 tentang K3 Listrik di Tempat Kerja',
            'tanggal_mulai' => '2026-10-26',
            'durasi'        => '15 Hari (140 JP)',
            'modul'         => [
                [
                    'judul'  => 'Kelompok Dasar',
                    'materi' => [
                        'Peraturan Perundangan K3 Listrik dan Permenaker No. 12 Tahun 2015 (6JP)',
                        'Dasar Teknik Ketenagalistrikan dan Standar PUIL Terbaru (6JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Inti',
                    'materi' => [
                        'Sistem Proteksi Petir, Pembumian (Grounding), dan Proteksi Arus Bocor (16JP)',
                        'K3 Instalasi Pembangkitan, Transmisi, Distribusi, dan Pemanfaatan Listrik (18JP)',
                        'Prosedur Lockout Tagout (LOTO) dan Pengukuran Tahanan Isolasi (12JP)',
                        'Klasifikasi Daerah Berbahaya (Hazardous Area) dan Peralatan Ex-Proof (10JP)',
                    ],
                ],
                [
                    'judul'  => 'Kelompok Penunjang',
                    'materi' => [
                        'Praktek Pemeriksaan, Pengujian Panel, dan Pengukuran Grounding (16JP)',
                        'Seminar Laporan Pemeriksaan dan Evaluasi Akhir KEMNAKER RI (8JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '26 Okt - 10 Nov 2026', 'waktu' => '08.00 - 17.00 WIB', 'kota' => 'Yogyakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-iso-9001-2015-quality-management-system',
            'title'         => 'Pelatihan Awareness & Implementasi ISO 9001:2015 Quality Management System',
            'excerpt'       => 'Panduan praktis memahami dan menerapkan standar sistem manajemen mutu ISO 9001:2015 di organisasi.',
            'content'       => 'Pelatihan ini membahas klausul ISO 9001:2015 secara aplikatif, mulai dari konteks organisasi, pemetaan proses bisnis, manajemen risiko mutu, hingga persiapan audit internal.',
            'kategori'      => 'manajemen-mutu',
            'metode'        => 'online',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'online',
            'subtitle'      => 'Berbasis Standar Internasional ISO 9001:2015',
            'tanggal_mulai' => '2026-09-14',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Pemahaman Dasar Mutu',
                    'materi' => [
                        '7 Prinsip Manajemen Mutu dan Struktur High Level Structure (3JP)',
                        'Konteks Organisasi, Kepemimpinan, dan Pihak Berkepentingan (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Implementasi Klausul Inti',
                    'materi' => [
                        'Pemetaan Proses Bisnis, Risk-Based Thinking, dan Sasaran Mutu (4JP)',
                        'Penyusunan SOP, Instruksi Kerja, dan Pengendalian Informasi Terdokumentasi (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Evaluasi & Peningkatan',
                    'materi' => [
                        'Pemantauan Kepuasan Pelanggan, Tinjauan Manajemen, dan Perbaikan Berkelanjutan (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '14 - 15 September 2026', 'waktu' => '09.00 - 16.00 WIB', 'kota' => 'Online'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-internal-audit-iso-45001-2018',
            'title'         => 'Pelatihan Internal Audit ISO 45001:2018 Sistem Manajemen K3',
            'excerpt'       => 'Meningkatkan keterampilan auditor internal dalam mengevaluasi kepatuhan sistem manajemen K3 ISO 45001:2018.',
            'content'       => 'Peserta akan mempelajari teknik perencanaan audit internal berbasis ISO 19011, pembuatan checklist audit ISO 45001:2018, serta penyusunan tindakan korektif yang efektif.',
            'kategori'      => 'manajemen-mutu',
            'metode'        => 'online',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Integrasi ISO 45001:2018 dan Pedoman Audit ISO 19011:2018',
            'tanggal_mulai' => '2026-09-18',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Fondasi ISO 45001 & ISO 19011',
                    'materi' => [
                        'Interpretasi Klausul Kritis ISO 45001:2018 (3JP)',
                        'Prinsip, Peran, dan Kompetensi Auditor Internal ISO 19011 (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Teknik Pelaksanaan Audit',
                    'materi' => [
                        'Penyusunan Program Audit, Rencana Audit, dan Checklist (4JP)',
                        'Teknik Wawancara, Sampling Bukti, dan Evaluasi Kepatuhan K3 (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Pelaporan & Tindak Lanjut',
                    'materi' => [
                        'Penulisan Temuan NC/OFI, Root Cause Analysis, dan Verifikasi CAR (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '18 - 19 September 2026', 'waktu' => '09.00 - 16.00 WIB', 'kota' => 'Yogyakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-hiradc-dan-job-safety-analysis',
            'title'         => 'Pelatihan Penyusunan HIRADC dan Job Safety Analysis (JSA)',
            'excerpt'       => 'Workshop praktis identifikasi bahaya, penilaian risiko, dan pengendalian operasional kerja.',
            'content'       => 'Dirancang bagi tim HSE, supervisor produksi, dan kepala proyek untuk menyusun dokumen HIRADC dan JSA yang akurat serta langsung diterapkan sebelum pekerjaan dimulai.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'yogyakarta',
            'subtitle'      => 'Best Practice Manajemen Risiko Operasional K3',
            'tanggal_mulai' => '2026-09-22',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Konsep Manajemen Risiko K3',
                    'materi' => [
                        'Standar ISO 31000 dan Persyaratan Identifikasi Bahaya ISO 45001 (3JP)',
                        'Klasifikasi Bahaya Fisik, Kimia, Biologi, Ergonomi, dan Psikososial (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Penyusunan HIRADC & JSA',
                    'materi' => [
                        'Penilaian Risiko Menggunakan Matriks Kemungkinan & Keparahan (4JP)',
                        'Penerapan 5 Hierarki Pengendalian Bahaya dan Residual Risk (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Workshop & Review Lapangan',
                    'materi' => [
                        'Praktek Pembuatan Dokumen HIRADC & JSA dan Presentasi Kelompok (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '22 - 23 September 2026', 'waktu' => '08.30 - 16.00 WIB', 'kota' => 'Yogyakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-pengelolaan-limbah-b3-industri',
            'title'         => 'Pelatihan Pengelolaan Limbah B3 dan Pelaporan SIMPEL KLHK',
            'excerpt'       => 'Panduan teknis penyimpanan, pengemasan, pelabelan, dan pelaporan elektronik limbah B3.',
            'content'       => 'Pelatihan praktis bagi staf lingkungan dan GA perusahaan dalam memastikan pengelolaan TPS Limbah B3 memenuhi persyaratan regulasi KLHK serta pelaporan manifest elektronik.',
            'kategori'      => 'lingkungan',
            'metode'        => 'hybrid',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'jakarta',
            'subtitle'      => 'Mengacu pada PP No. 22 Tahun 2021 tentang Perlindungan Lingkungan Hidup',
            'tanggal_mulai' => '2026-09-28',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Regulasi & Klasifikasi Limbah B3',
                    'materi' => [
                        'Kerangka Hukum PP No. 22 Tahun 2021 dan Permen LHK No. 6 Tahun 2021 (3JP)',
                        'Identifikasi Kode, Kategori, Simbol, dan Label Limbah B3 (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Teknis Penyimpanan & TPS B3',
                    'materi' => [
                        'Persyaratan Rincian Teknis TPS, Kemasan, dan Masa Simpan Limbah B3 (4JP)',
                        'Pencatatan Logbook, Neraca Limbah B3, dan Tanggap Darurat Tumpahan (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Pelaporan Elektronik KLHK',
                    'materi' => [
                        'Simulasi Pengisian Manifest Elektronik (Festronik) dan Pelaporan SIMPEL (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '28 - 29 September 2026', 'waktu' => '08.30 - 16.00 WIB', 'kota' => 'Jakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-leadership-dan-supervisory-skills',
            'title'         => 'Pelatihan Effective Leadership & Supervisory Skills untuk Manajer Lini',
            'excerpt'       => 'Mengasah keterampilan kepemimpinan, delegasi efektif, coaching, dan penyelesaian konflik tim.',
            'content'       => 'Program pengembangan kepemimpinan yang membantu supervisor dan manajer lini pertama membangun komunikasi tim yang solid, menetapkan KPI terukur, serta meningkatkan produktivitas kerja.',
            'kategori'      => 'hr-leadership',
            'metode'        => 'offline',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'bandung',
            'subtitle'      => 'Program Pengembangan Kapasitas Pemimpin Operasional',
            'tanggal_mulai' => '2026-10-05',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Mindset & Peran Supervisor',
                    'materi' => [
                        'Transisi Peran dari Staf Teknis ke Pemimpin Tim (3JP)',
                        'Situational Leadership dan Pemetaan Karakter Anggota Tim (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Eksekusi & Pengelolaan Tim',
                    'materi' => [
                        'Teknik Delegasi Efektif, Monitoring Target, dan Problem Solving (4JP)',
                        'Coaching, Counseling, dan Umpan Balik Kinerja Konstruktif (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Simulasi & Action Plan',
                    'materi' => [
                        'Roleplay Penyelesaian Konflik Tim dan Rencana Aksi 90 Hari (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '5 - 6 Oktober 2026', 'waktu' => '08.30 - 16.30 WIB', 'kota' => 'Bandung'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-iso-14001-2015-environmental-management',
            'title'         => 'Pelatihan Implementasi ISO 14001:2015 Sistem Manajemen Lingkungan',
            'excerpt'       => 'Strategi identifikasi aspek dampak lingkungan dan pemenuhan kepatuhan ISO 14001:2015.',
            'content'       => 'Membantu perusahaan membangun sistem manajemen lingkungan yang terukur untuk menekan emisi, efisiensi energi, serta mematuhi peraturan lingkungan hidup nasional.',
            'kategori'      => 'lingkungan',
            'metode'        => 'online',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'online',
            'subtitle'      => 'Berbasis Standar Internasional ISO 14001:2015',
            'tanggal_mulai' => '2026-10-12',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Pemahaman Klausul ISO 14001',
                    'materi' => [
                        'Prinsip Perspektif Siklus Hidup dan Struktur Klausul 4-10 ISO 14001:2015 (3JP)',
                        'Pemetaan Kewajiban Kepatuhan Lingkungan dan PROPER (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Aspek Dampak & Pengendalian',
                    'materi' => [
                        'Identifikasi dan Evaluasi Aspek Lingkungan Penting / EAIA (4JP)',
                        'Pengendalian Operasional, Efisiensi Energi, dan Tanggap Darurat Lingkungan (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Evaluasi Kinerja Lingkungan',
                    'materi' => [
                        'Audit Kepatuhan Lingkungan, Tinjauan Manajemen, dan Program Perbaikan (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '12 - 13 Oktober 2026', 'waktu' => '09.00 - 16.00 WIB', 'kota' => 'Online'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-safety-riding-dan-defensive-driving',
            'title'         => 'Pelatihan Defensive Driving & Keselamatan Armada Operasional',
            'excerpt'       => 'Menurunkan risiko kecelakaan lalu lintas operasional melalui teknik berkendara defensif.',
            'content'       => 'Pelatihan khusus bagi pengemudi operasional dan koordinator armada perusahaan untuk memahami manajemen kelelahan, inspeksi kendaraan harian, serta antisipasi bahaya di jalan raya.',
            'kategori'      => 'k3-safety',
            'metode'        => 'offline',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'surabaya',
            'subtitle'      => 'Standar Keselamatan Transportasi & Armada Perusahaan',
            'tanggal_mulai' => '2026-10-18',
            'durasi'        => '1 Hari (8 JP)',
            'modul'         => [
                [
                    'judul'  => 'Dasar Keselamatan Berkendara',
                    'materi' => [
                        'Analisis Faktor Penyebab Kecelakaan dan Budaya Safety Driving (2JP)',
                        'Manajemen Kelelahan (Fatigue Management) dan Kesiapan Pengemudi (1JP)',
                    ],
                ],
                [
                    'judul'  => 'Teknik Defensive Driving',
                    'materi' => [
                        'Aturan Jarak Aman, Blind Spot, dan Antisipasi Cuaca Ekstrem (2JP)',
                        'Inspeksi Harian Kendaraan (P2H) Sebelum Beroperasi (1JP)',
                    ],
                ],
                [
                    'judul'  => 'Praktek & Evaluasi Lapangan',
                    'materi' => [
                        'Simulasi Pengereman Darurat, Manuver Aman, dan Evaluasi Pengemudi (2JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '18 Oktober 2026', 'waktu' => '08.00 - 16.00 WIB', 'kota' => 'Surabaya'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-kpi-dan-performance-appraisal-system',
            'title'         => 'Pelatihan Penyusunan KPI dan Sistem Penilaian Kinerja Karyawan',
            'excerpt'       => 'Merancang Key Performance Indicator yang selaras dengan target bisnis dan objektif.',
            'content'       => 'Peserta akan berlatih menurunkan target strategis perusahaan menjadi KPI departemen dan individu, lengkap dengan bobot penilaian serta mekanisme kalibrasi kinerja.',
            'kategori'      => 'hr-leadership',
            'metode'        => 'online',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'online',
            'subtitle'      => 'Pendekatan Balanced Scorecard & OKR Praktis',
            'tanggal_mulai' => '2026-10-22',
            'durasi'        => '2 Hari (16 JP)',
            'modul'         => [
                [
                    'judul'  => 'Konsep Manajemen Kinerja',
                    'materi' => [
                        'Kerangka Balanced Scorecard, OKR, dan Prinsip SMART KPI (3JP)',
                        'Menyelaraskan Strategi Perusahaan ke Peta Sasaran Departemen (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Desain & Pembobotan KPI',
                    'materi' => [
                        'Cascading KPI ke Level Individu, Formula Skor, dan Polaritas KPI (4JP)',
                        'Merancang Kamus KPI dan Dashboard Pemantauan Berkala (3JP)',
                    ],
                ],
                [
                    'judul'  => 'Kalibrasi & Performance Review',
                    'materi' => [
                        'Simulasi Sesi Penilaian Kinerja, Kalibrasi Nilai, dan Individual Development Plan (3JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '22 - 23 Oktober 2026', 'waktu' => '09.00 - 16.00 WIB', 'kota' => 'Online'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
        [
            'slug'          => 'pelatihan-manajemen-proyek-konstruksi-berbasis-pmbok',
            'title'         => 'Pelatihan Manajemen Proyek Konstruksi: Penjadwalan & Pengendalian Biaya',
            'excerpt'       => 'Teknik mengendalikan jadwal, anggaran, dan mutu proyek konstruksi secara terintegrasi.',
            'content'       => 'Membahas metode Work Breakdown Structure (WBS), Kurva-S, Earned Value Management (EVM), serta mitigasi keterlambatan proyek konstruksi.',
            'kategori'      => 'konstruksi',
            'metode'        => 'hybrid',
            'sertifikasi'   => 'non-sertifikasi',
            'lokasi'        => 'jakarta',
            'subtitle'      => 'Praktik Terbaik Pengendalian Proyek Konstruksi',
            'tanggal_mulai' => '2026-10-29',
            'durasi'        => '3 Hari (24 JP)',
            'modul'         => [
                [
                    'judul'  => 'Perencanaan Ruang Lingkup Proyek',
                    'materi' => [
                        'Siklus Hidup Proyek Konstruksi dan Penyusunan Work Breakdown Structure (4JP)',
                        'Estimasi Durasi Aktivitas, RAB, dan Baseline Anggaran Proyek (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Penjadwalan & Pengendalian Biaya',
                    'materi' => [
                        'Critical Path Method (CPM), Kurva-S, dan Resource Leveling (6JP)',
                        'Analisis Kinerja Proyek Menggunakan Earned Value Management / EVM (4JP)',
                    ],
                ],
                [
                    'judul'  => 'Mitigasi Keterlambatan & Studi Kasus',
                    'materi' => [
                        'Manajemen Perubahan Kontrak, Crashing Jadwal, dan Laporan Progres Proyek (6JP)',
                    ],
                ],
            ],
            'jadwal'        => [
                ['tanggal' => '29 - 31 Oktober 2026', 'waktu' => '08.30 - 16.30 WIB', 'kota' => 'Jakarta'],
            ],
            'persyaratan'   => $default_persyaratan,
            'fasilitas'     => $default_fasilitas,
            'method'        => $default_method,
        ],
    ];
}

function fc_run_dummy_seeder(bool $sync_existing = false): array {
    fc_seed_taxonomy_terms();

    $dataset = fc_get_dummy_pelatihan_dataset();
    $created = 0;
    $updated = 0;
    $skipped = 0;

    foreach ($dataset as $item) {
        $existing = get_page_by_path($item['slug'], OBJECT, 'pelatihan');
        $post_id  = 0;

        if ($existing instanceof WP_Post) {
            if (!$sync_existing) {
                $skipped++;
                continue;
            }
            $post_id = (int) $existing->ID;
            $updated++;
        } else {
            $inserted = wp_insert_post([
                'post_title'   => $item['title'],
                'post_name'    => $item['slug'],
                'post_excerpt' => $item['excerpt'],
                'post_content' => $item['content'],
                'post_status'  => 'publish',
                'post_type'    => 'pelatihan',
            ]);

            if (is_wp_error($inserted) || $inserted <= 0) {
                continue;
            }

            $post_id = (int) $inserted;
            $created++;
        }

        wp_set_object_terms($post_id, [$item['kategori']], 'kategori_pelatihan');
        wp_set_object_terms($post_id, [$item['metode']], 'metode_pelatihan');
        wp_set_object_terms($post_id, [$item['sertifikasi']], 'jenis_sertifikasi');
        wp_set_object_terms($post_id, [$item['lokasi']], 'lokasi_pelatihan');

        update_post_meta($post_id, 'fc_subtitle', $item['subtitle']);
        update_post_meta($post_id, 'fc_tanggal_mulai', $item['tanggal_mulai']);
        update_post_meta($post_id, 'fc_durasi', $item['durasi']);
        update_post_meta($post_id, 'fc_modul_kurikulum', wp_json_encode($item['modul'], JSON_UNESCAPED_UNICODE));
        update_post_meta($post_id, 'fc_persyaratan', $item['persyaratan']);
        update_post_meta($post_id, 'fc_fasilitas', $item['fasilitas']);
        update_post_meta($post_id, 'fc_training_method', $item['method']);
        update_post_meta($post_id, 'fc_jadwal_tersedia', wp_json_encode($item['jadwal'], JSON_UNESCAPED_UNICODE));
    }

    update_option('fc_seeder_completed', '1');

    return [
        'created' => $created,
        'updated' => $updated,
        'skipped' => $skipped,
        'total'   => count($dataset),
    ];
}

function fc_maybe_seed_dummy_data(): void {
    if (get_option('fc_seeder_completed') === '1') {
        return;
    }

    fc_run_dummy_seeder(false);
}

function fc_register_seeder_admin_menu(): void {
    add_submenu_page(
        'edit.php?post_type=pelatihan',
        __('Seeder Data Dummy Pelatihan', 'fresh-consultant'),
        __('Seeder Data Dummy', 'fresh-consultant'),
        'manage_options',
        'fc-seeder',
        'fc_render_seeder_admin_page'
    );
}
add_action('admin_menu', 'fc_register_seeder_admin_menu');

function fc_render_seeder_admin_page(): void {
    if (!current_user_can('manage_options')) {
        return;
    }

    $result = null;

    if (isset($_POST['fc_run_seeder_submit'])) {
        check_admin_referer('fc_run_seeder_action', 'fc_seeder_nonce');
        $sync_existing = !empty($_POST['fc_sync_existing']);
        $result        = fc_run_dummy_seeder($sync_existing);
    }
    ?>
    <div class="wrap">
        <h1><?php esc_html_e('Seeder Data Dummy Pelatihan', 'fresh-consultant'); ?></h1>
        <p><?php esc_html_e('Jalankan seeder untuk mengisi 18 data dummy pelatihan (9 Sertifikasi dan 9 Non Sertifikasi) beserta 3 kelompok modul kurikulum lengkap.', 'fresh-consultant'); ?></p>

        <?php if (is_array($result)) : ?>
            <div class="notice notice-success is-dismissible">
                <p>
                    <?php
                    echo esc_html(sprintf(
                        __('Seeder selesai dijalankan. Dibuat: %d, Diperbarui: %d, Dilewati: %d, Total dataset: %d.', 'fresh-consultant'),
                        $result['created'],
                        $result['updated'],
                        $result['skipped'],
                        $result['total']
                    ));
                    ?>
                </p>
            </div>
        <?php endif; ?>

        <form method="post">
            <?php wp_nonce_field('fc_run_seeder_action', 'fc_seeder_nonce'); ?>
            <p>
                <label>
                    <input type="checkbox" name="fc_sync_existing" value="1">
                    <?php esc_html_e('Perbarui juga modul & metadata data dummy yang sudah ada', 'fresh-consultant'); ?>
                </label>
            </p>
            <p>
                <button type="submit" name="fc_run_seeder_submit" class="button button-primary">
                    <?php esc_html_e('Jalankan Seeder Dummy Pelatihan', 'fresh-consultant'); ?>
                </button>
            </p>
        </form>
    </div>
    <?php
}
