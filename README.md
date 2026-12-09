# Fresh Consultant — Tema WordPress Pelatihan

Tema WordPress responsif untuk tes Fullstack Website Developer PT Arena Wisata Mandiri. Tema ini mencakup katalog pelatihan, halaman detail, dan form pendaftaran tiga langkah berdasarkan mockup yang diberikan.

## Fitur Utama

- **Katalog pelatihan** dengan pencarian kata kunci, filter (kategori, metode, jenis sertifikasi, lokasi), urutan, tombol reset, dan pagination terpisah untuk Sertifikasi dan Non Sertifikasi.
- **Halaman detail** dengan ringkasan jadwal, tab Overview/Kurikulum/Persyaratan/Fasilitas/Training Method/Jadwal, panel pendaftaran cepat, dan rekomendasi pelatihan lain.
- **Form pendaftaran tiga langkah** (Kebutuhan Pelatihan → Kontak PIC → Tinjau Data) dengan validasi di browser dan server, notifikasi sukses atau gagal, dan isian yang tidak hilang saat terjadi error.
- **Pengelolaan konten dari WP Admin**: menu Pelatihan dengan kotak **Detail Pelatihan**, taxonomy Jenis Pelatihan, dan menu Pendaftaran untuk melihat kiriman pengunjung.

## Struktur Tema

| File | Fungsi |
| --- | --- |
| `functions.php` | Registrasi post type dan taxonomy, meta box Detail Pelatihan, handler serta validasi form pendaftaran |
| `front-page.php` | Halaman katalog: pencarian, filter, dan pagination |
| `single-pelatihan.php` | Halaman detail pelatihan dan panel pendaftaran cepat |
| `page-pendaftaran.php` | Template **Pendaftaran Pelatihan** dengan form tiga langkah |
| `training-card.php` | Komponen kartu pelatihan yang dipakai di katalog dan rekomendasi |
| `header.php`, `footer.php` | Navigasi, kontak, dan footer |
| `style.css` | Seluruh styling dan breakpoint responsif |
| `assets/` | Logo, gambar, dan ikon SVG |

## Teknologi

- WordPress Classic Theme dengan template PHP
- CSS untuk layout responsif dan Vanilla JavaScript untuk form bertahap
- Database bawaan WordPress untuk konten pelatihan dan kiriman pendaftaran
- LocalWP sebagai lingkungan pengembangan

## Instalasi

1. Siapkan situs WordPress lokal. Pengembangan proyek ini menggunakan LocalWP.
2. Buka folder `wp-content/themes` dari instalasi WordPress, lalu clone repository ini:

   ```bash
   git clone https://github.com/AminGangsarPangarso/arena-training-theme.git arena-training
   ```

   Jika mengunduh ZIP dari GitHub, ekstrak folder tema ke `wp-content/themes`. Pastikan struktur akhirnya adalah `wp-content/themes/arena-training/style.css`.

3. Masuk ke **WP Admin → Appearance → Themes**, lalu aktifkan tema **Arena Training**.
4. Buka **Settings → Permalinks**, pilih **Plain**, lalu klik **Save Changes**. Ini pengaturan yang digunakan saat pengujian di LocalWP.
5. Siapkan data demo dan halaman pendaftaran dengan langkah di bawah.

## Siapkan data demo

Data yang dibuat dari dashboard tersimpan di database lokal. Untuk mereplikasi demo, buat konten berikut setelah tema aktif.

### 1. Buat jenis pelatihan

Buka **Pelatihan → Jenis Pelatihan**. Buat dua jenis dengan slug berikut dan biarkan **Parent Category** pada **None**.

| Nama | Slug |
| --- | --- |
| Sertifikasi | `sertifikasi` |
| Non Sertifikasi | `non-sertifikasi` |

### 2. Buat konten pelatihan

Buka **Pelatihan → Tambah Pelatihan**. Gunakan data berikut sebagai contoh.

| Judul | Jenis | Deskripsi contoh |
| --- | --- | --- |
| Pelatihan Keselamatan Kerja di Ketinggian | Sertifikasi | Pengenalan risiko kerja di ketinggian, pemeriksaan alat pelindung diri, dan prosedur kerja aman. |
| Pelatihan Dasar Keselamatan Kerja | Non Sertifikasi | Pengenalan prinsip K3, identifikasi bahaya, penggunaan APD, dan pelaporan insiden. |

1. Isi judul dan deskripsi, pilih jenis pelatihan, lalu klik **Publish**.
2. Isi kotak **Detail Pelatihan** di bawah editor. Kolom ini dipakai oleh kartu katalog, filter, dan halaman detail. Kolom yang dikosongkan tidak ditampilkan.

   | Kolom | Meta key | Dipakai di |
   | --- | --- | --- |
   | Kategori | `kategori` | Kartu katalog dan filter Kategori |
   | Metode | `metode` | Badge kartu, ringkasan detail, dan filter Metode |
   | Kota | `lokasi` | Kartu katalog, ringkasan detail, tabel jadwal, dan filter Lokasi |
   | Tempat | `tempat` | Tabel jadwal |
   | Tanggal | `tanggal` | Kartu katalog, ringkasan detail, dan tabel jadwal |
   | Keterangan Sertifikat | `sertifikat` | Label di bawah judul halaman detail |
   | Modul yang Dipelajari | `kurikulum` | Tab Kurikulum, satu modul per baris |
   | Persyaratan Peserta | `persyaratan` | Tab Persyaratan, satu item per baris |
   | Fasilitas | `fasilitas` | Tab Fasilitas, satu item per baris |
   | Training Method | `training_method` | Tab Training Method, satu item per baris |

   Bagian **Jadwal Pelatihan Tersedia** muncul ketika kolom Tanggal terisi. Deskripsi di editor tampil sebagai **Tentang Pelatihan**.
3. **Featured Image** bersifat opsional. Tema memakai gambar bawaan dari `assets/images` jika pelatihan belum memiliki gambar sendiri.

### 3. Buat halaman pendaftaran

1. Buka **Pages → Add New Page**.
2. Isi judul **Pendaftaran** dan pastikan slug-nya `pendaftaran`.
3. Pada pengaturan **Template**, pilih **Pendaftaran Pelatihan**. Isi editor boleh dikosongkan karena form dirender oleh template.
4. Klik **Publish**, lalu buka halaman depan untuk menguji alur dari katalog.

## Cara menguji

- **Pencarian dan filter.** Cari `ketinggian`, atau pilih **Non Sertifikasi** dengan kotak pencarian kosong. Klik **Reset** untuk menampilkan kedua kategori kembali.
- **Pagination.** Pagination muncul ketika satu kategori memiliki lebih dari 12 pelatihan yang cocok. Halaman Sertifikasi dan Non Sertifikasi dapat berpindah secara terpisah. Untuk pengujian lokal dengan data sedikit, buat dua pelatihan dalam satu kategori, ubah sementara `posts_per_page` di `front-page.php` menjadi `1`, lalu kembalikan ke `12` setelah tes.
- **Halaman detail.** Klik judul pada kartu katalog. Pastikan judul, gambar, dan deskripsi tampil. Jika ada pelatihan lain yang sudah terbit, kartu rekomendasi tampil di bawah detail.
- **Pendaftaran pengunjung.** Buka katalog dari jendela Incognito, pilih pelatihan, isi jumlah peserta di panel detail, lalu klik **Lanjutkan Pendaftaran**. Pastikan judul dan jumlah peserta terisi. Gunakan data dummy untuk melanjutkan sampai **Tinjau Data**, lalu klik **Kirim Pendaftaran**.
- **Validasi dan penyimpanan.** Coba melanjutkan dengan kolom wajib kosong atau email yang formatnya salah. Setelah mengirim data valid, pastikan pesan sukses tampil dan entri baru muncul di **WP Admin → Pendaftaran**. Jika server menolak kiriman, pengunjung kembali ke form dengan pesan error dan isian yang sudah diketik tetap terisi.
- **Tampilan responsif.** Buka ketiga halaman pada layar desktop dan lebar HP. Cek bahwa kartu, panel detail, dan form tetap terbaca tanpa gulir horizontal.

## Validasi dan keamanan form

- Form mengirim data melalui `POST`. Server memeriksa nonce WordPress sebelum memproses kiriman.
- Kolom wajib: judul pelatihan, jumlah peserta, nama perusahaan, nama PIC, email, dan No. HP. Pesan bersifat opsional.
- Server memeriksa kolom wajib, format email, dan jumlah peserta berupa bilangan bulat minimal `1`. Jika validasi gagal, isian disimpan sementara selama 10 menit (transient) agar form terisi kembali tanpa menaruh data pribadi di URL. Input dibersihkan sebelum disimpan, dan nilai dinamis di template di-escape sesuai konteks.
- Kiriman disimpan sebagai entri privat dan dapat diperiksa lewat **WP Admin → Pendaftaran** oleh akun yang memiliki izin.
- Form menerima kiriman dari pengunjung tanpa login. Proteksi anti-spam dan rate limiting belum diterapkan pada versi tes ini.

## Asumsi desain

- Mockup pendaftaran memperlihatkan langkah pertama. Langkah kedua digunakan untuk **Kontak PIC** dan langkah ketiga untuk **Tinjau Data** sebelum mengirim.
- Panel pendaftaran pada halaman detail meneruskan judul pelatihan dan jumlah peserta ke form lengkap.
- Aset yang digunakan disimpan di `assets/`. Catatan sumber dan rincian aset tersedia di `assets/README-assets.md`.

## Penggunaan AI

Saya menggunakan AI sebagai asisten, sedangkan integrasi, keputusan teknis, debugging, dan pengujian akhir saya lakukan sendiri.

| Alat | Bagian yang dibantu |
| --- | --- |
| **ChatGPT** | Menyusun tahapan pengerjaan, menjelaskan struktur tema klasik WordPress, membuat draf awal PHP, CSS, dan JavaScript untuk katalog, halaman detail, dan form pendaftaran, serta membantu mendiagnosis error instalasi LocalWP dan peringatan `Undefined variable $filter_jenis`. |
| **Claude** | Mereview repository terhadap brief tes, menemukan ketidaksesuaian antara README dan kode, membuat draf perbaikan (meta box Detail Pelatihan, alur error form, aturan kolom wajib), serta mengisi data dummy pelatihan di situs lokal untuk pengujian. |

Semua kode dari AI saya baca, sesuaikan, lalu uji langsung di WordPress lokal sebelum di-commit.

## Kontribusi Saya

### Backend (WordPress & PHP)
- Merancang model data tema: custom post type `pelatihan`, taxonomy `jenis_pelatihan` (Sertifikasi dan Non Sertifikasi), dan post meta untuk detail seperti tanggal, lokasi, metode, dan kurikulum.
- Menyimpan pendaftaran sebagai post type privat `pendaftaran` sehingga datanya bisa dipantau dari WP Admin tanpa tabel database tambahan.
- Mengintegrasikan handler form lewat `admin-post.php` yang bisa dipakai pengunjung tanpa login.
- Menganalisis dan memperbaiki bug filter katalog: inisialisasi `$filter_jenis` saya pindahkan ke luar kondisi pencarian agar filter tetap berjalan saat kata kunci kosong.

### Keamanan & Validasi
- Memastikan setiap kiriman form diverifikasi dengan nonce WordPress, input dibersihkan dengan fungsi `sanitize_*`, dan output di template di-escape sesuai konteks.
- Menerapkan validasi dua lapis: di browser untuk respons cepat, dan di server sebagai penentu akhir. Server memeriksa kolom wajib, format email, dan jumlah peserta minimal 1.
- Saat validasi gagal, pengunjung dikembalikan ke form dengan pesan error dan isian tetap terisi. Data sementara disimpan di transient, tidak di URL.

### Frontend
- Mengimplementasikan tiga halaman dari mockup: katalog dengan pencarian, filter, dan pagination terpisah per kategori, halaman detail pelatihan, dan form pendaftaran tiga langkah.
- Membuat layout responsif dengan CSS murni (breakpoint 930px, 680px, dan 440px) dan JavaScript vanilla tanpa library tambahan.
- Menyiapkan dan mendokumentasikan aset desain di `assets/`.

### Environment & Workflow
- Menyiapkan situs WordPress di LocalWP dan menyelesaikan instalasi manual lewat browser setelah instalasi otomatis gagal.
- Mengelola repository dan riwayat commit di GitHub.

### Pengujian (QA)
- Menguji alur pendaftaran sebagai pengunjung tanpa login dari jendela Incognito sampai data masuk ke menu **Pendaftaran** di WP Admin.
- Menguji pencarian, filter, reset, dan pagination dengan data demo.
- Memeriksa tampilan katalog, detail, dan form di lebar desktop dan HP.