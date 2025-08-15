<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::orderBy('name', 'asc')->get();
        return view('categories.index', compact('categories')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('categories.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request,)
    {
        $request->validate([
            'name' => 'required|min:3|max:50',
            'slug' => 'required|unique:categories,slug,',
            'description' => 'nullable|max:255',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'name.max' => 'Nama maksimal 50 karakter',
            'slug.required' => 'Slug harus diisi',
            'slug.unique' => 'Slug sudah digunakan, silakan gunakan slug lain',
            'description.max' => 'Deskripsi maksimal 255 karakter',
        ]);
        $category = Category::create($request->all());
        return redirect()->route('category.index');
    }
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $category = Category::find($id);
        return view('categories.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $category = Category::find($id);
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|min:3|max:50',
            'slug' => 'required|unique:categories,slug,' . $id,
            'description' => 'nullable|max:255',
        ], [
            'name.required' => 'Nama kategori harus diisi',
            'name.min' => 'Nama minimal 3 karakter',
            'name.max' => 'Nama maksimal 50 karakter',
            'slug.required' => 'Slug harus diisi',
            'slug.unique' => 'Slug sudah digunakan, silakan gunakan slug lain',
            'description.max' => 'Deskripsi maksimal 255 karakter',
        ]);
        $category = Category::find($id);
        $category->update($request->all());
        return redirect()->route('category.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $category = Category::find($id)->delete();
        return redirect()->back();
    }
}
