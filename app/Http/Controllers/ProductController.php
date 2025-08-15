<?php

namespace App\Http\Controllers;
use App\Models\Product;
use App\Models\Suppliers;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::with('suppliers')->orderBy('created_at', 'desc')->get();
        return view('product.index', compact('product'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Suppliers::orderBy('name','asc')->get();
        return view('product.create', compact('suppliers')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $id)
    {
       $request->validate([
        'name' => 'required|min:3|max:50',
        'images' => 'mimes:jpg,jpeg,png|max:2048',
        'stock' => 'required',
        'unit' => 'required',
        'price' => 'required',
        'discount' => 'required',
        'description' => 'required',
       ], [
        'name.required' => 'Name Harus Disi',
        'name.min' => 'Name Minimal 3 Karakter',
        'name.max' => 'Name Maksimal 50 Karakter',
        'images.required' => 'Images harus diisi',
        'stock.required' => 'Stock Harus Diisi',
        'unit.required' => 'Unit Harus Diisi',
        'price.required' => 'Price Harus Diisi',
        'discount.required' => 'Discoount Harus Diisi',
        'description.required' => 'Description Harus Diisi',       
       ]);

       $product = Product::find($id);
       $filename = $product->images;

    if  ($request->hasFile('images')) {
        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.' . 
        $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);
    }
        $product = Product::create([
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
            'suppliers_id' => $request->suppliers_id,
        ]);
        return redirect()->route('product.index', $product->id);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('product.show', compact('product')) ;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('product.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:50',
            'images' => 'required',
            'stock' => 'required',
            'unit' => 'required',
            'price' => 'required',
            'discount' => 'required',
            'description' => 'required',
           ], [
            'name.required' => 'Name Harus Disi',
            'name.min' => 'Name Minimal 3 Karakter',
            'name.max' => 'Name Maksimal 50 Karakter',
            'images.required' => 'Images harus diisi',
            'stock.required' => 'Stock Harus Diisi',
            'unit.required' => 'Unit Harus Diisi',
            'price.required' => 'Price Harus Diisi',
            'discount.required' => 'Discoount Harus Diisi',
            'description.required' => 'Description Harus Diisi',       
           ]);

           
        $product = Product::find($id);
        $filename = $product->images;

    if  ($request->hasFile('images')) {
        $images = $request->file('images');
        $directory = 'images/';
        $filename = Str::random(10) . '.' . 
        $images->getClientOriginalExtension();
        Storage::putFileAs($directory, $images, $filename);
    }
        $product = Product::update([
            'name' => $request->name,
            'images' => $filename,
            'stock' => $request->stock,
            'unit' => $request->unit,
            'price' => $request->price,
            'discount' => $request->discount,
            'description' => $request->description,
            'suppliers_id' => $request->suppliers_id,
        ]);
        return redirect()->route('product.index', $product->id);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::find($id)->delete();
        return redirect()->back();
    }
}
