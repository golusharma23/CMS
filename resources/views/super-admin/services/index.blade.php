@extends('theme.index')

@section('content')
@php
    $svcList = $services ?? collect();
    $compMap = $companies ?? collect();
@endphp

<div class="card mb-4" style="border-left: 4px solid #1d4ed8 !important;">
    <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-3">
        <div>
            <span class="badge badge-primary mb-1">Catalog Overview</span>
            <h4 class="mb-0 font-weight-bold">Platform Services Directory ({{ $svcList->count() }})</h4>
            <small class="text-muted">View all services configured across registered companies</small>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('super-admin.companies.index') }}" class="btn btn-sm btn-outline-primary mr-2">Companies</a>
            <a href="{{ route('super-admin.dashboard') }}" class="btn btn-sm btn-dark">Dashboard</a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
        <span>All Services</span>
        <input type="text" id="saServiceSearch" class="form-control form-control-sm" style="max-width: 280px;"
               placeholder="Search service or company...">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
                @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
        </div>
    @endif
    @if(session('error') || $errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') ?? $errors->first() }}
            <button type="button" class="close" data-dismiss="alert"><span>×</span></button>
        </div>
    @endif
    <div class="mb-3 d-flex justify-content-end">
        <button type="button" class="btn btn-sm btn-primary font-weight-bold" data-toggle="modal" data-target="#saAddServiceModal">+ Add Service</button>
    </div>
<table class="table table-hover mb-0" id="saServicesTable">
                <thead class="thead-light">
                    <tr>
                        <th>#</th>
                        <th>Service</th>
                        <th>Company</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($svcList as $i => $svc)
                        @php
                            $compObj = isset($svc->company_id) ? $compMap->get($svc->company_id) : null;
                        @endphp
                        <tr class="sa-svc-row">
                            <td>{{ $i + 1 }}</td>
                            <td>
                                <strong>{{ $svc->name ?? $svc->title ?? ('Service #' . $svc->id) }}</strong>
                                @if(!empty($svc->description))
                                    <div class="small text-muted">{{ \Illuminate\Support\Str::limit($svc->description, 90) }}</div>
                                @endif
                            </td>
                            <td>{{ $compObj->name ?? ($svc->company_id ? ('Company #' . $svc->company_id) : 'Unassigned') }}</td>
                            <td>
                                @php $st = strtolower((string) ($svc->status ?? 'active')); @endphp
                                <span class="badge {{ $st === 'active' || $st === '1' ? 'badge-success' : 'badge-secondary' }}">
                                    {{ is_bool($svc->status ?? null) ? ($svc->status ? 'Active' : 'Inactive') : ucfirst((string) ($svc->status ?? 'Active')) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">No services found in database.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const inp = document.getElementById('saServiceSearch');
    const rows = document.querySelectorAll('#saServicesTable tbody tr.sa-svc-row');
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
<div class="modal fade" id="saAddServiceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form method="POST" action="{{ route('super-admin.services.store') }}" class="modal-content">
            @csrf
            <div class="modal-header"><h5 class="modal-title font-weight-bold">Add Service</h5><button type="button" class="close" data-dismiss="modal"><span>×</span></button></div>
            <div class="modal-body">
                <div class="form-group"><label>Name</label><input type="text" name="name" class="form-control" required></div>
                <div class="form-group"><label>Company</label><select name="company_id" class="form-control"><option value="">Unassigned</option>@foreach(($compMap ?? collect()) as $cid => $cObj)<option value="{{ $cid }}">{{ $cObj->name ?? ('Company #' . $cid) }}</option>@endforeach</select></div>
                <div class="form-group"><label>Status</label><select name="status" class="form-control"><option value="active">active</option><option value="inactive">inactive</option></select></div>
                <div class="form-group"><label>Description</label><textarea name="description" rows="3" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Create</button></div>
        </form>
    </div>
</div>
<div class="modal fade" id="saEditServiceModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <form id="saEditServiceForm" method="POST" action="" class="modal-content">
            @csrf
            @method('PATCH')
            <div class="modal-header"><h5 class="modal-title font-weight-bold">Edit Service</h5><button type="button" class="close" data-dismiss="modal"><span>×</span></button></div>
            <div class="modal-body">
                <div class="form-group"><label>Name</label><input type="text" name="name" id="esName" class="form-control" required></div>
                <div class="form-group"><label>Company</label><select name="company_id" id="esCompanyId" class="form-control"><option value="">Unassigned</option>@foreach(($compMap ?? collect()) as $cid => $cObj)<option value="{{ $cid }}">{{ $cObj->name ?? ('Company #' . $cid) }}</option>@endforeach</select></div>
                <div class="form-group"><label>Status</label><select name="status" id="esStatus" class="form-control"><option value="active">active</option><option value="inactive">inactive</option></select></div>
                <div class="form-group"><label>Description</label><textarea name="description" id="esDescription" rows="3" class="form-control"></textarea></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary btn-sm">Save Changes</button></div>
        </form>
    </div>
</div>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.sa-edit-svc-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const id = btn.getAttribute('data-id');
            const form = document.getElementById('saEditServiceForm');
            if (form && id) form.action = '/super-admin/services/' + encodeURIComponent(id);
            document.getElementById('esName').value = btn.getAttribute('data-name') || '';
            document.getElementById('esCompanyId').value = btn.getAttribute('data-company-id') || '';
            document.getElementById('esStatus').value = btn.getAttribute('data-status') || 'active';
            document.getElementById('esDescription').value = btn.getAttribute('data-description') || '';
            if (window.jQuery && typeof window.jQuery.fn.modal === 'function') {
                window.jQuery('#saEditServiceModal').modal('show');
            }
        });
    });
});
</script>