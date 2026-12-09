# Fresh Consultant — Tema WordPress Pelatihan

Tema WordPress responsif untuk tes Fullstack Website Developer PT Arena Wisata Mandiri. Tema ini mencakup katalog pelatihan, halaman detail, dan form pendaftaran tiga langkah berdasarkan mockup yang diberikan.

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
2. Untuk mengisi halaman detail seperti pada mockup, tambahkan bagian **Modul yang Dipelajari**, **Persyaratan Peserta**, **Fasilitas**, **Training Method**, dan **Jadwal Pelatihan Tersedia** melalui editor konten.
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
- **Validasi dan penyimpanan.** Coba melanjutkan dengan kolom wajib kosong atau email yang formatnya salah. Setelah mengirim data valid, pastikan pesan sukses tampil dan entri baru muncul di **WP Admin → Pendaftaran**.
- **Tampilan responsif.** Buka ketiga halaman pada layar desktop dan lebar HP. Cek bahwa kartu, panel detail, dan form tetap terbaca tanpa gulir horizontal.

## Validasi dan keamanan form

- Form mengirim data melalui `POST`. Server memeriksa nonce WordPress sebelum memproses kiriman.
- Server memeriksa kolom wajib, format email, dan jumlah peserta berupa bilangan bulat minimal `1`. Input dibersihkan sebelum disimpan, dan nilai dinamis di template di-escape sesuai konteks.
- Kiriman disimpan sebagai entri privat dan dapat diperiksa lewat **WP Admin → Pendaftaran** oleh akun yang memiliki izin.
- Form menerima kiriman dari pengunjung tanpa login. Proteksi anti-spam dan rate limiting belum diterapkan pada versi tes ini.

## Asumsi desain

- Mockup pendaftaran memperlihatkan langkah pertama. Langkah kedua digunakan untuk **Kontak PIC** dan langkah ketiga untuk **Tinjau Data** sebelum mengirim.
- Panel pendaftaran pada halaman detail meneruskan judul pelatihan dan jumlah peserta ke form lengkap.
- Aset yang digunakan disimpan di `assets/`. Catatan sumber dan rincian aset tersedia di `assets/README-assets.md`.

## Penggunaan AI

Saya menggunakan ChatGPT untuk menyusun tahapan pengerjaan, memahami cara kerja tema WordPress, serta mendapatkan draf PHP, CSS, dan JavaScript untuk katalog, halaman detail, dan form pendaftaran. ChatGPT juga membantu mendiagnosis kendala selama integrasi, termasuk error instalasi LocalWP dan peringatan `Undefined variable $filter_jenis`.

### Kontribusi saya

- Menyiapkan situs WordPress di LocalWP dan menyelesaikan instalasi lewat browser setelah instalasi otomatis gagal.
- Mengintegrasikan kode ke tema aktif, membuat kategori dan data demo lewat WP Admin, serta mengelola commit di GitHub.
- Menerapkan perbaikan filter dengan panduan AI. Saya memindahkan inisialisasi `$filter_jenis` ke luar kondisi pencarian agar filter tetap berfungsi saat kata kunci kosong.
- Menguji alur pendaftaran tanpa login dari jendela Incognito dan memeriksa bahwa kiriman dummy tersimpan di menu **Pendaftaran** pada WP Admin.