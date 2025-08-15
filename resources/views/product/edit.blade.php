@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Product</h3>
    <a href="{{ route('product.index') }}" class="btn btn-primary my-3">Kembali</a>
    

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('product.update', $product->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   <div class="form-group mb-3">
                       <label for="name">Name</label>
                       <input type="text" name="name" id="name" class="form-control" value=" {{$product->name}}">

                       @error('name')
                           <span class="text-danger"> {{ $message }} </span>
                       @enderror
                   </div>

                   <div class="form-group mb-3">
                    <label for="images">Images</label>
                    <input type="file" name="images" id="images" class="form-control" value=" {{ $product->images }} ">

                    <img src="{{ asset('storage/images'.$product->images) }}" alt="" width="100">

                    @error('images')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="unit" class="form-label">Unit</label>
                    <select name="unit" id="unit" class="form-select">
                        <option value="">Choose Unit</option>
                        @foreach ($product as $item)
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
                    <input type="number" name="price" id="price" class="form-control" value=" {{$product->price}}">
                    @error('price')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="discount">Discount</label>
                    <input type="number" name="discount" id="discount" class="form-control" value=" {{$product->discount}}">
                    @error('discount')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="description">Description</label>
                    <input type="longText" name="description" id="description" class="form-control" value=" {{$product->description}}">
                    @error('description')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>
                <div class="form-group mb-3">
                    <label for="suppliers_id">Suppliers</label>
                    <input type="text" name="suppliers_id" id="suppliers_id" class="form-control" value=" {{$product->suppliers_id}}">
                    @error('suppliers_id')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
           </div> 
        </div>
    </div>
</div>
@endsection
