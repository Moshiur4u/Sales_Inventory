<!-- resources/views/employees/show.blade.php -->
@extends('FrontEnd.Dashboard.Dashboard')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Employee Details</h3>
                    <div>
                        <a href="{{ route('employees.edit', $employee->id) }}" class="btn btn-primary me-2">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Back
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <!-- Profile Photo Column -->
                        <div class="col-md-4 text-center">
                            <div class="profile-photo-container mb-4">
                                @if($employee->photo)
                                    <img src="{{ asset('storage/' . $employee->photo) }}" 
                                         alt="{{ $employee->full_name }}" 
                                         class="img-fluid rounded-circle border" 
                                         style="width: 180px; height: 180px; object-fit: cover;">
                                @else
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-circle" 
                                         style="width: 180px; height: 180px;">
                                        <span class="display-4">
                                            {{ substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1) }}
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <h4>{{ $employee->full_name }}</h4>
                            <p class="text-muted">{{ $employee->position }}</p>
                            
                            <span class="badge 
                                {{ $employee->status == 'active' ? 'bg-success' : 
                                   ($employee->status == 'inactive' ? 'bg-secondary' : 'bg-warning') }}">
                                {{ ucfirst($employee->status) }}
                            </span>
                            
                            @if(!$employee->is_active)
                                <span class="badge bg-danger ms-1">Inactive</span>
                            @endif
                        </div>

                        <!-- Details Column -->
                        <div class="col-md-8">
                            <ul class="list-group list-group-flush">
                                <!-- Basic Information -->
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-0">Personal Information</h5>
                                        <span class="badge bg-primary">Basic</span>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Full Name:</div>
                                        <div class="col-8">{{ $employee->full_name }}</div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Email:</div>
                                        <div class="col-8">
                                            <a href="mailto:{{ $employee->email }}">{{ $employee->email }}</a>
                                        </div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Phone:</div>
                                        <div class="col-8">
                                            @if($employee->phone)
                                                <a href="tel:{{ $employee->phone }}">{{ $employee->phone }}</a>
                                            @else
                                                <span class="text-muted">Not provided</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>

                                <!-- Employment Information -->
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-0">Employment Details</h5>
                                        <span class="badge bg-info">Work</span>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Department:</div>
                                        <div class="col-8">{{ $employee->department }}</div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Position:</div>
                                        <div class="col-8">{{ $employee->position }}</div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Salary:</div>
                                        <div class="col-8">${{ number_format($employee->salary, 2) }}</div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Hire Date:</div>
                                        <div class="col-8">{{ $employee->hire_date->format('F j, Y') }}</div>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Employment Duration:</div>
                                        <div class="col-8">
                                            {{ $employee->hire_date->diffForHumans(['parts' => 2, 'join' => true]) }}
                                        </div>
                                    </div>
                                </li>

                                <!-- Contact Information -->
                                <li class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <h5 class="mb-0">Contact Information</h5>
                                        <span class="badge bg-secondary">Contact</span>
                                    </div>
                                </li>
                                
                                <li class="list-group-item">
                                    <div class="row">
                                        <div class="col-4 fw-bold">Address:</div>
                                        <div class="col-8">
                                            @if($employee->address)
                                                {{ $employee->address }}
                                            @else
                                                <span class="text-muted">Not provided</span>
                                            @endif
                                        </div>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Additional Information Section -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Additional Information</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Status:</strong> 
                                                <span class="badge 
                                                    {{ $employee->status == 'active' ? 'bg-success' : 
                                                       ($employee->status == 'inactive' ? 'bg-secondary' : 'bg-warning') }}">
                                                    {{ ucfirst($employee->status) }}
                                                </span>
                                            </p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Active:</strong> 
                                                <span class="badge {{ $employee->is_active ? 'bg-success' : 'bg-danger' }}">
                                                    {{ $employee->is_active ? 'Yes' : 'No' }}
                                                </span>
                                            </p>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <p><strong>Created:</strong> {{ $employee->created_at->format('F j, Y \a\t g:i A') }}</p>
                                        </div>
                                        <div class="col-md-6">
                                            <p><strong>Last Updated:</strong> {{ $employee->updated_at->format('F j, Y \a\t g:i A') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row mt-4">
                        <div class="col-12 text-end">
                            <form action="{{ route('employees.destroy', $employee->id) }}" 
                                  method="POST" 
                                  class="d-inline"
                                  onsubmit="return confirm('Are you sure you want to delete this employee?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash"></i> Delete Employee
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.profile-photo-container {
    position: relative;
}
.bg-primary { background-color: #0d6efd !important; }
.bg-success { background-color: #198754 !important; }
.bg-warning { background-color: #ffc107 !important; }
.bg-danger { background-color: #dc3545 !important; }
.bg-info { background-color: #0dcaf0 !important; }
.bg-secondary { background-color: #6c757d !important; }
</style>
@endpush