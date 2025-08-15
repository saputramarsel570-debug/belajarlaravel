@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Customers</h3>
    <a href="{{ route('customers.index') }}" class="btn btn-primary my-3">Kembali</a>
    

    <div class="row">
        <div class="col-md-6">
            <div class="card card-body">
                <form action="{{ route('customers.update', $customers->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                   <div class="form-group mb-3">
                       <label for="Name">Name</label>
                       <input type="text" name="name" id="name" class="form-control" value=" {{$customers->name}}">
                       @error('name')
                           <span class="text-danger"> {{ $message }} </span>
                       @enderror
                   </div>

                   <div class="form-group mb-3">
                    <label for="slug">Address</label>
                    <input type="text" name="address" id="address" class="form-control" value=" {{ $customers->address }} ">
                    @error('address')
                        <span class="text-danger"> {{ $message }} </span>
                    @enderror
                </div>

                <div class="form-group mb-3">
                    <label for="province">Province</label>
                    <input type="text" name="province" id="province" class="form-control" value=" {{ $customers->province }}">
                    @error('province')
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
