<div align="center">
  <img src="public/Logo_full.png" alt="Logo ArahKuliah" width="240" />
  <h1>ArahKuliah</h1>
  <p>Aplikasi web penasihat akademik berbasis AI untuk membantu mahasiswa menyusun strategi belajar, manajemen waktu, dan persiapan ujian secara terstruktur.</p>

  <p>
    <img src="https://img.shields.io/badge/PHP-%5E8.3-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.3+" />
    <img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 13" />
    <img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS" />
    <img src="https://img.shields.io/badge/MySQL-Database-4479A1?style=flat-square&logo=mysql&logoColor=white" alt="MySQL" />
    <img src="https://img.shields.io/badge/Groq-REST_API-F55036?style=flat-square" alt="Groq REST API" />
  </p>
</div>

---

## Tentang ArahKuliah

**ArahKuliah** adalah sistem penasihat akademik berbasis web yang menghubungkan mahasiswa dengan layanan AI melalui Groq REST API di sisi server. Aplikasi ini memisahkan hak akses antara mahasiswa (`user`) dan administrator (`admin`) menggunakan middleware `CheckRole`, sehingga data akun maupun riwayat konsultasi tersimpan aman di database relasional MySQL (`db_arahkuliah`).

## Fitur Utama

Mahasiswa dapat melakukan registrasi, login, membuat sesi konsultasi baru, memilih *Quick Prompt* dari template yang tersedia, mengirim pertanyaan akademik ke AI, mencari serta memfilter riwayat sesi berdasarkan judul atau kategori, hingga menghapus sesi miliknya. Di sisi lain, administrator memiliki dashboard ringkasan statistik dan fitur CRUD penuh untuk mengelola akun mahasiswa (`role = 'user'`) dengan proteksi agar tidak dapat mengubah atau menghapus akun admin sendiri.

## Tech Stack

| Lapisan | Teknologi |
| :--- | :--- |
| **Backend** | PHP `^8.3`, Laravel Framework `^13.17`, Laravel Breeze |
| **Frontend** | Blade Template, Tailwind CSS `^3.1`, Alpine.js, Vite `^8.0` |
| **Database** | MySQL (`db_arahkuliah`) dengan 5 tabel relasional |
| **Layanan AI** | Groq REST API (`/openai/v1/chat/completions`) |
| **Pengujian** | PHPUnit `^12.5` (`php artisan test`) |

## Instalasi & Cara Menjalankan

1. **Clone repository & masuk ke direktori proyek**
   ```bash
   git clone <url-repository>
   cd arahkuliah
   ```

2. **Install dependensi PHP & JavaScript**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan konfigurasi database MySQL (`DB_DATABASE=db_arahkuliah`, `DB_USERNAME`, `DB_PASSWORD`) dan isi `GROQ_API_KEY` pada file `.env`.

4. **Migrasi & seed database**
   ```bash
   php artisan migrate --seed
   ```
   Seeder akan membuat akun uji default:
   - **Admin:** `admin@arahkuliah.test` / `password`
   - **Mahasiswa:** `mahasiswa@arahkuliah.test` / `password`

5. **Jalankan aplikasi**
   ```bash
   npm run dev
   ```
   Pada terminal terpisah, jalankan server Laravel:
   ```bash
   php artisan serve
   ```
   Untuk build aset produksi, gunakan `npm run build`.

6. **Menjalankan pengujian (opsional)**
   ```bash
   php artisan test
   ```

## Struktur Folder Utama

```text
arahkuliah/
├── app/
│   ├── Http/
│   │   ├── Controllers/      # AdminController, ChatController, Auth/*
│   │   └── Middleware/       # CheckRole (otorisasi admin & user)
│   └── Models/               # User, Category, PromptTemplate, ChatSession, ChatMessage
├── config/                   # Konfigurasi aplikasi & services.groq
├── database/
│   ├── migrations/           # Skema users, categories, prompt_templates, chat_sessions, chat_messages
│   └── seeders/              # DatabaseSeeder (akun awal, kategori, quick prompts)
├── public/                   # Aset publik & logo (Logo_full.png, Logo_icon.png, Logo_kata.png)
├── resources/views/          # Tampilan Blade (chat/index.blade.php, admin/students/index.blade.php)
├── routes/                   # Definisi rute web.php & auth.php
└── tests/Feature/            # Pengujian otomatis PHPUnit
```

## Kontribusi & Lisensi

Kontribusi dapat dilakukan dengan membuat *branch* baru dari `main` dan mengajukan *Pull Request* setelah memastikan seluruh pengujian (`php artisan test`) berjalan tanpa error. Proyek ini menggunakan lisensi **MIT** sebagaimana tercantum pada `composer.json`.
