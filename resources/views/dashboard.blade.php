@extends('layout')

@section('content')
    <h2 class="mb-4">لوحة التحكم الأمنية</h2>

    <!-- الكروت الإحصائية -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card stat-card border-primary p-3">
                <h5 class="text-muted">إجمالي القراءات</h5>
                <h2 class="text-primary">{{ $totalReadings }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-success p-3">
                <h5 class="text-muted">قراءات طبيعية</h5>
                <h2 class="text-success">{{ $normalReadings }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card stat-card border-danger p-3">
                <h5 class="text-muted">تنبيهات أمنية</h5>
                <h2 class="text-danger">{{ $anomalies }}</h2>
            </div>
        </div>
    </div>

    <!-- الرسم البياني -->
    <div class="card p-4">
        <h5 class="mb-3">تغير درجات الحرارة الأخيرة</h5>
        <canvas id="tempChart" height="100"></canvas>
    </div>

    <script>
        // كود Chart.js عشان نرسم الحرارة
        var ctx = document.getElementById('tempChart').getContext('2d');
        var tempChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: {!! json_encode($labels) !!}, // التواريخ
                datasets: [{
                    label: 'Temperature (°C)',
                    data: {!! json_encode($temps) !!}, // درجات الحرارة
                    borderColor: 'rgba(255, 99, 132, 1)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                scales: { y: { beginAtZero: false } }
            }
        });
    </script>
@endsection
