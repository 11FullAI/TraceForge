@extends('layouts.app')

@section('title', 'Pipelines | TraceForge')
@section('page-name', 'Pipelines')

@section('content')
<div class="page-heading">
    <div>
        <h1>Pipelines</h1>
        <p>Manage and monitor your data pipelines.</p>
    </div>

    <button class="primary-button" onclick="openPipelineModal()">
        + Create Pipeline
    </button>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Pipelines</span>
        <h2>{{ $pipelines->total() }}</h2>
    </div>

    <div class="stat-card">
        <span>Active Pipelines</span>
        <h2>{{ $activeCount }}</h2>
    </div>
</div>

<div class="table-card">
    <div class="table-heading">
        <h2>All Pipelines</h2>
        <span>{{ $pipelines->total() }} records</span>
    </div>

    <table>
        <thead>
            <tr>
                <th>NAME</th>
                <th>SLUG</th>
                <th>STATUS</th>
                <th>CREATED</th>
            </tr>
        </thead>
        <tbody>
            @forelse($pipelines as $pipeline)
                <tr>
                    <td>{{ $pipeline->name }}</td>
                    <td>{{ $pipeline->slug }}</td>
                    <td>
                        <span class="status-badge">
                            {{ $pipeline->status }}
                        </span>
                    </td>
                    <td>{{ $pipeline->created_at->format('d M Y') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="empty-state">
                        No pipelines found. Create your first pipeline.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $pipelines->links() }}
    </div>
</div>
@endsection

@section('scripts')
<script>
function openPipelineModal() {
    alert('Pipeline creation form will be added in the next step.');
}
</script>
@endsection
