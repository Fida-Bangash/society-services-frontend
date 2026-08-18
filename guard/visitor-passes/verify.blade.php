@extends('layouts.guard-app')

@section('content')
<div class="admin-vip">
    <x-content-header title="Verify Gate Pass" module="Gate Passes" />

    <div class="mb-3">
        <a href="{{ route('guard.visitor-passes.alerts') }}" class="btn-vip btn-vip-outline btn-vip-sm">
            <i class="fas fa-exclamation-triangle"></i> Overstay &amp; Delivery Alerts
        </a>
    </div>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="panel-card panel-card-accent-primary">
        <div class="panel-card-body">
            <form action="{{ route('guard.visitor-passes.verify') }}" method="GET" id="verify-pass-form" class="d-flex flex-wrap gap-2 mb-3">
                <input type="text" name="code" id="gate-pass-code" placeholder="Scan or type gate pass code"
                       value="{{ request('code') }}" class="form-control-vip" style="max-width:280px;" required>
                <button class="btn-vip btn-vip-primary">Look Up</button>
                <button type="button" id="scan-btn" class="btn-vip btn-vip-outline">
                    <i class="fas fa-camera"></i> Scan QR with Camera
                </button>
            </form>

            <div id="qr-reader" style="width: 320px; display:none;" class="mb-2"></div>
            <div id="qr-reader-msg" class="text-muted small mb-4"></div>

            @push('page_scripts')
            <script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
            <script>
                document.getElementById('scan-btn').addEventListener('click', async function () {
                    const scanBtn = this;
                    const readerEl = document.getElementById('qr-reader');
                    const msgEl = document.getElementById('qr-reader-msg');

                    readerEl.style.display = 'block';
                    scanBtn.style.display = 'none';
                    msgEl.textContent = 'Starting camera...';

                    const scanner = new Html5Qrcode('qr-reader');
                    let stopped = false;

                    const onScanSuccess = (decodedText) => {
                        if (stopped) return;
                        stopped = true;
                        document.getElementById('gate-pass-code').value = decodedText.trim();
                        scanner.stop().then(() => {
                            readerEl.style.display = 'none';
                            document.getElementById('verify-pass-form').submit();
                        }).catch(() => {
                            document.getElementById('verify-pass-form').submit();
                        });
                    };

                    // Try back camera first (best for phones/tablets at the gate).
                    try {
                        await scanner.start(
                            { facingMode: 'environment' },
                            { fps: 10, qrbox: 220 },
                            onScanSuccess
                        );
                        msgEl.textContent = 'Point the camera at the visitor\'s QR code.';
                        return;
                    } catch (err) {
                        // Fall through to device-list fallback below (e.g. laptop
                        // webcams / devices with no "environment" camera reject this).
                    }

                    // Fallback: list available cameras and use whichever is found,
                    // preferring one whose label suggests it's a back/rear camera.
                    try {
                        const devices = await Html5Qrcode.getCameras();
                        if (!devices || devices.length === 0) {
                            msgEl.textContent = 'No camera found on this device. Please use the code field instead.';
                            readerEl.style.display = 'none';
                            scanBtn.style.display = 'inline-block';
                            return;
                        }

                        const backCam = devices.find(d => /back|rear|environment/i.test(d.label));
                        const cameraId = (backCam || devices[0]).id;

                        await scanner.start(
                            cameraId,
                            { fps: 10, qrbox: 220 },
                            onScanSuccess
                        );
                        msgEl.textContent = 'Point the camera at the visitor\'s QR code.';
                    } catch (err) {
                        readerEl.style.display = 'none';
                        scanBtn.style.display = 'inline-block';
                        msgEl.textContent = 'Could not access the camera (' + (err.message || err) + '). Please allow camera permission, or type/scan the code manually.';
                    }
                });
            </script>
            @endpush

            @if (request('code'))
                @if ($pass)
                    <table class="table-vip mb-3">
                        <tr><th>Visitor</th><td>{{ $pass->visitor_name }} ({{ ucfirst($pass->visitor_type) }})</td></tr>
                        <tr><th>Contact</th><td>{{ $pass->visitor_contact ?? '-' }}</td></tr>
                        <tr><th>Flat</th><td>{{ $pass->flat->flat_no }}</td></tr>
                        <tr><th>Resident</th><td>{{ $pass->user->name }}</td></tr>
                        <tr><th>Valid Window</th><td>{{ $pass->valid_from->format('d M Y, h:i A') }} - {{ $pass->valid_until->format('d M Y, h:i A') }}</td></tr>
                        <tr>
                            <th>Status</th>
                            <td><span class="badge-vip badge-vip-info">{{ ucfirst(str_replace('_', ' ', $pass->status)) }}</span></td>
                        </tr>
                    </table>

                    @if ($pass->status === 'approved')
                        <form action="{{ route('guard.visitor-passes.check-in', $pass->id) }}" method="POST">
                            @csrf @method('PUT')
                            <button class="btn-vip btn-vip-primary">Check In Visitor</button>
                        </form>
                    @elseif ($pass->status === 'checked_in')
                        <form action="{{ route('guard.visitor-passes.check-out', $pass->id) }}" method="POST">
                            @csrf @method('PUT')
                            <button class="btn-vip btn-vip-secondary">Check Out Visitor</button>
                        </form>
                    @endif
                @else
                    <p class="text-danger">No gate pass found for this code.</p>
                @endif
            @endif
        </div>
    </div>
</div>

@push('page_css')
<link rel="stylesheet" href="{{ asset('css/admin-vip.css') }}">
@endpush
@endsection