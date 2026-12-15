@extends('theme.index')

@section('content')
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <strong>Companies & Status Control</strong>
                <a href="{{ route('super-admin.companies.create') }}" class="btn btn-primary btn-sm">
                    <i class="fa fa-plus"></i> Create Company
                </a>
            </div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-4">
                        <input type="text" id="companySearchInput" class="form-control form-control-sm" placeholder="Search company name, code or email...">
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0" id="companiesTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Company</th>
                                <th>Code</th>
                                <th>Contact</th>
                                <th>Status</th>
                                <th style="width: 220px;">Change Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($companies as $index => $company)
                                <tr class="company-row">
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <a href="{{ route('super-admin.companies.show', $company->id) }}">
                                            <strong>{{ $company->name }}</strong>
                                        </a>
                                    </td>
                                    <td>{{ $company->company_code ?? $company->code ?? '-' }}</td>
                                    <td>
                                        <div>{{ $company->contact_email ?? $company->email ?? '-' }}</div>
                                        <small class="text-muted">{{ $company->contact_phone ?? $company->phone ?? $company->mobile ?? '-' }}</small>
                                    </td>
                                    <td>
                                        @php
                                            $badgeClass = match($company->status) {
                                                'active' => 'badge-success',
                                                'suspended' => 'badge-danger',
                                                default => 'badge-secondary',
                                            };
                                        @endphp
                                        <span class="badge {{ $badgeClass }}">{{ ucfirst($company->status) }}</span>
                                    </td>
                                    <td>
                                        <form action="{{ route('super-admin.companies.status', $company->id) }}" method="POST" class="d-flex">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" class="form-control form-control-sm mr-2">
                                                <option value="active" {{ $company->status === 'active' ? 'selected' : '' }}>Active</option>
                                                <option value="inactive" {{ $company->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                                                <option value="suspended" {{ $company->status === 'suspended' ? 'selected' : '' }}>Suspended</option>
                                            </select>
                                            <button type="submit" class="btn btn-dark btn-sm">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        No companies created yet. Click <strong>Create Company</strong> to add one.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('companySearchInput');
    const rows = document.querySelectorAll('#companiesTable tbody tr.company-row');

    if (!searchInput) return;

    searchInput.addEventListener('input', function () {
        const query = (this.value || '').toLowerCase().trim();
        rows.forEach(row => {
            const matches = !query || row.innerText.toLowerCase().includes(query);
            row.style.display = matches ? '' : 'none';
        });
    });
});
</script>
@endsection
