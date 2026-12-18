# TraceForge Developer Handbook

> Panduan teknis lengkap untuk pengembangan backend & frontend TraceForge.
> Versi: 2.0 — Desember 2026

---

## 1. Project Overview & Roadmap

### 1.1 Tujuan Produk
TraceForge adalah aplikasi web ringan untuk membangun, menjalankan, dan menelusuri proses pengolahan dataset berbasis file (CSV/JSON). Menghubungkan dataset, konfigurasi pipeline, eksekusi, dan hasil dalam satu alur terstruktur.

### 1.2 Batasan MVP
- Mendukung file CSV/JSON (maksimal 50MB per file).
- Transformasi dasar: Validate, Select, Filter, Deduplicate, Type Change, Rename.
- Tidak menjalankan kode eksternal (Python, SQL, Shell).
- Penyimpanan file menggunakan disk `local` (root `storage/app/private`).
- Auth menggunakan Laravel Sanctum mode SPA (Foundation only, alur belum diimplementasikan).

### 1.3 Status Implementasi

| Fitur | Status | Keterangan |
|-------|--------|------------|
| Identity / Auth | 🏗️ FOUNDATION | Sanctum dependency + User model. Login/register **BELUM** dibuat. |
| Workspace & Member | ✅ FOUNDATION | Model & Migration **ACTUAL**. UI/Controller/Authorization **TO BE CREATED**. |
| Project Management | ✅ FOUNDATION | Model & Migration **ACTUAL**. UI/Controller **TO BE CREATED**. |
| Dataset & Versioning | ✅ FOUNDATION | Model & Migration **ACTUAL**. Upload/Preview **TO BE CREATED**. |
| Pipeline CRUD API | 🏗️ FOUNDATION | Model & API **ACTUAL** (tanpa auth/authorization). UI Index **ACTUAL**. |
| Pipeline Builder | 📋 PLANNED | Belum ada domain/logika. |
| Pipeline Execution | 📋 PLANNED | Belum ada domain/logika. |
| Observability | 📋 PLANNED | Belum ada domain audit/log. |

### 1.4 Roadmap
- **P0 (Sekarang)**: Fondasi & Scaffolding — **SELESAI**
- **P1**: Dataset Upload, Preview, Pipeline Builder, Execution
- **P2**: Versioning, Scheduling, Advanced RBAC, Webhooks

---

## 2. Technology Stack & Arsitektur

### 2.1 Technology Stack

| Layer | Teknologi | Versi Aktual |
|-------|-----------|--------------|
| **Backend** | PHP | ^8.3 |
| **Framework** | Laravel | ^13.17 |
| **Frontend** | Blade + Vanilla JS (ESM) | - |
| **CSS** | Tailwind CSS | ^4.0.0 |
| **Bundler** | Vite | ^8.0.0 |
| **Auth** | Laravel Sanctum | ^4.0 |
| **Database** | MariaDB/MySQL (Dev), SQLite (Test) | 10.6+ |
| **Testing** | PHPUnit | ^12.5.12 |
| **Code Style** | Laravel Pint | ^1.27 |

### 2.2 Arsitektur: Modular Monolith

```
app/
├── Models/User.php                           # Identity (Shared)
├── Modules/
│   ├── Workspace/Models/                     # Workspace, WorkspaceMember, Project
│   ├── Dataset/Models/                       # Dataset, DatasetVersion
│   └── Pipeline/Models/                      # Pipeline
├── Http/Controllers/                         # Controllers (PipelineController)
└── Providers/AppServiceProvider.php          # Policy registration (TO BE CREATED)
```

**Prinsip:**
- Setiap domain terpisah di `app/Modules/<Domain>/Models/`.
- Shared model `User` di `app/Models/`.
- Business logic kompleks → `app/Modules/<Domain>/Actions/` (TO BE CREATED).
- Validasi → `app/Http/Requests/` (TO BE CREATED).
- Authorization → `app/Policies/` (TO BE CREATED).

---

## 3. Struktur Folder & Fungsi File

### 3.1 Struktur Aktual (ACTUAL)

```
TraceForge/
├── app/
│   ├── Http/Controllers/Controller.php
│   ├── Http/Controllers/PipelineController.php
│   ├── Models/User.php
│   ├── Modules/Dataset/Models/Dataset.php
│   ├── Modules/Dataset/Models/DatasetVersion.php
│   ├── Modules/Pipeline/Models/Pipeline.php
│   ├── Modules/Workspace/Models/Workspace.php
│   ├── Modules/Workspace/Models/WorkspaceMember.php
│   ├── Modules/Workspace/Models/Project.php
│   └── Providers/AppServiceProvider.php
├── bootstrap/app.php
├── config/
│   ├── app.php, auth.php, filesystems.php, sanctum.php, ...
├── database/
│   ├── migrations/ (10 files: users, workspaces, projects, datasets, dataset_versions, pipelines, ...)
│   ├── factories/
│   └── seeders/
├── public/
├── resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
│       ├── layouts/app.blade.php
│       ├── pipelines/index.blade.php
│       └── welcome.blade.php
├── routes/
│   ├── web.php
│   ├── api.php
│   └── console.php
├── storage/
├── tests/
│   ├── Feature/ExampleTest.php
│   ├── Unit/ExampleTest.php
│   └── TestCase.php
├── .env.example
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
├── vite.config.js
└── README.md
```

### 3.2 Struktur Rekomendasi (TO BE CREATED)

Saat mengembangkan fitur, buat folder/file berikut:

```
app/
├── Http/
│   ├── Requests/                     # Form Request validation
│   │   ├── StoreDatasetRequest.php
│   │   ├── UpdateDatasetRequest.php
│   │   └── StorePipelineRequest.php
│   ├── Resources/                    # API Response transformation
│   │   ├── DatasetResource.php
│   │   └── PipelineResource.php
│   └── Middleware/                   # Custom middleware (jika perlu)
├── Policies/                         # Authorization Policies
│   ├── WorkspacePolicy.php
│   ├── ProjectPolicy.php
│   └── DatasetPolicy.php
├── Modules/
│   ├── Dataset/
│   │   ├── Actions/
│   │   │   ├── UploadDatasetAction.php
│   │   │   ├── DeleteDatasetAction.php
│   │   │   └── PreviewDatasetAction.php
│   │   └── Models/
│   ├── Pipeline/
│   │   ├── Actions/
│   │   │   ├── BuildPipelineAction.php
│   │   │   └── ExecutePipelineAction.php
│   │   └── Models/
│   └── Workspace/
│       ├── Actions/
│       └── Models/
resources/
├── views/
│   ├── components/                   # Blade components reusable
│   │   ├── button.blade.php
│   │   ├── card.blade.php
│   │   └── modal.blade.php
│   ├── datasets/                     # Dataset pages
│   │   ├── index.blade.php
│   │   ├── create.blade.php
│   │   └── show.blade.php
│   ├── pipelines/
│   │   ├── index.blade.php (ACTUAL)
│   │   ├── create.blade.php
│   │   ├── edit.blade.php
│   │   └── builder.blade.php
│   └── workspaces/
│       ├── index.blade.php
│       └── show.blade.php
└── js/
    ├── modules/                      # JS per feature (ESM)
    │   ├── api.js                    # API wrapper
    │   ├── datasets.js
    │   ├── pipelines.js
    │   └── ui.js                     # UI utilities
    └── app.js                        # Entry point
```

---

## 4. Backend Development Tutorial

### 4.1 Alur Lengkap: Migration → Model → Form Request → Policy → Action → Controller → Route → Test

Contoh fitur: **Dataset Upload**

#### Langkah 1: Migration (ACTUAL — sudah ada)
File: `database/migrations/2026_12_17_085922_create_datasets_table.php`

```php
// SUDAH ADA - Jangan buat migration baru untuk kolom yang sama
Schema::create('datasets', function (Blueprint $table) {
    $table->id();
    $table->foreignId('project_id')->constrained('projects')->cascadeOnDelete();
    $table->foreignId('uploaded_by')->constrained('users')->restrictOnDelete();
    $table->string('name', 150);
    $table->string('original_filename', 255);
    $table->string('stored_path', 500);
    $table->enum('format', ['csv', 'json']);
    $table->unsignedBigInteger('file_size')->default(0);
    $table->enum('status', ['uploaded', 'processing', 'ready', 'failed'])->default('uploaded');
    $table->json('metadata')->nullable();
    $table->timestamps();
    $table->index(['project_id', 'created_at']);
    $table->index(['project_id', 'status']);
});
```

**Catatan:** Migration Dataset dan DatasetVersion **ACTUAL**. Jangan tambah kolom yang sudah ada.

#### Langkah 2: Model (ACTUAL — sudah ada)
File: `app/Modules/Dataset/Models/Dataset.php`

```php
<?php
namespace App\Modules\Dataset\Models;

use App\Models\User;
use App\Modules\Workspace\Models\Project;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dataset extends Model
{
    protected $fillable = [
        'project_id', 'uploaded_by', 'name', 'original_filename',
        'stored_path', 'format', 'file_size', 'status', 'metadata'
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'metadata' => 'array',
        ];
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(DatasetVersion::class);
    }

    // TUTORIAL: Relasi ini BELUM ada di Project model
    // Tambahkan di Project.php saat implementasi fitur:
    // public function datasets(): HasMany
    // {
    //     return $this->hasMany(Dataset::class);
    // }
}
```

#### Langkah 3: Form Request (TO BE CREATED)
File: `app/Http/Requests/StoreDatasetRequest.php`

```php
<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDatasetRequest extends FormRequest
{
    public function authorize(): bool
    {
        // Authorization dicek di Policy, di sini cukup true
        // atau cek $this->user()->can('create', [Dataset::class, $this->project])
        return true;
    }

    public function rules(): array
    {
        return [
            'project_id' => ['required', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:150'],
            'file' => ['required', 'file', 'max:51200', 'mimes:csv,json'],
        ];
    }

    public function messages(): array
    {
        return [
            'project_id.exists' => 'Project tidak ditemukan.',
            'file.max' => 'Ukuran file maksimal 50MB.',
            'file.mimes' => 'Format file harus CSV atau JSON.',
        ];
    }
}
```

**Kapan buat Form Request:**
- Validasi input kompleks (file, nested data, custom rules).
- Reusable di multiple controller.
- Perlu custom error messages.

#### Langkah 4: Policy (TO BE CREATED)
File: `app/Policies/DatasetPolicy.php`

```php
<?php
namespace App\Policies;

use App\Models\User;
use App\Modules\Dataset\Models\Dataset;

class DatasetPolicy
{
    public function view(User $user, Dataset $dataset): bool
    {
        return $this->checkWorkspaceAccess($user, $dataset->project->workspace_id);
    }

    public function create(User $user, int $projectId): bool
    {
        $project = \App\Modules\Workspace\Models\Project::find($projectId);
        return $project && $this->checkWorkspaceAccess($user, $project->workspace_id);
    }

    public function update(User $user, Dataset $dataset): bool
    {
        return $this->checkWorkspaceAccess($user, $dataset->project->workspace_id);
    }

    public function delete(User $user, Dataset $dataset): bool
    {
        return $this->checkWorkspaceAccess($user, $dataset->project->workspace_id);
    }

    private function checkWorkspaceAccess(User $user, int $workspaceId): bool
    {
        // Owner bisa akses semua
        $workspace = \App\Modules\Workspace\Models\Workspace::find($workspaceId);
        if ($workspace && $workspace->owner_id === $user->id) {
            return true;
        }

        // Cek membership
        return \App\Modules\Workspace\Models\WorkspaceMember::where('workspace_id', $workspaceId)
            ->where('user_id', $user->id)
            ->exists();
    }
}
```

**Registrasi Policy (TO BE CREATED):**
File: `app/Providers/AppServiceProvider.php`

```php
public function boot(): void
{
    \Illuminate\Support\Facades\Gate::policy(
        \App\Modules\Dataset\Models\Dataset::class,
        \App\Policies\DatasetPolicy::class
    );
    // Tambahkan policy lain di sini
}
```

#### Langkah 5: Action / Business Logic (TO BE CREATED)
File: `app/Modules/Dataset/Actions/UploadDatasetAction.php`

```php
<?php
namespace App\Modules\Dataset\Actions;

use App\Modules\Dataset\Models\Dataset;
use App\Modules\Dataset\Models\DatasetVersion;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UploadDatasetAction
{
    public function execute(int $projectId, int $userId, UploadedFile $file, string $name): Dataset
    {
        $originalName = $file->getClientOriginalName();
        $format = $file->getClientOriginalExtension(); // csv atau json
        $storedPath = "datasets/{$projectId}/" . Str::uuid() . ".{$format}";

        // SIMPAN FILE KE STORAGE (disk 'local' -> storage/app/private)
        $saved = Storage::disk('local')->put($storedPath, file_get_contents($file));
        if (!$saved) {
            throw new \RuntimeException('Gagal menyimpan file ke storage.');
        }

        $fileSize = $file->getSize();

        // DATABASE TRANSACTION
        return DB::transaction(function () use ($projectId, $userId, $name, $originalName, $storedPath, $format, $fileSize) {
            // Buat Dataset record
            $dataset = Dataset::create([
                'project_id' => $projectId,
                'uploaded_by' => $userId,
                'name' => $name,
                'original_filename' => $originalName,
                'stored_path' => $storedPath,
                'format' => $format,
                'file_size' => $fileSize,
                'status' => 'uploaded',
                'metadata' => null,
            ]);

            // Buat DatasetVersion pertama (version_number = 1)
            DatasetVersion::create([
                'dataset_id' => $dataset->id,
                'version_number' => 1,
                'stored_path' => $storedPath,
                'file_size' => $fileSize,
                'schema_snapshot' => null, // TODO: isi setelah preview/schema detection
                'metadata' => null,
                'created_by' => $userId,
                'change_summary' => 'Versi awal upload',
            ]);

            return $dataset;
        });
    }
}
```

> **⚠️ PENTING — Penanganan Kegagalan Filesystem:**
> Database transaction **TIDAK** otomatis rollback file yang sudah tersimpan di `Storage::disk('local')`.
> Jika DB gagal setelah file tersimpan, file fisik akan tersisa (orphan).
> **Strategi kompensasi:** Hapus file di `catch` block atau gunakan `DB::transaction` dengan manual cleanup:
> ```php
> try {
>     return DB::transaction(function () use (...){
>         // ... logic
>     });
> } catch (\Throwable $e) {
>     if (isset($storedPath)) {
>         Storage::disk('local')->delete($storedPath); // Cleanup manual
>     }
>     throw $e;
> }
> ```

#### Langkah 6: Controller (TO BE CREATED)
File: `app/Http/Controllers/DatasetController.php`

```php
<?php
namespace App\Http\Controllers;

use App\Http\Requests\StoreDatasetRequest;
use App\Modules\Dataset\Actions\UploadDatasetAction;
use App\Modules\Dataset\Models\Dataset;
use App\Modules\Workspace\Models\Project;
use Illuminate\Http\JsonResponse;

class DatasetController extends Controller
{
    public function index(Project $project): JsonResponse
    {
        $this->authorize('view', $project); // ProjectPolicy::view
        $datasets = $project->datasets()->latest()->paginate(15);
        return response()->json($datasets);
    }

    public function store(StoreDatasetRequest $request, Project $project): JsonResponse
    {
        $this->authorize('create', [Dataset::class, $project->id]);

        $action = new UploadDatasetAction();
        $dataset = $action->execute(
            $project->id,
            $request->user()->id,
            $request->file('file'),
            $request->string('name')
        );

        return response()->json([
            'message' => 'Dataset uploaded successfully',
            'data' => $dataset->load('versions'),
        ], 201);
    }

    public function show(Project $project, Dataset $dataset): JsonResponse
    {
        $this->authorize('view', $dataset);
        return response()->json($dataset->load('versions'));
    }

    public function destroy(Project $project, Dataset $dataset): JsonResponse
    {
        $this->authorize('delete', $dataset);

        // Hapus file fisik semua versi
        foreach ($dataset->versions as $version) {
            Storage::disk('local')->delete($version->stored_path);
        }
        Storage::disk('local')->delete($dataset->stored_path);

        $dataset->delete(); // Hard delete (tidak pakai SoftDeletes)

        return response()->json(['message' => 'Dataset deleted']);
    }
}
```

#### Langkah 7: Routes (TO BE CREATED)
File: `routes/api.php` — Tambahkan nested resource:

```php
use App\Http\Controllers\DatasetController;
use App\Http\Controllers\PipelineController;
use Illuminate\Support\Facades\Route;

Route::apiResource('pipelines', PipelineController::class);

// Nested routes untuk Dataset (butuh ProjectPolicy untuk akses)
Route::prefix('projects/{project}')->group(function () {
    Route::apiResource('datasets', DatasetController::class)
        ->only(['index', 'store', 'show', 'destroy']);
});
```

#### Langkah 8: Feature Test (TO BE CREATED)
File: `tests/Feature/DatasetUploadTest.php`

```php
<?php
namespace Tests\Feature;

use App\Models\User;
use App\Modules\Workspace\Models\Workspace;
use App\Modules\Workspace\Models\Project;
use App\Modules\Dataset\Models\Dataset;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DatasetUploadTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_user_can_upload_dataset_to_project(): void
    {
        Storage::fake('local');

        $user = User::factory()->create();
        $workspace = Workspace::factory()->create(['owner_id' => $user->id]);
        $project = Project::factory()->create(['workspace_id' => $workspace->id, 'created_by' => $user->id]);

        $file = UploadedFile::fake()->create('test.csv', 100, 'text/csv');

        $response = $this->actingAs($user)
            ->postJson("/api/projects/{$project->id}/datasets", [
                'name' => 'Test Dataset',
                'file' => $file,
            ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['message', 'data' => ['id', 'name', 'versions']]);

        $this->assertDatabaseHas('datasets', [
            'project_id' => $project->id,
            'name' => 'Test Dataset',
            'status' => 'uploaded',
        ]);
    }

    public function test_unauthorized_user_cannot_upload(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $workspace = Workspace::factory()->create(['owner_id' => $owner->id]);
        $project = Project::factory()->create(['workspace_id' => $workspace->id]);

        $file = UploadedFile::fake()->create('test.csv', 100, 'text/csv');

        $response = $this->actingAs($other)
            ->postJson("/api/projects/{$project->id}/datasets", [
                'name' => 'Test',
                'file' => $file,
            ]);

        $response->assertStatus(403);
    }
}
```

---

## 5. Frontend Development Tutorial

### 5.1 Blade Layout & Halaman

**Layout Utama (ACTUAL):** `resources/views/layouts/app.blade.php`

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TraceForge')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @vite('resources/js/app.js')
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
    <div class="app-shell">
        <aside class="sidebar">
            <div class="brand"><div class="brand-icon">T</div><span>TraceForge</span></div>
            <nav>
                <a href="/" class="nav-item">Dashboard</a>
                <a href="/pipelines" class="nav-item">Pipelines</a>
                <a href="/datasets" class="nav-item">Datasets</a
                <a href="/workspaces" class="nav-item">Workspaces</a>
            </nav>
        </aside>
        <main class="main-content">
            <header class="topbar">
                <span>@yield('page-name', 'Dashboard')</span>
                <div class="user-avatar">{{ auth()->user()?->name[0] ?? 'G' }}</div>
            </header>
            <section class="content">@yield('content')</section>
        </main>
    </div>
    @yield('scripts')
</body>
</html>
```

**Halaman Baru (TO BE CREATED):** `resources/views/datasets/index.blade.php`

```blade
@extends('layouts.app')

@section('title', 'Datasets | TraceForge')
@section('page-name', 'Datasets')

@section('content')
<div class="page-heading">
    <div>
        <h1>Datasets</h1>
        <p>Kelola dataset project Anda.</p>
    </div>
    <button class="btn-primary" onclick="openUploadModal()">+ Upload Dataset</button>
</div>

<div class="table-card">
    <table>
        <thead>
            <tr><th>NAMA</th><th>FORMAT</th><th>UKURAN</th><th>STATUS</th><th>VERSI</th><th>AKSI</th></tr>
        </thead>
        <tbody id="datasets-table-body">
            <tr><td colspan="6" class="empty-state">Memuat...</td></tr>
        </tbody>
    </table>
    <div id="pagination" class="pagination"></div>
</div>
@endsection

@section('scripts')
<script type="module" src="{{ asset('js/modules/datasets.js') }}"></script>
@endsection
```

### 5.2 Tailwind CSS v4 (ACTUAL)

File: `resources/css/app.css`

```css
@import 'tailwindcss';

@source '../../vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php';
@source '../../storage/framework/views/*.php';

@theme {
    --font-sans: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
}

/* Custom utilities */
.btn-primary {
    @apply px-4 py-2 bg-cyan-600 text-white rounded hover:bg-cyan-700 transition;
}
.table-card {
    @apply bg-white rounded-lg shadow overflow-hidden;
}
.empty-state {
    @apply text-center py-8 text-gray-500;
}
```

**Cara menambah style:** Edit `resources/css/app.css` atau buat file CSS terpisah di `resources/css/` dan import di `app.css`.

### 5.3 JavaScript ES Modules (TO BE CREATED)

**Entry Point (ACTUAL - kosong):** `resources/js/app.js`

```js
// resources/js/app.js
import './modules/api.js';
import './modules/ui.js';
// Feature modules di-load per halaman via @vite di Blade
```

**API Wrapper (TO BE CREATED):** `resources/js/modules/api.js`

```js
// resources/js/modules/api.js
const API_BASE = '/api';

function getCsrfToken() {
    return document.querySelector('meta[name="csrf-token"]')?.content || '';
}

async function request(endpoint, options = {}) {
    const url = `${API_BASE}${endpoint}`;
    const config = {
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': getCsrfToken(),
            ...options.headers,
        },
        ...options,
    };

    // Jika FormData, hapus Content-Type biar browser set boundary
    if (config.body instanceof FormData) {
        delete config.headers['Content-Type'];
    }

    const response = await fetch(url, config);

    if (response.status === 401) {
        window.location.href = '/login'; // TODO: handle auth redirect
        return;
    }

    if (response.status === 403) {
        throw new Error('Akses ditolak (403)');
    }

    if (!response.ok) {
        const error = await response.json().catch(() => ({ message: 'Server error' }));
        throw new Error(error.message || `HTTP ${response.status}`);
    }

    return response.json();
}

export const api = {
    get: (endpoint) => request(endpoint, { method: 'GET' }),
    post: (endpoint, data) => request(endpoint, { method: 'POST', body: JSON.stringify(data) }),
    postForm: (endpoint, formData) => request(endpoint, { method: 'POST', body: formData }),
    put: (endpoint, data) => request(endpoint, { method: 'PUT', body: JSON.stringify(data) }),
    delete: (endpoint) => request(endpoint, { method: 'DELETE' }),
};
```

**Dataset Module (TO BE CREATED):** `resources/js/modules/datasets.js`

```js
// resources/js/modules/datasets.js
import { api } from './api.js';
import { showToast, showLoading, hideLoading, renderPagination } from './ui.js';

const projectId = new URLSearchParams(window.location.search).get('project_id')
    || document.body.dataset.projectId;

async function loadDatasets(page = 1) {
    showLoading();
    try {
        const response = await api.get(`/projects/${projectId}/datasets?page=${page}`);
        renderTable(response.data);
        renderPagination(response, loadDatasets);
    } catch (e) {
        showToast(e.message, 'error');
    } finally {
        hideLoading();
    }
}

function renderTable(datasets) {
    const tbody = document.getElementById('datasets-table-body');
    if (!datasets.length) {
        tbody.innerHTML = '<tr><td colspan="6" class="empty-state">Belum ada dataset. Upload yang pertama.</td></tr>';
        return;
    }
    tbody.innerHTML = datasets.map(d => `
        <tr>
            <td>${escapeHtml(d.name)}</td>
            <td><span class="badge">${d.format?.toUpperCase()}</span></td>
            <td>${formatBytes(d.file_size)}</td>
            <td><span class="status-${d.status}">${d.status}</span></td>
            <td>${d.versions_count || 0}</td>
            <td>
                <button class="btn-sm" onclick="viewDataset(${d.id})">Lihat</button>
                <button class="btn-sm danger" onclick="deleteDataset(${d.id})">Hapus</button>
            </td>
        </tr>
    `).join('');
}

function formatBytes(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1024 ** 2) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / 1024 ** 2).toFixed(1) + ' MB';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

window.openUploadModal = () => { /* TODO: implement modal */ };
window.viewDataset = (id) => { window.location.href = `/datasets/${id}`; };
window.deleteDataset = async (id) => { /* TODO: confirm & api.delete */ };

// Init
document.addEventListener('DOMContentLoaded', () => loadDatasets());
```

**UI Utilities (TO BE CREATED):** `resources/js/modules/ui.js`

```js
// resources/js/modules/ui.js
export function showToast(message, type = 'info') {
    const container = document.getElementById('toast-container') || createToastContainer();
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.textContent = message;
    container.appendChild(toast);
    setTimeout(() => toast.remove(), 4000);
}

export function showLoading() {
    document.body.classList.add('loading');
}

export function hideLoading() {
    document.body.classList.remove('loading');
}

export function renderPagination(response, onPageChange) {
    const container = document.getElementById('pagination');
    if (!response.links || response.links.length <= 3) {
        container.innerHTML = '';
        return;
    }
    container.innerHTML = response.links.map(link => `
        <a href="#" class="page-link ${link.active ? 'active' : ''}"
           data-page="${new URL(link.url).searchParams.get('page') || 1}"
           ${!link.url ? 'style="pointer-events:none"' : ''}>
            ${link.label}
        </a>
    `).join('');
    container.querySelectorAll('a.page-link').forEach(a => {
        a.addEventListener('click', (e) => {
            e.preventDefault();
            onPageChange(parseInt(a.dataset.page));
        });
    });
}

function createToastContainer() {
    const c = document.createElement('div');
    c.id = 'toast-container';
    c.style.cssText = 'position:fixed;bottom:1rem;right:1rem;z-index:9999;display:flex;flex-direction:column;gap:0.5rem';
    document.body.appendChild(c);
    return c;
}
```

### 5.4 Menjalankan Development Server

```bash
# Terminal 1: Backend
php artisan serve

# Terminal 2: Frontend (Vite HMR)
npm run dev

# Build production
npm run build
```

---

## 6. API Design & Communication

### 6.1 Prinsip API
- RESTful resource routes (`apiResource`).
- Nested routes untuk ownership: `/projects/{project}/datasets`.
- Response JSON konsisten: `{ message, data, meta? }`.
- HTTP Status: 200 (OK), 201 (Created), 403 (Forbidden), 404 (Not Found), 422 (Validation), 500 (Error).

### 6.2 Format Response

```json
// Success collection
{ "message": "Success", "data": [...], "meta": { "current_page": 1, "last_page": 5, "total": 50 } }

// Success single
{ "message": "Dataset created", "data": { "id": 1, "name": "...", "versions": [...] } }

// Error validation (422)
{ "message": "Validation failed", "errors": { "file": ["File harus CSV/JSON."] } }

// Error authorization (403)
{ "message": "Akses ditolak" }
```

### 6.3 Frontend Integration Pattern

```js
// Selalu handle loading, error, empty state
async function fetchData() {
    showLoading();
    try {
        const response = await api.get('/projects/1/datasets');
        if (response.data.length === 0) showEmptyState();
        else renderTable(response.data);
    } catch (e) {
        showToast(e.message, 'error');
        showErrorState();
    } finally {
        hideLoading();
    }
}
```

---

## 7. Integrasi Backend–Frontend (End-to-End: Dataset Upload)

### 7.1 Alur Lengkap

```
Browser (Blade)
    → User klik "Upload" → FormData (name, file)
    → JavaScript (datasets.js) → api.postForm('/api/projects/1/datasets', formData)
    → API Route (routes/api.php) → middleware (auth:sanctum - PLANNED)
    → Form Request (StoreDatasetRequest) → validasi file CSV/JSON, max 50MB
    → Controller (DatasetController::store) → authorize('create', Dataset)
    → Policy (DatasetPolicy::create) → cek workspace membership
    → Action (UploadDatasetAction::execute)
        → Storage::disk('local')->put() → simpan file ke storage/app/private
        → DB::transaction → Dataset::create() + DatasetVersion::create(version_number=1)
    → JSON Response (201) → { message, data: { dataset, versions } }
    → JavaScript → renderTable() update UI → showToast('Berhasil')
```

### 7.2 Kode Tutorial (TUTORIAL — BELUM DIIMPLEMENTASIKAN)

**Blade Form Upload** (`resources/views/datasets/create.blade.php`):

```blade
@extends('layouts.app')
@section('content')
<form id="upload-form" enctype="multipart/form-data">
    @csrf
    <input type="hidden" name="project_id" value="{{ $project->id }}">
    <div class="form-group">
        <label>Nama Dataset</label>
        <input type="text" name="name" required>
    </div>
    <div class="form-group">
        <label>File (CSV/JSON, max 50MB)</label>
        <input type="file" name="file" accept=".csv,.json" required>
    </div>
    <button type="submit" class="btn-primary">Upload</button>
</form>
@endsection

@section('scripts')
<script type="module">
import { api } from '/js/modules/api.js';
import { showToast, showLoading, hideLoading } from '/js/modules/ui.js';

document.getElementById('upload-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    showLoading();
    const formData = new FormData(e.target);
    try {
        const result = await api.postForm(`/api/projects/{{ $project->id }}/datasets`, formData);
        showToast('Dataset uploaded!', 'success');
        setTimeout(() => window.location.href = `/datasets/${result.data.id}`, 1000);
    } catch (err) {
        showToast(err.message, 'error');
    } finally {
        hideLoading();
    }
});
</script>
@endsection
```

---

## 8. Database, Storage & Data Lifecycle

### 8.1 Database
- **Migration**: `database/migrations/` — 10 file ACTUAL.
- **Factory/Seeder**: `database/factories/`, `database/seeders/` — untuk testing.
- **Testing**: SQLite in-memory (`phpunit.xml` konfigurasi).

### 8.2 Storage Configuration (ACTUAL)
File: `config/filesystems.php`

```php
'disks' => [
    'local' => [
        'driver' => 'local',
        'root' => storage_path('app/private'),  // ← ACTUAL PATH
        'serve' => true,
    ],
    'public' => [ ... ],
    's3' => [ ... ],
],
```

**Gunakan:** `Storage::disk('local')` — **BUKAN** `Storage::disk('private')` (disk ini tidak ada).

### 8.3 Dataset Versioning
- `Dataset` = metadata utama (satu per upload logis).
- `DatasetVersion` = setiap file fisik yang diupload.
- `version_number` integer, mulai dari 1, unique per `dataset_id`.
- `schema_snapshot` = JSON (kolom, tipe data, statistik) — diisi saat preview.
- `change_summary` = deskripsi perubahan (manual/otomatis).

### 8.4 Penghapusan Data
- **Dataset & DatasetVersion**: Hard delete (tidak pakai `SoftDeletes`).
- **File fisik**: TIDAK otomatis terhapus saat DB delete.
- **Wajib** hapus manual di Controller/Action:
  ```php
  foreach ($dataset->versions as $version) {
      Storage::disk('local')->delete($version->stored_path);
  }
  Storage::disk('local')->delete($dataset->stored_path);
  $dataset->delete();
  ```

---

## 9. Authentication & Authorization

### 9.1 Status Aktual (FOUNDATION)
- **Sanctum**: Dependency terinstall (`composer.json`).
- **User Model**: `app/Models/User.php` dengan `HasApiTokens`.
- **Config**: `config/sanctum.php` (stateful domains, guard web).
- **Auth Guard**: `config/auth.php` → default `web` (session).
- **BELUM ADA**: Login/Register Controller, Views, Routes, Middleware `auth:sanctum` di API routes.

### 9.2 Authorization (TO BE CREATED)
- **Policy**: `app/Policies/` — per model (Workspace, Project, Dataset, Pipeline).
- **Registrasi**: `AppServiceProvider::boot()` → `Gate::policy()`.
- **Pengecekan**: Controller → `$this->authorize('action', $model)`.
- **Logic**: Owner (workspace.owner_id) + Member (workspace_members) dengan role owner/admin/member.

### 9.3 IDOR Prevention
- Selalu gunakan nested route: `/projects/{project}/datasets/{dataset}`.
- Policy cek akses ke `project.workspace_id`.
- Jangan percaya `dataset_id` saja tanpa validasi project ownership.

---

## 10. Testing & Debugging

### 10.1 Perintah Testing

```bash
# Semua test
php artisan test

# Test spesifik
php artisan test --filter=DatasetUploadTest
php artisan test tests/Feature/DatasetUploadTest.php

# Dengan coverage (jika xdebug/pcov terinstall)
php artisan test --coverage
```

### 10.2 Test Structure
- **Unit Test**: `tests/Unit/` — test model, action, service terisolasi.
- **Feature Test**: `tests/Feature/` — test HTTP request, middleware, authorization, database.
- **Base**: `tests/TestCase.php` → `RefreshDatabase` + SQLite in-memory.

### 10.3 Contoh Test Coverage

| Area | Test Case |
|------|-----------|
| Migration | Schema kolom benar, foreign key, index |
| Model | Fillable, casts, relasi (belongsTo, hasMany) |
| Form Request | Validasi pass/fail, custom messages |
| Policy | Owner bisa, member bisa, non-member tidak bisa |
| Action | File tersimpan, DB record dibuat, rollback cleanup |
| Controller | Response 201/200/403/404, authorize dipanggil |
| Route | Route terdaftar, parameter binding benar |

### 10.4 Debugging Tips
- `php artisan route:list` — cek route terdaftar.
- `php artisan tinker` — eksplor model/relasi.
- `storage/logs/laravel.log` — error detail.
- `tail -f storage/logs/laravel.log` — real-time log.
- Vite error: cek `npm run build` output, pastikan `@vite` di Blade.

---

## 11. Git Workflow & Kolaborasi Tim

### 11.1 Arsitektur Repository & Fork

**Repositori Organisasi (Upstream):**
- **11FullAI/TraceForge** — Repositori resmi organisasi
- **Branch `main`** — Stable/release, protected, hanya maintainer yang bisa merge
- **Branch `develop`** — Integration branch, target PR dari fork anggota
- **Akses tim**: Read-only (base access), tidak bisa push langsung

**Fork Pribadi Setiap Anggota (Origin):**
- **Gani (Backend)**: `kiograham/TraceForge`
  - Branch `backend` — Area kerja backend (mirip `develop` tapi untuk backend)
  - Branch `develop` — Sinkronisasi periodik dari upstream/develop
  - Feature branches: `feature/backend/<nama-fitur>`
- **Arkan (Frontend)**: `<username-arkan>/TraceForge` (fork sendiri Arkan)
  - Branch `frontend` — Area kerja frontend
  - Branch `develop` — Sinkronisasi periodik dari upstream/develop
  - Feature branches: `feature/frontend/<nama-fitur>`

> **PENTING:** Arkan **HARUS** menggunakan fork **sendirinya**, bukan fork Gani. Setiap anggota memiliki fork sendiri yang terpisah.

```text
11FullAI/TraceForge (UPSTREAM)
├── main (protected, release)
└── develop (integration target)

kiograham/TraceForge (GANI - ORIGIN)
├── backend (area Gani)
├── develop (sync dari upstream/develop)
└── feature/backend/<fitur> (feature branches)

<arkan-fork>/TraceForge (ARKAN - ORIGIN)
├── frontend (area Arkan)
├── develop (sync dari upstream/develop)
└── feature/frontend/<fitur> (feature branches)
```

### 11.2 Konsep: Origin vs Upstream

| Nama Remote | Menunjuk Ke | Fungsi |
|-------------|-------------|--------|
| **origin** | Fork pribadi (mis. `kiograham/TraceForge`) | Tempat push feature branch, buka PR |
| **upstream** | Repo organisasi (`11FullAI/TraceForge`) | Sumber kebenaran, ambil update `develop` |

> **`git push` mengirim ke `origin` (fork pribadi), BUKAN ke organisasi.** PR diperlukan untuk menggabungkan ke `upstream/develop`.

### 11.3 Tutorial Fork via GitHub (Web UI)

1. Buka https://github.com/11FullAI/TraceForge
2. Klik tombol **Fork** (kanan atas)
3. Pilih **Owner** → akun GitHub sendiri (Gani: `kiograham`, Arkan: akun Arkan)
4. Repository name: `TraceForge` (biarkan default)
5. Klik **Create fork**
6. Fork siap: `https://github.com/<username>/TraceForge`

### 11.4 Clone Fork di Lokal

**Ubuntu (Gani - Bash):**

```bash
# Ganti <username> dengan username GitHub Gani (kiograham)
git clone https://github.com/kiograham/TraceForge.git
cd TraceForge

# Konfigurasi remote upstream
git remote add upstream https://github.com/11FullAI/TraceForge.git
git remote -v
# Harus muncul:
# origin  https://github.com/kiograham/TraceForge.git (fetch)
# origin  https://github.com/kiograham/TraceForge.git (push)
# upstream  https://github.com/11FullAI/TraceForge.git (fetch)
# upstream  https://github.com/11FullAI/TraceForge.git (push)
```

**Windows (Arkan - PowerShell):**

```powershell
# Ganti <username-arkan> dengan username GitHub Arkan
git clone https://github.com/<username-arkan>/TraceForge.git
cd TraceForge

# Konfigurasi remote upstream
git remote add upstream https://github.com/11FullAI/TraceForge.git
git remote -v
```

> **Catatan:** Gunakan HTTPS (bukan SSH) jika belum setup SSH key. Jika sudah pakai SSH, ganti URL jadi `git@github.com:...`

### 11.5 Sinkronisasi `develop` dari Upstream

Lakukan **sebelum memulai pekerjaan baru** dan **sebelum membuat PR**:

**Ubuntu / Windows (sama):**

```bash
# 1. Ambil update terbaru dari organisasi
git fetch upstream

# 2. Pindah ke branch develop lokal (fork)
git checkout develop

# 3. Merge upstream/develop ke develop lokal (fast-forward only)
git merge --ff-only upstream/develop

# 4. Push ke fork (origin) agar fork tetap sinkron
git push origin develop
```

> Jika `git merge --ff-only` gagal, artinya branch lokal dan upstream sudah menyimpang. Periksa `git status`, `git log --oneline -5`, dan kondisi branch sebelum menentukan langkah selanjutnya. **Jangan gunakan `git reset --hard` atau `git push --force`** untuk memaksa sinkronisasi.

Setelah `develop` sinkron, perbarui branch area masing-masing:

**Gani (Backend):**
```bash
git checkout backend
git merge develop
git push origin backend
```

**Arkan (Frontend):**
```powershell
git checkout frontend
git merge develop
git push origin frontend
```

> Branch area (`backend` / `frontend`) harus sudah memiliki tracking ke `origin` (sudah pernah `git push -u origin backend` / `frontend`) agar `git push` tanpa argumen bekerja.

### 11.6 Membuat Branch Fitur

**Gani (Backend - Ubuntu):**
```bash
# Pastikan di branch area backend yang sudah sinkron
git checkout backend
git pull origin backend

# Buat feature branch dari branch area backend
git checkout -b feature/backend/tambah-dataset-upload
# atau untuk task kecil:
git checkout -b fix/backend/validasi-file-size
```

**Arkan (Frontend - Windows PowerShell):**
```powershell
# Pastikan di branch area frontend yang sudah sinkron
git checkout frontend
git pull origin frontend

# Buat feature branch dari branch area frontend
git checkout -b feature/frontend/halaman-dataset-index
# atau:
git checkout -b feat/frontend/tailwind-table-styling
```

> **Aturan nama branch:**
> - Gani: `feature/backend/<kebab-case-nama>` atau `fix/backend/<...>`
> - Arkan: `feature/frontend/<kebab-case-nama>` atau `feat/frontend/<...>`
> - Gunakan bahasa Inggris, deskriptif, lowercase, pisah dengan `-`

> **Penjelasan:**
> - `backend` dan `frontend` adalah branch area jangka panjang.
> - Feature branch dibuat dari branch area masing-masing.
> - **Tidak bekerja langsung pada `develop`.**
> - **Tidak membuat branch fitur dari `develop`** jika tugas merupakan pekerjaan dalam area backend/frontend.

**Untuk Arkan yang baru membuat fork (setup awal branch area `frontend`):**
```powershell
# Setelah clone dan konfigurasi upstream, sinkronkan develop dulu (lihat 11.5)
# Lalu buat branch area frontend dari develop lokal
git checkout develop
git checkout -b frontend
# Push pertama kali branch area dengan tracking
git push -u origin frontend
```

> Jangan mengubah atau menghapus branch yang sudah ada di repository Gani (`kiograham/TraceForge`).

### 11.7 Workflow Coding Harian

**Setiap hari mulai kerja:**

```bash
# 1. Fetch perubahan organisasi
git fetch upstream

# 2. Sinkronkan develop lokal
git checkout develop
git merge --ff-only upstream/develop
git push origin develop

# 3. Merge develop ke branch area
git checkout backend          # Gani
# atau
git checkout frontend         # Arkan
git merge develop
git push origin backend       # Gani
# atau
git push origin frontend      # Arkan

# 4. Pindah ke feature branch
git checkout feature/backend/tambah-dataset-upload  # Gani
# atau
git checkout feature/frontend/halaman-dataset-index # Arkan

# 5. Merge branch area ke feature branch (bukan rebase)
git merge backend             # Gani
# atau
git merge frontend            # Arkan
```

> Langkah sinkronisasi ini dilakukan sebelum pekerjaan baru dan ketika ada perubahan integrasi yang perlu diambil. Menggunakan **merge** (bukan rebase) mempertahankan riwayat commit dan menghindari kebutuhan force push.

### 11.8 Git Add, Commit, Push (Termasuk `push -u`)

**Commit Convention:**
```
<type>(<scope>): <deskripsi singkat>

<detail jika perlu>

Refs: #<issue-number>
```

| Type | Kegunaan |
|------|----------|
| `feat` | Fitur baru |
| `fix` | Perbaikan bug |
| `refactor` | Refaktor tanpa perubahan perilaku |
| `test` | Tambah/ubah test |
| `docs` | Dokumentasi |
| `chore` | Maintenance (config, deps, dll) |

**Contoh Commit:**
```bash
# Gani - Backend
git add app/Modules/Dataset/Actions/UploadDatasetAction.php
git add app/Http/Requests/StoreDatasetRequest.php
git add tests/Feature/DatasetUploadTest.php
git commit -m "feat(backend): add dataset upload action and validation

- UploadDatasetAction handles file storage + DB transaction
- StoreDatasetRequest validates CSV/JSON max 50MB
- Feature test covers happy path + unauthorized

Refs: #12"

# Arkan - Frontend
git add resources/views/datasets/index.blade.php
git add resources/js/modules/datasets.js
git commit -m "feat(frontend): dataset index page with upload modal

- Blade view with table + pagination
- JS module for fetch/render datasets
- Tailwind styling consistent with app.blade.php

Refs: #12"
```

**Push Pertama Kali (Wajib `push -u`):**
```bash
# Branch BARU yang belum pernah di-push ke origin
git push -u origin feature/backend/tambah-dataset-upload
# atau
git push -u origin feature/frontend/halaman-dataset-index
```

> `push -u` (atau `--set-upstream`) menetapkan upstream tracking agar `git push`/`git pull` berikutnya tidak perlu argumen.

**Push Berikutnya (Sudah Tracking):**
```bash
git push
# atau eksplisit:
git push origin feature/backend/tambah-dataset-upload
```

**Staging Selektif (Direkomendasikan):**
```bash
# Jangan gunakan git add . untuk review PR
git add path/to/file
git diff --cached          # Periksa isi yang akan masuk commit
git commit -m "fix(backend): address review comments - add file cleanup on rollback"
git push
```

> `git diff --cached` digunakan untuk memeriksa isi yang akan masuk ke commit sebelum commit.

### 11.9 Membuat Pull Request ke Organisasi

1. Buka fork di GitHub: `https://github.com/kiograham/TraceForge` (Gani) atau fork Arkan
2. Klik **Compare & pull request** (muncul otomatis setelah push) atau tab **Pull requests** → **New pull request**
3. **Base repository**: `11FullAI/TraceForge` **← organisasi**
4. **Base branch**: `develop` **← target integrasi**
5. **Head repository**: fork pribadi (origin)
6. **Compare branch**: feature branch (mis. `feature/backend/tambah-dataset-upload`)
7. Isi PR Template:
   ```markdown
   ## Deskripsi
   Implementasi upload dataset (backend + test)

   ## Perubahan
   - UploadDatasetAction: file storage + transaction
   - StoreDatasetRequest: validasi CSV/JSON 50MB
   - DatasetUploadTest: happy path + unauthorized

   ## Testing
   - [x] php artisan test PASS
   - [x] php vendor/bin/pint --test PASS

   ## Related Issue
   Closes #12
   ```
8. Klik **Create pull request**
9. Assign reviewer (Anggota lain)
10. Label: `backend` / `frontend`, `ready-for-review`

### 11.10 Review, Perbaikan PR, dan Merge

**Reviewer (Anggota Lain):**
- Clone PR branch lokal untuk test menggunakan remote organisasi (`upstream`):
  ```bash
  git fetch upstream pull/<pr-number>/head:pr-<pr-number>
  git checkout pr-<pr-number>
  ```
  > Perintah tersebut mengambil PR melalui GitHub pull request ref pada repository tujuan (`upstream`). Reviewer **perlu memiliki remote `upstream` yang menunjuk ke `11FullAI/TraceForge`**.
- Jalankan test: `php artisan test`, `npm run build`
- Comment di file/line yang perlu perbaikan
- Approve jika siap

**Author (Pembuat PR) - Perbaikan:**
```bash
# Di feature branch yang sama
git add path/to/file
git diff --cached
git commit -m "fix(backend): address review comments - add file cleanup on rollback"
git push  # Sudah tracking, tidak perlu -u
```

> Push ke branch yang sama → PR otomatis update.

**Merge (Setelah Approve + CI Pass):**
- Reviewer/maintainer klik **Squash and merge** di PR GitHub
- Target: `11FullAI/TraceForge:develop`
- Delete branch di fork setelah merge (opsional tapi disarankan)

### 11.11 Sinkronisasi Setelah `develop` Organisasi Berubah

Setelah PR tim lain di-merge ke `upstream/develop`, gunakan **merge-based workflow** (bukan rebase):

```bash
# 1. Ambil update
git fetch upstream

# 2. Update develop lokal
git checkout develop
git merge --ff-only upstream/develop
git push origin develop

# 3. Update branch area
git checkout backend
git merge develop
git push origin backend

# 4. Update feature branch (jika masih belum di-merge)
git checkout feature/backend/nama-fitur
git merge backend
```

**Arkan (Frontend - ekuivalen):**
```powershell
# 1. Ambil update
git fetch upstream

# 2. Update develop lokal
git checkout develop
git merge --ff-only upstream/develop
git push origin develop

# 3. Update branch area
git checkout frontend
git merge develop
git push origin frontend

# 4. Update feature branch
git checkout feature/frontend/nama-fitur
git merge frontend
```

> Workflow ini menggunakan **merge** untuk mempertahankan riwayat commit dan **tidak membutuhkan** `git push --force` atau `--force-with-lease`. **Jangan mencampurkan `git rebase`** dengan prosedur merge-based ini.

### 11.12 Penanganan Konflik

**Kasus Umum:**
1. Konflik saat `git merge upstream/develop` ke `develop` lokal
2. Konflik saat `git merge develop` / `git merge backend` / `git merge frontend` ke feature branch
3. Konflik file shared: `routes/api.php`, `routes/web.php`, `config/*.php`, migration

**Langkah Penyelesaian Merge Conflict:**
```bash
# 1. Git akan menandai file konflik
git status
# Contoh: both modified: routes/api.php

# 2. Buka file, cari marker:
# <<<<<<< HEAD
# kode kita
# =======
# kode upstream/merge-source
# >>>>>>> branch-source

# 3. Edit manual: gabungkan keduanya dengan benar
#    - Jangan hapus route tim lain
#    - Jangan hapus route kita
#    - Pastikan urutan logis

# 4. Tandai selesai
git add routes/api.php

# 5. Lanjutkan merge
git commit -m "chore: resolve merge conflict in routes/api.php"
```

> **Jika ingin membatalkan merge yang belum selesai:**
> ```bash
> git merge --abort
> ```

> **JANGAN gunakan `git rebase --continue`** sebagai penyelesaian konflik merge — itu untuk rebase, bukan merge.

**Aturan Khusus File Shared:**

| File | Aturan |
|------|--------|
| `routes/api.php`, `routes/web.php` | Tambah route di section yang relevan, jangan hapus route orang lain. Komunikasikan via Discord/PR comment sebelum edit besar. |
| `database/migrations/*.php` | **JANGAN EDIT** migration yang sudah di-commit. Buat migration baru (`php artisan make:migration`). |
| `config/*.php` | Diskusikan dulu di Discord/PR sebelum ubah. |
| `composer.json`, `package.json` | Hanya Gani (backend) yang boleh ubah dependency PHP; Arkan (frontend) untuk JS. Commit terpisah. |

**Tekankan:**
- Jangan menghapus perubahan anggota lain.
- Jangan menyelesaikan konflik dengan memilih seluruh versi `ours` atau `theirs` tanpa memeriksa isi.
- Migration yang sudah dibagikan/di-merge **jangan diedit** untuk mengubah riwayat schema; buat migration baru.
- Periksa `git status` sebelum melanjutkan.

### 11.13 Perlindungan File Sensitif

**File yang TIDAK BOLEH di-commit (berdasarkan `.gitignore` aktual):**

```gitignore
# Environment
.env
.env.backup
.env.production
.env.local

# Database lokal
database/database.sqlite
database/*.sqlite
*.sqlite
*.sqlite3

# Laravel
/bootstrap/cache/*.php
/storage/framework/cache/*
/storage/framework/sessions/*
/storage/framework/views/*
/storage/logs/*
/storage/*.key

# Frontend
/public/build/
/public/hot
/node_modules/

# IDE/OS
.vscode/
.idea/
*.swp
*.swo
*~
.DS_Store
Thumbs.db

# Testing
/coverage/
.phpunit.result.cache
.phpunit.cache

# Composer
auth.json

# Misc
*.log
npm-debug.log*
yarn-error.log*
pnpm-debug.log*

# Local Python environments
.venv/
venv/
docx-venv/
__pycache__/
*.py[cod]
```

**Best Practice:**
- Copy `.env.example` → `.env` lokal, isi sendiri (APP_KEY, DB, dll)
- Jangan pernah commit `APP_KEY` production
- Database lokal (SQLite/MySQL) masing-masing developer, jangan di-share via Git

> **Catatan:** `.gitignore` **tidak otomatis menghapus file yang sudah terlanjur tracked**. Jika file sensitif sudah pernah di-commit, butuh langkah terpisah (git filter-repo / BFG) — jangan jalankan perintah destruktif tanpa koordinasi tim.

### 11.14 Aturan Koordinasi File Bersama

Jika Gani dan Arkan **keduanya perlu mengubah file yang sama**, koordinasikan:

| File | Koordinasi |
|------|------------|
| `routes/api.php` | Gani tambah route backend, Arkan jangan hapus. Komunikasi via Discord sebelum PR. |
| `routes/web.php` | Arkan tambah view route, Gani jangan hapus. |
| `resources/views/layouts/app.blade.php` | Arkan utama (UI), Gani hanya tambah `@yield`/`@stack` jika perlu. |
| `config/*.php` | Diskusikan dulu. Hanya satu orang edit per PR. |
| `database/migrations/` | **Jangan edit migration existing**. Buat migration baru. |
| `composer.json` / `package.json` | Commit terpisah, review dependency sebelum merge. |

**Workflow Rekomendasi:**
1. Satu orang claim file di Discord: "Saya edit routes/api.php untuk dataset routes"
2. Buat PR kecil khusus file shared tersebut
3. Merge dulu PR shared file → lalu sinkronisasi feature branch masing-masing (lihat 11.11)
4. Lanjut fitur masing-masing

> **Catatan:** Pembagian tanggung jawab bukan larangan mutlak bagi anggota lain untuk mengubah file. Perubahan lintas area harus dikomunikasikan, ditinjau, dan diuji. **Tidak wajib** PR shared file selalu terpisah jika perubahan secara logis merupakan bagian dari satu feature PR — gunakan pertimbangan cakupan perubahan.

### 11.15 Perintah Khusus per OS

#### Ubuntu / Linux / WSL (Gani - Bash/Zsh)

```bash
# Setup awal (ganti dengan identitas GitHub aktual)
git config --global user.name "Rahmatan Gani"
git config --global user.email "gani@github-verified-email.com"
git config --global core.autocrlf input
git config --global init.defaultBranch main

# Alias berguna (tambah ke ~/.bashrc atau ~/.zshrc)
alias gs='git status'
alias ga='git add'
alias gc='git commit -m'
alias gp='git push'
alias gpl='git pull'
alias gco='git checkout'
alias gcb='git checkout -b'
alias gl='git log --oneline -10'
alias gf='git fetch'
alias gr='git rebase'
alias gst='git stash'
alias gsp='git stash pop'

# SSH key (jika belum punya)
ssh-keygen -t ed25519 -C "gani@github-verified-email.com"
cat ~/.ssh/id_ed25519.pub  # Copy ke GitHub Settings > SSH Keys

# GPG signing (opsional tapi direkomendasikan)
gpg --full-generate-key
git config --global commit.gpgsign true
git config --global user.signingkey <KEY-ID>
```

> Gunakan email GitHub yang sudah **diverifikasi** (bukan example.com).

#### Windows (Arkan - PowerShell)

```powershell
# Setup awal (ganti dengan identitas GitHub aktual)
git config --global user.name "Arkan Muhammad Hujjatul Islam"
git config --global user.email "arkan@github-verified-email.com"
git config --global core.autocrlf true
git config --global init.defaultBranch main

# Alias berguna (tambah ke Profile PowerShell: notepad $PROFILE)
function gs { git status }
function ga { git add @args }
function gc { git commit -m @args }
function gp { git push @args }
function gpl { git pull @args }
function gco { git checkout @args }
function gcb { git checkout -b @args }
function gl { git log --oneline -10 }
function gf { git fetch @args }
function gr { git rebase @args }
function gst { git stash @args }
function gsp { git stash pop @args }

# SSH key (jika belum punya)
ssh-keygen -t ed25519 -C "arkan@github-verified-email.com"
cat ~/.ssh/id_ed25519.pub  # Copy ke GitHub Settings > SSH Keys

# Git Credential Manager (sudah built-in Windows)
# Akan otomatis simpan credential HTTPS

# Line ending check
git config --global core.autocrlf true
# File di repo: LF (input), di Windows checkout: CRLF
```

> Gunakan email GitHub yang sudah **diverifikasi** (bukan example.com).

#### Cross-OS Compatibility Checklist

| Item | Ubuntu (Gani) | Windows (Arkan) |
|------|---------------|-----------------|
| Line ending | `core.autocrlf input` | `core.autocrlf true` |
| Path separator | `/` (forward slash) | Gunakan `/` di kode, Git handle |
| Shell | Bash/Zsh | PowerShell 7+ (recommended) |
| Editor | VS Code / Neovim | VS Code |
| Terminal | GNOME Terminal / Kitty | Windows Terminal |
| Git credential | SSH key / libsecret | Git Credential Manager / SSH |

---

## 12. Troubleshooting & Development Checklist

### 12.1 Common Issues

| Masalah | Penyebab | Solusi |
|---------|----------|--------|
| `Error 403 Forbidden` | Policy return false | Cek `AppServiceProvider` registrasi Policy, logic `checkWorkspaceAccess` |
| `Error 419 Page Expired` | CSRF token missing | Tambah `@csrf` di form, `X-CSRF-TOKEN` header di JS |
| `Storage::disk('private') not found` | Disk tidak didefinisikan | Gunakan `Storage::disk('local')` |
| `Vite manifest not found` | Belum build | Jalankan `npm run build` |
| `Class "App\Modules\..." not found` | Namespace salah | Cek `composer.json` autoload `App\\Modules\\` → `app/Modules/` |
| `Migration tidak jalan` | SQLite tidak support FK | Pakai MySQL/MariaDB untuk dev, SQLite hanya testing |
| `File fisik orphan` | DB gagal setelah file save | Tambah cleanup di `catch` block Action |

### 12.2 Development Checklist (Sebelum PR)

- [ ] Migration baru (jika perlu) + `php artisan migrate` berhasil.
- [ ] Model: fillable, casts, relasi lengkap.
- [ ] Form Request: validasi + authorize + messages.
- [ ] Policy: view/create/update/delete + registrasi di AppServiceProvider.
- [ ] Action: business logic, transaction, filesystem cleanup.
- [ ] Controller: authorize, response format konsisten.
- [ ] Route: terdaftar, nested benar, parameter binding.
- [ ] Feature Test: happy path + unauthorized + validation error.
- [ ] `php artisan test` → PASS.
- [ ] `php vendor/bin/pint --test` → PASS.
- [ ] Frontend: Blade view, JS module, CSS, build success.
- [ ] `npm run build` → SUCCESS.
- [ ] Tidak ada `console.error` di browser.
- [ ] Dokumentasi diperbarui (README/DEVELOPMENT.md jika ada perubahan arsitektur).

### 12.3 Quick Commands Reference

```bash
# Backend
php artisan make:model Modules/Dataset/Models/Dataset
php artisan make:migration add_column_to_datasets_table
php artisan make:request StoreDatasetRequest
php artisan make:policy DatasetPolicy --model=Modules/Dataset/Models/Dataset
php artisan make:controller DatasetController --api --model=Modules/Dataset/Models/Dataset
php artisan make:test DatasetUploadTest --feature

# Frontend
npm run dev          # HMR development
npm run build        # Production build

# Quality
php artisan test
php vendor/bin/pint --test
php vendor/bin/pint  # Auto-fix

# Debug
php artisan route:list --path=api
php artisan config:clear
php artisan view:clear
tail -f storage/logs/laravel.log
```

---

## Appendix: Label Legend

| Label | Arti |
|-------|------|
| **ACTUAL** | Sudah ada di repository, diverifikasi. |
| **TO BE CREATED** | File/logika belum ada, harus dibuat saat implementasi. |
| **TUTORIAL** | Contoh kode untuk panduan, BUKAN implementasi aktual. |
| **PLANNED** | Rencana fitur masa depan, belum dikerjakan. |
| **FOUNDATION** | Dasar tersedia (model/migration/dep), alur fitur belum lengkap. |

---

*Terakhir diperbarui: 17 Desember 2026*