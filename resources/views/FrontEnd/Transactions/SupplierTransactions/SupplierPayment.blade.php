@extends('FrontEnd.Dashboard.Dashboard')
@section('content')
    <div class="container">
        <h2 class="text-center">Supplier Payment</h2>
        <form action="{{ route('supplierPayments.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="supplier_id" class="form-label">Select Supplier</label>
                <select class="form-select" id="supplier_id" name="supplier_id" required>
                    <option value="" disabled selected>Select a supplier</option>
                    @foreach ($suppliers as $supplier)
                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="supplier_id" class="form-label">Select Employee</label>
                <select class="form-select" id="supplier_id" name="supplier_id" required>
                    <option value="" disabled selected>Select a Employee</option>
                    @foreach ($employees as $employee)
                        <option value="{{ $employee->id }}">{{ $employee->first_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Payment Date</label>
                <input type="date" class="form-control" id="date" name="date" required>
            </div>
            <div class="mb-3">
                <label for="total_paid" class="form-label">Total Amount</label>
                <input type="number" step="0.01" class="form-control" id="total_paid" name="total_paid" required>
            </div>

            <div class="mb-3">
                <label for="payment" class="form-label">Payment Amount</label>
                <input type="number" step="0.01" class="form-control" id="payment" name="payment" required>
            </div>
            <div class="mb-3">
                <label for="due" class="form-label">Due Amount</label>
                <input type="number" step="0.01" class="form-control" id="due" name="due" required>
            </div>
            <div class="form-group mb-3">
                <label for="transaction_type">Transaction_Type <span class="text-danger">*</span></label>
                <select class="form-control @error('transaction_type') is-invalid @enderror" id="transaction_type" name="transaction_type"
                    required>
                    <option value="">Select Transaction_Method</option>
                    <option value="IT" {{ old('transaction_type', $transactions->transaction_type ?? '') == 'Cash' ? 'selected' : '' }}>
                        Cash</option>
                    <option value="HR" {{ old('transaction_type', $transactions->transaction_type ?? '') == 'Bank' ? 'selected' : '' }}>
                        Bank</option>
                    <option value="Finance"
                        {{ old('transaction_type', $transactions->transaction_type ?? '') == 'Finance' ? 'MFS' : '' }}>MFS
                    </option>
                </select>
                @error('transaction_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="remark" class="form-label">Notes</label>
                <textarea class="form-control" id="remark" name="remark" rows="3"></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit Payment</button>
        </form>
    @endsection
