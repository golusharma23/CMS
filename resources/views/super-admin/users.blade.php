@extends('theme.index')

@section('content')
<div class="card">
    <div class="card-header">
        <strong>All Users Across Companies ({{ isset($users) ? $users->count() : 0 }})</strong>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Company</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users ?? [] as $u)
                        <tr>
                            <td>{{ $u->id }}</td>
                            <td>
                                <strong>{{ $u->name }}</strong>
                                @if(!empty($u->employee_id))<span class="badge badge-dark ml-1">{{ $u->employee_id }}</span>@endif
                            </td>
                            <td>{{ $u->email }}</td>
                            <td><span class="badge badge-info">{{ strtoupper($u->role ?? 'user') }}</span></td>
                            <td>{{ $companies[$u->company_id] ?? ('Company #' . ($u->company_id ?? '-')) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">No users found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection