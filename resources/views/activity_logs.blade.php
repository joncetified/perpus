<div class="content-wrapper">
    <div class="container">
        <div class="card-custom">
            <div class="card-header card-header-dark">
                <h2 class="card-title card-title-dark">Log Aktivitas User</h2>
            </div>
            <div style="padding:24px;">
                <div class="table-responsive">
                    <table class="table-custom" id="tableLogs">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>User</th>
                                <th>Aksi</th>
                                <th>Detail</th>
                                <th>IP Address</th>
                                <th>Lokasi (GeoIP)</th>
                                <th>Waktu</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($logs as $log)
                                <tr>
                                    <td>{{ $loop->iteration + ($logs->currentPage() - 1) * $logs->perPage() }}</td>
                                    <td>
                                        <div class="font-medium">{{ $log->user_name }}</div>
                                        <div class="text-xs text-muted">ID: {{ $log->user_id }}</div>
                                    </td>
                                    <td>
                                        @if($log->action == 'LOGIN')
                                            <span class="badge-pill badge-success">LOGIN</span>
                                        @elseif($log->action == 'LOGOUT')
                                            <span class="badge-pill badge-danger">LOGOUT</span>
                                        @elseif(str_contains($log->action, 'DELETE'))
                                            <span class="badge-pill badge-danger">{{ $log->action }}</span>
                                        @else
                                            <span class="badge-pill badge-secondary">{{ $log->action }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $log->details ?? '-' }}</small>
                                    </td>
                                    <td>{{ $log->ip_address }}</td>
                                    <td>{{ $log->location ?? 'Unknown' }}</td>
                                    <td>{{ \Carbon\Carbon::parse($log->created_at)->format('d M Y H:i:s') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada log aktivitas.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <div style="margin-top: 20px;">
                    {{ $logs->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
