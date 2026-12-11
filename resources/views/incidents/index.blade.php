@extends('layouts.app')

@section('content')
    <h2 class="fw-bold text-dark mb-4">Security Incidents</h2>

    <div class="card p-4">
        <table class="table table-hover">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Device</th>
                    <th>Message</th>
                    <th>Severity</th>
                    <th>Detected At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($incidents as $incident)
                    <tr>
                        <td>{{ $incident->id }}</td>
                        <td>{{ $incident->device_id }}</td>
                        <td>{{ $incident->message }}</td>
                        <td>
                            <span class="badge bg-danger">{{ $incident->severity }}</span>
                        </td>
                        <td>{{ $incident->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('incidents.show', $incident->id) }}" class="btn btn-sm btn-outline-dark">Details</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No incidents found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div class="mt-3">{{ $incidents->links() }}</div>
    </div>
@endsection
