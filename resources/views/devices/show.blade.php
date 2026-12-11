@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Device Details: {{ $device->device_code }}</h2>
        <a href="{{ route('devices.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card p-4" style="max-width: 600px;">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Device Code:</strong> {{ $device->device_code }}</li>
            <li class="list-group-item"><strong>Name:</strong> {{ $device->name }}</li>
            <li class="list-group-item"><strong>Status:</strong>
                @if($device->status == 'Online')
                    <span class="badge bg-success">Online</span>
                @else
                    <span class="badge bg-danger">Offline</span>
                @endif
            </li>
            <li class="list-group-item"><strong>Last Seen:</strong> {{ $device->last_seen_at ?? 'Never' }}</li>
            <li class="list-group-item"><strong>Added At:</strong> {{ $device->created_at->format('Y-m-d H:i:s') }}</li>
        </ul>
    </div>
@endsection
