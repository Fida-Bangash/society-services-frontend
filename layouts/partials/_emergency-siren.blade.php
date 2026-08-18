<!-- Emergency Siren / Alert widget: included once in layouts/app.blade.php -->
<div class="modal fade" id="emergencySirenModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form id="emergencySirenForm" method="POST" action="{{ route('emergency-alerts.trigger') }}">
                @csrf
                <div class="modal-header bg-danger">
                    <h5 class="modal-title text-white"><i class="fas fa-bell"></i> Trigger Emergency Alert</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label>Society</label>
                        <select name="society_id" class="form-control">
                            <option value="">-- Auto-detect from my flat --</option>
                            @foreach(getSocieties() as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Flat</label>
                        <select name="flat_id" class="form-control">
                            <option value="">-- Auto-detect from my flat --</option>
                            @foreach(getFlats() as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Emergency Type</label>
                        <select name="type" class="form-control" required>
                            <option value="fire">Fire</option>
                            <option value="medical">Medical</option>
                            <option value="security">Security</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Message (optional)</label>
                        <input type="text" name="message" class="form-control" maxlength="255" placeholder="e.g. Smoke in Block B stairwell">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger"><i class="fas fa-bullhorn"></i> Sound Alert Now</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="emergencyBanner" class="d-none" style="position:fixed;top:0;left:0;right:0;z-index:9999;background:#dc3545;color:#fff;padding:12px 20px;text-align:center;font-weight:bold;">
    <span id="emergencyBannerText"></span>
    <button type="button" class="btn btn-light btn-sm ml-3" id="emergencyResolveBtn" data-id="">Mark Resolved</button>
    <button type="button" class="btn btn-outline-light btn-sm ml-2" id="emergencyDismissBtn">Dismiss</button>
</div>

<!-- One-time banner telling users to click anywhere if audio hasn't unlocked yet -->
<div id="audioUnlockHint" class="d-none" style="position:fixed;bottom:16px;right:16px;z-index:9998;background:#212529;color:#fff;padding:10px 16px;border-radius:6px;font-size:13px;box-shadow:0 2px 8px rgba(0,0,0,.3);cursor:pointer;">
    🔊 Click anywhere to enable emergency siren audio
</div>

<script>
(function () {
    const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
    const isAdmin = @json(auth()->check() && auth()->user()->role?->slug === 'admin');

    let audioCtx = null;
    let audioUnlocked = false;

    // Tracks which alert IDs have already had their siren played, so the
    // poll() below (every 5s) never re-plays the siren for an alert
    // that's already sounded once. The banner itself stays visible until
    // the alert is resolved — only the AUDIO is one-time.
    //
    // Stored in sessionStorage (not just a JS variable) because this is a
    // classic Laravel blade app — navigating to any other page does a
    // full page reload, which would otherwise wipe an in-memory Set and
    // make the siren think it's hearing the alert for the first time
    // again on every single page. sessionStorage survives page loads
    // within the same browser tab, and clears itself when the tab/browser
    // closes, which is exactly the "once per alert, this session" behavior
    // we want.
    const PLAYED_IDS_KEY = 'emergencySirenPlayedIds';

    function getPlayedAlertIds() {
        try {
            return new Set(JSON.parse(sessionStorage.getItem(PLAYED_IDS_KEY) || '[]'));
        } catch (e) {
            return new Set();
        }
    }

    function markAlertPlayed(id) {
        const ids = getPlayedAlertIds();
        ids.add(id);
        try {
            sessionStorage.setItem(PLAYED_IDS_KEY, JSON.stringify([...ids]));
        } catch (e) { /* storage unavailable — worst case it may replay once */ }
    }

    // Set right before we play the siren directly from the submit handler
    // (so the triggering user hears it instantly, tied to their click).
    // When poll() then fetches the freshly-saved alert back, this tells
    // showBanner() "don't play again, this one already sounded".
    let pendingLocalTriggerPlayed = false;

    // ---------------------------------------------------------------
    // AUDIO UNLOCK
    // Browsers refuse to start/resume an AudioContext unless it happens
    // inside a real user gesture (click / keydown / touchstart). Our
    // poll() runs every 5s with NO user gesture, so without this,
    // any user who hasn't personally clicked something on the page
    // will NEVER hear the siren, even though the banner still shows.
    // We unlock once (on the very first interaction anywhere on the
    // page) and reuse the same AudioContext for every future call,
    // including the ones triggered automatically by poll().
    // ---------------------------------------------------------------
    function ensureAudioCtx() {
        if (!audioCtx) {
            audioCtx = new (window.AudioContext || window.webkitAudioContext)();
        }
        return audioCtx;
    }

    function markUnlocked() {
        audioUnlocked = true;
        document.getElementById('audioUnlockHint').classList.add('d-none');
    }

    function unlockAudio() {
        if (audioUnlocked) return;
        const ctx = ensureAudioCtx();
        ctx.resume().then(markUnlocked).catch(() => {});
    }

    document.addEventListener('click', unlockAudio);
    document.addEventListener('keydown', unlockAudio);
    document.addEventListener('touchstart', unlockAudio);

    // ---------------------------------------------------------------
    // SIREN — a single continuous tone that smoothly wails up and down
    // (like a real civil-defense / community warning siren), instead
    // of choppy on/off beeps.
    // ---------------------------------------------------------------
    let sirenOsc = null;
    let sirenGain = null;
    let sirenWailTimeout = null;

    function startOscillator(ctx) {
        sirenOsc = ctx.createOscillator();
        sirenGain = ctx.createGain();
        sirenOsc.type = 'sawtooth';
        sirenGain.gain.setValueAtTime(0.001, ctx.currentTime);
        sirenGain.gain.linearRampToValueAtTime(0.18, ctx.currentTime + 0.5);
        sirenOsc.connect(sirenGain).connect(ctx.destination);
        sirenOsc.start();

        const LOW = 420;
        const HIGH = 1000;
        const SWEEP_SECONDS = 2.2;

        // ONE wail cycle only: low -> high -> low, then auto-stop.
        // (Previously this recursed with setTimeout forever, which is why
        // the siren kept blaring until the alert was resolved. Now it
        // sounds once per trigger, no matter who triggered it or what
        // role they have.)
        const now = ctx.currentTime;
        sirenOsc.frequency.setValueAtTime(LOW, now);
        sirenOsc.frequency.linearRampToValueAtTime(HIGH, now + SWEEP_SECONDS);
        sirenOsc.frequency.linearRampToValueAtTime(LOW, now + SWEEP_SECONDS * 2);

        sirenWailTimeout = setTimeout(() => {
            stopSiren();
        }, SWEEP_SECONDS * 2 * 1000);
    }

    function playSiren() {
        if (sirenOsc) return; // already playing
        const ctx = ensureAudioCtx();

        if (ctx.state === 'suspended') {
            // Try to resume (works if this call is itself inside a user
            // gesture, e.g. the submit handler). If the browser still
            // blocks it because there was truly no gesture (e.g. this
            // came from the automatic poll() on a page nobody has
            // touched yet), show the hint so the user can unlock manually.
            ctx.resume().then(() => {
                markUnlocked();
                startOscillator(ctx);
            }).catch(() => {
                document.getElementById('audioUnlockHint').classList.remove('d-none');
            });
        } else {
            startOscillator(ctx);
        }
    }

    function stopSiren() {
        if (sirenWailTimeout) {
            clearTimeout(sirenWailTimeout);
            sirenWailTimeout = null;
        }
        if (sirenOsc) {
            const ctx = audioCtx;
            const now = ctx.currentTime;
            sirenGain.gain.cancelScheduledValues(now);
            sirenGain.gain.setValueAtTime(sirenGain.gain.value, now);
            sirenGain.gain.linearRampToValueAtTime(0.0001, now + 0.3);
            sirenOsc.stop(now + 0.35);
            sirenOsc = null;
            sirenGain = null;
        }
    }

    // Banner + siren are shown to EVERY logged-in user (Admin, Resident,
    // Guard, Staff) whenever there is an active alert — this is a real
    // broadcast, checked every few seconds. The alert can only ever be
    // created via the form above, which asks WHY the siren is being
    // sounded, so everyone who hears it can see the reason.
    function showBanner(alert) {
        document.getElementById('emergencyBannerText').textContent =
            `EMERGENCY (${alert.type.toUpperCase()}) — ${alert.message || 'No details given'} — reported by ${alert.triggered_by}${alert.flat ? ' (Flat ' + alert.flat + ')' : ''}`;
        const resolveBtn = document.getElementById('emergencyResolveBtn');
        resolveBtn.dataset.id = alert.id;
        resolveBtn.style.display = isAdmin ? 'inline-block' : 'none';
        document.getElementById('emergencyBanner').classList.remove('d-none');

        // Play the siren once per alert only — checked against
        // sessionStorage so it also survives navigating to a different
        // page (see getPlayedAlertIds/markAlertPlayed above). The banner
        // keeps showing (visually) until the alert is resolved/dismissed,
        // but the audio itself must not repeat.
        if (!getPlayedAlertIds().has(alert.id)) {
            markAlertPlayed(alert.id);
            if (pendingLocalTriggerPlayed) {
                // Already played instantly in the submit handler below —
                // just mark it as played, don't play a second time.
                pendingLocalTriggerPlayed = false;
            } else {
                playSiren();
            }
        }
    }

    function hideBanner() {
        document.getElementById('emergencyBanner').classList.add('d-none');
        stopSiren();
    }

    function poll() {
        fetch('{{ route('emergency-alerts.active') }}', { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(data => {
                const alerts = data.alerts || [];
                if (alerts.length > 0) {
                    showBanner(alerts[0]);
                } else {
                    hideBanner();
                }
            })
            .catch(e => console.error('emergency-alerts poll failed:', e));
    }

    document.getElementById('emergencySirenForm').addEventListener('submit', function (e) {
        e.preventDefault();

        // Duplicate-submission guard: ignore any submit while a request is
        // already in flight (double-click, double-tap on mobile, etc).
        const submitBtn = this.querySelector('button[type="submit"]');
        if (this.dataset.submitting === '1') return;
        this.dataset.submitting = '1';
        const originalBtnHtml = submitBtn.innerHTML;
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Sending…';

        unlockAudio();  // this click is a real user gesture — unlock for good
        playSiren();    // fire immediately, tied directly to this click (plays ONCE)
        pendingLocalTriggerPlayed = true; // tell showBanner() not to replay it via poll()
        const formData = new FormData(this);
        fetch('{{ route('emergency-alerts.trigger') }}', {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': csrfToken, 'X-Requested-With': 'XMLHttpRequest' },
            body: formData,
        }).then(r => {
            if (!r.ok) throw new Error('Request failed with status ' + r.status);
            const modalEl = document.getElementById('emergencySirenModal');
            bootstrap.Modal.getOrCreateInstance(modalEl).hide();
            this.reset();
            poll(); // pulls the saved alert back so the banner shows the real details
        })
        .catch(e => {
            console.error('emergency-alerts trigger failed:', e);
            // Stop the siren FIRST — a native alert() blocks the JS main
            // thread, which would otherwise freeze the pending stopSiren()
            // timer and leave the tone stuck playing at a flat pitch until
            // the dialog is dismissed.
            stopSiren();
            pendingLocalTriggerPlayed = false;
            alert('Could not send the emergency alert. Please try again.');
        })
        .finally(() => {
            this.dataset.submitting = '0';
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalBtnHtml;
        });
    });

    document.getElementById('emergencyResolveBtn').addEventListener('click', function () {
        const id = this.dataset.id;
        if (!id) return;
        fetch(`/emergency-alerts/${id}/resolve`, {
            method: 'PUT',
            headers: {
                'X-CSRF-TOKEN': csrfToken,
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            },
        }).then(() => poll())
          .catch(e => console.error('emergency-alerts resolve failed:', e));
    });

    document.getElementById('emergencyDismissBtn').addEventListener('click', function () {
        hideBanner();
    });

    document.getElementById('audioUnlockHint').addEventListener('click', unlockAudio);

    // Broadcast check — every 5 seconds, every logged-in user (any role)
    // finds out if someone triggered an alert, and hears the siren.
    setInterval(poll, 5000);
    poll();
})();
</script>