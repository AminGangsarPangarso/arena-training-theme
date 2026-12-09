# Aset Fresh Consultant

## Gambar (`images/`)

| File | Ukuran (px) | Pemakaian |
| --- | --- | --- |
| `logo.png` | 256 × 132 | Logo biru untuk header terang |
| `logo-white.png` | 256 × 132 | Logo putih untuk hero gelap dan footer |
| `alpk3.png` | 285 × 100 | Badge ALPK3 |
| `iso-9001.png`, `iso-45001.png` | 101 × 100 | Badge sertifikasi ISO |
| `hero-training.jpg` | 2880 × 1298 | Latar hero halaman Pelatihan, sudah termasuk overlay gelap |
| `training-photo.jpg` | 853 × 618 | Foto hero halaman detail pelatihan |
| `training-thumb.jpg` | 400 × 400 | Thumbnail kartu pelatihan. Badge “Online” dibuat dengan HTML dan CSS |
| `register-panel.jpg` | 749 × 1051 | Latar panel kiri form pendaftaran. Judul dan subjudul ditulis di template |
| `deco-circles.svg` | Vektor | Ornamen lingkaran yang warnanya mengikuti properti CSS `color` |

Logo dan badge masih berupa PNG hasil potongan desain. Bekas teks di `hero-training.jpg` masih terlihat samar di area judul.

## Ikon (`icons/`)

- Ikon antarmuka memakai Lucide (ISC).
- Ikon Facebook, Instagram, YouTube, dan TikTok memakai Simple Icons (CC0). Ikon LinkedIn dibuat manual.

Sisipkan SVG langsung di template agar warnanya mengikuti `currentColor`.

```php
<?php echo file_get_contents(get_theme_file_path('assets/icons/search.svg')); ?>
```

## Warna dan font

Palet dari desain.

| Pemakaian | Warna |
| --- | --- |
| Tombol, tautan aktif, judul bagian, paginasi | `#1d4ea3` |
| Footer dan header tabel | `#000d27` |
| Panel form | `linear-gradient(180deg, #010f2b 0%, #1c4da0 100%)` |
| Langkah aktif | `#22c55e` |
| Latar halaman | `#f8fafc` |
| Latar bagian Non Sertifikasi | `#e8eef8` |
| Garis tepi input | `#d4d4d4` |
| Langkah belum aktif | `#e5e5e5` |
| Teks sekunder, placeholder, dan info kartu | `#9ca3af` |
| Judul footer | `#7495d3` |
| Teks utama | `#0a0a0a` |

Perkiraan font dari desain adalah Montserrat SemiBold/Bold untuk judul dan Inter Regular/Medium untuk teks, form, dan navigasi.
