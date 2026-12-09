# Fresh Consultant — Tema WordPress Pelatihan

Tema WordPress responsif untuk tes Fullstack Website Developer PT Arena Wisata Mandiri. Tema ini mencakup katalog pelatihan, halaman detail, dan form pendaftaran tiga langkah berdasarkan mockup yang diberikan.

## Live Demo

[![Coba di WordPress Playground](https://img.shields.io/badge/Live%20Demo-WordPress%20Playground-3858e9?logo=wordpress)](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AminGangsarPangarso/arena-training-theme/main/blueprint.json)

Demo berjalan langsung di browser memakai WordPress Playground. Tema, 22 data pelatihan, dan halaman Pendaftaran disiapkan otomatis (memuat sekitar 20–30 detik). Catatan: email notifikasi tidak terkirim di Playground, dan data kembali ke awal setiap kali link dibuka ulang.

## Menguji data pendaftaran

### Opsi 1 — Live Demo (tanpa instalasi)
1. Buka [Live Demo](https://playground.wordpress.net/?blueprint-url=https://raw.githubusercontent.com/AminGangsarPangarso/arena-training-theme/main/blueprint.json).
2. Pilih pelatihan, isi panel pendaftaran, lalu selesaikan form sampai **Kirim Pendaftaran**.
3. Di tab Playground yang sama, buka **WP Admin → Pendaftaran** untuk melihat entri baru.

Data hanya bertahan selama tab terbuka, dan email notifikasi tidak terkirim.

### Opsi 2 — Clone ke WordPress lokal (pengujian lengkap)
1. Ikuti langkah **Instalasi**, lalu import `demo/pelatihan-demo.xml` lewat **Tools → Import → WordPress**.
2. Buat halaman **Pendaftaran** dengan template **Pendaftaran Pelatihan**.
3. Kirim pendaftaran dari jendela Incognito (sebagai pengunjung tanpa login).
4. Periksa data yang masuk dengan salah satu cara berikut:
   - **WP Admin → Pendaftaran**, lalu buka entri untuk melihat ringkasan data.
   - **Email notifikasi**: di LocalWP buka **Tools → Mailpit**, akan ada email "Pendaftaran baru: …".
   - **WP-CLI** (LocalWP → **Site shell**):
     ```bash
     wp post list --post_type=pendaftaran --post_status=private --fields=ID,post_title,post_date
     wp post get <ID> --field=post_content
     ```
   - **Database**: tabel `wp_posts` dengan `post_type = 'pendaftaran'` (LocalWP → tab **Database** → Adminer).

## Tampilan

### Desktop

| Katalog | Detail | Pendaftaran |
| --- | --- | --- |
| ![Katalog desktop](docs/screenshots/katalog-desktop.png) | ![Detail desktop](docs/screenshots/detail-desktop.png) | ![Pendaftaran desktop](docs/screenshots/pendaftaran-desktop.png) |

### Mobile

| Katalog | Menu | Detail | Pendaftaran |
| --- | --- | --- | --- |
| ![Katalog mobile](docs/screenshots/katalog-mobile.png) | ![Menu mobile](docs/screenshots/menu-mobile.png) | ![Detail mobile](docs/screenshots/detail-mobile.png) | ![Pendaftaran mobile](docs/screenshots/pendaftaran-mobile.png) |

## Fitur Utama

- **Katalog pelatihan** dengan pencarian kata kunci, filter (kategori, metode, jenis sertifikasi, lokasi), urutan, tombol reset, dan pagination terpisah untuk Sertifikasi dan Non Sertifikasi.
- **Halaman detail** dengan ringkasan jadwal, tab Overview/Kurikulum/Persyaratan/Fasilitas/Training Method/Jadwal, panel pendaftaran cepat, dan rekomendasi pelatihan lain.
- **Form pendaftaran tiga langkah** (Kebutuhan Pelatihan → Kontak PIC → Tinjau Data) dengan validasi di browser dan server, notifikasi sukses atau gagal, dan isian yang tidak hilang saat terjadi error.
- **Validasi form dan notifikasi**: pesan error di bawah setiap kolom, validasi format email dan No. HP Indonesia di browser dan server, tombol kirim dengan status "Mengirim…", serta notifikasi sukses atau gagal.
- **Animasi dan transisi**: kartu muncul saat di-scroll, efek hover pada kartu dan tombol, transisi antar langkah form, serta menghormati pengaturan *reduce motion* pengguna.
- **Navigasi mobile**: menu hamburger dengan panel samping, filter katalog dalam grid dua kolom, dan tab detail yang bisa digeser di layar kecil.
- **Pengelolaan konten dari WP Admin**: menu Pelatihan dengan kotak **Detail Pelatihan**, taxonomy Jenis Pelatihan, dan menu Pendaftaran untuk melihat kiriman pengunjung.
- **Anti-spam dan notifikasi admin**: honeypot pada form pendaftaran dan email pemberitahuan ke admin setiap ada pendaftaran baru.

## Struktur Tema

| File | Fungsi |
| --- | --- |
| `functions.php` | Registrasi post type dan taxonomy, meta box Detail Pelatihan, pemanggilan aset, handler serta validasi form pendaftaran, dan email notifikasi admin |
| `front-page.php` | Halaman katalog: pencarian, filter, dan pagination |
| `single-pelatihan.php` | Halaman detail pelatihan dan panel pendaftaran cepat |
| `page-pendaftaran.php` | Template **Pendaftaran Pelatihan** dengan form tiga langkah |
| `training-card.php` | Komponen kartu pelatihan yang dipakai di katalog dan rekomendasi |
| `header.php`, `footer.php` | Navigasi (termasuk menu hamburger), kontak, dan footer |
| `style.css` | Seluruh styling, animasi, dan breakpoint responsif |
| `assets/js/navigation.js` | Buka dan tutup menu hamburger di layar ≤ 930px |
| `assets/js/animations.js` | Animasi kartu dan section saat di-scroll |
| `assets/js/form-validation.js` | Validasi form, pesan error per kolom, dan status loading tombol kirim |
| `assets/images/`, `assets/icons/` | Logo, gambar, dan ikon SVG |
| `docs/screenshots/` | Screenshot tampilan untuk README |

## Teknologi

- WordPress Classic Theme dengan template PHP
- CSS murni untuk layout responsif dan animasi
- Vanilla JavaScript (tanpa library) untuk menu mobile, animasi scroll, form bertahap, dan validasi
- Database bawaan WordPress untuk konten pelatihan dan kiriman pendaftaran
- LocalWP sebagai lingkungan pengembangan

## Instalasi

1. Siapkan situs WordPress lokal (WordPress 6.3 atau lebih baru, PHP 7.4 atau lebih baru). Pengembangan proyek ini menggunakan LocalWP.
2. Buka folder `wp-content/themes` dari instalasi WordPress, lalu clone repository ini:

   ```bash
   git clone https://github.com/AminGangsarPangarso/arena-training-theme.git arena-training
   ```

   Jika mengunduh ZIP dari GitHub, ekstrak folder tema ke `wp-content/themes`. Pastikan struktur akhirnya adalah `wp-content/themes/arena-training/style.css`.

3. Masuk ke **WP Admin → Appearance → Themes**, lalu aktifkan tema **Arena Training**.
4. Buka **Settings → Permalinks**, pilih **Plain**, lalu klik **Save Changes**. Ini pengaturan yang digunakan saat pengujian di LocalWP.
5. Siapkan data demo dan halaman pendaftaran dengan langkah di bawah.

## Siapkan data demo

**Cara cepat:** buka **Tools → Import → WordPress** (install importer jika diminta), lalu unggah `demo/pelatihan-demo.xml`. Data pelatihan, jenis pelatihan, dan isian Detail Pelatihan akan terisi otomatis. Halaman Pendaftaran tetap perlu dibuat sesuai langkah 3.

Data yang dibuat dari dashboard tersimpan di database lokal. Untuk mereplikasi demo secara manual, buat konten berikut setelah tema aktif.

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
- **Pagination.** Pagination muncul ketika satu kategori memiliki lebih dari 12 pelatihan yang cocok. Data demo berisi 14 pelatihan Sertifikasi, sehingga pagination langsung terlihat. Halaman Sertifikasi dan Non Sertifikasi dapat berpindah secara terpisah.
- **Halaman detail.** Klik judul pada kartu katalog. Pastikan judul, gambar, deskripsi, dan tab detail tampil. Jika ada pelatihan lain yang sudah terbit, kartu rekomendasi tampil di bawah detail.
- **Pendaftaran pengunjung.** Buka katalog dari jendela Incognito, pilih pelatihan, isi panel pendaftaran di halaman detail termasuk jumlah peserta, lalu klik **Daftar Pelatihan Sekarang**. Pastikan judul dan jumlah peserta terbawa ke form lengkap. Lanjutkan sampai **Tinjau Data**, lalu klik **Kirim Pendaftaran**.
- **Validasi dan penyimpanan.** Coba lanjut dengan kolom wajib kosong, email `budi@`, atau No. HP `12345`. Pesan error harus muncul di bawah kolom yang salah. Setelah mengirim data valid, tombol berubah menjadi "Mengirim…", pesan sukses tampil, dan entri baru muncul di **WP Admin → Pendaftaran**. Jika server menolak kiriman, pengunjung kembali ke form dengan pesan error dan isian yang sudah diketik tetap terisi.
- **Notifikasi email.** Setelah pendaftaran terkirim, buka **Local → Tools → Mailpit** untuk melihat email pemberitahuan ke admin.
- **Tampilan responsif.** Buka ketiga halaman pada layar desktop dan lebar HP (DevTools → Ctrl+Shift+M). Di HP, buka dan tutup menu hamburger, geser tab di halaman detail, dan pastikan tidak ada gulir horizontal.

## Validasi dan keamanan form

- Form mengirim data melalui `POST`. Server memeriksa nonce WordPress sebelum memproses kiriman.
- Kolom wajib: judul pelatihan, jumlah peserta, nama perusahaan, nama PIC, email, dan No. HP. Pesan bersifat opsional.
- Server memeriksa kolom wajib, format email, format No. HP Indonesia (`08…`, `62…`, atau `+628…`), dan jumlah peserta berupa bilangan bulat minimal `1`. Validasi yang sama dijalankan di browser untuk respons yang lebih cepat.
- Jika validasi gagal, isian disimpan sementara selama 10 menit (transient) agar form terisi kembali tanpa menaruh data pribadi di URL. Input dibersihkan sebelum disimpan, dan nilai dinamis di template di-escape sesuai konteks.
- Kiriman disimpan sebagai entri privat dan dapat diperiksa lewat **WP Admin → Pendaftaran** oleh akun yang memiliki izin.
- Form menerima kiriman dari pengunjung tanpa login.
- Form dilengkapi honeypot anti-spam. Kiriman yang mengisi kolom tersembunyi dianggap bot dan tidak disimpan. Rate limiting belum diterapkan.
- Setiap pendaftaran baru dikirim sebagai email ke alamat admin situs (di LocalWP bisa dicek lewat Mailpit).

## Asumsi desain

- Mockup pendaftaran memperlihatkan langkah pertama. Langkah kedua digunakan untuk **Kontak PIC** dan langkah ketiga untuk **Tinjau Data** sebelum mengirim.
- Panel pendaftaran pada halaman detail meneruskan data yang sudah diisi, termasuk judul pelatihan dan jumlah peserta, ke form lengkap.
- Di layar ≤ 930px, navigasi berubah menjadi menu hamburger memakai ikon `menu.svg` dan `x.svg` yang tersedia di aset.
- Aset yang digunakan disimpan di `assets/`. Catatan sumber dan rincian aset tersedia di `assets/README-assets.md`.

## Penggunaan AI

Saya menggunakan AI sebagai asisten, sedangkan integrasi, keputusan teknis, debugging, dan pengujian akhir saya lakukan sendiri.

| Alat | Bagian yang dibantu |
| --- | --- |
| **ChatGPT** | Menyusun tahapan pengerjaan, menjelaskan struktur tema klasik WordPress, membuat draf awal PHP, CSS, dan JavaScript untuk katalog, halaman detail, dan form pendaftaran, serta membantu mendiagnosis error instalasi LocalWP dan peringatan `Undefined variable $filter_jenis`. |
| **Claude** | Mereview repository terhadap brief tes, menemukan ketidaksesuaian antara README dan kode, membuat draf perbaikan dan fitur tambahan (meta box Detail Pelatihan, alur error form, validasi per kolom, animasi, menu hamburger, honeypot, email notifikasi), mengisi data dummy pelatihan, dan mengambil screenshot tampilan dari situs lokal. |

Semua kode dari AI saya baca, sesuaikan, lalu uji langsung di WordPress lokal sebelum di-commit.

## Kontribusi Saya

### Backend (WordPress & PHP)
- Merancang model data tema: custom post type `pelatihan`, taxonomy `jenis_pelatihan` (Sertifikasi dan Non Sertifikasi), dan post meta untuk detail seperti tanggal, lokasi, metode, dan kurikulum.
- Menyimpan pendaftaran sebagai post type privat `pendaftaran` sehingga datanya bisa dipantau dari WP Admin tanpa tabel database tambahan.
- Mengintegrasikan handler form lewat `admin-post.php` yang bisa dipakai pengunjung tanpa login.
- Menganalisis dan memperbaiki bug filter katalog: inisialisasi `$filter_jenis` saya pindahkan ke luar kondisi pencarian agar filter tetap berjalan saat kata kunci kosong.

### Keamanan & Validasi
- Memastikan setiap kiriman form diverifikasi dengan nonce WordPress, input dibersihkan dengan fungsi `sanitize_*`, dan output di template di-escape sesuai konteks.
- Menerapkan validasi dua lapis: di browser untuk respons cepat, dan di server sebagai penentu akhir. Server memeriksa kolom wajib, format email, format No. HP, dan jumlah peserta minimal 1.
- Saat validasi gagal, pengunjung dikembalikan ke form dengan pesan error dan isian tetap terisi. Data sementara disimpan di transient, tidak di URL.

### Frontend
- Mengimplementasikan tiga halaman dari mockup: katalog dengan pencarian, filter, dan pagination terpisah per kategori, halaman detail pelatihan, dan form pendaftaran tiga langkah.
- Membuat layout responsif dengan CSS murni (breakpoint 930px, 680px, dan 440px), termasuk menu hamburger untuk layar kecil, dan JavaScript vanilla tanpa library tambahan.
- Menambahkan animasi dan transisi yang tetap menghormati pengaturan *reduce motion* pengguna.
- Menyiapkan dan mendokumentasikan aset desain di `assets/`.

### Environment & Workflow
- Menyiapkan situs WordPress di LocalWP dan menyelesaikan instalasi manual lewat browser setelah instalasi otomatis gagal.
- Mengelola repository dan riwayat commit di GitHub.

### Pengujian (QA)
- Menguji alur pendaftaran sebagai pengunjung tanpa login dari jendela Incognito sampai data masuk ke menu **Pendaftaran** di WP Admin.
- Menguji pencarian, filter, reset, dan pagination dengan data demo.
- Memeriksa tampilan katalog, detail, dan form di lebar desktop dan HP, termasuk menu hamburger.

## Hasil Pengujian

Diuji di LocalWP (WordPress 7.2, PHP 8.2, nginx) pada 9 Desember 2026, sebagai pengunjung tanpa login.

| Area | Skenario | Hasil |
| --- | --- | --- |
| Katalog | Pencarian, filter (jenis, metode, lokasi, kategori), urutan A–Z, reset, pagination halaman 2, hasil kosong | ✅ |
| Detail | Enam tab, tabel jadwal, rekomendasi, URL tidak ditemukan (404) | ✅ |
| Form 3 langkah | Kolom kosong, jumlah peserta 0, navigasi Selanjutnya/Kembali, Tinjau Data, status "Mengirim…" | ✅ |
| Validasi server | Data valid tersimpan; No. HP, email, dan jumlah peserta tidak valid ditolak dengan isian tetap terisi | ✅ |
| Keamanan | Nonce salah ditolak; kiriman honeypot tidak disimpan | ✅ |
| Notifikasi | Email pendaftaran baru diterima di Mailpit | ✅ |
| Responsif | Lebar 360, 390, 768, dan 1024 px tanpa gulir horizontal; menu hamburger dan tab geser di HP | ✅ |
| PHP | Tidak ada warning atau error di semua halaman yang diuji | ✅ |
