@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Devices Management</h2>
        <!-- زرار إضافة جهاز -->
        <a href="{{ route('devices.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Add Device
        </a>
    </div>

    <!-- رسالة نجاح (لو فيه) -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <div class="card p-4">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>Device Code</th>
                    <th>Name</th>
                    <th>Status</th>
                    <th>Last Seen</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($devices as $device)
                    <tr>
                        <td class="fw-bold">{{ $device->device_code }}</td>
                        <td>{{ $device->name }}</td>
                        <td>
                            @if($device->status == 'Online')
                                <span class="badge bg-success"><i class="fas fa-circle me-1"></i> Online</span>
                            @else
                                <span class="badge bg-danger"><i class="fas fa-circle me-1"></i> Offline</span>
                            @endif
                        </td>
                        <td>{{ $device->last_seen_at ?? 'Never' }}</td>
                        <td>
                            <!-- زرار عرض التفاصيل -->
                            <a href="{{ route('devices.show', $device->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No devices found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
