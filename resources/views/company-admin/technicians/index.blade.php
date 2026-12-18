@extends('theme.index')

@section('content')
    <div class="row">
        <div class="col-lg-5">
            <div class="card">
                <div class="card-header">
                    <strong>Add Employee & Declare Service Field</strong>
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

                    @if(($services ?? collect())->isEmpty())
                        <div class="alert alert-warning">
                            Add services in the Services section first to select employee fields.
                            <div class="mt-2">
                                <a href="{{ route('company-admin.services.index') }}" class="btn btn-sm btn-primary">Go to Services</a>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('company-admin.employees.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group mb-2">
                                <label for="emp_name"><strong>Full Name *</strong></label>
                                <input type="text" id="emp_name" name="name" class="form-control"
                                       value="{{ old('name') }}">
                            </div>

                            <div class="form-group mb-2">
                                <label for="emp_email"><strong>Login Email *</strong></label>
                                <input type="email" id="emp_email" name="email" class="form-control"
                                       value="{{ old('email') }}">
                            </div>

                            <div class="form-group mb-2">
                                <label for="emp_password"><strong>Login Password *</strong></label>
                                <input type="password" id="emp_password" name="password" class="form-control">
                            </div>

                            <div class="form-group mb-2">
                                <label><strong>Declared Service / Field *</strong> <small class="text-muted">(Select 1 or more)</small></label>
                                <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                                    @foreach($services as $svc)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="services[]"
                                                   value="{{ $svc->id }}" id="svc_{{ $svc->id }}"
                                                   {{ in_array($svc->id, old('services', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label" for="svc_{{ $svc->id }}">
                                                <strong>{{ $svc->name ?? $svc->title }}</strong>
                                                @if(!empty($svc->category))
                                                    <small class="text-muted">({{ $svc->category }})</small>
                                                @endif
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-2">
                                    <label for="emp_phone"><strong>Phone</strong></label>
                                    <input type="text" id="emp_phone" name="phone" class="form-control"
                                           value="{{ old('phone') }}" placeholder="+91...">
                                </div>
                                <div class="col-md-6 form-group mb-2">
                                    <label for="emp_status"><strong>Status</strong></label>
                                    <select id="emp_status" name="status" class="form-control">
                                        <option value="active" selected>Active</option>
                                        <option value="on_leave">On Leave</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-2">
                                    <label for="emp_designation"><strong>Designation</strong></label>
                                    <input type="text" id="emp_designation" name="designation" class="form-control"
                                           value="{{ old('designation') }}" placeholder="e.g. Senior Engineer">
                                </div>
                                <div class="col-md-6 form-group mb-2">
                                    <label for="emp_department"><strong>Department</strong></label>
                                    <input type="text" id="emp_department" name="department" class="form-control"
                                           value="{{ old('department') }}" placeholder="e.g. Field Ops">
                                </div>
                            </div>

                            <div class="form-group mb-2">
                                <label for="emp_avatar"><strong>Profile Photo</strong></label>
                                <input type="file" id="emp_avatar" name="avatar" class="form-control" accept="image/*">
                            </div>

                            <div class="form-group mb-3">
                                <label for="emp_bio"><strong>Skills / Notes</strong></label>
                                <textarea id="emp_bio" name="bio" rows="2" class="form-control"
                                          placeholder="Area, shift, or specialization notes">{{ old('bio') }}</textarea>
                            </div>

                                                    <div class="form-group mb-2">
    <label for="employee_id"><strong>Employee ID (Unique) *</strong></label>
    <input type="text"
           id="employee_id"
           name="employee_id"
           value="{{ old('employee_id') }}"
           class="form-control @error('employee_id') is-invalid @enderror"
           placeholder="e.g. ITM-EMP-18"
           required>
    @error('employee_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<button type="submit" class="btn btn-primary w-100">Create Employee Profile</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="card">
                <div class="card-header">
                    <strong>Company Employees ({{ isset($employees) ? $employees->count() : 0 }})</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Employee & Declared Field</th>
                                    <th>Contact</th>
                                    <th>Manage</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees ?? [] as $emp)
                                    @php
                                        $assignedSvcs = $employeeServicesMap[$emp->id] ?? [];
                                        $assignedIds = array_column($assignedSvcs, 'id');
                                    @endphp
                                    <tr>
                                        <td>{{ $emp->id }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if(!empty($emp->avatar))
                                                    <img src="{{ asset('storage/' . $emp->avatar) }}" alt="{{ $emp->name }} @if(!empty($emp->employee_id))<span class="badge badge-dark ml-1">{{ $emp->employee_id }}</span>@endif"
                                                         class="rounded-circle mr-2" style="width:38px;height:38px;object-fit:cover;">
                                                @endif
                                                <div>
                                                    <strong>{{ $emp->name }} @if(!empty($emp->employee_id))<span class="badge badge-dark ml-1">{{ $emp->employee_id }}</span>@endif</strong><br>
                                                    <small class="text-muted">{{ $emp->designation ?? 'Employee' }} {{ !empty($emp->department) ? '� ' . $emp->department : '' }}</small>
                                                </div>
                                            </div>
                                            <div class="mt-1">
                                                @forelse($assignedSvcs as $as)
                                                    <span class="badge badge-primary mr-1">{{ $as['name'] }}</span>
                                                @empty
                                                    <span class="badge badge-warning">No field declared</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td>
                                            <div>{{ $emp->email }}</div>
                                            @if(!empty($emp->phone))
                                                <div class="small text-muted">{{ $emp->phone }}</div>
                                            @endif
                                            <span class="badge badge-info">{{ ucfirst($emp->status ?? 'active') }}</span>
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary mb-1"
                                                    onclick="document.getElementById('edit-emp-{{ $emp->id }}').classList.toggle('d-none')">
                                                Edit Fields
                                            </button>
                                            <form method="POST" action="{{ route('company-admin.employees.destroy', $emp->id) }}"
                                                  onsubmit="return confirm('Remove this employee?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                                        
<button type="submit" class="btn btn-sm btn-danger mb-1">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr id="edit-emp-{{ $emp->id }}" class="d-none bg-light">
                                        <td colspan="4">
                                            <form method="POST" action="{{ route('company-admin.employees.update', $emp->id) }}" enctype="multipart/form-data">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <input type="text" name="name" class="form-control form-control-sm" value="{{ $emp->name }}">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <input type="email" name="email" class="form-control form-control-sm" value="{{ $emp->email }}">
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <input type="text" name="phone" class="form-control form-control-sm" value="{{ $emp->phone }}" placeholder="Phone">
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    <strong class="small">Declared Services (Required):</strong><br>
                                                    @foreach($services as $svc)
                                                        <label class="mr-3 small">
                                                            <input type="checkbox" name="services[]" value="{{ $svc->id }}"
                                                                   {{ in_array($svc->id, $assignedIds) ? 'checked' : '' }}>
                                                            {{ $svc->name ?? $svc->title }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                                                        <div class="form-group mb-2">
    <label for="employee_id_{{ $emp->id }}"><strong>Employee ID (Unique) *</strong></label>
    <input type="text"
           id="employee_id_{{ $emp->id }}"
           name="employee_id"
           value="{{ old('employee_id', $emp->employee_id) }}"
           class="form-control form-control-sm"
           placeholder="e.g. ITM-EMP-18"
           required>
</div>

<button type="submit" class="btn btn-sm btn-success">Save Changes</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No employees added yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
<style id="cd-emp-soft-tint">
  .right-panel .card,
  .right-panel .panel-card,
  .right-panel .box,
  .right-panel .table-responsive,
  .right-panel .bg-white {
    background-color: #f6f8fb !important;
    border-color: #dbe3ee !important;
  }
  .right-panel .form-control,
  .right-panel .custom-select {
    background-color: #fcfdfe !important;
  }
</style>
<script id="cd-emp-validation-safe">
document.addEventListener("input", function (e) {
  const el = e.target;
  if (!el || !el.name) return;
  if (el.name === "name") {
    el.value = el.value.replace(/[^A-Za-z\s.]/g, "");
  }
  if (el.name === "phone" || el.name === "mobile" || el.name === "requester_mobile") {
    el.value = el.value.replace(/\D/g, "").slice(0, 10);
  }
});
</script>