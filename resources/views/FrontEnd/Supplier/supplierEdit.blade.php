@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Modify Supplier</h2>
    <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="name" class="form-label">Supplier Name</label>
            <input type="text" class="form-control" id="name" name="name" value="{{ $supplier->name }}" required>
        </div>
        <div class="mb-3">
            <label for="contact" class="form-label">Contact</label>
            <input type="text" class="form-control" id="contact" name="contact" value="{{ $supplier->contact }}">
        </div>
        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input type="text" class="form-control" id="address" name="address" value="{{ $supplier->address }}">
        </div>
        <hr>
        <h4>Payment Details</h4>
        <div class="mb-3">
            <label for="payment_amount" class="form-label">Payment Amount</label>
            <input type="number" class="form-control" id="payment_amount" name="payment_amount" value="{{ $supplier->payment_amount ?? '' }}" step="0.01">
        </div>
        <div class="mb-3">
            <label for="payment_date" class="form-label">Payment Date</label>
            <input type="date" class="form-control" id="payment_date" name="payment_date" value="{{ $supplier->payment_date ?? '' }}">
        </div>
        <div class="mb-3">
            <label for="due" class="form-label">Due Amount</label>
            <input type="number" class="form-control" id="due" name="due" value="{{ $supplier->due ?? '' }}" step="0.01">
        </div>
        <button type="submit" class="btn btn-primary">Update Supplier</button>
    </form>
</div>
@endsection