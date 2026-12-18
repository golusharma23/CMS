@extends('theme.index')

@section('content')
    <style>
        .user-dash-wrap .hero-banner {
            background: linear-gradient(95deg, #0f172a 0%, #1d4ed8 100%);
            color: #fff;
            border-radius: 14px;
            padding: 20px 24px;
            margin-bottom: 18px;
        }
        .user-dash-wrap .stat-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 18px 20px;
            height: 100%;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .user-dash-wrap .stat-num {
            font-size: 26px;
            font-weight: 700;
            color: #0f172a;
            line-height: 1.1;
        }
        .user-dash-wrap .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
        }
        .user-dash-wrap .panel-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            overflow: hidden;
            height: 100%;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        }
        .user-dash-wrap .panel-card .card-header {
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            padding: 12px 16px;
        }
        .user-dash-wrap .panel-card .card-body {
            padding: 18px;
        }
        .user-dash-wrap .complaint-desc {
            white-space: pre-line;
            word-break: break-word;
        }
    </style>

    @php
        $currentUser = $user ?? auth()->user();
        $companyName = $company->name
            ?? (\Illuminate\Support\Facades\Schema::hasTable('companies') && !empty($currentUser->company_id)
                ? \App\Models\Company::whereKey($currentUser->company_id)->value('name')
                : null)
            ?? 'Assigned Company';
        $servicesCol = $services ?? collect();
        $complaintsCol = collect($complaints ?? [])
            ->filter(fn ($c) => (int) ($c->user_id ?? 0) === (int) ($currentUser->id ?? 0))
            ->values();
        $tz = 'Asia/Kolkata';
    @endphp

    <div class="user-dash-wrap">
        <div class="hero-banner d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <span class="badge badge-light text-dark mb-1">Active Service Company</span>
                <h4 class="mb-0 text-white font-weight-bold">{{ $companyName }}</h4>
            </div>
            <div class="small text-light mt-2 mt-md-0">
                Logged in as <strong>{{ $currentUser->name ?? 'User' }}</strong>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6 mb-3 mb-md-0">
                <div class="stat-card">
                    <div class="stat-num">{{ $servicesCol->count() }}</div>
                    <div class="stat-label">Available Services</div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="stat-card">
                    <div class="stat-num">{{ $complaintsCol->count() }}</div>
                    <div class="stat-label">My Complaints</div>
                </div>
            </div>
        </div>

        @if(session('error'))
            <div class="alert alert-danger mb-3">{{ session('error') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0 pl-3">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-5 mb-3">
                <div class="panel-card">
                    <div class="card-header">
                        <strong>Raise New Complaint</strong>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('user.complaints.store') }}">
                            @csrf

                            <div class="form-group mb-3">
                                <label for="complaint_type"><strong>Complaint Type *</strong></label>
                                <select id="complaint_type" name="complaint_type" class="form-control" required
                                        onchange="document.getElementById('service_select_wrap').style.display = (this.value === 'service_based') ? 'block' : 'none';">
                                    <option value="service_based" {{ old('complaint_type', 'service_based') === 'service_based' ? 'selected' : '' }}>Service Based</option>
                                    <option value="direct" {{ old('complaint_type') === 'direct' ? 'selected' : '' }}>Direct Complaint</option>
                                </select>
                            </div>

                            <div id="service_select_wrap" class="form-group mb-3"
                                 style="display: {{ old('complaint_type', 'service_based') === 'service_based' ? 'block' : 'none' }};">
                                <label for="service_id"><strong>Select Service *</strong></label>
                                <select id="service_id" name="service_id" class="form-control">
                                    <option value="">-- Choose Service --</option>
                                    @foreach($servicesCol as $svc)
                                        <option value="{{ $svc->id }}" {{ (int) old('service_id') === (int) $svc->id ? 'selected' : '' }}>
                                            {{ $svc->name ?? $svc->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label for="subject"><strong>Subject *</strong></label>
                                <input type="text" id="subject" name="subject" class="form-control"
                                       value="{{ old('subject') }}" placeholder="Short summary of issue" required>
                            </div>

                            <div class="form-group mb-3">
                                <label for="requester_mobile"><strong>Mobile (Optional)</strong></label>
                                <input type="text" id="requester_mobile" name="requester_mobile" class="form-control"
                                       value="{{ old('requester_mobile', $currentUser->mobile ?? '') }}" placeholder="1234567890">
                            </div>

                            <div class="form-group mb-3">
                                <label for="description"><strong>Problem Details *</strong></label>
                                <textarea id="description" name="description" rows="4" class="form-control"
                                          placeholder="Describe the issue clearly (min 10 characters)" required>{{ old('description') }}</textarea>
                            </div>

                            <button type="submit" class="btn btn-primary btn-block font-weight-bold">Submit Complaint</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 mb-3">
                <div class="panel-card">
                    <div class="card-header">
                        <strong>My Complaints & Follow-Through</strong>
                    </div>
                    <div class="card-body">
                        @forelse($complaintsCol as $complaint)
                            @php
                                $rawLog = $complaint->activity_log ?? [];
                                $logs = is_array($rawLog) ? $rawLog : (json_decode($rawLog, true) ?: []);
                                $st = strtolower((string) ($complaint->status ?? 'pending'));
                                $badgeClass = match($st) {
                                    'resolved', 'closed' => 'badge-success',
                                    'cannot_solve' => 'badge-danger',
                                    'in_progress', 'forwarded' => 'badge-primary',
                                    default => 'badge-warning',
                                };
                                $submittedAt = optional($complaint->created_at)->timezone($tz);
                                $solvedAtRaw = $complaint->resolved_at ?? $complaint->closed_at ?? null;
                                $solvedAt = $solvedAtRaw
                                    ? \Illuminate\Support\Carbon::parse($solvedAtRaw)->timezone($tz)
                                    : (in_array($st, ['resolved', 'closed'], true) ? optional($complaint->updated_at)->timezone($tz) : null);
                            @endphp

                            <div class="border rounded p-3 mb-3">
                                <div class="d-flex justify-content-between align-items-start flex-wrap">
                                    <div>
                                        <strong>#{{ $complaint->id }} — {{ $complaint->subject }}</strong>
                                        @if(!empty($complaint->service->name))
                                            <span class="badge badge-secondary ml-1">{{ $complaint->service->name }}</span>
                                        @endif
                                        <div class="small text-muted mt-1 complaint-desc">{{ $complaint->description }}</div>
                                        <div class="small mt-1">
                                            Assigned Employee: <strong>{{ $complaint->technician->name ?? 'Unassigned' }}</strong>
                                        </div>
                                    </div>
                                    <span class="badge {{ $badgeClass }}">{{ strtoupper(str_replace('_', ' ', $st)) }}</span>
                                </div>

                                <div class="small text-muted mt-2">
                                    <span><strong>Submitted:</strong> {{ $submittedAt ? $submittedAt->format('d M Y, h:i A') : '-' }}</span>
                                    <span class="mx-2">|</span>
                                    @if($solvedAt)
                                        <span class="text-success"><strong>Solved:</strong> {{ $solvedAt->format('d M Y, h:i A') }}</span>
                                    @else
                                        <span class="text-warning"><strong>Solved:</strong> Not solved yet</span>
                                    @endif
                                </div>

                                @if(!empty($logs))
                                    <div class="small text-muted mt-2 pt-2 border-top">
                                        <strong>Updates:</strong>
                                        @foreach($logs as $entry)
                                            <div>• <strong>{{ $entry['by'] ?? 'System' }}</strong>: {{ $entry['message'] ?? '' }}</div>
                                        @endforeach
                                    </div>
                                @endif

                                <div class="mt-2 pt-2 border-top">
                                    <button type="button" class="btn btn-sm btn-outline-secondary mr-1"
                                            onclick="document.getElementById('edit-comp-{{ $complaint->id }}').classList.toggle('d-none')">
                                        Edit Complaint
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-primary"
                                            onclick="document.getElementById('followup-comp-{{ $complaint->id }}').classList.toggle('d-none')">
                                        Follow-Up / Reopen
                                    </button>
                                </div>

                                <div id="edit-comp-{{ $complaint->id }}" class="d-none mt-2 p-2 bg-light border rounded">
                                    <form method="POST" action="{{ route('user.complaints.update', $complaint->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="form-group mb-2">
                                            <input type="text" name="subject" class="form-control form-control-sm" value="{{ $complaint->subject }}" required>
                                        </div>
                                        <div class="form-group mb-2">
                                            <textarea name="description" rows="2" class="form-control form-control-sm" required>{{ $complaint->description }}</textarea>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-success">Save Changes</button>
                                    </form>
                                </div>

                                <div id="followup-comp-{{ $complaint->id }}" class="d-none mt-2 p-2 bg-light border rounded">
                                    <form method="POST" action="{{ route('user.complaints.followUp', $complaint->id) }}">
                                        @csrf
                                        <div class="form-group mb-2">
                                            <textarea name="message" rows="2" class="form-control form-control-sm" placeholder="Add follow-up note..." required></textarea>
                                        </div>
                                        <div class="form-check mb-2">
                                            <input class="form-check-input" type="checkbox" name="reopen" value="1" id="reopen_{{ $complaint->id }}">
                                            <label class="form-check-label small" for="reopen_{{ $complaint->id }}">Mark complaint as Reopened</label>
                                        </div>
                                        <button type="submit" class="btn btn-sm btn-primary">Post Follow-Up</button>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <div class="text-center text-muted py-5">No complaints submitted yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection