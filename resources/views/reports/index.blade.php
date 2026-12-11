@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-file-alt text-primary me-2"></i>System Reports</h2>
        <button onclick="window.print()" class="btn btn-outline-primary"><i class="fas fa-print me-1"></i> Print Report</button>
    </div>

    <!-- إحصائيات -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card p-3 border-start border-primary border-4">
                <h6 class="text-muted">Total Readings</h6>
                <h3 class="fw-bold">{{ $totalReadings }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-start border-success border-4">
                <h6 class="text-muted">Normal Readings</h6>
                <h3 class="fw-bold">{{ $normalReadings }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-start border-danger border-4">
                <h6 class="text-muted">Anomalies Detected</h6>
                <h3 class="fw-bold">{{ $anomalyReadings }}</h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card p-3 border-start border-warning border-4">
                <h6 class="text-muted">Anomaly Rate</h6>
                <h3 class="fw-bold">{{ round($anomalyRate, 1) }}%</h3>
            </div>
        </div>
    </div>

    <!-- تفاصيل -->
    <div class="card p-4">
        <h5 class="fw-bold mb-3">Recent Readings Summary</h5>
        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>ID</th>
                    <th>Device</th>
                    <th>Temp</th>
                    <th>Power</th>
                    <th>Status</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentReadings as $reading)
                    <tr>
                        <td>{{ $reading->id }}</td>
                        <td>{{ $reading->device_id }}</td>
                        <td>{{ $reading->temperature }} °C</td>
                        <td>{{ $reading->power_value }}</td>
                        <td>
                            @if($reading->status == 'Anomaly')
                                <span class="badge bg-danger">Anomaly</span>
                            @else
                                <span class="badge bg-success">Normal</span>
                            @endif
                        </td>
                        <td>{{ $reading->created_at->format('Y-m-d H:i') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center">No data available.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
