# 📋 Pembagian Tugas Push GitHub — Tuntunan Sholat AIK

> Proyek Laravel: **Tuntunan Sholat Muhammadiyah — Media Pembelajaran Digital AIK**
> Masing-masing anggota bertanggung jawab atas **1 bagian / 1 push commit**.
> Selesaikan bagianmu, lalu `git add` → `git commit` → `git push`.

---

## 🚀 Cara Setup Awal (Wajib Dilakukan Semua Anggota)

```bash
# 1. Clone repository
git clone <URL_REPO_GITHUB>
cd tugas_web_aik

# 2. Install dependensi PHP
composer install

# 3. Install dependensi JavaScript
npm install

# 4. Salin file konfigurasi environment
cp .env.example .env

# 5. Generate app key
php artisan key:generate

# 6. Buat file database SQLite (hanya sekali)
type nul > database/database.sqlite   # Windows CMD
# atau: touch database/database.sqlite   # Mac/Linux/Git Bash

# 7. Jalankan migrasi dan seeder database (isi data awal)
php artisan migrate:fresh --seed

# 8. Build aset CSS & JS
npm run build

# 9. Jalankan server lokal
php artisan serve
```

> **Buka di browser:** http://localhost:8000

---

## 👥 Pembagian Tugas Per Anggota

---

### 👤 ANGGOTA 1 — Backend & Database (Fondasi Data)

**Tanggung jawab:** Semua logika server, model, controller, routing, dan database.

**File yang diurus:**

| Lokasi | File | Keterangan |
|--------|------|------------|
| `app/Http/Controllers/` | `HomeController.php` | Controller utama (beranda + panduan + video stream) |
| `app/Models/` | `PrayerStep.php` | Model langkah sholat |
| `app/Models/` | `QuranVerse.php` | Model ayat Al-Qur'an |
| `app/Models/` | `Hadith.php` | Model hadits keutamaan |
| `app/Models/` | `PrayerTime.php` | Model waktu & rakaat sholat |
| `app/Models/` | `SyaratSah.php` | Model syarat sah sholat |
| `routes/` | `web.php` | Routing URL aplikasi |
| `database/migrations/` | `2026_07_09_000001_create_prayer_steps_table.php` | Migrasi tabel langkah sholat |
| `database/migrations/` | `2026_07_09_000002_create_quran_verses_table.php` | Migrasi tabel ayat Qur'an |
| `database/migrations/` | `2026_07_09_000003_create_hadiths_table.php` | Migrasi tabel hadits |
| `database/migrations/` | `2026_07_09_000004_create_prayer_times_table.php` | Migrasi tabel waktu sholat |
| `database/migrations/` | `2026_07_09_000005_create_syarat_sahs_table.php` | Migrasi tabel syarat sah |
| `database/seeders/` | `PrayerSeeder.php` | Data awal seluruh tabel |
| `database/seeders/` | `DatabaseSeeder.php` | Entry point seeder |
| `composer.json` | — | Dependensi PHP & konfigurasi autoload |

**Commit message yang disarankan:**
```
feat: setup backend, database migrations, models, controller, and routes
```

---

### 👤 ANGGOTA 2 — Halaman Beranda & Layout Global

**Tanggung jawab:** Tampilan halaman utama (beranda), layout global navbar/footer, dan file CSS/JS utama.

**File yang diurus:**

| Lokasi | File | Keterangan |
|--------|------|------------|
| `resources/views/layouts/` | `app.blade.php` | Layout global: navbar, footer, script tema, floating nav |
| `resources/views/pages/` | `home.blade.php` | Halaman beranda: hero, pilihan mode, Qur'an slider, waktu sholat, hadits, CTA |
| `resources/css/` | `app.css` | Sistem desain CSS: variabel warna, tema gelap/terang, animasi, tipografi |
| `resources/js/` | `app.js` | Entry point JavaScript global |
| `vite.config.js` | — | Konfigurasi bundler Vite |
| `package.json` | — | Dependensi JavaScript (Tailwind, Vite) |

**Fitur yang ada di bagian ini:**
- Navbar melayang dengan toggle tema gelap/terang 🌙/☀️
- Pilihan mode belajar (Dewasa vs Anak-Anak) — ubah tampilan langsung di halaman
- Slider ayat Al-Qur'an otomatis berputar
- Grid syarat sah sholat dari database
- Grid waktu & rakaat sholat fardhu dari database
- Kartu hadits keutamaan sholat dari database
- Bagian CTA "Mulai Panduan Sholat" menuju halaman panduan
- Tombol kembali ke atas ⬆️ (floating bottom-right)
- Animasi 3D tilt pada kartu mode belajar

**Commit message yang disarankan:**
```
feat: add home page, global layout navbar/footer, CSS design system, mode switching
```

---

### 👤 ANGGOTA 3 — Halaman Panduan Mode Dewasa

**Tanggung jawab:** Seluruh tampilan dan logika interaktif halaman tata cara sholat untuk orang dewasa.

**File yang diurus:**

| Lokasi | File | Keterangan |
|--------|------|------------|
| `resources/views/pages/guide/` | `dewasa.blade.php` | Halaman panduan sholat mode dewasa (elegan) |

**Fitur yang ada di bagian ini:**
- Tab 12 langkah sholat (Niat → Salam) bergaya indigo elegan
- Video peraga gerakan sholat dengan seek otomatis ke menit yang sesuai per langkah
- Sinkronisasi dua arah: video berputar → langkah aktif di UI ikut berganti otomatis
- Teks bacaan Arab, transliterasi Latin, terjemahan, deskripsi syariat (HPT Muhammadiyah)
- Pemain audio bacaan Arab & Bahasa Indonesia (dengan TTS fallback browser)
- Foto gerakan sholat dengan transisi halus
- Keterangan posisi fisik tubuh per gerakan
- Floating menu 📋 di pojok kanan bawah untuk lompat ke langkah tertentu
- Desain elegan profesional: palet indigo/emerald, efek glassmorphism 3D

**Commit message yang disarankan:**
```
feat: add adult mode prayer guide with video sync, audio player, and floating step menu
```

---

### 👤 ANGGOTA 4 — Halaman Panduan Mode Anak-Anak & Aset Media

**Tanggung jawab:** Seluruh tampilan dan logika interaktif halaman panduan sholat untuk anak-anak, serta seluruh aset media (gambar & audio).

**File yang diurus:**

| Lokasi | File | Keterangan |
|--------|------|------------|
| `resources/views/pages/guide/` | `kids.blade.php` | Halaman panduan sholat mode anak (ceria) |
| `public/images/` | *(semua file .jpg gambar gerakan)* | Foto gerakan sholat: niat.jpg, takbiratul-ihram.jpg, dst |
| `public/audio/` | *(semua file .mp3 audio bacaan)* | Audio Arab dan terjemahan tiap langkah |
| `public/` | `tata cara sholat sesuai panduan muhammadiyah.mp4` | File video peraga gerakan sholat |

**Fitur yang ada di bagian ini:**
- Tab 12 langkah bouncy anak-anak (🌟1 s/d 🌟12) beranimasi oranye membal
- Video peraga dengan seek otomatis ke menit gerakan yang sesuai
- Sinkronisasi dua arah: video → langkah aktif berganti otomatis gaya ceria
- Teks bacaan Arab ukuran besar + transliterasi + terjemahan dalam bahasa sederhana anak
- Penggantian istilah teknis syariat ke kata-kata ramah dan mudah dimengerti anak
- Pemain audio bergaya mainan radio 📻 dengan TTS fallback
- Foto gerakan sholat dengan animasi fade-in bouncy dan bingkai kartun tebal oranye
- Floating menu 🎈 (balon berdenyut) untuk lompat ke langkah tertentu
- Desain ceria: palet oranye/kuning hangat, border tebal, pola doodle

**Commit message yang disarankan:**
```
feat: add kids mode prayer guide with cartoon UI, bouncy animations, and all media assets
```

---

## 🔄 Alur Kerja Git (Untuk Semua Anggota)

```bash
# -- SEBELUM MULAI BEKERJA --
git pull origin main          # Selalu pull dulu untuk dapat update terbaru

# -- SETELAH SELESAI MENGERJAKAN BAGIANMU --
git add .                     # Tambahkan semua perubahan ke staging
git commit -m "feat: ..."     # Buat commit dengan pesan yang disarankan di atas
git push origin main          # Push ke GitHub

# -- JIKA ADA KONFLIK SAAT PUSH --
git pull origin main --rebase # Rebase agar commit tetap rapi
# Selesaikan konflik yang muncul, lalu:
git add .
git rebase --continue
git push origin main
```

---

## ⚠️ Catatan Penting

> **JANGAN sentuh file bagian anggota lain** kecuali ada koordinasi terlebih dahulu.
> Konflik merge akan mempersulit seluruh kelompok.

> File `.env` dan `database/database.sqlite` **TIDAK di-push** ke GitHub
> (sudah ada di `.gitignore`). Setiap anggota perlu setup `.env` sendiri.

> Setelah pull dari anggota lain yang mengubah database/migration, jalankan:
> ```bash
> php artisan migrate:fresh --seed
> ```
> untuk memperbarui database lokal kamu.

---

## 📁 Ringkasan Pohon File Proyek

```
tugas_web_aik/
│
├── 📂 app/                               [ANGGOTA 1]
│   ├── Http/Controllers/
│   │   └── HomeController.php
│   └── Models/
│       ├── PrayerStep.php
│       ├── QuranVerse.php
│       ├── Hadith.php
│       ├── PrayerTime.php
│       └── SyaratSah.php
│
├── 📂 routes/                            [ANGGOTA 1]
│   └── web.php
│
├── 📂 database/                          [ANGGOTA 1]
│   ├── migrations/
│   │   ├── 2026_07_09_000001_...prayer_steps_table.php
│   │   ├── 2026_07_09_000002_...quran_verses_table.php
│   │   ├── 2026_07_09_000003_...hadiths_table.php
│   │   ├── 2026_07_09_000004_...prayer_times_table.php
│   │   └── 2026_07_09_000005_...syarat_sahs_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       └── PrayerSeeder.php
│
├── 📂 resources/
│   ├── css/app.css                       [ANGGOTA 2]
│   ├── js/app.js                         [ANGGOTA 2]
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php             [ANGGOTA 2]
│       └── pages/
│           ├── home.blade.php            [ANGGOTA 2]
│           └── guide/
│               ├── dewasa.blade.php      [ANGGOTA 3]
│               └── kids.blade.php        [ANGGOTA 4]
│
├── 📂 public/                            [ANGGOTA 4]
│   ├── images/   ← foto gerakan sholat
│   ├── audio/    ← audio bacaan doa
│   └── *.mp4     ← video peraga sholat
│
├── vite.config.js                        [ANGGOTA 2]
├── package.json                          [ANGGOTA 2]
├── composer.json                         [ANGGOTA 1]
└── bagitugas.md                          ← file ini (info bersama)
```
