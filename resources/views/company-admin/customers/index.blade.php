@extends('theme.index')

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <strong>Add Customer / User</strong>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('company-admin.customers.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="cust_name"><strong>Name *</strong></label>
                            <input type="text" id="cust_name" name="name" class="form-control"
                                   value="{{ old('name') }}" required>
                        </div>

                        <div class="form-group mb-2">
                            <label for="cust_email"><strong>Email ID *</strong></label>
                            <input type="email" id="cust_email" name="email" class="form-control"
                                   value="{{ old('email') }}" required>
                        </div>

                        <div class="form-group mb-2">
                            <label for="cust_phone"><strong>Contact No.</strong></label>
                            <input type="text" id="cust_phone" name="phone" class="form-control"
                                   value="{{ old('phone') }}" placeholder="e.g. 9876543210">
                        </div>

                        <div class="form-group mb-2">
                            <label for="cust_password"><strong>Password *</strong></label>
                            <input type="password" id="cust_password" name="password" class="form-control" required>
                        </div>

                        <div class="form-group mb-3">
                            <label><strong>Company Services / Products</strong></label>
                            <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
                                @forelse($services ?? [] as $svc)
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                               value="{{ $svc->id }}" id="c_svc_{{ $svc->id }}">
                                        <label class="form-check-label" for="c_svc_{{ $svc->id }}">
                                            {{ $svc->name ?? $svc->title }}
                                        </label>
                                    </div>
                                @empty
                                    <div class="small text-muted">No services added yet.</div>
                                @endforelse
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Add Customer</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <strong>Company Customers ({{ isset($customers) ? $customers->count() : 0 }})</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Customer</th>
                                    <th>Services</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($customers ?? [] as $cust)
                                    @php
                                        $cSvcs = $customerServicesMap[$cust->id] ?? [];
                                        $cSvcIds = array_column($cSvcs, 'id');
                                    @endphp
                                    <tr>
                                        <td>{{ $cust->id }}</td>
                                        <td>
                                            <strong>{{ $cust->name }}</strong>
                                            <div class="small text-muted">{{ $cust->email }}</div>
                                            @if(!empty($cust->phone ?? $cust->mobile))
                                                <div class="small text-muted">{{ $cust->phone ?? $cust->mobile }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            @forelse($cSvcs as $cs)
                                                <span class="badge badge-info mr-1">{{ $cs['name'] }}</span>
                                            @empty
                                                <span class="badge badge-secondary">All / General</span>
                                            @endforelse
                                        </td>
                                        <td>
                                            <button type="button" class="btn btn-sm btn-outline-primary mb-1"
                                                    onclick="document.getElementById('edit-cust-{{ $cust->id }}').classList.toggle('d-none')">
                                                Edit
                                            </button>
                                            <form method="POST" action="{{ route('company-admin.customers.destroy', $cust->id) }}"
                                                  onsubmit="return confirm('Delete this customer?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger mb-1">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                    <tr id="edit-cust-{{ $cust->id }}" class="d-none bg-light">
                                        <td colspan="4">
                                            <form method="POST" action="{{ route('company-admin.customers.update', $cust->id) }}">
                                                @csrf
                                                @method('PATCH')
                                                <div class="row">
                                                    <div class="col-md-4 mb-2">
                                                        <input type="text" name="name" class="form-control form-control-sm" value="{{ $cust->name }}" required>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <input type="email" name="email" class="form-control form-control-sm" value="{{ $cust->email }}" required>
                                                    </div>
                                                    <div class="col-md-4 mb-2">
                                                        <input type="text" name="phone" class="form-control form-control-sm" value="{{ $cust->phone ?? $cust->mobile ?? '' }}" placeholder="Contact No.">
                                                    </div>
                                                </div>
                                                <div class="mb-2">
                                                    @foreach($services ?? [] as $svc)
                                                        <label class="mr-3 small">
                                                            <input type="checkbox" name="services[]" value="{{ $svc->id }}"
                                                                   {{ in_array($svc->id, $cSvcIds) ? 'checked' : '' }}>
                                                            {{ $svc->name ?? $svc->title }}
                                                        </label>
                                                    @endforeach
                                                </div>
                                                <button type="submit" class="btn btn-sm btn-success">Update Customer</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No customers added yet.</td>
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