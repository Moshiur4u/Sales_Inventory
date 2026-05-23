<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::get()->all();
        return view('FrontEnd.Customer.Customers', compact('customers'));
    }
    public function create()
    {
        return view('FrontEnd.Customer.CreateCustomer');
    }
    public function store(Request $request)
    {
        $imagePath = null;
        if ($request->hasFile('photo')) {
            $imageName = time() . '_' . $request->file('photo')->getClientOriginalName();
            $imagePath = $request->file('photo')->storeAs('customers', $imageName, 'public');
        }
        // Clean phone number — always define a fallback
        // মোবাইল নম্বর থেকে সব বিশেষ চিহ্ন মুছুন
        $cleanPhone = null;
        if ($request->filled('phone')) {
            // শুধুমাত্র সংখ্যা রাখুন, বাকি সব মুছে ফেলুন
            $cleanPhone = preg_replace('/[^0-9]/', '', $request->phone);
        }

        Customer::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $cleanPhone,
            'photo' => $request->photo,
            'photo' => $imagePath,
        ]);
        flash()->success('Customer has been Created successfully');
        return redirect()->route('Customer.index');
    }
    public function edit(Request $request, $id)
    {
        $customers = Customer::findOrFail($id);
        return view('FrontEnd.Customer.editCustomer', compact('customers'));
    }

    public function update(Request $request, $id)
    {
        $customer = Customer::findOrFail($id);

        $newImagePath = $customer->photo; // Keep old path by default

        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($customer->photo) {
                Storage::disk('public')->delete($customer->photo);
            }

            // Generate safe filename
            $photoName = str_replace(' ', '-', $request->name);
            $photoName = preg_replace('/[^A-Za-z0-9\-]/', '', $photoName); // Removed ' ' in replace
            $extension = $request->file('photo')->extension();
            $imageName = $photoName . '-' . time() . '.' . $extension;

            // Store in 'public/products' → will be accessible via storage/app/public/products
            $newImagePath = $request->file('photo')->storeAs('products', $imageName, 'public');
        }

        // Update customer data
        $customer->name = $request->name;
        $customer->address = $request->address;
        $customer->phone = $request->phone;
        $customer->photo = $newImagePath; // ✅ Save the new image path

        $customer->save();

        flash()->success('Customer updated successfully!');
        return redirect()->route('Customer.index'); // Make sure this route exists
    }
    public function distroy($id)
    {
        $customers = Customer::findOrfail($id);
        if ($customers->photo) {
            Storage::disk('public')->delete($customers->photo);
        }
        $customers->delete();
        flash()->success('Customer delete successfully!');
        return back();
    }
}
