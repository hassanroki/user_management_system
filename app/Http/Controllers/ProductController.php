<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // List
        $products = Product::latest()->get();
        return view('backend.pages.products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // create
        return view('backend.pages.products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Store
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
            'description' => 'nullable|string',
        ]);
        Product::create([
            'name'        => $request->name,
            'price'       => $request->price,
            'quantity'    => $request->quantity,
            'description' => $request->description,
        ]);
        flash()->success('Product created successfully.');
        return redirect()->route('products.index');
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
        // Edit
        $product = Product::findOrFail($id);
        return view('backend.pages.products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Update
        $request->validate([
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
            'description' => 'nullable|string',
        ]);
        $product = Product::findOrFail($id);
        $product->update([
            'name'        => $request->name,
            'price'       => $request->price,
            'quantity'    => $request->quantity,
            'description' => $request->description,
        ]);
        flash()->success('Product updated successfully.');
        return redirect()->route('products.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Delete
        $product = Product::findOrFail($id);
        $product->delete();
        sweetalert()->success('Product deleted successfully.');
        return redirect()->back();
    }
}
