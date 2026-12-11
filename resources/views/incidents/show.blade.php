@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Incident Details #{{ $incident->id }}</h2>
        <a href="{{ route('incidents.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card p-4">
        <ul class="list-group list-group-flush">
            <li class="list-group-item"><strong>Device ID:</strong> {{ $incident->device_id }}</li>
            <li class="list-group-item"><strong>Message:</strong> {{ $incident->message }}</li>
            <li class="list-group-item"><strong>Severity:</strong> <span class="badge bg-danger">{{ $incident->severity }}</span></li>
            <li class="list-group-item"><strong>Detected At:</strong> {{ $incident->created_at->format('Y-m-d H:i:s') }}</li>
        </ul>
    </div>
@endsection
