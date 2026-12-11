@extends('layouts.app')

@section('content')
    <!-- Header -->
    <div data-aos="fade-down" class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--text-main);">Command Center</h2>
            <p class="text-muted mb-0">CyberTrace Security Operations Overview</p>
        </div>
        <div class="d-flex gap-2">
            <select class="form-select form-select-sm" style="background: var(--bg-card); color: var(--text-main); border-color: var(--border-red);">
                <option>Last 30 Days</option>
                <option>Today</option>
                <option>Last 7 Days</option>
            </select>
            <button class="btn btn-sm btn-danger"><i class="fas fa-sync-alt me-1"></i> Refresh</button>
        </div>
    </div>

    <!-- KPI Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="100">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Devices</p>
                        <h4 class="stat-value">{{ $totalDevices }}</h4>
                    </div>
                    <div class="stat-icon"><i class="fas fa-microchip"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="200">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Readings</p>
                        <h4 class="stat-value">{{ $totalReadings }}</h4>
                    </div>
                    <div class="stat-icon"><i class="fas fa-chart-line"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="300">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Total Incidents</p>
                        <h4 class="stat-value text-danger">{{ $totalIncidents }}</h4>
                    </div>
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
            </div>
        </div>
        <div class="col-md-3" data-aos="fade-up" data-aos-delay="400">
            <div class="card p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="stat-label mb-1">Avg Temperature</p>
                        <h4 class="stat-value">{{ round($averageTemperature ?? 0, 1) }}°C</h4>
                    </div>
                    <div class="stat-icon"><i class="fas fa-thermometer-half"></i></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-md-8" data-aos="fade-right">
            <div class="card p-3 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--accent-red);"><i class="fas fa-wave-square me-2"></i> Temperature Trend</h6>
                <div id="tempChart"></div>
            </div>
        </div>
        <div class="col-md-4" data-aos="fade-left">
            <div class="card p-3 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--accent-red);"><i class="fas fa-chart-pie me-2"></i> Reading Status</h6>
                <div id="statusChart"></div>
            </div>
        </div>
    </div>

    <!-- AI Prediction & Recent Incidents -->
    <div class="row g-4">
        <div class="col-md-4" data-aos="fade-up">
            <div class="card p-3 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--accent-red);"><i class="fas fa-brain me-2"></i> AI Prediction</h6>
                <div class="text-center mt-3">
                    <h1 class="display-5 fw-bold">{{ $predictionData['risk_score'] }}%</h1>
                    <p class="text-muted">{{ $predictionData['risk_level'] }} Risk</p>
                    <small class="text-muted">Predicted Temp: {{ $predictionData['predicted_temperature'] }}°C</small>
                </div>
            </div>
        </div>
        <div class="col-md-8" data-aos="fade-up" data-aos-delay="200">
            <div class="card p-3 h-100">
                <h6 class="fw-bold mb-3" style="color: var(--accent-red);"><i class="fas fa-bell me-2"></i> Recent Incidents</h6>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Device</th>
                                <th>Message</th>
                                <th>Severity</th>
                                <th>Time</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentIncidents as $incident)
                                <tr>
                                    <td>{{ $incident->device_id }}</td>
                                    <td>{{ $incident->message }}</td>
                                    <td><span class="badge bg-danger">{{ $incident->severity }}</span></td>
                                    <td>{{ $incident->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-muted">No incidents found.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Container -->
    <div class="toast-container position-fixed bottom-0 end-0 p-3">
        <div id="deviceToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header bg-success text-white">
                <i class="fas fa-check-circle me-2"></i>
                <strong class="me-auto">Device Connected</strong>
                <small id="toastTime">Just now</small>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                <span id="toastDeviceName">ESP-001</span> has connected successfully!
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    // 1. Temperature Chart
    new ApexCharts(document.querySelector("#tempChart"), {
        series: [{ name: 'Temperature', data: {!! json_encode($temps) !!} }],
        chart: { type: 'area', height: 300, toolbar: { show: false }, background: 'transparent' },
        colors: ['#0ea5e9'],
        fill: { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.3, opacityTo: 0.05 } },
        stroke: { curve: 'smooth', width: 2 },
        xaxis: { categories: {!! json_encode($labels) !!}, labels: { style: { colors: '#9CA3AF' } } },
        yaxis: { labels: { style: { colors: '#9CA3AF' } } },
        grid: { borderColor: 'rgba(225, 29, 72, 0.1)', strokeDashArray: 4 },
        theme: { mode: 'dark' }
    }).render();

    // 2. Status Distribution Chart
    new ApexCharts(document.querySelector("#statusChart"), {
        series: [{{ $normalReadings }}, {{ $anomalyReadings }}],
        chart: { type: 'donut', height: 300, background: 'transparent' },
        labels: ['Normal', 'Anomaly'],
        colors: ['#10b981', '#ef4444'],
        legend: { position: 'bottom', labels: { colors: '#9CA3AF' } },
        theme: { mode: 'dark' }
    }).render();

    // 3. Toast Notification (عرض إشعار نجاح الاتصال كل 20 ثانية)
    let lastDeviceTimestamp = null;

    function showDeviceToast(deviceCode) {
        const toastEl = document.getElementById('deviceToast');
        document.getElementById('toastDeviceName').innerText = deviceCode;
        document.getElementById('toastTime').innerText = 'Just now';

        const toast = new bootstrap.Toast(toastEl, { delay: 5000 });
        toast.show();
    }

    function checkDeviceConnection() {
        fetch('/api/latest-connected')
            .then(response => response.json())
            .then(data => {
                if (data && data.last_seen_at) {
                    // (جديد) بنعرض الإشعار كل 20 ثانية، حتى لو نفس الجهاز
                    showDeviceToast(data.device_code);
                }
            })
            .catch(error => console.error('Error:', error));
    }

    // أول ما الصفحة تفتح، بنعرض الإشعار لو الجهاز متصل
    checkDeviceConnection();

    // بعد كده، بنعرض الإشعار كل 20 ثانية
    setInterval(checkDeviceConnection, 20000);
</script>
@endpush
