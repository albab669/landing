# Pusat Pengajian Al-Quran Al-Hidayah — Landing Page

Landing page rasmi untuk **Pusat Pengajian Al-Quran Al-Hidayah** yang dibina menggunakan **Laravel 13**, **Livewire 4**, **Bootstrap 5.3**, dan **HTML/CSS** dengan sentuhan identiti **Batik Melayu** (disimpan secara lokal), fon **Montserrat** & **Amiri**, serta gaya reka bentuk *minimal border radius*.

## Teknologi Digunakan

- **PHP** 8.3+ (diuji pada PHP 8.5)
- **Laravel** 13
- **Livewire** 4
- **Bootstrap** 5.3 & **Bootstrap Icons**
- **Google Fonts**: Montserrat (UI) & Amiri (Tulisan Arab)
- **PHPUnit** 12 & **Laravel Pint**

## Ciri-Ciri Utama

- **Hero Section & Identiti Batik Tempatan**:
  - Corak batik berbeza mengikut seksyen yang disimpan secara lokal di `public/images/`:
    - `batik-hero.svg` — Motif *Batik Parang & Awan Larat* khusus untuk bahagian Hero.
    - `batik-emerald.svg` — Motif *Bunga Tanjung & Kerawang* untuk bahagian Pendaftaran.
    - `batik-cream.svg` — Tekstur batik lembut untuk bahagian latar cerah.
    - `batik-border.svg` — Jalur pemisah motif *Pucuk Rebung*.
- **Katalog Program Interaktif (`ProgramCatalog`)**:
  - Penapisan langsung mengikut kategori umur (*Kanak-Kanak, Remaja, Dewasa, Talaqqi & Tahfiz*), mod pengajian (*Bersemuka / Online*), dan carian kata kunci.
  - Butang **"Daftar Program Ini"** terus memautkan pilihan program ke borang pendaftaran secara automatik melalui event Livewire (`program-selected`).
- **Jadual Kelas Mingguan (`JadualKelas`)**:
  - Penapisan jadual mengikut hari dan sesi (*Pagi, Petang, Malam*) beserta paparan kekosongan slot.
- **Borang Pendaftaran & Penilaian Percuma (`PendaftaranForm`)**:
  - Pengesahan input dalam Bahasa Melayu, paparan anggaran yuran bulanan automatik, penjanaan nombor rujukan (`AQH-YYYY-XXXXX`), dan penyimpanan rekod ke `storage/app/private/pendaftaran.json`.
- **Seksyen Lengkap**: Kelebihan Kami, Barisan Asatizah, Testimoni, Soalan Lazim (FAQ Accordion), dan Footer.

## Struktur Fail Utama

```text
app/
├── Livewire/
│   ├── JadualKelas.php          # Komponen penapisan jadual kelas
│   ├── PendaftaranForm.php      # Komponen borang pendaftaran pelajar
│   └── ProgramCatalog.php       # Komponen katalog & penapisan program
└── Support/
    └── QuranAcademyData.php     # Data berpusat (program, jadual, pengajar, testimoni, FAQ)

public/images/
├── batik-border.svg             # Jalur motif Pucuk Rebung
├── batik-cream.svg              # Corak batik lembut (latar cerah)
├── batik-emerald.svg            # Corak batik Bunga Tanjung (pendaftaran)
└── batik-hero.svg               # Corak batik Parang & Awan Larat (hero)

resources/views/
├── layouts/
│   └── app.blade.php            # Layout utama Bootstrap 5 + tema CSS
├── livewire/
│   ├── jadual-kelas.blade.php
│   ├── pendaftaran-form.blade.php
│   └── program-catalog.blade.php
└── landing.blade.php            # Halaman utama landing page

routes/
└── web.php                      # Laluan utama GET /

tests/Feature/
└── LandingPageTest.php          # Ujian PHPUnit untuk halaman & komponen Livewire
```

## Pemasangan & Cara Jalankan

1. **Pasang kebergantungan PHP**
   ```bash
   composer install
   ```

2. **Sediakan fail persekitaran `.env`**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Pastikan tetapan berikut disemak dalam `.env` jika tidak menggunakan pangkalan data:
   ```env
   APP_NAME="Pusat Pengajian Al-Quran Al-Hidayah"
   SESSION_DRIVER=file
   CACHE_STORE=file
   QUEUE_CONNECTION=sync
   ```

3. **Jalankan pelayan pembangunan**
   ```bash
   php artisan serve
   ```
   Buka `http://127.0.0.1:8000` di pelayar web anda.

## Pengubahsuaian Kandungan

Untuk mengemas kini senarai program, yuran, jadual kelas, barisan tenaga pengajar, testimoni, atau soalan lazim, sunting terus fail:
- `app/Support/QuranAcademyData.php`

Untuk menukar alamat, nombor telefon/WhatsApp, atau maklumat profil pusat pengajian, sunting:
- `resources/views/landing.blade.php`

## Menjalankan Ujian & Pemformatan Kod

Jalankan semua ujian PHPUnit:
```bash
php artisan test
```

Format kod PHP menggunakan Laravel Pint:
```bash
vendor/bin/pint
```
