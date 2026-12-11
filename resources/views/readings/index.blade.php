@extends('layouts.app')

@section('content')
    <div data-aos="fade-down" class="mb-4">
        <h3 class="fw-bold mb-1" style="color: var(--accent-red);">Readings History</h3>
        <p class="text-muted mb-0" style="font-size: 0.9rem;">Real-time sensor data monitoring</p>
    </div>

    <div class="card" data-aos="fade-up">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0" style="color: var(--text-main);">
                    <thead style="border-color: var(--border-red);">
                        <tr>
                            <th>#</th>
                            <th>Device</th>
                            <th>Temp (°C)</th>
                            <th>Power</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($readings as $reading)
                            <tr>
                                <td>{{ $reading->id }}</td>
                                <td>{{ $reading->device_id }}</td>
                                <td>{{ $reading->temperature }}</td>
                                <td>{{ $reading->power_value }}</td>
                                <td>
                                    <span class="badge bg-{{ $reading->status == 'Anomaly' ? 'danger' : 'success' }}">
                                        {{ $reading->status }}
                                    </span>
                                </td>
                                <td>{{ $reading->created_at->format('Y-m-d H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">No readings found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
