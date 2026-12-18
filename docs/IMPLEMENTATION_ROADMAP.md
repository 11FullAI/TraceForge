# Implementation Roadmap: TraceForge MVP

Target: Membangun TraceForge sebagai platform pengelolaan data pipeline.

## 1. Workspace & Project (Fondasi Aktif)
- **Subfitur**: CRUD Workspace, CRUD Project.
- **Backend**: Models (Workspace, Project), API Controller, Policy.
- **Frontend**: Dashboard, Workspace Selector, Project List.
- **Status**: Sebagian Model/Migration/Relasi tersedia.

## 2. Dataset Upload & Preview
- **Subfitur**: Upload CSV/JSON, Preview Tabel, Validasi Metadata.
- **Backend**: UploadAction, Storage (disk `local`), File Parser.
- **Frontend**: Upload Form, Data Table, Loading States.

## 3. Dataset Versioning
- **Subfitur**: Version Tracking, Change Summary, Audit.
- **Backend**: DatasetVersion Model, Version history logic.
- **Frontend**: Version list view, Diff summary.

## 4. Pipeline Management
- **Subfitur**: CRUD Pipeline, Pipeline Step Definition.
- **Backend**: Pipeline Model, Step config (JSON).
- **Frontend**: Pipeline Builder UI (drag/drop simple).

## 5. Transformation Engine
- **Subfitur**: Validate, Select, Filter, Deduplicate, Type Change, Rename.
- **Backend**: Transformation Actions, Logic library.
- **Frontend**: Transformation Step Configurator.

## 6. Pipeline Execution
- **Subfitur**: Execute Pipeline, Queueing, Status Monitoring.
- **Backend**: Execution Action, Job Queue, Status Tracking.
- **Frontend**: Execution logs, Progress bar.

## 7. Logs, History & Output
- **Subfitur**: Execution History, Output Download, Audit logs.
- **Backend**: ExecutionLog, Output file storage.
- **Frontend**: History Table, Download button.

---
**Catatan**: Autentikasi (Sanctum) dan Dashboard RBAC harus disiapkan secara paralel di domain yang relevan (terutama di fitur 1).
