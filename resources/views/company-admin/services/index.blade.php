@extends('theme.index')

@section('content')
    <div class="row">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header">
                    <strong>Add Service</strong>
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

                    <form method="POST" action="{{ route('company-admin.services.store') }}">
                        @csrf
                        <div class="form-group mb-2">
                            <label for="name"><strong>Service Name *</strong></label>
                            <input type="text" id="name" name="name" class="form-control"
                                   value="{{ old('name') }}" placeholder="e.g. Repair, Billing, Support" required>
                        </div>

                        <div class="form-group mb-2">
                            <label for="category"><strong>Category / Type</strong></label>
                            <input type="text" id="category" name="category" class="form-control"
                                   value="{{ old('category') }}" placeholder="Type category or select below...">
                            <div class="mt-1">
                                @foreach(['Shop / Counter', 'Field / Home', 'Online / Call', 'Billing', 'Replacement', 'General'] as $tag)
                                    <button type="button" class="btn btn-xs btn-light border mb-1 py-0 px-2"
                                            style="font-size: 11px;"
                                            onclick="document.getElementById('category').value = '{{ $tag }}'">
                                        {{ $tag }}
                                    </button>
                                @endforeach
                            </div>
                        </div>

                        <div class="form-group mb-2">
                            <label for="info_hint"><strong>Detail Hint for User</strong></label>
                            <input type="text" id="info_hint" name="info_hint" class="form-control"
                                   value="{{ old('info_hint') }}" placeholder="e.g. Bill no., item name, address">
                        </div>

                        <div class="form-group mb-2">
                            <label for="status"><strong>Status</strong></label>
                            <select id="status" name="status" class="form-control">
                                <option value="active" selected>Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description"><strong>Description</strong></label>
                            <textarea id="description" name="description" rows="2" class="form-control"
                                      placeholder="Short note about this service">{{ old('description') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Save Service</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <strong>Services ({{ isset($services) ? $services->count() : 0 }})</strong>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Service</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($services ?? [] as $service)
                                    <tr>
                                        <td>{{ $service->id }}</td>
                                        <td>
                                            <strong>{{ $service->name ?? $service->title ?? '-' }}</strong>
                                            @if(!empty($service->category))
                                                <span class="badge badge-secondary ml-1">{{ $service->category }}</span>
                                            @endif
                                            @if(!empty($service->description))
                                                <div class="small text-muted mt-1">{{ $service->description }}</div>
                                            @endif
                                            @if(!empty($service->info_hint))
                                                <div class="small text-primary mt-1"><strong>Hint:</strong> {{ $service->info_hint }}</div>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ ($service->status ?? 'active') === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($service->status ?? 'active') }}
                                            </span>
                                        </td>
                                        <td>
                                            <form method="POST" action="{{ route('company-admin.services.update', $service->id) }}" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                                    {{ ($service->status ?? 'active') === 'active' ? 'Disable' : 'Enable' }}
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('company-admin.services.destroy', $service->id) }}"
                                                  onsubmit="return confirm('Delete this service?');" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center text-muted py-4">No services added yet.</td>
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