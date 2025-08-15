@extends('layouts.app')

@section('content')
    <div class="container">
        <h3>Add New Products</h3>
        <a href="{{ route('product.index') }}" class="btn btn-primary my-3">
            Back
        </a>
        <div class="row">
            <div class="col-md-6">
                <div class="card card-body">
                    <form action="{{ route('product.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                                <label for="suppliers_id" class="form-label">Suppliers Id</label>
                                <select name="suppliers_id" id="suppliers_id" class="form-select">
                                    <option value="">Choose Suppliers</option>
                                    @foreach ($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                    @endforeach
                                </select>
                                @error('suppliers_id')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="name">Name</label>
                            <input type="text" name="name" id="name" class="form-control" />
                            @error('name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="images" class="form-label">Images</label>
                            <input type="file" name="images" id="images" class="form-control"  />
                            @error('images')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="stock">Stock</label>
                            <input type="number" name="stock" id="stock" min="0" step="1" placeholder="0" class="form-control" />
                            @error('stock')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="unit" class="form-label">Unit</label>
                                <select name="unit" id="unit" class="form-select">
                                    <option value="">Choose Unit</option>
                                    @foreach ($suppliers as $suppliers)
                                        <option value="pcs">Pcs</option>
                                        <option value="box">Box</option>
                                        <option value="kg">Kilogram (Kg)</option>
                                        <option value="g">Gram (g)</option>
                                        <option value="pack">Pack</option>
                                    @endforeach
                                </select>
                                @error('unit')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="price">Price</label>
                            <input type="number" name="price" id="price" step="0.01" min="0" placeholder="0.00" class="form-control" />
                            @error('price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                            <label for="discount">Discount</label>
                            <input type="number" name="discount" id="discount" step="0.01" min="0" max="100" placeholder="0.00" class="form-control" />
                            @error('discount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                        <div class="form-group mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea name="description" id="description" rows="10" class="form-control"></textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                        </div>
                        <div class="flex">
                            <button type="submit" class="btn btn-primary">Save</button>
                            <a href="{{ route('product.index') }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection