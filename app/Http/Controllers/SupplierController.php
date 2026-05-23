<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers=Supplier::all();
        return view('FrontEnd.Supplier.supplierList', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('FrontEnd.Supplier.supplierCreate');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $supplier = $request->validate([
            'name' => 'required|string|max:50',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:suppliers,email',
            'address' => 'required|string',
        ]);
        // dd($supplier);
        Supplier::create($request->all());
        return redirect()->route('suppliers.create')->with('success', 'Supplier created successfully.');
    
    }

    /**
     * Display the specified resource.
     */
    public function show(Supplier $supplier)
    {
        $suppliers= Supplier::find($supplier->id);
        return view('FrontEnd.Supplier.supplierView', compact('suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Supplier $supplier)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Supplier $supplier)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, $id)
    {
        Supplier::findOrfail($id);
        return back()->with('success', 'Supplier deleted successfully.');
        
    }
}
