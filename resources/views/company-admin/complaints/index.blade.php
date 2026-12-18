@extends('theme.index')

@section('content')
    <div class="card">
        <div class="card-header">
            <strong>Company Complaints & Escalations</strong>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Problem & User</th>
                            <th>Status</th>
                            <th>Assign / Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($complaints ?? [] as $item)
                            @php
                                $rawLog = $item->activity_log ?? [];
                                $logs = is_array($rawLog) ? $rawLog : (json_decode($rawLog, true) ?: []);
                                $targetServiceId = (int) ($item->service_id ?? 0);
                            @endphp
                            <tr class="{{ ($item->status === 'cannot_solve') ? 'table-warning' : '' }}">
                                <td>{{ $item->id }}</td>
                                <td>
                                    <strong>{{ $item->subject }}</strong>
                                    @if(!empty($item->service->name))
                                        <span class="badge badge-secondary">{{ $item->service->name }}</span>
                                    @endif
                                    <div class="small text-muted mt-1">{{ $item->description }}</div>
                                    <div class="small mt-1">
                                        <strong>User:</strong> {{ $item->user->name ?? $item->requester_name ?? '-' }}
                                        ({{ $item->user->email ?? $item->requester_email ?? '-' }})
                                    </div>
                                    @if(!empty($item->escalation_note) && $item->status === 'cannot_solve')
                                        <div class="alert alert-danger py-1 px-2 small mt-2 mb-1">
                                            <strong>Employee Escalation Note:</strong> {{ $item->escalation_note }}
                                        </div>
                                    @endif
                                    @if(!empty($logs))
                                        <div class="small text-muted mt-1">
                                            <strong>Activity / Follow-ups:</strong>
                                            @foreach($logs as $entry)
                                                <div>� <strong>{{ $entry['by'] ?? 'System' }}</strong> ({{ $entry['at'] ?? '' }}): {{ $entry['message'] ?? '' }}</div>
                                            @endforeach
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $item->status ?? 'pending')) }}</span>
                                    <div class="small text-muted mt-1">
                                        Employee: <strong>{{ $item->technician->name ?? 'Unassigned' }}</strong>
                                    </div>
                                </td>
                                <td style="min-width: 280px;">
                                    @php
                                            $itemStatus = strtolower((string) ($item->status ?? ''));
                                            $isResolvedOrClosed = in_array($itemStatus, ['resolved', 'closed'], true);
                                        @endphp
                                        @if(!$isResolvedOrClosed)
<form method="POST" action="{{ route('company-admin.complaints.assign', $item->id) }}" class="mb-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="technician_id" class="form-control form-control-sm mb-1" required>
                                            <option value="">-- Select Employee (Declared Field) --</option>
                                            @foreach($employees ?? [] as $emp)
                                                @php
                                                    $empSvcs = $employeeServicesMap[$emp->id] ?? [];
                                                    $empSvcIds = array_column($empSvcs, 'id');
                                                    $empSvcNames = array_column($empSvcs, 'name');
                                                    $isMatch = $targetServiceId > 0 && in_array($targetServiceId, $empSvcIds);
                                                    $labelField = !empty($empSvcNames) ? implode(', ', $empSvcNames) : 'General';
                                                @endphp
                                                <option value="{{ $emp->id }}" {{ (int)$item->technician_id === (int)$emp->id ? 'selected' : '' }}>
                                                    {{ $isMatch ? '? ' : '' }}{{ $emp->name }} [{{ $labelField }}]
                                                </option>
                                            @endforeach
                                        </select>
                                        <input type="text" name="admin_note" class="form-control form-control-sm mb-1" placeholder="Action / instruction note...">
                                        <button type="submit" class="btn btn-sm btn-primary w-100">Assign / Re-assign</button>
                                    </form>
                                        @else
                                            <div class="alert alert-secondary py-1 px-2 small mb-2">
                                                <strong>Resolved / Locked:</strong> Re-assign hidden until reopened.
                                            </div>
                                        @endif

                                    <form method="POST" action="{{ route('company-admin.complaints.status', $item->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="input-group input-group-sm">
                                            <select name="status" class="form-control">
                                                @foreach(['pending','in_progress','cannot_solve','resolved','reopened','closed'] as $st)
                                                    <option value="{{ $st }}" {{ $item->status === $st ? 'selected' : '' }}>{{ $st }}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="btn btn-dark">Update</button>
                                        </div>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">No complaints found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection