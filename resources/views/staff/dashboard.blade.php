@extends('theme.index')

@section('content')
    <div class="card mb-3">
        <div class="card-body d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong>{{ $staff->name }}</strong>
                <span class="text-muted">({{ $staff->designation ?? 'Employee' }})</span>
            </div>
            <div>
                <span class="small text-muted mr-1">My Declared Field(s):</span>
                @forelse($declaredServices ?? [] as $ds)
                    <span class="badge badge-primary mr-1">{{ $ds->name ?? $ds->title }}</span>
                @empty
                    <span class="badge badge-secondary">General</span>
                @endforelse
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <strong>My Assigned Problems ({{ isset($complaints) ? $complaints->count() : 0 }})</strong>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>User & Problem Details</th>
                            <th>Status</th>
                            <th>Employee Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints ?? [] as $item)
                            @php
                                $rawLog = $item->activity_log ?? [];
                                $logs = is_array($rawLog) ? $rawLog : (json_decode($rawLog, true) ?: []);
                            @endphp
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>
                                    <strong>{{ $item->subject }}</strong>
                                    @if(!empty($item->service->name))
                                        <span class="badge badge-secondary ml-1">{{ $item->service->name }}</span>
                                    @endif
                                    <div class="small text-muted mt-1">{{ $item->description }}</div>
                                    <div class="small mt-2">
                                        <strong>User:</strong> {{ $item->user->name ?? $item->requester_name ?? '-' }}
                                        | <strong>Email:</strong> {{ $item->user->email ?? $item->requester_email ?? '-' }}
                                        @if(!empty($item->requester_mobile))
                                            | <strong>Phone:</strong> {{ $item->requester_mobile }}
                                        @endif
                                    </div>
                                    @if(!empty($logs))
                                        <div class="small text-muted mt-2">
                                            <strong>Activity / Follow-ups:</strong>
                                            @foreach($logs as $entry)
                                                <div>� <strong>{{ $entry['by'] ?? 'System' }}</strong> ({{ $entry['at'] ?? '' }}): {{ $entry['message'] ?? '' }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $item->status ?? 'pending')) }}</span>
                                </td>
                                <td style="min-width: 260px;">
                                    <form method="POST" action="{{ route('staff.complaints.status', $item->id) }}" class="mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="staff_note" class="form-control form-control-sm mb-1" placeholder="Work note...">
                                        <div class="input-group input-group-sm">
                                            <select name="status" class="form-control">
                                                <option value="in_progress" {{ $item->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                                                <option value="resolved" {{ $item->status === 'resolved' ? 'selected' : '' }}>Solved / Resolved</option>
                                            </select>
                                            <button type="submit" class="btn btn-primary">Save</button>
                                        </div>
                                    </form>

                                    <form method="POST" action="{{ route('staff.complaints.escalate', $item->id) }}">
                                        @csrf
                                        <input type="text" name="reason" class="form-control form-control-sm mb-1"
                                               placeholder="Why cannot solve? (Action for Company Admin)" required>
                                        <button type="submit" class="btn btn-sm btn-warning w-100">Cannot Solve � Escalate to Admin</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No problems assigned to you yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<div class="card mt-4 shadow-sm border-0" id="resolved-history-card">
    <div class="card-header bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <div class="d-flex align-items-center gap-2">
            <strong>Resolved History ({{ isset($resolvedComplaints) ? $resolvedComplaints->count() : 0 }})</strong>
            <span class="badge bg-light text-secondary border">Read-Only</span>
        </div>
        <div class="d-flex align-items-center gap-2 small">
            <span class="text-muted" id="live-ist-clock">IST: Loading...</span>
            <button type="button" class="btn btn-sm btn-outline-secondary" id="toggle-live-poll" data-active="1">
                Auto-Sync: ON (15s)
            </button>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 90px;">DEV SEQ</th>
                        <th>USER & PROBLEM DETAILS</th>
                        <th style="width: 130px;">STATUS</th>
                        <th style="width: 220px;">TIMESTAMPS (IST)</th>
                        <th>MY ACTIONS & TIME LOG</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($resolvedComplaints ?? [] as $item)
                        @php
                            $rawLog = $item->activity_log ?? [];
                            if (is_string($rawLog)) {
                                $decoded = json_decode($rawLog, true);
                                $logs = is_array($decoded) ? $decoded : [];
                            } elseif (is_array($rawLog)) {
                                $logs = $rawLog;
                            } else {
                                $logs = [];
                            }
                            $staffNameLower = strtolower(trim($staff->name ?? ''));
                            $myLogs = array_values(array_filter($logs, function ($entry) use ($staffNameLower) {
                                $by = strtolower(trim((string) ($entry['by'] ?? '')));
                                return $staffNameLower !== '' && (str_contains($by, $staffNameLower) || str_contains($staffNameLower, $by));
                            }));
                            $devSeq = $item->developer_seq ?? $loop->iteration;
                            $devTotal = isset($resolvedComplaints) ? $resolvedComplaints->count() : 0;
                        @endphp
                        <tr>
                            <td>
                                <strong>#{{ $devSeq }}</strong>
                                <div class="small text-muted">of {{ $devTotal }}</div>
                                <div class="text-muted small">DB #{{ $item->id }}</div>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->subject ?? 'Complaint' }}</div>
                                <div class="small text-muted mb-1">{{ $item->description }}</div>
                                <div class="small">
                                    <strong>User:</strong> {{ $item->requester_name ?? optional($item->user)->name ?? 'N/A' }}
                                    @if(!empty($item->requester_email ?? optional($item->user)->email))
                                        <span class="text-muted">({{ $item->requester_email ?? optional($item->user)->email }})</span>
                                    @endif
                                </div>
                                <div class="small">
                                    <strong>Service:</strong> {{ optional($item->service)->name ?? 'General' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info text-dark">RESOLVED</span>
                                <div class="small text-muted mt-1">Read-Only</div>
                            </td>
                            <td class="small">
                                <div><strong>Created:</strong> {{ optional($item->created_at)->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') ?? '-' }}</div>
                                <div><strong>Resolved:</strong> {{ optional($item->updated_at)->timezone('Asia/Kolkata')->format('d M Y, h:i:s A') ?? '-' }}</div>
                            </td>
                            <td class="small">
                                @if(!empty($item->escalation_note))
                                    <div class="mb-1"><strong>Note:</strong> {{ $item->escalation_note }}</div>
                                @endif
                                @if(count($myLogs) > 0)
                                    <ul class="list-unstyled mb-0">
                                        @foreach($myLogs as $i => $entry)
                                            <li class="mb-1">
                                                <span class="text-muted">[{{ $entry['at'] ?? '-' }}]</span>
                                                {{ $entry['message'] ?? '' }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-muted">Marked resolved.</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">No resolved complaints yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function () {
    const clockEl = document.getElementById('live-ist-clock');
    const toggleBtn = document.getElementById('toggle-live-poll');
    let pollEnabled = true;

    function tickClock() {
        if (!clockEl) return;
        const now = new Date();
        const formatted = now.toLocaleString('en-IN', {
            timeZone: 'Asia/Kolkata',
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit',
            hour12: true
        });
        clockEl.textContent = 'Live IST: ' + formatted;
    }

    tickClock();
    setInterval(tickClock, 1000);

    let lastCounts = null;
    async function pollDashboard() {
        if (!pollEnabled) return;
        try {
            const res = await fetch(window.location.href, {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            if (!res.ok) return;
            const data = await res.json();
            const sig = `${data.active_count}|${data.resolved_count}`;
            if (lastCounts !== null && lastCounts !== sig) {
                window.location.reload();
                return;
            }
            lastCounts = sig;
        } catch (e) {}
    }

    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            pollEnabled = !pollEnabled;
            toggleBtn.textContent = pollEnabled ? 'Auto-Sync: ON (15s)' : 'Auto-Sync: OFF';
            toggleBtn.classList.toggle('btn-outline-secondary', pollEnabled);
            toggleBtn.classList.toggle('btn-warning', !pollEnabled);
        });
    }

    setInterval(pollDashboard, 15000);
})();
</script>

@endsection
