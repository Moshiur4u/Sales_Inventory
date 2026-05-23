@extends('FrontEnd.Dashboard.Dashboard')
@section('content')
<div class="container">
    <h2 class="text-center">Supplier Details</h2>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">{{ $suppliers->name }}</h5>
            <p class="card-text"><strong>Phone:</strong> {{ $suppliers->phone }}</p>
            <p class="card-text"><strong>Email:</strong> {{ $suppliers->email }}</p>
            <p class="card-text"><strong>Address:</strong> {{ $suppliers->address }}</p>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="alert alert-success">
                <strong>Paid Amount:</strong> {{ number_format($suppliers->payment, 2) }}
            </div>
        </div>
        <div class="col-md-4">
            <div class="alert alert-warning">
                <strong>Due Amount:</strong> {{ number_format($suppliers->due, 2) }}
            </div>
        </div>
        <div class="col-md-4">
            <div class="alert alert-info">
                <strong>Total Amount:</strong> {{ number_format($suppliers->total_amount, 2) }}
            </div>
        </div>
    </div>

    <h4>Transactions</h4>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Date</th>
                {{-- <th>Description</th> --}}
                <th>Paid</th>
                <th>Due</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($suppliers as $supplier)
            <tr>
                <td>{{ $suppliers->date }}</td>
                {{-- <td>{{ $suppliers->description }}</td> --}}
                <td>{{ number_format($suppliers->payment, 2) }}</td>
                <td>{{ number_format($suppliers->due, 2) }}</td>
                <td>{{ number_format($suppliers->total_amount, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection