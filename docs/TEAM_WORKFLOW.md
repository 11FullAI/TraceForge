# Team Workflow: TraceForge Collaboration

Panduan kolaborasi untuk Backend (Gani) & Frontend (Arkan) dalam lingkungan fork-based.

## 1. Prinsip Utama
- **Source of Truth**: `11FullAI/TraceForge:develop` adalah integrasi akhir.
- **Fork-based**: Setiap anggota bekerja di fork pribadi (`origin`), melakukan PR ke organisasi (`upstream`).
- **Paralelisme**: Backend (Gani) dan Frontend (Arkan) bekerja secara independen menggunakan API contract yang disepakati.

## 2. Pembagian Peran
| Peran | Fokus | Lingkungan |
|-------|-------|----------|
| **Gani (Backend)** | Arsitektur, API, DB, Services, Platform | Ubuntu/Bash |
| **Arkan (Frontend)** | UI/UX, Blade, JS, Vite, API Integration | Windows/PowerShell |

## 3. Workflow Git (Ringkasan)
- **Sinkronisasi**: `git fetch upstream` → `merge --ff-only upstream/develop` → `push origin develop`.
- **Feature Branch**: Dari branch area (`backend`/`frontend`), bukan `develop`.
- **Commit**: Ikuti *Commit Convention* (`feat`, `fix`, `refactor`, dll).
- **PR**: Target `11FullAI/TraceForge:develop`. Template PR harus diisi lengkap (Deskripsi, Perubahan, Testing).

## 4. Koordinasi File Bersama (Routes, Migrations, Config)
- **Claim**: Umumkan di Discord/Slack sebelum edit file shared.
- **PR Shared**: Jika perubahan besar, buat PR khusus file shared agar ter-merge lebih dulu.
- **Migration**: **Dilarang edit** migration yang sudah di-commit. Buat file baru.

## 5. Integrasi Backend-Frontend
- **API Contract**: Disepakati sebelum koding.
- **Mocking**: Frontend menggunakan data mock (API call di-stub) jika Backend belum siap.
- **Error Handling**: Standard JSON response `{ message, data, errors? }`.

## 6. Resolusi Konflik
- Gunakan prosedur *Merge* (bukan Rebase).
- Selesaikan konflik manual, pastikan kode kedua pihak terakomodasi.
- Verifikasi dengan `git status` dan testing sebelum commit.
