<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Supplier;
use App\Models\SupplierTransaction;
use Illuminate\Http\Request;

class SupplierTransactionController extends Controller
{
    public function index(Request $request){
        return view('FrontEnd.Transactions.SupplierTransactions.SupplierTransactionsList');
    }
    public function create(Request $request){
        $suppliers=Supplier::all();
        $employees= Employee::all();
        return view('FrontEnd.Transactions.SupplierTransactions.SupplierPayment',compact('suppliers','employees'));
    }
    public function store(Request $request){
        $payment = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'employee_id' => 'required|exists:employees,id',
            'transaction_date' => 'required|date',
            'total_amount' => 'required|numeric|min:0',
            'paid_amount' => 'required|numeric|min:0',
            'due_amount' => 'required|numeric|min:0',
            'transaction_type' => 'required|string|max:20',
            'notes' => 'nullable|string',
        ]);

        dd($payment);

        // Create the supplier transaction
        // SupplierTransaction::create($request->all());

        // return redirect()->route('SupplierTransaction.create')->with('success', 'Supplier transaction recorded successfully.');
    }
}
