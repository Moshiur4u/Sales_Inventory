<!-- resources/views/employees/index.blade.php -->
@extends('FrontEnd.Dashboard.Dashboard')

@section('content')
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3>Employees</h3>
                    {{-- <a href="#" class="btn btn-primary"> --}}
                    <a href="{{ route('employees.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Add New Employee
                    </a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($employees->isEmpty())
                        <div class="text-center py-5">
                            <i class="fas fa-users fa-3x text-muted mb-3"></i>
                            <h4>No employees found</h4>
                            <p class="text-muted">Get started by adding your first employee.</p>
                            {{-- <a href="#" class="btn btn-primary"> --}}
                            <a href="{{ route('employees.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Add Employee
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>Photo</th>
                                        <th>Name</th>
                                        <th>Position</th>
                                        <th>Department</th>
                                        <th>Email</th>
                                        <th>Status</th>
                                        <th>Hire Date</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($employees as $employee)
                                    <tr>
                                        <td>
                                            @if($employee->photo)
                                                <img src="{{ asset('storage/' . $employee->photo) }}" 
                                                     alt="{{ $employee->full_name }}" 
                                                     class="rounded-circle" 
                                                     width="40" height="40" 
                                                     style="object-fit: cover;">
                                            @else
                                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center rounded-circle" 
                                                     style="width: 40px; height: 40px;">
                                                    <span>
                                                        {{ substr($employee->first_name, 0, 1) . substr($employee->last_name, 0, 1) }}
                                                    </span>
                                                </div>
                                            @endif
                                        </td>
                                        <td>
                                            <strong>{{ $employee->full_name }}</strong>
                                            @if(!$employee->is_active)
                                                <span class="badge bg-danger ms-1">Inactive</span>
                                            @endif
                                        </td>
                                        <td>{{ $employee->position }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $employee->department }}</span>
                                        </td>
                                        <td>
                                            <a href="mailto:{{ $employee->email }}" class="text-decoration-none">
                                                {{ $employee->email }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge 
                                                {{ $employee->status == 'active' ? 'bg-success' : 
                                                   ($employee->status == 'inactive' ? 'bg-secondary' : 'bg-warning') }}">
                                                {{ ucfirst($employee->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $employee->hire_date->format('M j, Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                {{-- <a href="#"  --}}
                                                <a href="{{ route('employees.show', $employee->id) }}" 
                                                   class="btn btn-sm btn-info text-white" 
                                                   title="View Details">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('employees.edit', $employee->id) }}" 
                                                {{-- <a href="#"  --}}
                                                   class="btn btn-sm btn-primary" 
                                                   title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                {{-- <form action="#"  --}}
                                                <form action="{{ route('employees.destroy', $employee->id) }}" 
                                                      method="POST" 
                                                      style="display: inline;">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" 
                                                            class="btn btn-sm btn-danger"
                                                            title="Delete"
                                                            onclick="return confirm('Are you sure you want to delete this employee?')">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="d-flex justify-content-center">
                            {{ $employees->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Optional: Add search functionality
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('employee-search');
    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const searchTerm = this.value.toLowerCase();
            document.querySelectorAll('tbody tr').forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(searchTerm) ? '' : 'none';
            });
        });
    }
});
</script>
@endpush