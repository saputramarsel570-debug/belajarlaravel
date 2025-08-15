<?php

namespace App\Http\Controllers;
use App\Models\Suppliers;
use Illuminate\Http\Request;

class SuppliersController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suppliers = Suppliers::orderBy('created_at', 'desc')->get();
        return view('suppliers.index', compact('suppliers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Suppliers::orderBy('id', 'asc')->get();
        return view('suppliers.create', compact('suppliers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required|min:2|max:255',
            'address'=>'required',
            'province'=>'required',
            'city'=>'required',
            'postcode'=>'required',
            'phone'=>'required',
            'fax'=>'required',
          ], [
            'name' => 'Name must be filled in',
            'name.min' => 'Name Minimum 2 Character',
            'name.max' => ' Name Maximum 255 Character',
            'address' => 'Address Must be filled in',
            'province' => 'Province Must be filled in',
            'city' => 'City Must be filled in',
            'postcode' => 'PostCode Must be filled in',
            'phone' => 'Phone Must be filled in',
            'fax' => 'Fax Must be filled in',
        ]);
        Suppliers::create($request->all());
        return redirect()->route('suppliers.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $suppliers = Suppliers::find($id);
        return view('suppliers.show', compact('suppliers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $suppliers = Suppliers::find($id);
        return view('suppliers.edit', compact('suppliers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate([
        'name'=>'required|min:2|max:255' . $id,
        'address'=>'required',
        'province'=>'required',
        'city'=>'required',
        'postcode'=>'required',
        'phone'=>'required',
        'fax'=>'required',
       ], [
        'name' => 'Name must be filled in',
        'name.min' => 'Name Minimum 2 Character',
        'name.max' => ' Name Maximum 255 Character',
        'address' => 'Address Must be filled in',
        'province' => 'Province Must be filled in',
        'city' => 'City Must be filled in',
        'postcode' => 'PostCode Must be filled in',
        'phone' => 'Phone Must be filled in',
        'fax' => 'Fax Must be filled in',
       ]);
       $suppliers = Suppliers::find($id);
       $suppliers->update($request->all());
       return redirect()->route('suppliers.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Suppliers::find($id)->delete();
        return redirect()->back();
    }
}
