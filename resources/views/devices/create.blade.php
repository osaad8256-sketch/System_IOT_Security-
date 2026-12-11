@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark">Add New Device</h2>
        <a href="{{ route('devices.index') }}" class="btn btn-secondary">Back to List</a>
    </div>

    <div class="card p-4" style="max-width: 600px;">
        <form action="{{ route('devices.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Device Code</label>
                <input type="text" name="device_code" class="form-control" placeholder="e.g. ESP-002" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Device Name</label>
                <input type="text" name="name" class="form-control" placeholder="e.g. ESP32 Sensor Node" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="Online">Online</option>
                    <option value="Offline">Offline</option>
                </select>
            </div>
            <button type="submit" class="btn btn-primary w-100">Save Device</button>
        </form>
    </div>
@endsection
