@extends('FrontEnd.Dashboard.Dashboard')
@section('content')
    <div class="container">
        <div class="text-left mb-3">
            <div class="btn-group">
                <a href="{{ route('suppliers.index') }}" class="btn btn-primary">SupplierList</a>
            </div>
        </div>
        <h1 class="text-center">Add New <sup>Supplier</sup></h1>
        <form action="{{ route('suppliers.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="form-group  mt-3">
                <label for="contact">Contact:</label>
                <input type="phone" class="form-control" id="phone" name="phone" required>
            </div>
            <div class="form-group  mt-3">
                <label for="email">Email:</label>
                <input type="email" class="form-control" id="email" name="email" required>
            </div>
            <div class="form-group  mt-3">
                <label for="address">Address:</label>
                <input type="text" class="form-control" id="address" name="address" required>
            </div>
            <button type="submit" class="btn btn-primary mt-3">Add Supplier</button>
        </form>
    </div>
@endsection
