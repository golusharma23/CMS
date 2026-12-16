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
                                                <div>• <strong>{{ $entry['by'] ?? 'System' }}</strong> ({{ $entry['at'] ?? '' }}): {{ $entry['message'] ?? '' }}</div>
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
                                        <button type="submit" class="btn btn-sm btn-warning w-100">Cannot Solve — Escalate to Admin</button>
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
@endsection