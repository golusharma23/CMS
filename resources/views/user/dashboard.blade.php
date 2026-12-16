@extends('theme.index')

@section('content')
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-1">
                            <i class="pe-7f-config"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">{{ isset($services) ? $services->count() : 0 }}</div>
                                <div class="stat-heading">Available Services</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="stat-widget-five">
                        <div class="stat-icon dib flat-color-3">
                            <i class="pe-7f-tools"></i>
                        </div>
                        <div class="stat-content">
                            <div class="text-left dib">
                                <div class="stat-text">{{ isset($complaints) ? $complaints->count() : 0 }}</div>
                                <div class="stat-heading">My Complaints</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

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

    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <strong>Raise New Complaint</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('user.complaints.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="complaint_type"><strong>Complaint Type *</strong></label>
                            <select id="complaint_type" name="complaint_type" class="form-control">
                                <option value="service_based" {{ old('complaint_type', 'service_based') === 'service_based' ? 'selected' : '' }}>Service Based</option>
                                <option value="direct" {{ old('complaint_type') === 'direct' ? 'selected' : '' }}>Direct Complaint</option>
                            </select>
                        </div>

                        <div id="service_select_wrap" class="form-group mb-2"
                             style="display: {{ old('complaint_type', 'service_based') === 'service_based' ? 'block' : 'none' }};">
                            <label for="service_id"><strong>Select Service *</strong></label>
                            <select id="service_id" name="service_id" class="form-control">
                                <option value="" data-hint="" data-sla="">-- Choose Service --</option>
                                @foreach($services ?? [] as $svc)
                                    <option value="{{ $svc->id }}"
                                            data-hint="{{ $svc->info_hint ?? '' }}"
                                            data-sla="{{ $svc->sla_hours ?? '' }}"
                                            {{ (int)old('service_id') === (int)$svc->id ? 'selected' : '' }}>
                                        {{ $svc->name ?? $svc->title }}
                                    </option>
                                @endforeach
                            </select>
                            <div id="service_hint_box" class="alert alert-info py-2 px-3 small mt-2 mb-0 d-none"></div>
                        </div>

                        <div class="form-group mb-2">
                            <label for="subject"><strong>Subject *</strong></label>
                            <input type="text" id="subject" name="subject" class="form-control"
                                   value="{{ old('subject') }}" placeholder="Short summary of issue" required>
                        </div>

                        <div class="form-group mb-2">
                            <label for="requester_mobile"><strong>Mobile (Optional)</strong></label>
                            <input type="text" id="requester_mobile" name="requester_mobile" class="form-control"
                                   value="{{ old('requester_mobile', $user->mobile ?? '') }}" placeholder="e.g. 9876543210">
                        </div>

                        <div class="form-group mb-3">
                            <label for="description"><strong>Problem Details *</strong></label>
                            <textarea id="description" name="description" rows="3" class="form-control"
                                      placeholder="Describe the issue clearly (min 10 characters)" required>{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Submit Complaint</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <strong>My Complaints & Follow-Through</strong>
                </div>
                <div class="card-body">
                    @forelse($complaints ?? [] as $complaint)
                        @php
                            $rawLog = $complaint->activity_log ?? [];
                            $logs = is_array($rawLog) ? $rawLog : (json_decode($rawLog, true) ?: []);
                        @endphp
                        <div class="border rounded p-3 mb-3 {{ $complaint->status === 'cannot_solve' ? 'border-warning bg-light' : '' }}">
                            <div class="d-flex justify-content-between align-items-start flex-wrap">
                                <div>
                                    <strong>#{{ $complaint->id }} — {{ $complaint->subject }}</strong>
                                    @if(!empty($complaint->service->name))
                                        <span class="badge badge-secondary ml-1">{{ $complaint->service->name }}</span>
                                    @endif
                                    <div class="small text-muted mt-1">{{ $complaint->description }}</div>
                                    <div class="small mt-1">
                                        Assigned Employee: <strong>{{ $complaint->technician->name ?? 'Pending Assignment' }}</strong>
                                    </div>
                                </div>
                                <span class="badge badge-info">{{ strtoupper(str_replace('_', ' ', $complaint->status ?? 'pending')) }}</span>
                            </div>

                            @if(!empty($complaint->escalation_note) && $complaint->status === 'cannot_solve')
                                <div class="alert alert-warning py-1 px-2 small mt-2 mb-1">
                                    <strong>Escalated to Company Admin:</strong> {{ $complaint->escalation_note }}
                                </div>
                            @endif

                            @if(!empty($logs))
                                <div class="small text-muted mt-2 pt-2 border-top">
                                    <strong>Activity & Updates:</strong>
                                    @foreach($logs as $entry)
                                        <div>• <strong>{{ $entry['by'] ?? 'System' }}</strong> ({{ $entry['at'] ?? '' }}): {{ $entry['message'] ?? '' }}</div>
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
                                        <label class="small mb-1"><strong>Subject</strong></label>
                                        <input type="text" name="subject" class="form-control form-control-sm"
                                               value="{{ $complaint->subject }}" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <label class="small mb-1"><strong>Description</strong></label>
                                        <textarea name="description" rows="2" class="form-control form-control-sm" required>{{ $complaint->description }}</textarea>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-success">Save Changes</button>
                                </form>
                            </div>

                            <div id="followup-comp-{{ $complaint->id }}" class="d-none mt-2 p-2 bg-light border rounded">
                                <form method="POST" action="{{ route('user.complaints.followUp', $complaint->id) }}">
                                    @csrf
                                    <div class="form-group mb-2">
                                        <label class="small mb-1"><strong>Follow-Up Message</strong></label>
                                        <textarea name="message" rows="2" class="form-control form-control-sm"
                                                  placeholder="Add update, clarification, or follow-up note..." required></textarea>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="checkbox" name="reopen" value="1" id="reopen_{{ $complaint->id }}">
                                        <label class="form-check-label small" for="reopen_{{ $complaint->id }}">
                                            Mark complaint as Reopened
                                        </label>
                                    </div>
                                    <button type="submit" class="btn btn-sm btn-primary">Post Follow-Up</button>
                                </form>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-4">No complaints submitted yet.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
(function () {
    const typeSelect = document.getElementById('complaint_type');
    const svcWrap = document.getElementById('service_select_wrap');
    const svcSelect = document.getElementById('service_id');
    const hintBox = document.getElementById('service_hint_box');

    function updateServiceHelper() {
        if (!svcSelect || !hintBox) return;
        const isServiceBased = !typeSelect || typeSelect.value === 'service_based';
        if (svcWrap) {
            svcWrap.style.display = isServiceBased ? 'block' : 'none';
        }
        if (!isServiceBased) {
            hintBox.classList.add('d-none');
            hintBox.textContent = '';
            return;
        }
        const opt = svcSelect.options[svcSelect.selectedIndex];
        const hint = opt ? (opt.getAttribute('data-hint') || '').trim() : '';
        const sla = opt ? (opt.getAttribute('data-sla') || '').trim() : '';

        const parts = [];
        if (sla) parts.push('Target SLA: ' + sla + ' hrs');
        if (hint) parts.push('Required Info: ' + hint);

        if (parts.length > 0) {
            hintBox.textContent = parts.join(' • ');
            hintBox.classList.remove('d-none');
        } else {
            hintBox.classList.add('d-none');
            hintBox.textContent = '';
        }
    }

    if (typeSelect) typeSelect.addEventListener('change', updateServiceHelper);
    if (svcSelect) svcSelect.addEventListener('change', updateServiceHelper);
    updateServiceHelper();
})();
</script>
@endpush