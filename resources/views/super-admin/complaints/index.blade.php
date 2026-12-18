@extends('theme.index')

@section('content')
@php
    $cmpList = $complaints ?? collect();
    $compMap = $companies ?? collect();
@endphp

<div class="card mb-4" style="border-left: 4px solid #e11d48 !important;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-3">
        <div>
            <span class="badge badge-danger mb-1">Escalation & Audit Feed</span>
            <h4 class="mb-0 font-weight-bold">Platform Complaints Monitor ({{ $cmpList->count() }})</h4>
            <small class="text-muted">Read-only overview of complaints logged across companies</small>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-secondary mr-2">Companies</a>
            <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-dark">Dashboard</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <span>All Complaints</span>
        <input type="text" id="saComplaintSearch" class="form-control form-control-sm" style="max-width: 280px;"
               placeholder="Search subject, status or company...">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="saComplaintsTable">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Subject / Ticket</th>
                        <th>Company</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cmpList as $i => $cmp)
                        @php
                            $compObj = isset($cmp->company_id) ? $compMap->get($cmp->company_id) : null;
                            $cStatus = strtolower((string) ($cmp->status ?? 'open'));
                            $cBadge = match($cStatus) {
                                'resolved', 'closed', 'completed' => 'badge-success',
                                'in_progress', 'assigned', 'escalated' => 'badge-warning',
                                default => 'badge-danger',
                            };
                        @endphp
                        <tr class="sa-cmp-row">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong>{{ $cmp->subject ?? $cmp->title ?? ('Complaint #' . $cmp->id) }}</strong>
                                @if(!empty($cmp->description))
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($cmp->description, 90) }}</div>
                                @endif
                            </td>
                            <td>{{ $compObj->name ?? ($cmp->company_id ? ('Company #' . $cmp->company_id) : 'Unassigned') }}</td>
                            <td><span class="badge {{ $cBadge }}">{{ ucfirst(str_replace('_', ' ', $cStatus)) }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No complaints recorded across companies yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inp = document.getElementById('saComplaintSearch');
    const rows = document.querySelectorAll('#saComplaintsTable tbody tr.sa-cmp-row');
    if (!inp) return;
    inp.addEventListener('input', function () {
        const q = (this.value || '').toLowerCase().trim();
        rows.forEach(r => {
            r.style.display = (!q || r.innerText.toLowerCase().includes(q)) ? '' : 'none';
        });
    });
});
</script>
@endsection