@extends('FrontEnd.Dashboard.Dashboard')
@section('content')
    <div class="container">
        <div>
            <div class="text-left">
                <div class="btn-group">
                    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">AddSupplier</a>
                </div>
            </div>
            <h1 class="text-center">Supplier List</h1>
        </div>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Payment_Date</th>
                    <th>Total_Amount</th>
                    <th>Paid_Amount</th>
                    <th>Due_amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($suppliers as $supplier)
                    <tr>
                        <td>{{ $supplier->name }}</td>
                        <td>{{ $supplier->phone }}</td>
                        <td>{{ $supplier->email }}</td>
                        <td>{{ $supplier->address }}</td>
                        <td>{{ $supplier->payment_date }}</td>
                        <td>{{ $supplier->total_amount }}</td>
                        <td>{{ $supplier->payment }}</td>
                        <td>{{ $supplier->due }}</td>
                        <td>
                            <a href="{{ route('suppliers.show', $supplier->id) }}" class="btn btn-success btn-sm">view</a>
                            <a href="{{ route('suppliers.edit', $supplier->id) }}" class="btn btn-primary btn-sm">Edit</a>
                            <a href="{{ route('suppliers.destroy', $supplier->id) }}"class="btn btn-sm btn-outline-danger">delete</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
