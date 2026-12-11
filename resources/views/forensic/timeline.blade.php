@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-dark"><i class="fas fa-search text-primary me-2"></i>Digital Forensics Timeline</h2>
        <span class="badge bg-dark p-2">Forensic Log</span>
    </div>

    <div class="card p-4">
        <div class="timeline">
            @forelse($timeline as $event)
                <div class="timeline-item mb-4 border-start border-4 {{ $event->type == 'alert' ? 'border-danger' : 'border-primary' }} ps-3">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-bold mb-1">
                            @if($event->type == 'alert')
                                <i class="fas fa-exclamation-triangle text-danger me-2"></i> Security Alert
                            @else
                                <i class="fas fa-chart-line text-primary me-2"></i> Reading Recorded
                            @endif
                        </h5>
                        <small class="text-muted">{{ $event->created_at->format('Y-m-d H:i:s') }} ({{ $event->created_at->diffForHumans() }})</small>
                    </div>
                    <p class="mb-0 text-muted">
                        @if($event->type == 'alert')
                            {{ $event->message }} (Device: {{ $event->device_id }})
                        @else
                            Device: {{ $event->device_id }} | Temperature: {{ $event->temperature }} °C | Power: {{ $event->power_value }}
                        @endif
                    </p>
                </div>
            @empty
                <p class="text-center text-muted">No events recorded yet.</p>
            @endforelse
        </div>
    </div>
@endsection
