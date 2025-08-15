@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Suppliers</h3>
    <a href="{{ route('suppliers.index') }}" class="btn btn-primary my-3">Kembali</a>
    

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('suppliers.update', $suppliers->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   <div class="form-group mb-3">
                       <label for="name">Name</label>
                       <input type="text" name="name" id="name" class="form-control" value="{{ $suppliers->name }}">
                       @error('name')
                           <span class="text-danger"> {{ $message }} </span>
                       @enderror
                   </div>

                   <div class="form-group mb-3">
                    <label for="address">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value="{{ $suppliers->address }}">
                    @error('address')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="province">Province</label>
                    <input type="text" name="province" id="province" class="form-control" value="{{ $suppliers->province }}">
                </div>

                <div class="form-group mb-3">
                    <label for="city">City</label>
                    <input type="number" name="city" id="city" class="form-control" value="{{ $suppliers->city }}">
                    @error('city')
                       <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                               
                <div class="form-group mb-3">
                    <label for="postcode">Postcode</label>
                    <input type="text" name="postcode" id="postcode" class="form-control" value="{{ $suppliers->postcode }}">
                </div>
                <div class="form-group mb-3">
                    <label for="phone">Phone</label>
                    <input type="text" name="phone" id="phone" class="form-control" value="{{ $suppliers->phone }}">
                </div>
                <div class="form-group mb-3">
                    <label for="fax">fax</label>
                    <input type="text" name="fax" id="fax" class="form-control" value="{{ $suppliers->fax }}">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <button type="reset" class="btn btn-secondary">Reset</button>
                </form>
           </div> 
        </div>
    </div>
</div>
@endsection