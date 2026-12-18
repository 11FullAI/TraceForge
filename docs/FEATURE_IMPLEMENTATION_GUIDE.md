# Feature Implementation Guide

Panduan langkah demi langkah implementasi fitur di TraceForge.

## 1. Analisis
- Baca Requirement.
- Analisis dependensi (Apakah butuh fitur lain?).
- Tentukan scope Backend (Gani) & Frontend (Arkan).

## 2. Perancangan
- **Database/Relasi**: Jika butuh tabel/kolom baru, siapkan Migration.
- **API Contract**: Definisi endpoint, request body, dan response JSON.
- **Policy**: Tentukan otorisasi (Siapa boleh akses?).

## 3. Implementasi Backend
1. **Migration** (jika perlu).
2. **Model** (Update/Create).
3. **Form Request** (Validasi).
4. **Policy** (Otorisasi).
5. **Action** (Business logic).
6. **Controller** (API Response).
7. **Route** (Register ke `api.php`).
8. **Test** (Feature Test: happy path, validation, authorization).

## 4. Implementasi Frontend
1. **View/Blade** (Layout, HTML).
2. **CSS** (Tailwind v4).
3. **JS Module** (API calling, DOM manipulation, UI updates).
4. **Integration**: Hubungkan dengan API.

## 5. Verifikasi
- `php artisan test`
- `php vendor/bin/pint --test`
- `npm run build`
- Browser check (No console errors).

## 6. Selesai
- Update dokumentasi (jika arsitektur berubah).
- Git Workflow (Commit, Push, PR).
