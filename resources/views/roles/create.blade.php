@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card shadow">
                <div class="card-header fw-bold">Create New Role</div>

                <div class="card-body">
                    <form method="POST" action="{{ route('roles.store') }}">
                        @csrf
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6 border-end pe-4">
                                <!-- Role Name -->
                                <div class="mb-3">
                                    <label for="name" class="form-label">Role Name</label>
                                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                           name="name" required autofocus>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- Scope -->
                                <div class="mb-3">
                                    <label class="form-label">Scope</label>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="scope" id="global" value="global" checked>
                                        <label class="form-check-label" for="global">Global</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="scope" id="unit" value="unit">
                                        <label class="form-check-label" for="unit">Unit-specific</label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="scope" id="department" value="department">
                                        <label class="form-check-label" for="department">Department-specific</label>
                                    </div>
                                </div>

                                <!-- Unit Selection -->
                                <div class="mb-3" id="unit-group" style="display: none;">
                                    <label for="unit_id" class="form-label">Unit</label>
                                    <select class="form-select" id="unit_id" name="unit_id">
                                        @foreach($units as $unit)
                                            <option value="{{ $unit->id }}">{{ $unit->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Department Selection -->
                                <div class="mb-3" id="department-group" style="display: none;">
                                    <label for="department_id" class="form-label">Department</label>
                                    <select class="form-select" id="department_id" name="department_id">
                                        <!-- Populated dynamically -->
                                    </select>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6 ps-4">
                                <label class="form-label">Permissions</label>
                                <div class="border rounded p-2" style="max-height: 350px; overflow-y: auto;">
                                    @foreach($permissions as $permission)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="permissions[]"
                                                   id="perm-{{ $permission->id }}" value="{{ $permission->id }}">
                                            <label class="form-check-label" for="perm-{{ $permission->id }}">
                                                {{ $permission->label }} ({{ $permission->name }})
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="text-end mt-4">
                            <button type="submit" class="btn btn-primary">Create Role</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const scopeRadios = document.querySelectorAll('input[name="scope"]');
        const unitGroup = document.getElementById('unit-group');
        const deptGroup = document.getElementById('department-group');
        const unitSelect = document.getElementById('unit_id');
        const deptSelect = document.getElementById('department_id');

        // Handle scope change
        scopeRadios.forEach(radio => {
            radio.addEventListener('change', function () {
                unitGroup.style.display = 'none';
                deptGroup.style.display = 'none';

                if (this.value === 'unit') {
                    unitGroup.style.display = 'block';
                } else if (this.value === 'department') {
                    unitGroup.style.display = 'block';
                    deptGroup.style.display = 'block';
                    loadDepartments(unitSelect.value);
                }
            });
        });

        // Load departments when unit changes
        unitSelect.addEventListener('change', function () {
            if (document.querySelector('input[name="scope"]:checked').value === 'department') {
                loadDepartments(this.value);
            }
        });

        function loadDepartments(unitId) {
            fetch(`/api/units/${unitId}/departments`)
                .then(response => response.json())
                .then(data => {
                    deptSelect.innerHTML = '';
                    data.forEach(dept => {
                        const option = document.createElement('option');
                        option.value = dept.id;
                        option.textContent = dept.name;
                        deptSelect.appendChild(option);
                    });
                });
        }
    });
</script>
@endpush
@endsection
