@extends('layout')

@section('content')
    <h2 class="mb-4">سجل القراءات</h2>

    <div class="card p-4">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الجهاز</th>
                    <th>درجة الحرارة</th>
                    <th>الطاقة</th>
                    <th>الحالة</th>
                    <th>التاريخ</th>
                </tr>
            </thead>
            <tbody>
                @forelse($readings as $reading)
                    <tr>
                        <td>{{ $reading->id }}</td>
                        <td>{{ $reading->device_id }}</td>
                        <td>{{ $reading->temperature }} °C</td>
                        <td>{{ $reading->power_value }}</td>
                        <td>
                            @if($reading->status == 'Anomaly')
                                <span class="badge bg-danger">شاذ (Anomaly)</span>
                            @elseif($reading->status == 'Normal')
                                <span class="badge bg-success">طبيعي (Normal)</span>
                            @else
                                <span class="badge bg-warning">{{ $reading->status }}</span>
                            @endif
                        </td>
                        <td>{{ $reading->created_at->format('Y-m-d H:i:s') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">لا توجد قراءات حتى الآن.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <!-- روابط الصفحات -->
        <div class="mt-3">
            {{ $readings->links() }}
        </div>
    </div>
@endsection
