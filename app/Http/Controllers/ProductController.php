<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::latest()->get();
        // $products = Product::with('Category')->get();
        return view('FrontEnd.Products.productsIndex', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()

    {
        $Categories = Category::latest()->get();
        return view('FrontEnd.Products.productCreate', compact('Categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // ভ্যালিডেশন যোগ করুন
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        //ইমেজ হ্যান্ডলিং
        if ($request->hasFile('image')) {
            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $imagePath = $request->file('image')->storeAs('products', $imageName, 'public');
        }


        // প্রোডাক্ট তৈরি করুন
        Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'quantity' => $request->quantity,
            'image' => $imagePath,
            'description' => $request->description,
        ]);

        flash()->success('Product Added successfully!');
        return redirect()->route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('FrontEnd.Products.productEdit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */


    public function update(Request $request, string $id)
    {
        // ভ্যালিডেশন
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'quantity' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string',
        ]);

        // প্রোডাক্ট খুঁজুন
        $product = Product::find($id);

        // ইমেজ থাকলে আপডেট করুন
        if ($request->hasFile('image')) {

            // পুরানো ইমেজ থাকলে ডিলিট করুন
            if ($product->image !== null) {
                Storage::disk('public')->delete($product->image);
            }

            // প্রোডাক্ট নাম ব্যবহার করে ফাইলনেম তৈরি করুন
            $productName = str_replace(' ', '-', $request->name); // স্পেসকে হাইফেনে রূপান্তর
            $productName = preg_replace('/[^A-Za-z0-9\-]/', '', $productName); // বিশেষ ক্যারেক্টার রিমুভ
            $extension = $request->file('image')->extension();
            $imageName = $productName . '-' . time() . '.' . $extension; // ইউনিক নামের জন্য টাইম যোগ
            $newImagePath = $request->file('image')->storeAs('products', $imageName, 'public');

            // প্রোডাক্টের ইমেজ পাথ আপডেট করুন
            $product->image = $newImagePath;
        }

        // অন্যান্য ডেটা আপডেট করুন
        $product->name = $request->name;
        $product->price = $request->price;
        $product->quantity = $request->quantity;
        $product->description = $request->description;
        $product->save();

        flash()->success('Product Updated successfully!');
        return redirect()->route('product.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);

        // ইমেজ ডিলিট করার আগে চেক করুন
        if ($product->image) {
            // স্টোরেজ ফ্যাসাড ব্যবহার করে ডিলিট করুন
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        sweetalert()->warning('Your product have been deleted!');
        return redirect()->back();
    }
}
