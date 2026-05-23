<!-- resources/views/employees/form.blade.php -->
@extends('FrontEnd.Dashboard.Dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h3>{{ isset($employee) ? 'Edit Employee' : 'Create New Employee' }}</h3>
                </div>

                <div class="card-body">
                    <form action="{{ isset($employee) ? route('employees.update', $employee->id) : route('employees.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @if(isset($employee))
                            @method('PUT')
                        @endif

                        <div class="row">
                            <!-- Personal Information -->
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="first_name">First Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('first_name') is-invalid @enderror" 
                                           id="first_name" 
                                           name="first_name" 
                                           value="{{ old('first_name', $employee->first_name ?? '') }}"
                                           required>
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="last_name">Last Name <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('last_name') is-invalid @enderror" 
                                           id="last_name" 
                                           name="last_name" 
                                           value="{{ old('last_name', $employee->last_name ?? '') }}"
                                           required>
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="email">Email <span class="text-danger">*</span></label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $employee->email ?? '') }}"
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="phone">Phone</label>
                            <input type="text" 
                                   class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $employee->phone ?? '') }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="department">Department <span class="text-danger">*</span></label>
                            <select class="form-control @error('department') is-invalid @enderror" 
                                    id="department" 
                                    name="department" 
                                    required>
                                <option value="">Select Department</option>
                                <option value="IT" {{ (old('department', $employee->department ?? '') == 'IT') ? 'selected' : '' }}>IT</option>
                                <option value="HR" {{ (old('department', $employee->department ?? '') == 'HR') ? 'selected' : '' }}>HR</option>
                                <option value="Finance" {{ (old('department', $employee->department ?? '') == 'Finance') ? 'selected' : '' }}>Finance</option>
                                <option value="Marketing" {{ (old('department', $employee->department ?? '') == 'Marketing') ? 'selected' : '' }}>Marketing</option>
                                <option value="Operations" {{ (old('department', $employee->department ?? '') == 'Operations') ? 'selected' : '' }}>Operations</option>
                            </select>
                            @error('department')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="position">Position <span class="text-danger">*</span></label>
                                    <input type="text" 
                                           class="form-control @error('position') is-invalid @enderror" 
                                           id="position" 
                                           name="position" 
                                           value="{{ old('position', $employee->position ?? '') }}"
                                           required>
                                    @error('position')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="salary">Salary</label>
                                    <div class="input-group">
                                        <span class="input-group-text">$</span>
                                        <input type="number" 
                                               class="form-control @error('salary') is-invalid @enderror" 
                                               id="salary" 
                                               name="salary" 
                                               value="{{ old('salary', $employee->salary ?? '') }}"
                                               min="0"
                                               step="0.01">
                                    </div>
                                    @error('salary')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="hire_date">Hire Date <span class="text-danger">*</span></label>
                            <input type="date" 
                                   class="form-control @error('hire_date') is-invalid @enderror" 
                                   id="hire_date" 
                                   name="hire_date" 
                                   value="{{ old('hire_date', $employee->hire_date ?? '') }}"
                                   required>
                            @error('hire_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="address">Address</label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" 
                                      name="address" 
                                      rows="3">{{ old('address', $employee->address ?? '') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="status">Status</label>
                            <select class="form-control @error('status') is-invalid @enderror" 
                                    id="status" 
                                    name="status">
                                <option value="active" {{ (old('status', $employee->status ?? 'active') == 'active') ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ (old('status', $employee->status ?? '') == 'inactive') ? 'selected' : '' }}>Inactive</option>
                                <option value="on_leave" {{ (old('status', $employee->status ?? '') == 'on_leave') ? 'selected' : '' }}>On Leave</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="photo">Photo</label>
                            <input type="file" 
                                   class="form-control @error('photo') is-invalid @enderror" 
                                   id="photo" 
                                   name="photo"
                                   accept="image/*">
                            @error('photo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            
                            @if(isset($employee) && $employee->photo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $employee->photo) }}" 
                                         alt="Employee Photo" 
                                         class="img-thumbnail" 
                                         width="100">
                                    <small>Current photo</small>
                                </div>
                            @endif
                        </div>

                        <div class="form-group mb-3">
                            <div class="form-check">
                                <input class="form-check-input" 
                                       type="checkbox" 
                                       id="is_active" 
                                       name="is_active" 
                                       value="1"
                                       {{ (old('is_active', $employee->is_active ?? 1) == 1) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    Active Employee
                                </label>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Back
                            </a>
                            
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> {{ isset($employee) ? 'Update' : 'Create' }} Employee
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Optional: Add JavaScript for form enhancements
document.addEventListener('DOMContentLoaded', function() {
    // Auto-generate email from first and last name (optional)
    const firstNameInput = document.getElementById('first_name');
    const lastNameInput = document.getElementById('last_name');
    const emailInput = document.getElementById('email');
    
    function generateEmail() {
        if (firstNameInput.value && lastNameInput.value) {
            const email = `${firstNameInput.value.toLowerCase()}.${lastNameInput.value.toLowerCase()}@company.com`;
            if (!emailInput.value) {
                emailInput.value = email;
            }
        }
    }
    
    firstNameInput.addEventListener('blur', generateEmail);
    lastNameInput.addEventListener('blur', generateEmail);
});
</script>
@endpush