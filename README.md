# TraceForge
Build Data Pipelines. Trace Every Process.

**Status: Fondasi dan scaffolding aplikasi selesai; implementasi fitur MVP belum dimulai.**

TraceForge adalah aplikasi web ringan untuk membantu pengguna membangun, menjalankan, dan menelusuri proses pengolahan dataset berbasis file (CSV/JSON).

---

## 1. Tentang TraceForge
TraceForge menyediakan alur kerja terstruktur untuk pengolahan dataset:
1. **Workspace & Project** — Kelompokkan pekerjaan dalam workspace, kelola anggota, dan buat project.
2. **Dataset** — Unggah, pratinjau, dan kelola versi dataset.
3. **Pipeline** — Konfigurasi alur pengolahan data.
4. **Execution & Observability** — Jalankan alur dan telusuri riwayat.

## 2. Ruang Lingkup MVP
MVP berfokus pada pembangunan fondasi backend-frontend dan alur data dasar:
- Upload dataset CSV/JSON.
- Transformasi data (Validate, Select, Filter, dll).
- Konfigurasi pipeline.
- Eksekusi alur sederhana.

## 3. Technology Stack Aktual
- **Backend**: PHP 8.3, Laravel 13.17 (Modular Monolith)
- **Frontend**: Blade, Vanilla JS (ES Modules), Tailwind CSS 4.0.0, Vite 8.0.0
- **Database**: MariaDB/MySQL (Dev), SQLite (Testing)
- **Auth**: Laravel Sanctum (Foundation)
- **Code Style**: Laravel Pint

## 4. Struktur Repository Aktual
```
TraceForge/
├── app/Modules/        # Domain Modules (Dataset, Pipeline, Workspace)
├── app/Http/           # Controllers
├── database/migrations/
├── resources/views/    # Blade layouts & views
├── resources/css/      # Tailwind 4
├── resources/js/       # Entry point & modules
├── routes/             # web.php & api.php
└── tests/              # Feature & Unit Tests
```

## 5. Git Workflow & Tim
- **Backend (Gani/Ubuntu)**: Modul, Model, Controller, Migration, Test.
- **Frontend (Arkan/Windows)**: View Blade, CSS, JS.
- **Branching**: `fitur/nama-fitur` dari `main`. Pull Request untuk review.

## 6. Instalasi
1. `composer install`
2. `cp .env.example .env` & `php artisan key:generate`
3. Edit `.env` dengan database lokal
4. `php artisan migrate`
5. `npm install`
6. `npm run build`
7. `php artisan serve`

Detail lebih lanjut tersedia di [Developer Handbook](docs/DEVELOPMENT.md).

---
*Lisensi: MIT (Perlu konfirmasi sebelum publikasi).*
