@extends('layouts.app')

@section('title', 'Audit Logs')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Audit Logs</h1>
            <p class="text-muted">View all system activity and changes</p>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($auditLogs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Timestamp</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Model</th>
                                <th>Model ID</th>
                                <th>IP Address</th>
                                <th>Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($auditLogs as $log)
                                <tr>
                                    <td>{{ $log->created_at->format('M d, Y H:i:s') }}</td>
                                    <td>{{ $log->user?->name ?? 'System' }}</td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst(str_replace('_', ' ', $log->action)) }}</span>
                                    </td>
                                    <td>{{ $log->model }}</td>
                                    <td>{{ $log->model_id ?? '-' }}</td>
                                    <td><code>{{ $log->ip_address }}</code></td>
                                    <td>
                                        @if($log->changes)
                                            <button class="btn btn-sm btn-secondary" data-bs-toggle="modal" data-bs-target="#detailsModal{{ $log->id }}">
                                                View
                                            </button>

                                            <!-- Details Modal -->
                                            <div class="modal fade" id="detailsModal{{ $log->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-lg">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">Audit Log Details</h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <p><strong>User:</strong> {{ $log->user?->name ?? 'System' }}</p>
                                                            <p><strong>Action:</strong> {{ ucfirst(str_replace('_', ' ', $log->action)) }}</p>
                                                            <p><strong>Model:</strong> {{ $log->model }}</p>
                                                            <p><strong>Model ID:</strong> {{ $log->model_id }}</p>
                                                            <p><strong>Timestamp:</strong> {{ $log->created_at->format('M d, Y H:i:s') }}</p>
                                                            <p><strong>IP Address:</strong> {{ $log->ip_address }}</p>
                                                            <hr>
                                                            <p><strong>Changes:</strong></p>
                                                            <pre><code>{{ $log->changes }}</code></pre>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @else
                                            -
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <nav aria-label="Page navigation">
                    <ul class="pagination justify-content-center">
                        @if ($auditLogs->onFirstPage())
                            <li class="page-item disabled"><span class="page-link">Previous</span></li>
                        @else
                            <li class="page-item"><a class="page-link" href="{{ $auditLogs->previousPageUrl() }}">Previous</a></li>
                        @endif

                        @foreach ($auditLogs->getUrlRange(1, $auditLogs->lastPage()) as $page => $url)
                            @if ($page == $auditLogs->currentPage())
                                <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                            @else
                                <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                            @endif
                        @endforeach

                        @if ($auditLogs->hasMorePages())
                            <li class="page-item"><a class="page-link" href="{{ $auditLogs->nextPageUrl() }}">Next</a></li>
                        @else
                            <li class="page-item disabled"><span class="page-link">Next</span></li>
                        @endif
                    </ul>
                </nav>
            @else
                <div class="alert alert-info">No audit logs found.</div>
            @endif
        </div>
    </div>
</div>
@endsection
