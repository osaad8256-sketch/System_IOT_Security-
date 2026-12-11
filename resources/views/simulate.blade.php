@extends('layouts.app')

@section('content')
    <!-- Header -->
    <div data-aos="fade-down" class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1" style="color: var(--accent-red);">CYBER INJECTION TERMINAL</h2>
            <p class="text-muted mb-0">Simulate IoT Sensor Data & Test AI Detection</p>
        </div>
        <span class="badge bg-danger p-2 px-3" style="letter-spacing: 1px;">
            <i class="fas fa-circle me-2" style="font-size: 0.6rem;"></i> LIVE MODE
        </span>
    </div>

    <div class="row g-4">
        <!-- Simulation Form -->
        <div class="col-md-7" data-aos="fade-right">
            <div class="card p-4 h-100">
                <h5 class="fw-bold mb-4" style="color: var(--accent-red);"><i class="fas fa-terminal me-2"></i> Inject Sensor Reading</h5>

                <form action="{{ route('simulate.store') }}" method="POST">
                    @csrf

                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase fw-bold">Temperature (°C)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary text-danger"><i class="fas fa-thermometer-half"></i></span>
                            <input type="number" step="0.1" name="temperature" id="tempInput" class="form-control bg-transparent border-secondary text-white" placeholder="Enter temperature" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label text-muted small text-uppercase fw-bold">Power Value (W)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-secondary text-danger"><i class="fas fa-bolt"></i></span>
                            <input type="number" step="0.1" name="power_value" id="powerInput" class="form-control bg-transparent border-secondary text-white" placeholder="Enter power value" required>
                        </div>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-success w-100" onclick="fillForm(25, 100)">
                                <i class="fas fa-check-circle me-1"></i> Normal Demo
                            </button>
                        </div>
                        <div class="col-6">
                            <button type="button" class="btn btn-outline-danger w-100" onclick="fillForm(95, 350)">
                                <i class="fas fa-biohazard me-1"></i> Attack Demo
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 py-3 fw-bold" style="letter-spacing: 1px;">
                        <i class="fas fa-upload me-2"></i> TRANSMIT DATA TO AI
                    </button>
                </form>
            </div>
        </div>

        <!-- Live Preview Panel -->
        <div class="col-md-5" data-aos="fade-left">
            <div class="card p-4 h-100 border-danger" style="background: rgba(225, 29, 72, 0.05);">
                <h5 class="fw-bold mb-4 text-danger"><i class="fas fa-satellite-dish me-2"></i> Live Preview</h5>

                <div class="d-flex justify-content-between align-items-center mb-3 p-3 rounded" style="background: rgba(0,0,0,0.3);">
                    <span class="text-muted"><i class="fas fa-thermometer-half me-2"></i>Temperature</span>
                    <span class="fs-4 fw-bold" id="previewTemp">--</span>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4 p-3 rounded" style="background: rgba(0,0,0,0.3);">
                    <span class="text-muted"><i class="fas fa-bolt me-2"></i>Power Value</span>
                    <span class="fs-4 fw-bold" id="previewPower">--</span>
                </div>

                <hr class="border-danger opacity-25">

                <div class="text-center mt-4">
                    <h6 class="text-muted text-uppercase mb-3" style="font-size: 0.75rem; letter-spacing: 1px;">System Status</h6>
                    <div id="statusIndicator" class="p-3 rounded border border-secondary text-muted">
                        <i class="fas fa-shield-alt fs-1 mb-2 opacity-50"></i>
                        <p class="mb-0 small">Waiting for input...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    // Live Preview logic
    const tempInput = document.getElementById('tempInput');
    const powerInput = document.getElementById('powerInput');
    const previewTemp = document.getElementById('previewTemp');
    const previewPower = document.getElementById('previewPower');
    const statusIndicator = document.getElementById('statusIndicator');

    function updatePreview() {
        let t = tempInput.value;
        let p = powerInput.value;

        previewTemp.innerText = t !== '' ? t + ' °C' : '--';
        previewPower.innerText = p !== '' ? p + ' W' : '--';

        // Simple logic for preview (not AI, just visual)
        if (t !== '' && p !== '') {
            let temp = parseFloat(t);
            let power = parseFloat(p);

            if (temp > 70 || power > 250) {
                statusIndicator.className = 'p-3 rounded border border-danger text-danger bg-danger bg-opacity-10';
                statusIndicator.innerHTML = '<i class="fas fa-biohazard fs-1 mb-2"></i><p class="mb-0 fw-bold">CRITICAL THREAT DETECTED</p>';
            } else {
                statusIndicator.className = 'p-3 rounded border border-success text-success bg-success bg-opacity-10';
                statusIndicator.innerHTML = '<i class="fas fa-check-circle fs-1 mb-2"></i><p class="mb-0 fw-bold">READINGS NORMAL</p>';
            }
        } else {
            statusIndicator.className = 'p-3 rounded border border-secondary text-muted';
            statusIndicator.innerHTML = '<i class="fas fa-shield-alt fs-1 mb-2 opacity-50"></i><p class="mb-0 small">Waiting for input...</p>';
        }
    }

    tempInput.addEventListener('input', updatePreview);
    powerInput.addEventListener('input', updatePreview);

    // Quick fill logic
    function fillForm(temp, power) {
        tempInput.value = temp;
        powerInput.value = power;
        updatePreview();

        // Visual feedback
        tempInput.classList.add('border-danger');
        powerInput.classList.add('border-danger');
        setTimeout(() => {
            tempInput.classList.remove('border-danger');
            powerInput.classList.remove('border-danger');
        }, 500);
    }
</script>
@endpush
