<?php

namespace App\Http\Controllers;

use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = product::all();
        return view('product.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('product.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validation =  $request->validate([
            'name' => 'required',
            'sku' => 'required',
            'price' => 'required',
            'description' => 'required',
            'image' => 'required',
        ]);
        $image = $request->image;
        $emt = $image->getClientOriginalExtension();
        $imagestore = time() . '.' . $emt;
         $image->move(public_path('images'), $imagestore);
        $store = product::create([
            'name' => $request->name,
            'sku' => $request->sku,
            'price' => $request->price,
            'description' => $request->description,
            'image' => $imagestore,
        ]);
        return redirect()->route('product.index')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit(product $product)
{
    return view('product.edit', compact('product'));
}


    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, Product $product)
{
    $request->validate([
        'name'        => 'required',
        'sku'         => 'required',
        'price'       => 'required|numeric',
        'description' => 'required',
        'image'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
    ]);

    if ($request->hasFile('image')) {
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalExtension();
        $image->move(public_path('images'), $imageName);
        $product->image = $imageName;
    }

    $product->update([
        'name'        => $request->name,
        'sku'         => $request->sku,
        'price'       => $request->price,
        'description' => $request->description,
        'image'       => $product->image, // keep old or update new
    ]);

    return redirect()->route('product.index')->with('success', 'Product updated successfully!');
}


    /**
     * Remove the specified resource from storage.
     */
   public function destroy(Product $product)
{
    // Check if the image exists and is a file
    if ($product->image) {
        $imagePath = public_path('images/' . $product->image);
        if (file_exists($imagePath) && is_file($imagePath)) {
            unlink($imagePath);
        }
    }

    // Delete the product
    $product->delete();

    return redirect()->route('product.index')->with('success', 'Product deleted successfully!');
}


}
